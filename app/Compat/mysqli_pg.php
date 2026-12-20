<?php
/**
 * mysqli -> PostgreSQL compatibility shim for the FXC panel.
 *
 * The panel was written against MySQL/mysqli. In this deployment the real
 * mysqli extension is intentionally NOT installed; this file re-implements the
 * small slice of the mysqli API the panel actually uses, on top of PDO/Postgres
 * (Neon). It is loaded for every request through `auto_prepend_file`
 * (see Dockerfile / php.ini), so no panel file needs to be rewritten.
 *
 * If the real mysqli extension IS present (e.g. local MySQL dev), this shim
 * steps aside and does nothing.
 *
 * Credentials are ignored on purpose: the connection is taken from the
 * DATABASE_URL environment variable, so all the old hard-coded MySQL
 * credentials scattered around the panel become irrelevant.
 */

if (extension_loaded('mysqli')) {
    return;
}

// Make this file safe to include more than once (auto_prepend_file + an
// explicit require in the dev router, or any future double-include).
if (defined('ZX_MYSQLI_PG_SHIM')) {
    return;
}
define('ZX_MYSQLI_PG_SHIM', true);

/* ------------------------------- constants ------------------------------- */

foreach ([
    'MYSQLI_REPORT_OFF'    => 0,
    'MYSQLI_REPORT_ERROR'  => 1,
    'MYSQLI_REPORT_STRICT' => 2,
    'MYSQLI_REPORT_INDEX'  => 4,
    'MYSQLI_REPORT_ALL'    => 255,
    'MYSQLI_ASSOC'         => 1,
    'MYSQLI_NUM'           => 2,
    'MYSQLI_BOTH'          => 3,
    'MYSQLI_STORE_RESULT'  => 0,
    'MYSQLI_USE_RESULT'    => 1,
] as $__k => $__v) {
    if (!defined($__k)) {
        define($__k, $__v);
    }
}

if (!class_exists('mysqli_sql_exception', false)) {
    class mysqli_sql_exception extends RuntimeException
    {
    }
}

/* --------------------- identifier case (MySQL semantics) ------------------ */

/**
 * PostgreSQL folds *unquoted* identifiers to lower case, but this panel was
 * written for MySQL, where identifier case is ignored. The converted schema
 * keeps a few mixed-case identifiers (table "Feature", its columns, and
 * referral_code."Referral"). This map lets us restore the real case so that
 * unquoted references such as `SELECT Referral FROM referral_code` resolve.
 *
 * Built once per request from information_schema; falls back to the known
 * fixed set of mixed-case identifiers if the database is unreachable.
 */
function zx_pg_identifier_case_map(): array
{
    static $map = null;
    if (is_array($map)) {
        return $map;
    }

    $map = [];
    try {
        $pdo  = zx_pg_handle();
        $cols = $pdo->query(
            "SELECT table_name, column_name FROM information_schema.columns"
            . " WHERE table_schema = current_schema()"
        )->fetchAll(PDO::FETCH_ASSOC);
        foreach ($cols as $r) {
            if ($r['table_name'] !== strtolower($r['table_name'])) {
                $map[strtolower($r['table_name'])] = $r['table_name'];
            }
            if ($r['column_name'] !== strtolower($r['column_name'])) {
                $map[strtolower($r['column_name'])] = $r['column_name'];
            }
        }
        $tables = $pdo->query(
            "SELECT table_name FROM information_schema.tables"
            . " WHERE table_schema = current_schema()"
        )->fetchAll(PDO::FETCH_COLUMN);
        foreach ($tables as $t) {
            if ($t !== strtolower($t)) {
                $map[strtolower($t)] = $t;
            }
        }
    } catch (Throwable $e) {
        $map = [
            'feature'    => 'Feature',
            'esp'        => 'ESP',
            'item'       => 'Item',
            'silentaim'  => 'SilentAim',
            'aim'        => 'AIM',
            'bullettrack' => 'BulletTrack',
            'memory'     => 'Memory',
            'floating'   => 'Floating',
            'setting'    => 'Setting',
            'referral'   => 'Referral',
        ];
    }

    return $map;
}

/**
 * Quote bare identifiers whose real schema name has upper-case letters, so
 * PostgreSQL stops folding them to lower case. Single-quoted string literals
 * and already double-quoted identifiers are left untouched.
 */
