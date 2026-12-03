<?php

declare(strict_types=1);

final class Database
{
    private ?PDO $pdo = null;

    public function koneksi(): PDO
    {
        if ($this->pdo === null) {
            $root = dirname(__DIR__);
            $config = require $root . '/config.example.php';
            if (is_file($root . '/config.local.php')) {
                $config = array_replace($config, require $root . '/config.local.php');
            }
            $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
                $config['host'], $config['port'], $config['database']);
            $this->pdo = new PDO($dsn, $config['username'], $config['password'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        }
        return $this->pdo;
    }
}
