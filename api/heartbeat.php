<?php
// Device Heartbeat Ping API
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/db.php';

$deviceCode = $_GET['device_code'] ?? 'ARDUINO_SEGREGATOR_01';

try {
    $stmt = $pdo->prepare("UPDATE device_management SET status = 'Online', last_ping = CURRENT_TIMESTAMP WHERE device_code = ?");
    $stmt->execute([$deviceCode]);

    echo json_encode(['status' => 'success', 'message' => 'Heartbeat acknowledged', 'server_time' => date('Y-m-d H:i:s')]);
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>
