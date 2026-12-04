/*
  ESP8266 / ESP32 Wi-Fi HTTP Client Bridge
  Connects Arduino Mega to the PHP CMS Web Server via HTTP POST
*/

#if defined(ESP8266)
  #include <ESP8266WiFi.h>
  #include <ESP8266HTTPClient.h>
#elif defined(ESP32)
  #include <WiFi.h>
  #include <HTTPClient.h>
#endif

// Wi-Fi Credentials
const char* ssid = "YOUR_WIFI_SSID";
const char* password = "YOUR_WIFI_PASSWORD";

// CMS Server URL (Change to your PC's local IP address e.g., 192.168.1.50)
const char* serverUrl = "http://192.168.1.50/CMS/api/record_waste.php";

WiFiClient client;

void setup() {
  Serial.begin(9600); // Connected to Arduino Mega Serial1 (TX1/RX1)
  
  WiFi.begin(ssid, password);
  while (WiFi.status() != WL_CONNECTED) {
    delay(500);
    // Connecting...
  }
}

void loop() {
  if (Serial.available() > 0) {
    String jsonPayload = Serial.readStringUntil('\n');
    jsonPayload.trim();

    if (jsonPayload.startsWith("{") && jsonPayload.endsWith("}")) {
      if (WiFi.status() == WL_CONNECTED) {
        HTTPClient http;
        http.begin(client, serverUrl);
        http.addHeader("Content-Type", "application/json");

        int httpResponseCode = http.POST(jsonPayload);
        http.end();
      }
    }
  }
}
