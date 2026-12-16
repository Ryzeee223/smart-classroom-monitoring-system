#include <WiFi.h>
#include <HTTPClient.h>
#include <WiFiClient.h>
#include <ESPmDNS.h>
#include <SPI.h>
#include <MFRC522.h>
#include <Adafruit_GFX.h>
#include <Adafruit_ILI9341.h>

// --- Pin Definitions for ESP32 ---
#define SS_PIN    5     // MFRC522 SDA/SS
#define RST_PIN   27    // MFRC522 RST
#define BUZZER_PIN 25   // Buzzer pin (set to 25 to avoid conflict with TFT CS on GPIO 4)

// --- TFT Display Pin Configuration (Software SPI) ---
#define TFT_CS   4
#define TFT_DC   21
#define TFT_RST  22
#define TFT_MOSI 13
#define TFT_SCLK 14
#define TFT_MISO 12

Adafruit_ILI9341 tft = Adafruit_ILI9341(TFT_CS, TFT_DC, TFT_MOSI, TFT_SCLK, TFT_RST, TFT_MISO);

// --- Network & API Configuration ---
const char* ssid = "Our2.4G";
const char* password = "RZE-2004";

// const char* ssid ="vivo Y02A";
// const char* password="okay2314";

const char* apiServerHost = "ryzee";
const uint16_t apiServerPort = 8000;
const char* apiDeviceHost = "rfinside-room";
const char* room = "CC101";

MFRC522 mfrc522(SS_PIN, RST_PIN);

// --- Wi-Fi Monitoring Global Variables ---
unsigned long lastWifiCheck = 0;
bool wasConnected = true;

unsigned long attendanceDisplayUntil = 0;
unsigned long lastLcdPoll = 0;
String lastClassDisplayPayload = "";
bool classDisplayNeedsRefresh = true;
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

// --- Helper Function to Update TFT Text Layout ---
void updateTftText(String line1, String line2, uint16_t textColor = ILI9341_WHITE) {
  classDisplayNeedsRefresh = true;
  tft.fillScreen(ILI9341_BLACK);
  
  // Line 1
  tft.setCursor(10, 30);
  tft.setTextColor(textColor);
  tft.setTextSize(2);
  tft.println(line1);

  // Line 2
  tft.setCursor(10, 80);
  tft.setTextColor(ILI9341_YELLOW);
  tft.setTextSize(2);
  tft.println(line2);

  // Software Mask: Permanently covers any bottom/edge static noise strip
  tft.fillRect(0, 220, 320, 20, ILI9341_BLACK);
}

void updateTftLines(String lines[5]) {
  tft.fillScreen(ILI9341_BLACK);
  tft.setTextSize(2);

  for (int i = 0; i < 5; i++) {
    tft.setCursor(10, 12 + (i * 42));
    tft.setTextColor(i == 3 ? ILI9341_YELLOW : ILI9341_WHITE);
    tft.println(lines[i]);
  }

  tft.fillRect(0, 220, 320, 20, ILI9341_BLACK);
}

// --- Function to Monitor and Reconnect Wi-Fi ---
void checkWiFiConnection() {
  if (millis() - lastWifiCheck < 10000) return;
  lastWifiCheck = millis();

  if (WiFi.status() != WL_CONNECTED) {
    if (wasConnected) {
      updateTftText("WiFi Lost!", "Reconnecting...");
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
      updateTftText("RFInsiDe Active", "Scan RFID Card..");
    }
  }
}

// --- Function to Handle Attendance Scans ---
void postScan(const String& jsonPayload) {
  if (WiFi.status() != WL_CONNECTED) {
    updateTftText("No local WiFi", "Scan not sent", ILI9341_RED);
    return;
  }

  WiFiClient client;

  HTTPClient http;
  const String attendanceUrl = buildApiUrl("/attendance-scan?format=lcd");
  if (attendanceUrl.isEmpty()) {
    updateTftText("API discovery", "failed", ILI9341_RED);
    return;
  }

  if (http.begin(client, attendanceUrl)) {
    http.setConnectTimeout(2500);
    http.setTimeout(3000);
    Serial.printf("[API] POST %s\n", attendanceUrl.c_str());
    http.addHeader("User-Agent", "ESP32-RFID-Client");
    http.addHeader("Content-Type", "application/json");

    int responseCode = http.POST(jsonPayload);
    if (responseCode >= HTTP_CODE_OK && responseCode < HTTP_CODE_MULTIPLE_CHOICES) {
      String responseBody = http.getString();
      responseBody.replace("\r", "");
      responseBody.trim();

      if (responseBody.length() > 0) {
        bool isAttendanceUpdate = responseBody.startsWith("ATT:");
        String displayText = isAttendanceUpdate ? responseBody.substring(4) : responseBody;
        int separator = displayText.indexOf('|');

        if (separator >= 0) {
          updateTftText(displayText.substring(0, separator), displayText.substring(separator + 1), ILI9341_GREEN);
          attendanceDisplayUntil = millis() + 8000UL; // Hold message for 8 seconds
        }
      }
    } else {
      Serial.printf("[API] Attendance POST failed with HTTP status %d\n", responseCode);
      if (responseCode < 0) {
        Serial.println(http.errorToString(responseCode));
      }
      updateTftText("Local server", "not reachable", ILI9341_RED);
    }
    http.end();
  } else {
    Serial.println("[API] Could not initialize the attendance request.");
    updateTftText("Local server", "not reachable", ILI9341_RED);
  }
}

