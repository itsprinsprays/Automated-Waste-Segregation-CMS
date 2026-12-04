/*
  AUTOMATIC WASTE SEGREGATION SYSTEM
  Platform: Arduino Mega/Uno + ESP8266/ESP32 + PHP CMS
  
  Components & Pin Mapping:
  -------------------------------------------------------------
  1. IR Sensor (Detection)         -> Digital Pin 2 (Active LOW)
  2. Inductive Sensor (Metal)      -> Digital Pin 3 (Active HIGH)
  3. Capacitive Sensor (Organic)   -> Digital Pin 4 (Active HIGH)
  4. Ultrasonic Sensor (Bin Depth) -> Trig: Pin 7, Echo: Pin 8
  5. Servo Motor MG996R (Sorting)  -> PWM Pin 9
  6. Load Cell + HX711 (Weight)    -> DOUT: Pin A0, SCK: Pin A1
  7. LCD I2C (16x2 Display)        -> SDA (A4/Pin 20), SCL (A5/Pin 21)
  8. ESP8266 Wi-Fi (AT or Serial)  -> Serial1 (TX1 Pin 18, RX1 Pin 19)
  -------------------------------------------------------------
*/

#include <Wire.h>
#include <LiquidCrystal_I2C.h>
#include <Servo.h>
#include "HX711.h"

// Initialize LCD (Address 0x27 is standard for 16x2)
LiquidCrystal_I2C lcd(0x27, 16, 2);

// Initialize Servo MG996R
Servo sortingServo;

// Initialize HX711 Load Cell
HX711 scale;
const int LOADCELL_DOUT_PIN = A0;
const int LOADCELL_SCK_PIN = A1;
const float CALIBRATION_FACTOR = 420.0; // Adjust after calibration test

// Pin Definitions
const int PIN_IR_SENSOR = 2;
const int PIN_INDUCTIVE = 3;
const int PIN_CAPACITIVE = 4;
const int PIN_ULTRASONIC_TRIG = 7;
const int PIN_ULTRASONIC_ECHO = 8;
const int PIN_SERVO = 9;

// Servo Angles for 3 Containers
const int ANGLE_NEUTRAL = 90;
const int ANGLE_BIODEGRADABLE = 0;       // Tilt left to Bin 1
const int ANGLE_NON_BIODEGRADABLE = 60;  // Tilt center to Bin 2
const int ANGLE_METAL_RECYCLABLE = 150;  // Tilt right to Bin 3

void setup() {
  Serial.begin(9600);   // USB Debug Serial
  Serial1.begin(9600);  // ESP8266 / ESP32 Communication

  // Sensor Pin Modes
  pinMode(PIN_IR_SENSOR, INPUT);
  pinMode(PIN_INDUCTIVE, INPUT);
  pinMode(PIN_CAPACITIVE, INPUT);
  pinMode(PIN_ULTRASONIC_TRIG, OUTPUT);
  pinMode(PIN_ULTRASONIC_ECHO, INPUT);

  // Initialize LCD
  lcd.init();
  lcd.backlight();
  lcd.clear();
  lcd.setCursor(0, 0);
  lcd.print("WASTE SEGREGATOR");
  lcd.setCursor(0, 1);
  lcd.print("SYSTEM READY...");

  // Initialize Servo
  sortingServo.attach(PIN_SERVO);
  sortingServo.write(ANGLE_NEUTRAL);

  // Initialize HX711 Load Cell
  scale.begin(LOADCELL_DOUT_PIN, LOADCELL_SCK_PIN);
  scale.set_scale(CALIBRATION_FACTOR);
  scale.tare(); // Reset scale to 0

  delay(2000);
  displayIdleScreen();
}

void loop() {
  // 1. Check if an item is inserted into the sorting hatch
  if (digitalRead(PIN_IR_SENSOR) == LOW) { // IR beam broken
    lcd.clear();
    lcd.setCursor(0, 0);
    lcd.print("DETECTING ITEM..");
    delay(1000); // Allow object to settle in chamber

    // 2. Measure Weight from HX711 Load Cell
    float weightKg = scale.get_units(5);
    if (weightKg < 0) weightKg = 0.01;

    // 3. Sensor Classification Logic
    int isMetal = digitalRead(PIN_INDUCTIVE);
    int isCapacitive = digitalRead(PIN_CAPACITIVE);

    String category = "";
    int targetAngle = ANGLE_NEUTRAL;

    if (isMetal == HIGH) {
      category = "Recyclable / Metal";
      targetAngle = ANGLE_METAL_RECYCLABLE;
    } else if (isCapacitive == HIGH) {
      category = "Biodegradable";
      targetAngle = ANGLE_BIODEGRADABLE;
    } else {
      category = "Non-Biodegradable";
      targetAngle = ANGLE_NON_BIODEGRADABLE;
    }

    // 4. Update LCD Display
    lcd.clear();
    lcd.setCursor(0, 0);
    lcd.print("CAT: " + category.substring(0, 11));
    lcd.setCursor(0, 1);
    lcd.print("WT: ");
    lcd.print(weightKg, 3);
    lcd.print(" kg");

    // 5. Rotate Servo to Sort Waste into Chosen Bin
    sortingServo.write(targetAngle);
    delay(2500); // Wait for flap to drop item
    sortingServo.write(ANGLE_NEUTRAL); // Return to neutral flap

    // 6. Check Bin Distance with Ultrasonic Sensor
    float distanceCm = getUltrasonicDistance();

    // 7. Transmit Segregation Record to ESP8266/ESP32 -> PHP CMS
    sendToCms(category, weightKg, distanceCm);

    delay(2000);
    displayIdleScreen();
  }

  delay(200);
}

void displayIdleScreen() {
  lcd.clear();
  lcd.setCursor(0, 0);
  lcd.print("INSERT WASTE");
  lcd.setCursor(0, 1);
  lcd.print("READY TO SORT");
}

float getUltrasonicDistance() {
  digitalWrite(PIN_ULTRASONIC_TRIG, LOW);
  delayMicroseconds(2);
  digitalWrite(PIN_ULTRASONIC_TRIG, HIGH);
  delayMicroseconds(10);
  digitalWrite(PIN_ULTRASONIC_TRIG, LOW);

  long duration = pulseIn(PIN_ULTRASONIC_ECHO, HIGH, 30000);
  if (duration == 0) return 35.0; // Max depth fallback
  return (duration * 0.0343) / 2.0;
}

void sendToCms(String category, float weight, float distance) {
  // Outputs formatted line for ESP8266 Wi-Fi shield or direct Serial telemetry
  String payload = "{\"device_code\":\"ARDUINO_SEGREGATOR_01\",\"category\":\"" + category + "\",\"weight\":" + String(weight, 3) + ",\"ultrasonic_distance_cm\":" + String(distance, 1) + "}";
  Serial.println("[CMS Telemetry]: " + payload);
  Serial1.println(payload);
}
