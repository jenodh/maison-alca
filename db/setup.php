<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/init.php';
require_once dirname(__DIR__) . '/config/database.php';

$pdo->query("CREATE TABLE IF NOT EXISTS rooms (
    id INTEGER PRIMARY KEY,
    name TEXT NOT NULL UNIQUE,
    category TEXT NOT NULL CHECK (category IN ('Budget', 'Standard', 'Luxury')),
    price INTEGER NOT NULL CHECK (price > 0),
    description TEXT
)");

$pdo->query("CREATE TABLE IF NOT EXISTS guests (
id INTEGER PRIMARY KEY,
name TEXT NOT NULL
)");

$pdo->query("CREATE TABLE IF NOT EXISTS bookings (
    id INTEGER PRIMARY KEY,
    room_id INTEGER NOT NULL REFERENCES rooms(id),
    guest_id INTEGER NOT NULL REFERENCES guests(id),
    arrival_date TEXT NOT NULL,
    departure_date TEXT NOT NULL,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
)");
