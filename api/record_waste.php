<?php
// Hardware REST API Endpoint for Arduino Mega / ESP8266 / ESP32
// Receives segregated waste item data, updates bin fill level, records sensors, and triggers alerts
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Only POST method is accepted']);
    exit();
}

// Read raw JSON input or Form POST
$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true);

if (!$data) {
    $data = $_POST;
}

$deviceCode = $data['device_code'] ?? 'ARDUINO_SEGREGATOR_01';
$categoryName = $data['category'] ?? 'Biodegradable';
$weightKg = (float)($data['weight'] ?? 0.050);
$detectedMaterial = $data['material'] ?? 'Unknown Object';
$ultrasonicDist = isset($data['ultrasonic_distance_cm']) ? (float)$data['ultrasonic_distance_cm'] : null;

try {
    // 1. Find device
    $stmtDev = $pdo->prepare("SELECT id FROM device_management WHERE device_code = ? LIMIT 1");
    $stmtDev->execute([$deviceCode]);
    $dev = $stmtDev->fetch();
    $deviceId = $dev ? $dev['id'] : 1;

    // Update device last ping and mark online
    $pdo->prepare("UPDATE device_management SET status = 'Online', last_ping = CURRENT_TIMESTAMP WHERE id = ?")
        ->execute([$deviceId]);

    // 2. Find category
    $stmtCat = $pdo->prepare("SELECT id FROM waste_categories WHERE name LIKE ? LIMIT 1");
    $stmtCat->execute(['%' . $categoryName . '%']);
    $cat = $stmtCat->fetch();
    $categoryId = $cat ? $cat['id'] : 1;

    // 3. Find matching bin
    $stmtBin = $pdo->prepare("SELECT * FROM waste_bins WHERE category_id = ? LIMIT 1");
    $stmtBin->execute([$categoryId]);
    $bin = $stmtBin->fetch();

    if ($bin) {
        $binId = $bin['id'];
        $binHeight = (float)$bin['bin_height_cm'];
        $currentDist = ($ultrasonicDist !== null) ? $ultrasonicDist : max(2.0, (float)$bin['current_distance_cm'] - 1.5);
        
        // Calculate fill percentage: (binHeight - distance) / binHeight * 100
        $fillPercent = min(100, max(0, (int)round((($binHeight - $currentDist) / $binHeight) * 100)));
        $newWeight = (float)$bin['current_weight_kg'] + $weightKg;

        $binStatus = 'Normal';
        if ($fillPercent >= 85 || $newWeight >= (float)$bin['max_weight_kg']) {
            $binStatus = 'Full';
        } elseif ($fillPercent >= 65) {
            $binStatus = 'Warning';
        }

        // Update bin
        $stmtUpdBin = $pdo->prepare("
            UPDATE waste_bins 
            SET current_distance_cm = ?, current_fill_percent = ?, current_weight_kg = ?, status = ?
            WHERE id = ?
        ");
        $stmtUpdBin->execute([$currentDist, $fillPercent, $newWeight, $binStatus, $binId]);

        // Trigger Notification if Bin reaches Warning or Full
        if ($fillPercent >= 80) {
            $notifTitle = "High Bin Capacity: " . $bin['bin_name'];
            $notifMsg = "{$bin['bin_name']} is currently at {$fillPercent}% capacity ({$newWeight} kg). Immediate clearing required!";
            $pdo->prepare("INSERT INTO notifications (title, message, type, is_read) VALUES (?, ?, 'warning', 0)")
                ->execute([$notifTitle, $notifMsg]);
        }
    } else {
        $binId = 1;
    }

    // 4. Insert into waste_records
    $stmtRec = $pdo->prepare("
        INSERT INTO waste_records (device_id, category_id, bin_id, weight_kg, detected_material)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmtRec->execute([$deviceId, $categoryId, $binId, $weightKg, $detectedMaterial]);
    $recordId = $pdo->lastInsertId();

    // 5. Insert into sensor_logs if sensor telemetry was provided
    if (isset($data['sensor_telemetry'])) {
        foreach ($data['sensor_telemetry'] as $st) {
            $pdo->prepare("INSERT INTO sensor_logs (device_id, sensor_type, raw_value, interpretation) VALUES (?, ?, ?, ?)")
                ->execute([$deviceId, $st['sensor_type'] ?? 'Sensor', $st['raw_value'] ?? '0', $st['interpretation'] ?? 'Active']);
        }
    } else {
        // Default telemetry entry
        $pdo->prepare("INSERT INTO sensor_logs (device_id, sensor_type, raw_value, interpretation) VALUES (?, ?, ?, ?)")
            ->execute([$deviceId, 'Classification Event', "CatID: $categoryId", "Sorted: $detectedMaterial ($weightKg kg)"]);
    }

    echo json_encode([
        'status' => 'success',
        'message' => 'Waste record logged and bin telemetry updated successfully',
        'record_id' => $recordId,
        'bin_id' => $binId,
        'fill_percent' => $fillPercent ?? 0
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>
