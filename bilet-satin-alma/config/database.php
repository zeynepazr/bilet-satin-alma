<?php
// config/database.php

$db_path = __DIR__ . '/../database/bilet_platformu.sqlite';

try {
    $pdo = new PDO('sqlite:' . $db_path);
    
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Veritabanı bağlantısı kurulamadı: " . $e->getMessage());
}

function createTables($pdo) {
    $commands = [
        'CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            email TEXT NOT NULL UNIQUE,
            password TEXT NOT NULL,
            credit REAL DEFAULT 1000.0, 
            role TEXT NOT NULL DEFAULT "User", -- Roller: User, Firma Admin, Admin
            company_id INTEGER NULL, 
            FOREIGN KEY (company_id) REFERENCES companies(id)
        )',
        'CREATE TABLE IF NOT EXISTS companies (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL UNIQUE
        )',
        'CREATE TABLE IF NOT EXISTS trips (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            company_id INTEGER NOT NULL,
            departure_location TEXT NOT NULL,
            arrival_location TEXT NOT NULL,
            departure_time DATETIME NOT NULL,
            arrival_time DATETIME NOT NULL,
            price REAL NOT NULL,
            seat_count INTEGER NOT NULL,
            FOREIGN KEY (company_id) REFERENCES companies(id)
        )',
        'CREATE TABLE IF NOT EXISTS tickets (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL,
            trip_id INTEGER NOT NULL,
            seat_number INTEGER NOT NULL,
            purchase_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id),
            FOREIGN KEY (trip_id) REFERENCES trips(id)
        )',

        'CREATE TABLE IF NOT EXISTS coupons (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            code TEXT NOT NULL UNIQUE,
            discount_rate INTEGER NOT NULL,
            usage_limit INTEGER NOT NULL,
            times_used INTEGER NOT NULL DEFAULT 0,
            expires_at DATETIME NOT NULL
        )'
    ];

    foreach ($commands as $command) {
        $pdo->exec($command);
    }
}

createTables($pdo);

try {

    $pdo->exec("INSERT INTO companies (name) SELECT 'Kamil Koç' WHERE NOT EXISTS (SELECT 1 FROM companies WHERE name = 'Kamil Koç')");
    $pdo->exec("INSERT INTO companies (name) SELECT 'Metro Turizm' WHERE NOT EXISTS (SELECT 1 FROM companies WHERE name = 'Metro Turizm')");

    // Örnek sefer ekle
    $pdo->exec("INSERT INTO trips (company_id, departure_location, arrival_location, departure_time, arrival_time, price, seat_count) 
                SELECT 1, 'Ankara', 'İstanbul', '2025-10-25 08:00:00', '2025-10-25 14:00:00', 550.0, 40 
                WHERE NOT EXISTS (SELECT 1 FROM trips WHERE departure_location = 'Ankara' AND arrival_location = 'İstanbul')");

    $pdo->exec("INSERT INTO trips (company_id, departure_location, arrival_location, departure_time, arrival_time, price, seat_count) 
                SELECT 2, 'İzmir', 'Ankara', '2025-10-26 10:30:00', '2025-10-26 18:00:00', 600.0, 42 
                WHERE NOT EXISTS (SELECT 1 FROM trips WHERE departure_location = 'İzmir' AND arrival_location = 'Ankara')");
} catch (PDOException $e) {

}

?>