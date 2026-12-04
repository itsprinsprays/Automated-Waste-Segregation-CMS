<?php
// Hardware Simulation Script for Testing & Live Demonstrations
require_once __DIR__ . '/../config/db.php';

$samples = [
    [
        'category' => 'Recyclable / Metal',
        'material' => 'Aluminum Soda Can',
        'weight' => 0.042,
        'sensors' => [
            ['sensor_type' => 'IR Sensor', 'raw_value' => 'LOW', 'interpretation' => 'Object detected at input opening'],
            ['sensor_type' => 'Inductive Sensor', 'raw_value' => 'HIGH', 'interpretation' => 'Metallic eddy current detected'],
            ['sensor_type' => 'Servo MG996R', 'raw_value' => '120 deg', 'interpretation' => 'Flap tilted to Recyclable/Metal bin']
        ]
    ],
    [
        'category' => 'Biodegradable',
        'material' => 'Fruit Peel / Food Leftover',
        'weight' => 0.135,
        'sensors' => [
            ['sensor_type' => 'IR Sensor', 'raw_value' => 'LOW', 'interpretation' => 'Object detected at input opening'],
            ['sensor_type' => 'Capacitive Sensor', 'raw_value' => 'HIGH', 'interpretation' => 'High moisture/organic dielectric constant'],
            ['sensor_type' => 'Servo MG996R', 'raw_value' => '0 deg', 'interpretation' => 'Flap tilted to Biodegradable bin']
        ]
    ],
    [
        'category' => 'Non-Biodegradable',
        'material' => 'Plastic Bottle / Synthetic Wrapper',
        'weight' => 0.028,
        'sensors' => [
            ['sensor_type' => 'IR Sensor', 'raw_value' => 'LOW', 'interpretation' => 'Object detected at input opening'],
            ['sensor_type' => 'Inductive Sensor', 'raw_value' => 'LOW', 'interpretation' => 'Non-metal confirmed'],
            ['sensor_type' => 'Capacitive Sensor', 'raw_value' => 'LOW', 'interpretation' => 'Dry synthetic non-biodegradable'],
            ['sensor_type' => 'Servo MG996R', 'raw_value' => '60 deg', 'interpretation' => 'Flap tilted to Non-Biodegradable bin']
        ]
    ]
];

// Pick random item
$item = $samples[array_rand($samples)];

// Prepare POST call to api/record_waste.php
$payload = [
    'device_code' => 'ARDUINO_SEGREGATOR_01',
    'category' => $item['category'],
    'material' => $item['material'],
    'weight' => $item['weight'],
    'sensor_telemetry' => $item['sensors']
];

$ch = curl_init();
$serverUrl = "http://" . ($_SERVER['HTTP_HOST'] ?? 'localhost') . dirname($_SERVER['REQUEST_URI']) . "/record_waste.php";

$opts = [
    'http' => [
        'method'  => 'POST',
        'header'  => "Content-Type: application/json\r\n",
        'content' => json_encode($payload)
    ]
];
$context = stream_context_create($opts);
$result = file_get_contents($serverUrl, false, $context);

header("Location: ../index.php");
exit();
?>
