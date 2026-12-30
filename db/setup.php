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

$pdo->query("CREATE TABLE IF NOT EXISTS features (
    id INTEGER PRIMARY KEY,
    category_name TEXT NOT NULL UNIQUE
)");

$pdo->query("CREATE TABLE IF NOT EXISTS feature_options (
    id INTEGER PRIMARY KEY,
    feature_id INTEGER NOT NULL REFERENCES features(id),
    tier TEXT NOT NULL,
    option_name TEXT NOT NULL,
    price INTEGER NOT NULL CHECK (price > 0)
)");

$pdo->query("CREATE TABLE IF NOT EXISTS booking_features (
    id INTEGER PRIMARY KEY,
    booking_id INTEGER NOT NULL REFERENCES bookings(id),
    feature_option_id INTEGER NOT NULL REFERENCES feature_options(id),
    UNIQUE (booking_id, feature_option_id)
)");