function zx_pg_restore_identifier_case(string $sql): string
{
    $map = zx_pg_identifier_case_map();
    if (! $map) {
        return $sql;
    }

    return preg_replace_callback(
        "/'(?:[^'\\\\]|\\\\.)*'|\"(?:[^\"\\\\]|\\\\.)*\"|[A-Za-z_][A-Za-z0-9_]*/",
        static function ($m) use ($map) {
            $tok = $m[0];
            if ($tok[0] === "'" || $tok[0] === '"') {
                return $tok; // literal or already-quoted identifier
            }
            $lower = strtolower($tok);
            return isset($map[$lower]) ? '"' . $map[$lower] . '"' : $tok;
        },
        $sql
    );
}

/* ---------------------------- sql translation ---------------------------- */

/** Translate the MySQL-isms the panel actually uses into PostgreSQL. */
function zx_pg_translate(string $sql): string
{
    $s = $sql;

    // SHOW COLUMNS FROM tbl [LIKE 'col']  ->  information_schema lookup
    // (the key bot uses this to decide whether to ALTER TABLE ADD COLUMN)
    // Handle these *before* the backtick rewrite, and accept `x`, "x" or bare x.
    $ident = '`?"?([A-Za-z0-9_]+)`?"?';
    if (preg_match("/^\s*SHOW\s+COLUMNS\s+FROM\s+{$ident}\s+LIKE\s+'([^']*)'/i", $s, $m)) {
        return sprintf(
            "SELECT column_name FROM information_schema.columns"
            . " WHERE lower(table_name) = lower('%s') AND lower(column_name) = lower('%s')"
            . " AND table_schema = current_schema()",
            $m[1],
            $m[2]
        );
    }
    if (preg_match("/^\s*SHOW\s+COLUMNS\s+FROM\s+{$ident}\s*$/i", $s, $m)) {
        return sprintf(
            "SELECT column_name FROM information_schema.columns"
            . " WHERE lower(table_name) = lower('%s') AND table_schema = current_schema()",
            $m[1]
        );
    }
    if (preg_match('/^\s*SHOW\s+TABLES\s*$/i', $s)) {
        return "SELECT table_name FROM information_schema.tables WHERE table_schema = current_schema()";
    }

    // `identifier` -> "identifier"  (keeps the original case: Referral, ESP, ...)
    $s = preg_replace('/`([^`]+)`/', '"$1"', $s);

    // MySQL ignores identifier case; PostgreSQL does not. Restore the real
    // schema case for bare identifiers (Feature, Referral, ESP, ...).
    $s = zx_pg_restore_identifier_case($s);

    // MySQL column/table DDL that PostgreSQL spells differently.
    $s = preg_replace('/\bINT\s+AUTO_INCREMENT\s+PRIMARY\s+KEY\b/i', 'integer GENERATED BY DEFAULT AS IDENTITY PRIMARY KEY', $s);
    $s = preg_replace('/\bBIGINT\s+AUTO_INCREMENT\s+PRIMARY\s+KEY\b/i', 'bigint GENERATED BY DEFAULT AS IDENTITY PRIMARY KEY', $s);
    $s = preg_replace('/\bAUTO_INCREMENT\b/i', '', $s);
    $s = preg_replace('/\bUNSIGNED\b/i', '', $s);
    // ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4  ->  )
    $s = preg_replace('/\)\s*ENGINE\s*=\s*\w+[^;]*$/i', ')', $s);
    $s = preg_replace('/\bDEFAULT\s+CHARSET\s*=\s*\w+/i', '', $s);

    // INSERT IGNORE INTO ... -> INSERT INTO ... ON CONFLICT DO NOTHING
    if (preg_match('/^\s*INSERT\s+IGNORE\s+INTO/i', $s)) {
        $s = preg_replace('/^\s*INSERT\s+IGNORE\s+INTO/i', 'INSERT INTO', $s);
        $s = rtrim(rtrim($s, "; \t\n\r"));
        $s .= ' ON CONFLICT DO NOTHING';
    }

    $s = preg_replace('/\bcurdate\s*\(\s*\)/i', 'CURRENT_DATE', $s);
    $s = preg_replace('/\bifnull\s*\(/i', 'COALESCE(', $s);
    $s = preg_replace('/\bunix_timestamp\s*\(\s*\)/i', 'extract(epoch from now())::bigint', $s);
    $s = preg_replace('/\bLAST_INSERT_ID\s*\(\s*\)/i', 'lastval()', $s);

    // LIMIT offset, count -> LIMIT count OFFSET offset
    $s = preg_replace('/\bLIMIT\s+(\d+)\s*,\s*(\d+)/i', 'LIMIT $2 OFFSET $1', $s);

    // DATE_ADD / DATE_SUB with INTERVAL
    $s = preg_replace_callback(
        '/DATE_ADD\s*\(\s*([^,]+?)\s*,\s*INTERVAL\s+(\d+)\s+(DAY|HOUR|MINUTE|SECOND|MONTH|YEAR)\s*\)/i',
        static fn($m) => '(' . $m[1] . " + interval '" . $m[2] . ' ' . strtolower($m[3]) . "')",
        $s
    );
    $s = preg_replace_callback(
        '/DATE_SUB\s*\(\s*([^,]+?)\s*,\s*INTERVAL\s+(\d+)\s+(DAY|HOUR|MINUTE|SECOND|MONTH|YEAR)\s*\)/i',
        static fn($m) => '(' . $m[1] . " - interval '" . $m[2] . ' ' . strtolower($m[3]) . "')",
        $s
    );

    return $s;
}

