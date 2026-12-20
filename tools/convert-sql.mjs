// Convert a phpMyAdmin MySQL dump -> PostgreSQL DDL + data.
// Usage: node tools/convert-sql.mjs <input.sql> <output.sql>
import fs from "node:fs";

const [, , inPath, outPath] = process.argv;
if (!inPath || !outPath) {
  console.error("usage: node tools/convert-sql.mjs in.sql out.sql");
  process.exit(1);
}

const raw = fs.readFileSync(inPath, "utf8").replace(/\r\n/g, "\n");

/* ---------------- helpers ---------------- */

// `ident` -> "ident" (case preserved)
const q = (s) => '"' + s.replace(/"/g, '""') + '"';

// Decode MySQL backslash escapes inside a string body into real characters.
function decodeMysqlString(inner) {
  let out = "";
  for (let i = 0; i < inner.length; i++) {
    const c = inner[i];
    if (c === "\\") {
      const n = inner[i + 1];
      i++;
      switch (n) {
        case "0": out += ""; break; // NUL is illegal in PG text
        case "n": out += "\n"; break;
        case "r": out += "\r"; break;
        case "t": out += "\t"; break;
        case "b": out += "\b"; break;
        case "Z": out += "\x1a"; break;
        case "'": out += "'"; break;
        case '"': out += '"'; break;
        case "\\": out += "\\"; break;
        default: out += n === undefined ? "" : n; break;
      }
    } else if (c === "'" && inner[i + 1] === "'") {
      out += "'";
      i++;
    } else {
      out += c;
    }
  }
  return out;
}

// Re-encode every MySQL string literal in a fragment as a safe PG literal
// (standard_conforming_strings stays ON, quotes doubled, backslashes literal).
function convertLiterals(s) {
  let out = "";
  let i = 0;
  while (i < s.length) {
    const c = s[i];
    if (c === "'") {
      let j = i + 1;
      let inner = "";
      while (j < s.length) {
        if (s[j] === "\\") { inner += s[j] + (s[j + 1] ?? ""); j += 2; continue; }
        if (s[j] === "'") {
          if (s[j + 1] === "'") { inner += "''"; j += 2; continue; }
          break;
        }
        inner += s[j];
        j++;
      }
      out += "'" + decodeMysqlString(inner).replace(/'/g, "''") + "'";
      i = j + 1;
    } else {
      out += c;
      i++;
    }
  }
  return out;
}

function mapType(mysql) {
  let t = mysql.trim();
  const lower = t.toLowerCase();
  if (/^int\b|^integer\b/.test(lower)) return "integer";
  if (/^bigint/.test(lower)) return "bigint";
  if (/^mediumint|^smallint|^tinyint/.test(lower)) return "smallint";
  if (/^varchar/.test(lower)) {
    const m = lower.match(/varchar\((\d+)\)/);
    return m ? `varchar(${m[1]})` : "text";
  }
  if (/^(medium|long|tiny)?text/.test(lower)) return "text";
  if (/^timestamp/.test(lower)) return "timestamp";
  if (/^datetime/.test(lower)) return "timestamp";
  if (/^date\b/.test(lower)) return "date";
  if (/^time\b/.test(lower)) return "time";
  if (/^enum/.test(lower)) return "varchar(32)";
  if (/^decimal/.test(lower)) {
    const m = lower.match(/decimal\(([\d,\s]+)\)/);
    return m ? `numeric(${m[1].replace(/\s/g, "")})` : "numeric";
  }
  if (/^double|^float|^real/.test(lower)) return "double precision";
  if (/^bool/.test(lower)) return "smallint";
  if (/^blob|^binary|^varbinary/.test(lower)) return "bytea";
  if (/^json/.test(lower)) return "jsonb";
  return "text";
}

/* ---------------- parse CREATE TABLE ---------------- */

const createRe = /CREATE TABLE\s+`([^`]+)`\s*\(([\s\S]*?)\)\s*ENGINE=[^;]*;/g;
const tables = []; // {name, columns:[{name,def}], }

let m;
while ((m = createRe.exec(raw))) {
  const name = m[1];
  const body = m[2];
  const columns = [];
  // split top-level by lines that start with optional spaces + backtick
  const lines = body.split("\n");
  let current = null;
  for (const line of lines) {
    const colMatch = line.match(/^\s*`([^`]+)`\s+([\s\S]*?),?\s*$/);
    if (colMatch) {
      if (current) columns.push(current);
      current = { name: colMatch[1], def: colMatch[2] };
    } else if (current) {
      current.def += " " + line.trim();
    }
  }
  if (current) columns.push(current);
  tables.push({ name, columns });
}

