<?php
// Database Configuration & Connection Handler
// Automatic Waste Segregation System CMS

define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'waste_segregation_cms');
define('DB_PORT', 3306);

// Session initialization
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pdo = null;

try {
    // Attempt 1: Connect to MySQL server (without specifying DB first to ensure DB exists)
    $dsnServer = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";charset=utf8mb4";
    $serverPdo = new PDO($dsnServer, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_TIMEOUT => 2
    ]);

    // Check if database exists; if not, create and import schema
    $serverPdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
    $serverPdo->exec("USE `" . DB_NAME . "`;");

    // Assign main connection
    $pdo = $serverPdo;

    // Check if tables exist, if not import schema.sql
    $checkTable = $pdo->query("SHOW TABLES LIKE 'waste_categories'");
    if ($checkTable->rowCount() === 0) {
        $schemaFile = __DIR__ . '/../database/schema.sql';
        if (file_exists($schemaFile)) {
            $sql = file_get_contents($schemaFile);
            $pdo->exec($sql);
        }
    }
} catch (Exception $e) {
    // Attempt 2: Fallback to local SQLite if MySQL/XAMPP service is not currently running
    $sqlitePath = __DIR__ . '/../database/waste_segregation.sqlite';
    $needInit = !file_exists($sqlitePath);

    try {
        $pdo = new PDO("sqlite:" . $sqlitePath, null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);

        if ($needInit) {
            // Create SQLite compatible schema
            initSqliteDb($pdo);
        }
    } catch (Exception $sqle) {
        die("<div style='font-family:sans-serif; padding:30px; text-align:center;'>
                <h2 style='color:#dc3545;'>Database Connection Error</h2>
                <p>Could not connect to MySQL server or initialize SQLite fallback.</p>
                <p><strong>MySQL Error:</strong> " . htmlspecialchars($e->getMessage()) . "</p>
                <p><em>Please make sure the MySQL module in XAMPP Control Panel is started.</em></p>
             </div>");
    }
}

function initSqliteDb($db) {
    $db->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username TEXT UNIQUE NOT NULL,
            password TEXT NOT NULL,
            full_name TEXT NOT NULL,
            email TEXT NOT NULL,
            role TEXT DEFAULT 'Admin',
            status TEXT DEFAULT 'Active',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS waste_categories (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT UNIQUE NOT NULL,
            description TEXT,
            color_code TEXT DEFAULT '#28a745',
            icon TEXT DEFAULT 'fa-recycle',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS waste_bins (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            bin_name TEXT NOT NULL,
            category_id INTEGER NOT NULL,
            bin_height_cm REAL DEFAULT 35.0,
            current_distance_cm REAL DEFAULT 35.0,
            current_fill_percent INTEGER DEFAULT 0,
            current_weight_kg REAL DEFAULT 0.0,
            max_weight_kg REAL DEFAULT 10.0,
            status TEXT DEFAULT 'Normal',
            last_emptied_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS device_management (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            device_name TEXT NOT NULL,
            device_code TEXT UNIQUE NOT NULL,
            ip_address TEXT DEFAULT '192.168.1.100',
            mac_address TEXT DEFAULT 'AA:BB:CC:DD:EE:01',
            status TEXT DEFAULT 'Online',
            last_ping DATETIME DEFAULT CURRENT_TIMESTAMP,
            firmware_version TEXT DEFAULT 'v1.0.4'
        );

        CREATE TABLE IF NOT EXISTS waste_records (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            device_id INTEGER NOT NULL,
            category_id INTEGER NOT NULL,
            bin_id INTEGER NOT NULL,
            weight_kg REAL DEFAULT 0.05,
            detected_material TEXT NOT NULL,
            timestamp DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS sensor_logs (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            device_id INTEGER NOT NULL,
            sensor_type TEXT NOT NULL,
            raw_value TEXT NOT NULL,
            interpretation TEXT NOT NULL,
            timestamp DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS notifications (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            message TEXT NOT NULL,
            type TEXT DEFAULT 'info',
            is_read INTEGER DEFAULT 0,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS bin_collection_logs (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            bin_id INTEGER NOT NULL,
            emptied_by TEXT NOT NULL,
            weight_collected_kg REAL NOT NULL,
            collection_time DATETIME DEFAULT CURRENT_TIMESTAMP,
            remarks TEXT
        );

        INSERT INTO users (username, password, full_name, email, role, status) VALUES
        ('admin', '$2y$10\$wKqKkVvI.8FzS7H2lF5OVe8oTfC2wN3Lg3lBv7m1zZ6P3W9r5uM3q', 'Project Lead Admin', 'admin@waste-segregator.edu', 'Admin', 'Active');

        INSERT INTO waste_categories (id, name, description, color_code, icon) VALUES
        (1, 'Biodegradable', 'Organic matter: food scraps, fruit peels, leaves, paper napkins.', '#28a745', 'fa-leaf'),
        (2, 'Non-Biodegradable', 'Plastics, styrofoam, rubber, disposable wrappers.', '#ffc107', 'fa-trash-alt'),
        (3, 'Recyclable / Metal', 'Aluminum cans, tin plates, copper, wires, metal caps.', '#007bff', 'fa-cube');

        INSERT INTO waste_bins (id, bin_name, category_id, bin_height_cm, current_distance_cm, current_fill_percent, current_weight_kg, max_weight_kg, status) VALUES
        (1, 'Bin 1 - Biodegradable', 1, 35.0, 18.2, 48, 2.45, 10.0, 'Normal'),
        (2, 'Bin 2 - Non-Biodegradable', 2, 35.0, 8.7, 75, 4.12, 10.0, 'Warning'),
        (3, 'Bin 3 - Recyclable / Metal', 3, 35.0, 24.5, 30, 3.89, 12.0, 'Normal');

        INSERT INTO device_management (id, device_name, device_code, ip_address, mac_address, status, firmware_version) VALUES
        (1, 'Main Sorting Unit (Arduino Mega + ESP8266)', 'ARDUINO_SEGREGATOR_01', '192.168.1.145', '48:3F:DA:5B:12:89', 'Online', 'v2.1.0');

        INSERT INTO notifications (title, message, type, is_read) VALUES
        ('Bin Capacity Warning', 'Bin 2 (Non-Biodegradable) is at 75% capacity.', 'warning', 0),
        ('System Online', 'Arduino Sorting Unit connected via Wi-Fi.', 'success', 1);

        INSERT INTO waste_records (device_id, category_id, bin_id, weight_kg, detected_material) VALUES
        (1, 3, 3, 0.045, 'Soda Can (Aluminum / Inductive Metal Triggered)'),
        (1, 1, 1, 0.120, 'Banana Peel (Organic / Capacitive Triggered)'),
        (1, 2, 2, 0.030, 'Plastic Food Wrapper (Non-Metal / IR Triggered)'),
        (1, 3, 3, 0.085, 'Tin Can Lid (Ferrous Metal / Inductive Triggered)'),
        (1, 1, 1, 0.250, 'Apple Core & Napkin (Organic Matter)');
    ");
}
?>
