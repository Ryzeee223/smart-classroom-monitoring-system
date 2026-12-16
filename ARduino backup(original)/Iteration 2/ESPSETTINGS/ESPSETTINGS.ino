#include <WiFi.h>
#include <HTTPClient.h>
#include <WiFiClient.h>
#include <ESPmDNS.h>
#include <SPI.h>
#include <MFRC522.h>

// --- Pin Definitions for ESP32 RC522 ---
#define SS_PIN    5     // MFRC522 SDA/SS
#define RST_PIN   21    // MFRC522 RST
#define BUZZER_PIN 25   // Buzzer pin

// --- Network & API Configuration ---
// const char* ssid     = "Our2.4G";
// const char* password = "RZE-2004";
const char* ssid = "Our2.4G";
const char* password="okay2314";


const char* apiServerHost = "ryzee";
const uint16_t apiServerPort = 8000;
const char* apiDeviceHost = "rfinside-settings";


MFRC522 mfrc522(SS_PIN, RST_PIN);

// --- Wi-Fi Monitoring Global Variables ---
unsigned long lastWifiCheck = 0;
bool wasConnected = true;
bool mdnsStarted = false;

void startMdns();

String buildApiUrl(const String& path) {
  if (WiFi.status() != WL_CONNECTED) {
    return "";
  }

  startMdns();
  if (!mdnsStarted) return "";

  const IPAddress serverIp = MDNS.queryHost(apiServerHost, 2000);
  if (serverIp == IPAddress(0, 0, 0, 0)) {
    Serial.printf("[mDNS] Could not resolve %s.local\n", apiServerHost);
    return "";
  }

  Serial.printf("[mDNS] %s.local resolved to %s\n", apiServerHost, serverIp.toString().c_str());
  return "http://" + serverIp.toString() + ":" + String(apiServerPort) + "/api" + path;
}

void startMdns() {
  if (WiFi.status() == WL_CONNECTED && !mdnsStarted) {
    mdnsStarted = MDNS.begin(apiDeviceHost);
    if (mdnsStarted) {
      Serial.printf("[mDNS] Scanner discovery ready as %s.local\n", apiDeviceHost);
    } else {
      Serial.println("[mDNS] Failed to start mDNS.");
    }
  }
}

// --- Function to Monitor and Reconnect Wi-Fi ---
void checkWiFiConnection() {
  if (millis() - lastWifiCheck < 10000) return;
  lastWifiCheck = millis();

  if (WiFi.status() != WL_CONNECTED) {
    if (wasConnected) {
      Serial.println("[WiFi] Connection lost! Reconnecting...");
      wasConnected = false;
      if (mdnsStarted) {
        MDNS.end();
        mdnsStarted = false;
      }
    }
    
    WiFi.disconnect();
    WiFi.begin(ssid, password);
    
    unsigned long startAttemptTime = millis();
    while (WiFi.status() != WL_CONNECTED && millis() - startAttemptTime < 8000) {
      delay(500);
    }

    if (WiFi.status() == WL_CONNECTED) {
      wasConnected = true;
      startMdns();
      Serial.println("[WiFi] Reconnected successfully!");
    }
  }
}

// --- Function to Handle Settings HTTP POST Scans ---
void postScan(const String& jsonPayload) {
  if (WiFi.status() != WL_CONNECTED) {
    Serial.println("[Error] No WiFi Connection. Cannot send scan.");
    return;
  }

  WiFiClient client;

  HTTPClient http;
  const String settingsUrl = buildApiUrl("/rfid-scan");
  if (settingsUrl.isEmpty()) {
    Serial.println("[API] Could not discover the local RFInsiDe server.");
    return;
  }

  if (http.begin(client, settingsUrl)) {
    http.setConnectTimeout(2500);
    http.setTimeout(3000);
    Serial.print("[API] POST ");
    Serial.println(settingsUrl);
    http.addHeader("User-Agent", "ESP32-RFID-Client");
    http.addHeader("Content-Type", "application/json");

    int responseCode = http.POST(jsonPayload);
    if (responseCode > 0) {
      String responseBody = http.getString();
      responseBody.replace("\r", "");
      responseBody.trim();

      Serial.print("[Server Response]: ");
      Serial.println(responseBody);
    } else {
      Serial.print("[HTTP Error]: ");
      Serial.println(responseCode);
      if (responseCode < 0) {
        Serial.println(http.errorToString(responseCode));
      }
    }
    http.end();
  } else {
    Serial.println("[HTTP Error] Could not initialize the local API request.");
  }
}

void setup() {
  Serial.begin(115200);
  delay(100); // Quick stabilization delay

  // Initialize hardware
  SPI.begin();
  mfrc522.PCD_Init();

  pinMode(BUZZER_PIN, OUTPUT);
  digitalWrite(BUZZER_PIN, LOW);

  Serial.println("\n[System] Booting Settings Module...");

  // Connect to Wi-Fi
  WiFi.mode(WIFI_STA);
  WiFi.setSleep(false);
  WiFi.begin(ssid, password);

  unsigned long startAttemptTime = millis();
  while (WiFi.status() != WL_CONNECTED && millis() - startAttemptTime < 15000UL) {
    delay(250);
  }

  lastWifiCheck = millis();
  if (WiFi.status() == WL_CONNECTED) {
    wasConnected = true;
    Serial.println("[WiFi] Connected!");
    Serial.print("[IP Address]: ");
    Serial.println(WiFi.localIP());
    startMdns();
  } else {
    wasConnected = false;
    Serial.println("[WiFi] Connection slow/failed, will retry in background loop.");
  }

  Serial.println("[System] Ready. Scan RFID Card..");
}

void loop() {
  // Periodically check Wi-Fi connection health in the background
  checkWiFiConnection();

  // Look for new RFID cards
  if (!mfrc522.PICC_IsNewCardPresent() || !mfrc522.PICC_ReadCardSerial()) {
    return;
  }

  // Format UID string to uppercase hex
  String cardUID = "";
  for (byte i = 0; i < mfrc522.uid.size; i++) {
    if (mfrc522.uid.uidByte[i] < 0x10) cardUID += "0";
    cardUID += String(mfrc522.uid.uidByte[i], HEX);
  }
  cardUID.toUpperCase();

  Serial.print("[RFID] Card Detected: ");
  Serial.println(cardUID);

  // Audio feedback
  tone(BUZZER_PIN, 2000, 100);

  // Build JSON Payload
  String jsonPayload = "{\"uid\":\"" + cardUID + "\",\"room\":\"" + "\"}";

  // Send request to settings endpoint
  postScan(jsonPayload);

  mfrc522.PICC_HaltA();

  // Short cooldown before next scan read
  delay(1000);
}