# Automatic Waste Segregation System (CMS + Arduino)

**Official Title:**  
*Design and Development of an Arduino-Based Automatic Waste Segregation System with Web-Based Content Management System (CMS) and Real-Time Monitoring*

- **Platform:** Arduino (Mega/Uno) + PHP 8 + MySQL (MariaDB) + AdminLTE v3
- **Hardware Integration:** ESP8266 / ESP32 Wi-Fi module transmitting real-time sensor telemetry via HTTP REST API

---

## 🎯 1. Compliance Checklist (100% Complete)

### Required CMS Modules (All 10 Implemented)
| No. | CMS Module | File | Status |
|:---:|---|---|:---:|
| 1 | **Login and User Management** | `login.php`, `users.php` | ✅ Completed |
| 2 | **Dashboard and Analytics** | `index.php` | ✅ Completed |
| 3 | **Waste Category Management** | `categories.php` | ✅ Completed |
| 4 | **Waste Collection Records** | `records.php` | ✅ Completed |
| 5 | **Bin Management** | `bins.php` | ✅ Completed |
| 6 | **Sensor Monitoring** | `sensors.php` | ✅ Completed |
| 7 | **Waste Segregation Logs** | `logs.php` | ✅ Completed |
| 8 | **Daily/Weekly/Monthly Reports** | `reports.php` | ✅ Completed |
| 9 | **Device Management** | `devices.php` | ✅ Completed |
| 10 | **Notifications and Alerts** | `notifications.php` | ✅ Completed |

### Required Database Tables (All 8 Implemented)
1. `users`
2. `waste_categories` (Biodegradable, Non-Biodegradable, Recyclable / Metal)
3. `waste_bins` (Dimensions: 25 × 30 × 35 cm per bin)
4. `waste_records`
5. `sensor_logs`
6. `device_management`
7. `notifications`
8. `bin_collection_logs`

---

## 🚀 2. Quick Start / How to Run

### Option A: Using XAMPP (Recommended)
1. Start **Apache** and **MySQL** in your XAMPP Control Panel.
2. Place this `CMS` folder inside `C:\xampp\htdocs\CMS`.
3. Open your browser and navigate to:
   ```
   http://localhost/CMS/login.php
   ```
   *(The database `waste_segregation_cms` will be automatically initialized and pre-seeded on first load!)*

### Option B: Using PHP Built-In Web Server
From this project directory, run in PowerShell:
```powershell
php -S localhost:8000
```
Then visit: [http://localhost:8000/login.php](http://localhost:8000/login.php)

---

## 🔐 3. Default Login Credentials

| Role | Username | Password | Access Level |
|---|---|---|---|
| **Project Lead Admin** | `admin` | `admin123` | Full Administrative & Configuration Access |
| **Collector Operator** | `operator` | `admin123` | Operational & Bin Emptying Access |

---

## 🤖 4. Hardware Architecture & Pin Mapping

### Arduino Components
- **Arduino Mega 2560 / Uno:** Main controller
- **IR Sensor (Pin 2):** Insertion detection
- **Inductive Proximity Sensor (Pin 3):** Metal / Ferrous detection
- **Capacitive Proximity Sensor (Pin 4):** Organic / Moisture / Dielectric detection
- **Ultrasonic Sensor (Trig Pin 7, Echo Pin 8):** Bin fill depth measurement
- **Servo Motor MG996R (Pin 9):** High-torque sorting flap mechanism
- **Load Cell + HX711 (Pins A0, A1):** Precise weight measurement
- **LCD I2C (Address 0x27, SDA/SCL):** 16x2 real-time display
- **ESP8266 / ESP32 (Serial1 Pins 18, 19):** Wi-Fi transmitter

### Physical Dimensions
- **Overall Height:** 100–120 cm
- **Overall Width:** 60–80 cm
- **Overall Depth:** 45–60 cm
- **Waste Input Opening:** 25 × 25 cm
- **Sorting Chamber:** 30 × 30 cm
- **Individual Waste Bin:** 25 × 30 × 35 cm (3 containers)
- **Electronics Compartment:** 20 × 25 × 15 cm

---

## 🌐 5. REST API Endpoint for Hardware

When waste is sorted, the ESP32/ESP8266 posts data to:
```http
POST http://<HOST_IP>/CMS/api/record_waste.php
Content-Type: application/json

{
  "device_code": "ARDUINO_SEGREGATOR_01",
  "category": "Recyclable / Metal",
  "material": "Aluminum Soda Can",
  "weight": 0.045,
  "ultrasonic_distance_cm": 24.5
}
```

> **Live Demo Tip:** You can test the system without hardware by clicking **"Simulate Waste Drop"** directly on the dashboard!