/* ------------------------------ connection ------------------------------- */

/** Build a PDO DSN + credentials from DATABASE_URL. */
function zx_pg_config(): array
{
    $url = getenv('DATABASE_URL');
    if (!$url && isset($_SERVER['DATABASE_URL'])) {
        $url = $_SERVER['DATABASE_URL'];
    }
    if (!$url) {
        // Last-resort fallback for local testing.
        $url = 'postgresql://postgres@127.0.0.1:5432/postgres';
    }
    // parse_url() already separates the path from the query string, so the
    // query is read on its own. Do NOT strip `?channel_binding=require` with a
    // regex: when it is the first parameter the rest of the query (`&sslmode=…`)
    // gets glued onto the database name and every connection fails.
    $p = parse_url($url);
    if ($p === false || empty($p['host'])) {
        throw new mysqli_sql_exception('Invalid DATABASE_URL');
    }
    $query = [];
    if (! empty($p['query'])) {
        parse_str($p['query'], $query);
    }
    $dbname = isset($p['path']) ? ltrim($p['path'], '/') : 'postgres';
    $port   = $p['port'] ?? 5432;
    $user   = isset($p['user']) ? urldecode($p['user']) : '';
    $pass   = isset($p['pass']) ? urldecode($p['pass']) : '';
    // Neon requires TLS; harmless for localhost.
    $sslmode = ($query['sslmode'] ?? 'require') ?: 'require';
    $dsn = sprintf('pgsql:host=%s;port=%s;dbname=%s;sslmode=%s', $p['host'], $port, $dbname, $sslmode);
    return [$dsn, $user, $pass];
}

/** Shared PDO handle (one per request). */
function zx_pg_handle(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }
    [$dsn, $user, $pass] = zx_pg_config();
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
    $pdo->exec("SET client_encoding = 'UTF8'");
    return $pdo;
}

/* -------------------------------- result --------------------------------- */

class mysqli_result_compat implements IteratorAggregate
{
    public array $rows = [];
    public int $num_rows = 0;
    public int $field_count = 0;
    public ?string $error = null;
    private int $pos = 0;

    public function __construct(array $rows)
    {
        $this->rows        = $rows;
        $this->num_rows    = count($rows);
        $this->field_count = $rows ? count($rows[0]) : 0;
    }

    #[\ReturnTypeWillChange]
    public function fetch_assoc()
    {
        return $this->pos < $this->num_rows ? $this->rows[$this->pos++] : null;
    }

    #[\ReturnTypeWillChange]
    public function fetch_array(int $mode = MYSQLI_BOTH)
    {
        $row = $this->fetch_assoc();
        if ($row === null) {
            return null;
        }
        if ($mode === MYSQLI_ASSOC) {
            return $row;
        }
        if ($mode === MYSQLI_NUM) {
            return array_values($row);
        }
        $out = [];
        foreach ($row as $k => $v) {
            $out[$k] = $v;
            $out[]   = $v;
        }
        return $out;
    }

    #[\ReturnTypeWillChange]
    public function fetch_row()
    {
        $row = $this->fetch_assoc();
        return $row === null ? null : array_values($row);
    }

    #[\ReturnTypeWillChange]
    public function fetch_object()
    {
        $row = $this->fetch_assoc();
        return $row === null ? null : (object) $row;
    }

    public function fetch_all(int $mode = MYSQLI_ASSOC): array
    {
        $out = $this->rows;
        $this->pos = $this->num_rows;
        return $mode === MYSQLI_NUM ? array_map('array_values', $out) : $out;
    }

    public function data_seek(int $offset): bool
    {
        $this->pos = max(0, min($offset, $this->num_rows));
        return true;
    }

    public function num_fields(): int
    {
        return $this->field_count;
    }

    public function free(): bool
    {
        $this->rows = [];
        return true;
    }

    public function close(): bool
    {
        return $this->free();
    }

