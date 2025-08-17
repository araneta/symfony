<?php

namespace App\Services;

use DrizzlePHP\Database;
use PDO;
class DrizzleService
{
    private Database $db;

    public function __construct()
	{
		$databaseUrl = $_ENV['DATABASE_URL'] ?? null;
		if ($databaseUrl === null) {
			throw new \RuntimeException('DATABASE_URL is not set in environment.');
		}

		$url = parse_url($databaseUrl);
		if ($url === false) {
			throw new \RuntimeException('Invalid DATABASE_URL format.');
		}

		$host   = $url['host'] ?? 'localhost';
		$dbname = isset($url['path']) ? ltrim($url['path'], '/') : '';
		$user   = $url['user'] ?? '';
		$pass   = $url['pass'] ?? '';

		$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

		$pdo = new \PDO($dsn, $user, $pass, [
			\PDO::ATTR_ERRMODE            => \PDO::ERRMODE_EXCEPTION,
			\PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
			\PDO::ATTR_EMULATE_PREPARES   => false,
		]);

		$this->db = new Database($pdo);
	}


    public function getDb(): Database
    {
        return $this->db;
    }
}
