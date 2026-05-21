<?php

namespace App\Core;

use PDO;
use PDOException;

class Database
{
	private static $instance = null;
	private $connection;

	private function __construct()
	{
		if (file_exists(__DIR__ . '/../../.env') && empty($_ENV['DB_HOST'])) {
			$lines = file(__DIR__ . '/../../.env');
			foreach ($lines as $line) {
				$line = trim($line);
				if (empty($line) || $line[0] === '#') continue;

				$parts = explode('=', $line, 2);
				if (count($parts) === 2) {
					$key = trim($parts[0]);
					$value = trim($parts[1]);
					$_ENV[$key] = $value;
					putenv("$key=$value");
				}
			}
		}
		
		$host = $_ENV['DB_HOST'] ?? 'localhost';
		$dbname = $_ENV['DB_NAME'] ?? 'blog_db';
		$user = $_ENV['DB_USER'] ?? 'root';
		$pass = $_ENV['DB_PASS'] ?? '';
		$port = $_ENV['DB_PORT'] ?? '3306';

		try {
			$this->connection = new PDO(
				"mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
				$user,
				$pass,
				[PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
			);
		} catch (PDOException $e) {
			die("Database connection failed: " . $e->getMessage());
		}
	}

	public static function getInstance()
	{
		if (self::$instance === null) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	public function getConnection()
	{
		return $this->connection;
	}
}