    public function getIterator(): Iterator
    {
        return new ArrayIterator($this->rows);
    }
}

/* ------------------------------- statement ------------------------------- */

class mysqli_stmt_compat
{
    public int $affected_rows = 0;
    public int $insert_id = 0;
    public int $errno = 0;
    public ?string $error = null;
    public int $field_count = 0;
    public ?mysqli_result_compat $result = null;

    private mysqli $link;
    private string $sql;
    private array $params = [];
    private string $types = '';
    private ?PDOStatement $st = null;

    public function __construct(mysqli $link, string $sql)
    {
        $this->link = $link;
        $this->sql  = $sql;
    }

    public function bind_param(string $types, &...$vars): bool
    {
        $this->types  = $types;
        $this->params = $vars; // values are captured at bind time (callers execute immediately)
        return true;
    }

    public function execute(?array $params = null): bool
    {
        $args = $params ?? $this->params;
        $sql  = zx_pg_translate($this->sql);

        try {
            // Keep the MySQL '?' positional placeholders as-is: PDO's pgsql
            // driver binds '?' directly. Rewriting them to $1/$2 makes PDO
            // treat them as literals (bindValue never matches).
            $this->st = zx_pg_handle()->prepare($sql);
            foreach (array_values($args) as $i => $v) {
                $this->st->bindValue($i + 1, $v);
            }
            $this->st->execute();

            $this->affected_rows = $this->st->rowCount();
            $this->field_count   = $this->st->columnCount();
            $this->result        = null;
            $this->insert_id     = 0;

            if ($this->field_count > 0) {
                $this->result = new mysqli_result_compat($this->st->fetchAll(PDO::FETCH_ASSOC));
            } else {
                $this->insert_id = $this->link->captureInsertId();
            }
            return true;
        } catch (Throwable $e) {
            $this->errno = 1;
            $this->error = $e->getMessage();
            throw new mysqli_sql_exception($e->getMessage());
        }
    }

    #[\ReturnTypeWillChange]
    public function get_result()
    {
        return $this->result;
    }

    public function store_result(): bool
    {
        return true;
    }

    public function bind_result(&...$vars): bool
    {
        return true;
    }

    #[\ReturnTypeWillChange]
    public function fetch()
    {
        return null;
    }

    public function close(): bool
    {
        $this->st = null;
        return true;
    }

    public function free_result(): bool
    {
        $this->result = null;
        return true;
    }

    public function __get($name)
    {
        if ($name === 'num_rows') {
            return $this->result ? $this->result->num_rows : 0;
        }
        return null;
    }
}

/* ------------------------------ connection ------------------------------- */

class mysqli
{
    public ?string $connect_error = null;
    public int $connect_errno = 0;
    public ?string $error = null;
    public int $errno = 0;
    public int $affected_rows = 0;
    public int $insert_id = 0;
    public string $charset = 'utf8';
    public string $server_info = 'PostgreSQL';

    private ?PDO $pdo = null;

    public function __construct($host = null, $user = null, $pass = null, $db = null, $port = null)
    {
        try {
            $this->pdo = zx_pg_handle();
        } catch (Throwable $e) {
            $this->connect_errno = 1;
            $this->connect_error = $e->getMessage();
            throw new mysqli_sql_exception('Connection failed: ' . $e->getMessage());
        }
    }

    #[\ReturnTypeWillChange]
    public function query(string $sql)
    {
        $sql = zx_pg_translate($sql);
        try {
            $st = $this->pdo->query($sql);
            if ($st === false) {
                $this->error = 'Query failed';
                return false;
            }
            $this->affected_rows = $st->rowCount();
            if ($st->columnCount() > 0) {
                return new mysqli_result_compat($st->fetchAll(PDO::FETCH_ASSOC));
            }
            $this->insert_id = $this->captureInsertId();
            return true;
        } catch (Throwable $e) {
            $this->errno = 1;
            $this->error = $e->getMessage();
            throw new mysqli_sql_exception($e->getMessage());
        }
    }

    public function prepare(string $sql): mysqli_stmt_compat
    {
        return new mysqli_stmt_compat($this, $sql);
    }

    /** lastval() right after an INSERT gives the new serial value. */
    public function captureInsertId(): int
    {
        try {
            $v = $this->pdo->query('SELECT lastval() AS id')->fetch(PDO::FETCH_ASSOC);
            return $v ? (int) $v['id'] : 0;
        } catch (Throwable $e) {
            return 0;
        }
    }

    public function begin_transaction(): bool
    {
        return $this->pdo->beginTransaction();
    }

    public function commit(): bool
    {
        return $this->pdo->commit();
    }