// --- Function to Periodically Poll Live Classroom Data ---
void pollLcdDisplay() {
  if (WiFi.status() != WL_CONNECTED || millis() - lastLcdPoll < 5000) {
    return;
  }
  lastLcdPoll = millis();

  WiFiClient client;

  HTTPClient http;
  String lcdRequestUrl = buildApiUrl(String("/live-classrooms?room=") + room);
  if (lcdRequestUrl.isEmpty()) {
    return;
  }

  if (http.begin(client, lcdRequestUrl)) {
    http.setConnectTimeout(2500);
    http.setTimeout(3000);
    Serial.printf("[API] GET %s\n", lcdRequestUrl.c_str());
    int responseCode = http.GET();
    if (responseCode > 0) {
      String payload = http.getString();
      payload.replace("\r", "");
      payload.trim();

      if (payload.length() > 0) {
        bool isClassUpdate = payload.startsWith("LCD:");
        String displayText = isClassUpdate ? payload.substring(4) : payload;
        String lines[5];
        int start = 0;
        bool hasFiveLines = true;

        for (int i = 0; i < 5; i++) {
          int separator = displayText.indexOf('|', start);
          if (i < 4 && separator < 0) {
            hasFiveLines = false;
            break;
          }

          int end = separator < 0 ? displayText.length() : separator;
          lines[i] = displayText.substring(start, end);
          start = end + 1;
        }

        if (hasFiveLines
            && (long)(millis() - attendanceDisplayUntil) >= 0
            && (classDisplayNeedsRefresh || displayText != lastClassDisplayPayload)) {
          updateTftLines(lines);
          lastClassDisplayPayload = displayText;
          classDisplayNeedsRefresh = false;
        }
      }
    }
    http.end();
  } else {
    Serial.println("[API] Could not initialize the classroom display request.");
  }
}

void setup() {
  Serial.begin(115200);

  // Initialize hardware
  SPI.begin();
  mfrc522.PCD_Init();

  pinMode(BUZZER_PIN, OUTPUT);
  digitalWrite(BUZZER_PIN, LOW);

  // Initialize TFT Display
  tft.begin();
  tft.fillScreen(ILI9341_BLACK);
  tft.setRotation(2); // Change to 1 if you need it flipped the other way around
  tft.fillScreen(ILI9341_BLACK);
  
  updateTftText("System Boot", "Connecting WiFi...");

  // Connect to Wi-Fi
  WiFi.mode(WIFI_STA);
  WiFi.setSleep(false);
  WiFi.begin(ssid, password);

  const unsigned long wifiAttemptStarted = millis();
  while (WiFi.status() != WL_CONNECTED && millis() - wifiAttemptStarted < 15000UL) {
    delay(250);
  }

  lastWifiCheck = millis();
  if (WiFi.status() == WL_CONNECTED) {
    wasConnected = true;
    Serial.printf("[WiFi] Device IP: %s\n", WiFi.localIP().toString().c_str());
    startMdns();
    updateTftText("Local WiFi", "Connected");
    delay(1000);
    updateTftText("RFInsiDe Active", "Scan RFID Card..");
  } else {
    wasConnected = false;
    updateTftText("WiFi unavailable", "Retrying...");
  }
}

void loop() {
  // Periodically check Wi-Fi connection health
  checkWiFiConnection();
  
  // Poll background classroom info from server
  pollLcdDisplay();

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

  // Audio feedback
  tone(BUZZER_PIN, 2000, 100);

  // Visual feedback on TFT
  updateTftText("Card received", "Checking server");

  // Build JSON Payload and send attendance request
  String jsonPayload = "{\"uid\":\"" + cardUID + "\",\"room\":\"" + String(room) + "\"}";
  postScan(jsonPayload);

  mfrc522.PICC_HaltA();

  // Cooldown delay before resetting display prompt (unless overridden by attendance message)
  delay(1000);
  if ((long)(millis() - attendanceDisplayUntil) >= 0) {
    updateTftText("RFInsiDe Active", "Scan RFID Card..");
  }
}