/* ---------------- parse ALTER TABLE (keys + auto_increment) ---------------- */

const alters = {}; // name -> {pk:[], uniques:[{name,cols}], keys:[{name,cols}], auto:col}
const alterRe = /ALTER TABLE\s+`([^`]+)`\s*([\s\S]*?);/g;
while ((m = alterRe.exec(raw))) {
  const name = m[1];
  const body = m[2];
  alters[name] ||= { pk: [], uniques: [], keys: [], auto: null };
  const a = alters[name];

  const pk = body.match(/ADD PRIMARY KEY\s*\(([^)]*)\)/i);
  if (pk) a.pk = pk[1].split(",").map((s) => s.trim().replace(/`/g, ""));

  const uniqRe = /ADD UNIQUE KEY\s+`?([^`(]*)`?\s*\(([^)]*)\)/gi;
  let u;
  while ((u = uniqRe.exec(body))) {
    a.uniques.push({
      name: u[1].trim(),
      cols: u[2].split(",").map((s) => s.trim().replace(/`/g, "")),
    });
  }
  const keyRe = /ADD KEY\s+`?([^`(]*)`?\s*\(([^)]*)\)/gi;
  let k;
  while ((k = keyRe.exec(body))) {
    a.keys.push({
      name: k[1].trim(),
      cols: k[2].split(",").map((s) => s.trim().replace(/`/g, "")),
    });
  }
  const mod = body.match(/MODIFY\s+`([^`]+)`[^;]*AUTO_INCREMENT/i);
  if (mod) a.auto = mod[1];
}

/* ---------------- build DDL ---------------- */

const out = [];
out.push("-- Converted from MySQL dump for PostgreSQL (Neon)");
out.push("-- Generated by tools/convert-sql.mjs");
out.push("SET client_encoding = 'UTF8';");
out.push("BEGIN;");
out.push("");

const identityTables = [];

for (const t of tables) {
  const a = alters[t.name] || { pk: [], uniques: [], keys: [], auto: null };
  const colDefs = [];
  for (const c of t.columns) {
    // extract type + modifiers
    const tm = c.def.match(/^([a-zA-Z]+(?:\([^)]*\))?(?:\s+UNSIGNED)?)/);
    const type = tm ? tm[1] : "text";
    let pg = mapType(type);
    let rest = c.def.slice(type.length).trim();

    let nullable = !/NOT NULL/i.test(rest);
    let def = null;
    const dm = rest.match(/DEFAULT\s+(.+?)(?:\s+(?:ON UPDATE|AUTO_INCREMENT|COMMENT|CHARACTER|COLLATE)\b.*)?$/i);
    if (dm) {
      def = dm[1].trim();
      if (/^current_timestamp(\(\))?$/i.test(def)) def = "now()";
      if (/^null$/i.test(def)) def = null;
    }
    // MySQL (non-strict) silently fills a NOT NULL column that has no default
    // with '' (strings) or 0 (numbers). PostgreSQL would reject such an INSERT,
    // so emulate MySQL by giving those columns an implicit default.
    const isAuto = a.auto && a.auto === c.name;
    if (!nullable && !def && !isAuto && !/^timestamp|^date$|^time$/.test(pg)) {
      const isNumeric = /^(integer|bigint|smallint|numeric|double precision|real)/.test(pg);
      def = isNumeric ? "0" : "''";
    }
    let line = `  ${q(c.name)} ${pg}`;
    if (isAuto) {
      line += " GENERATED BY DEFAULT AS IDENTITY";
      if (a.pk.length === 1 && a.pk[0] === c.name) {
        line += " PRIMARY KEY";
        identityTables.push(t.name);
      }
    }
    if (!nullable && !isAuto) line += " NOT NULL";
    if (def !== null) line += ` DEFAULT ${def}`;
    colDefs.push(line);
  }
  out.push(`CREATE TABLE IF NOT EXISTS ${q(t.name)} (`);
  out.push(colDefs.join(",\n"));
  out.push(");");
  out.push("");
}

// primary keys (for tables not already inline)
for (const t of tables) {
  const a = alters[t.name];
  if (!a || !a.pk.length) continue;
  if (identityTables.includes(t.name)) continue;
  out.push(
    `ALTER TABLE ${q(t.name)} ADD PRIMARY KEY (${a.pk.map(q).join(", ")});`,
  );
}
out.push("");

// unique indexes + normal indexes
for (const t of tables) {
  const a = alters[t.name];
  if (!a) continue;
  for (const u of a.uniques) {
    const iname = u.name || `uniq_${t.name}_${u.cols.join("_")}`;
    out.push(
      `CREATE UNIQUE INDEX IF NOT EXISTS ${q(iname)} ON ${q(t.name)} (${u.cols.map(q).join(", ")});`,
    );
  }
  for (const k of a.keys) {
    const iname = k.name || `idx_${t.name}_${k.cols.join("_")}`;
    out.push(
      `CREATE INDEX IF NOT EXISTS ${q(iname)} ON ${q(t.name)} (${k.cols.map(q).join(", ")});`,
    );
  }
}
out.push("");

/* ---------------- data (INSERTs) ---------------- */

// A plain regex cannot stop at the right ';' because string values may contain
// semicolons (e.g. decompiled C++). Scan with quote awareness instead.
const insertHead = /INSERT INTO\s+`([^`]+)`\s*\(([^)]*)\)\s*VALUES/gi;
let insertCount = 0;
let im;
while ((im = insertHead.exec(raw))) {
  const table = im[1];
  const colsRaw = im[2];

  // find the terminating ';' that is outside any string literal
  let i = im.index + im[0].length;
  let inS = false;
  let end = -1;
  for (; i < raw.length; i++) {
    const ch = raw[i];
    if (inS) {
      if (ch === "\\") { i++; continue; }
      if (ch === "'") {
        if (raw[i + 1] === "'") { i++; continue; }
        inS = false;
      }
    } else if (ch === "'") {
      inS = true;
    } else if (ch === ";") {
      end = i;
      break;
    }
  }
  if (end < 0) break;

  const valuesRaw = raw.slice(im.index + im[0].length, end);
  const cols = colsRaw
    .split(",")
    .map((s) => q(s.trim().replace(/`/g, "")))
    .join(", ");
  const values = convertLiterals(valuesRaw.trim());
  out.push(`INSERT INTO ${q(table)} (${cols}) VALUES ${values};`);
  insertCount++;
  insertHead.lastIndex = end + 1;
}
out.push("");

// sync identity sequences with the max imported id
for (const t of identityTables) {
  const a = alters[t];
  const col = a.pk[0];
  out.push(
    `SELECT setval(pg_get_serial_sequence('${q(t)}', '${col}'), ` +
      `COALESCE((SELECT MAX(${q(col)}) FROM ${q(t)}), 1), true);`,
  );
}

out.push("");
out.push("COMMIT;");

fs.mkdirSync(outPath.replace(/\/[^/]+$/, ""), { recursive: true });
fs.writeFileSync(outPath, out.join("\n"), "utf8");
console.log(
  `OK: ${tables.length} tables, ${insertCount} INSERT statements -> ${outPath}`,
);