    public function rollback(): bool
    {
        return $this->pdo->rollBack();
    }

    public function autocommit(bool $on): bool
    {
        return true;
    }

    public function set_charset(string $cs): bool
    {
        $this->charset = $cs;
        return true;
    }

    public function character_set_name(): string
    {
        return $this->charset;
    }

    public function real_escape_string(string $s): string
    {
        return str_replace("'", "''", $s);
    }

    public function escape_string(string $s): string
    {
        return $this->real_escape_string($s);
    }

    public function select_db(string $db): bool
    {
        return true;
    }

    public function ping(): bool
    {
        return true;
    }

    public function close(): bool
    {
        $this->pdo = null;
        return true;
    }

    public function getPdo(): ?PDO
    {
        return $this->pdo;
    }
}

/* --------------------------- procedural API ------------------------------ */

function mysqli_report(int $flags = 0): bool
{
    $GLOBALS['__mysqli_report'] = $flags;
    return true;
}

function mysqli_connect($host = null, $user = null, $pass = null, $db = null, $port = null, $socket = null)
{
    try {
        return new mysqli($host, $user, $pass, $db, $port);
    } catch (Throwable $e) {
        $GLOBALS['__mysqli_last_error'] = $e->getMessage();
        return false;
    }
}

function mysqli_init()
{
    return new mysqli();
}

function mysqli_connect_error()
{
    return $GLOBALS['__mysqli_last_error'] ?? null;
}

function mysqli_connect_errno()
{
    return isset($GLOBALS['__mysqli_last_error']) ? 1 : 0;
}

function mysqli_query($link, string $sql, $mode = null)
{
    return $link->query($sql);
}

function mysqli_prepare($link, string $sql)
{
    return $link->prepare($sql);
}

function mysqli_error($link)
{
    return $link->error;
}

function mysqli_errno($link)
{
    return $link->errno;
}

function mysqli_insert_id($link)
{
    return $link->insert_id;
}

function mysqli_affected_rows($link)
{
    return $link->affected_rows;
}

function mysqli_real_escape_string($link, string $s)
{
    return $link->real_escape_string($s);
}

function mysqli_set_charset($link, string $cs)
{
    return $link->set_charset($cs);
}

function mysqli_select_db($link, string $db)
{
    return true;
}

function mysqli_close($link)
{
    return $link->close();
}

function mysqli_begin_transaction($link)
{
    return $link->begin_transaction();
}

function mysqli_commit($link)
{
    return $link->commit();
}

function mysqli_rollback($link)
{
    return $link->rollback();
}

/* result helpers */
function mysqli_fetch_assoc($res)
{
    return $res instanceof mysqli_result_compat ? $res->fetch_assoc() : null;
}

function mysqli_fetch_array($res, int $mode = MYSQLI_BOTH)
{
    return $res instanceof mysqli_result_compat ? $res->fetch_array($mode) : null;
}

function mysqli_fetch_row($res)
{
    return $res instanceof mysqli_result_compat ? $res->fetch_row() : null;
}

function mysqli_fetch_object($res)
{
    return $res instanceof mysqli_result_compat ? $res->fetch_object() : null;
}

function mysqli_fetch_all($res, int $mode = MYSQLI_ASSOC)
{
    return $res instanceof mysqli_result_compat ? $res->fetch_all($mode) : [];
}

function mysqli_num_rows($res)
{
    return $res instanceof mysqli_result_compat ? $res->num_rows : 0;
}

function mysqli_num_fields($res)
{
    return $res instanceof mysqli_result_compat ? $res->num_fields() : 0;
}

function mysqli_free_result($res)
{
    return $res instanceof mysqli_result_compat ? $res->free() : true;
}

function mysqli_data_seek($res, int $offset)
{
    return $res instanceof mysqli_result_compat ? $res->data_seek($offset) : false;
}

/* statement helpers */
function mysqli_stmt_execute($stmt, ?array $params = null)
{
    return $stmt->execute($params);
}

function mysqli_stmt_bind_param($stmt, string $types, &...$vars)
{
    return $stmt->bind_param($types, ...$vars);
}

function mysqli_stmt_get_result($stmt)
{
    return $stmt->get_result();
}

function mysqli_stmt_store_result($stmt)
{
    return $stmt->store_result();
}

function mysqli_stmt_close($stmt)
{
    return $stmt->close();
}

function mysqli_stmt_error($stmt)
{
    return $stmt->error;
}

function mysqli_stmt_affected_rows($stmt)
{
    return $stmt->affected_rows;
}

function mysqli_stmt_insert_id($stmt)
{
    return $stmt->insert_id;
}
