<?php

namespace Config;

use CodeIgniter\Database\Config;

/**
 * Database Configuration
 */
class Database extends Config
{
	/**
	 * The directory that holds the Migrations
	 * and Seeds directories.
	 *
	 * @var string
	 */
	public $filesPath = APPPATH . 'Database' . DIRECTORY_SEPARATOR;

	/**
	 * Lets you choose which connection group to
	 * use if no other is specified.
	 *
	 * @var string
	 */
	public $defaultGroup = 'default';

	/**
	 * The default database connection.
	 *
	 * @var array
	 */
	public $default = [
		'DSN'      => '',
		'hostname' => 'localhost',
		'username' => '',
		'password' => '',
		'database' => 'postgres',
		'DBDriver' => 'Postgre',
		'DBPrefix' => '',
		'pConnect' => false,
		'DBDebug'  => (ENVIRONMENT !== 'production'),
		'charset'  => 'utf8',
		'DBCollat' => '',
		'swapPre'  => '',
		'encrypt'  => false,
		'compress' => false,
		'strictOn' => false,
		'failover' => [],
		'port'     => 5432,
	];

	/**
	 * This database connection is used when
	 * running PHPUnit database tests.
	 *
	 * @var array
	 */
	public $tests = [
		'DSN'      => '',
		'hostname' => '127.0.0.1',
		'username' => '',
		'password' => '',
		'database' => ':memory:',
		'DBDriver' => 'SQLite3',
		'DBPrefix' => 'db_',  // Needed to ensure we're working correctly with prefixes live. DO NOT REMOVE FOR CI DEVS
		'pConnect' => false,
		'DBDebug'  => (ENVIRONMENT !== 'production'),
		'charset'  => 'utf8',
		'DBCollat' => 'utf8_general_ci',
		'swapPre'  => '',
		'encrypt'  => false,
		'compress' => false,
		'strictOn' => false,
		'failover' => [],
		'port'     => 3306,
	];

	//--------------------------------------------------------------------

	public function __construct()
	{
		parent::__construct();

		// Ensure that we always set the database group to 'tests' if
		// we are currently running an automated test suite, so that
		// we don't overwrite live data on accident.
		if (ENVIRONMENT === 'testing')
		{
			$this->defaultGroup = 'tests';
		}

		// Read the live connection from DATABASE_URL (Neon / any PostgreSQL URL).
		// The panel was originally MySQL-only; this makes CodeIgniter's own
		// query builder speak PostgreSQL as well. The hard-coded MySQL values
		// above are only fallbacks and are never used in this deployment.
		$url = getenv('DATABASE_URL') ?: ($_SERVER['DATABASE_URL'] ?? '');
		if ($url !== '')
		{
			// parse_url() already splits the path from the query string, so the
			// query is read separately. Never strip it with a regex: removing
			// only `?channel_binding=require` from a URL where it is the first
			// parameter leaves `neondb&sslmode=require` behind as the db name.
			$p = parse_url($url);
			if ($p !== false && ! empty($p['host']))
			{
				$query = [];
				if (! empty($p['query']))
				{
					parse_str($p['query'], $query);
				}
				$sslmode = ($query['sslmode'] ?? 'require') ?: 'require';

				$this->default['hostname'] = $p['host'];
				$this->default['port']     = $p['port'] ?? 5432;
				$this->default['database'] = isset($p['path']) ? ltrim($p['path'], '/') : 'postgres';
				$this->default['username'] = isset($p['user']) ? urldecode($p['user']) : '';
				$this->default['password'] = isset($p['pass']) ? urldecode($p['pass']) : '';
				$this->default['DSN']      = sprintf(
					'host=%s port=%s dbname=%s user=%s password=%s sslmode=%s',
					$this->default['hostname'],
					$this->default['port'],
					$this->default['database'],
					$this->default['username'],
					$this->default['password'],
					$sslmode
				);
			}
		}
	}

	//--------------------------------------------------------------------

}
