<?php

declare(strict_types=1);

$pdo = new PDO('sqlite:' . dirname(__DIR__) . '/' . $_ENV['DB_PATH']);

$pdo->query("PRAGMA foreign_keys = ON;");
