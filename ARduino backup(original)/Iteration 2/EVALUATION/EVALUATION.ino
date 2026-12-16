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
// const char* ssid ="DICT VIGAN ROUTER";
// const char* password="D1C+_V1G@N";

const char* ssid     = "Our2.4G";
const char* password = "RZE-2004";

// const char* ssid= "Ryze";
// const char* password= "Rize212004";

const char* apiServerHost = "ryzee";
const uint16_t apiServerPort = 8000;
const char* apiDeviceHost = "rfinside-evaluation";

const char* room = "CC101";

// --- Scan Mode Configuration (Choose: SETTINGS_MODE, ATTENDANCE_MODE, or BOTH_MODE) ---
enum ScanMode { SETTINGS_MODE, ATTENDANCE_MODE, BOTH_MODE };
const ScanMode scanMode = BOTH_MODE; // Handles both settings and attendance

MFRC522 mfrc522(SS_PIN, RST_PIN);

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
  // Check every 10 seconds to avoid blocking loop operations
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
    // Try reconnecting for up to 8 seconds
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

// --- Function to Handle HTTP POST Scans ---
void postScan(const String& apiPath, const String& jsonPayload, bool showAttendance = false) {
  if (WiFi.status() != WL_CONNECTED) {
    updateTftText("No local WiFi", "Scan not sent", ILI9341_RED);
    return;
  }

  const String scanUrl = buildApiUrl(apiPath);
  if (scanUrl.isEmpty()) {
    updateTftText("API discovery", "failed", ILI9341_RED);
    return;
  }

  WiFiClient client;
  HTTPClient http;
  if (http.begin(client, scanUrl)) {
    http.setConnectTimeout(2500);
    http.setTimeout(3000);
    Serial.printf("[API] POST %s\n", scanUrl.c_str());
    http.addHeader("User-Agent", "ESP32-RFID-Client");
    http.addHeader("Content-Type", "application/json");

    int responseCode = http.POST(jsonPayload);
    if (responseCode >= HTTP_CODE_OK && responseCode < 300) {
      String responseBody = http.getString();
      responseBody.replace("\r", "");
      responseBody.trim();

      if (responseBody.length() > 0 && !responseBody.startsWith("<")) {
        int separator = responseBody.indexOf('|');
        if (separator >= 0) {
          updateTftText(responseBody.substring(0, separator), responseBody.substring(separator + 1), ILI9341_GREEN);
        } else if (showAttendance) {
          updateTftText("Invalid server", "response");
        } else {
          updateTftText("Card received", "UID sent");
        }

        if (showAttendance) {
          attendanceDisplayUntil = millis() + 8000UL; // Hold attendance message for 8 seconds
        } else {
          delay(3000); // Standard delay for settings responses
        }
      } else {
        Serial.println("[Scan] Ignored unexpected response body.");
        updateTftText("Invalid server", "response");
      }
    } else {
      Serial.printf("[Scan] Request failed with HTTP status %d\n", responseCode);
      if (responseCode < 0) {
        Serial.println(http.errorToString(responseCode));
      }
      updateTftText("Server error", String(responseCode));
    }
    http.end();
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
    if (responseCode == HTTP_CODE_OK) {
      String payload = http.getString();
      payload.replace("\r", "");
      payload.trim();

      bool hasExpectedFields = payload.startsWith("Faculty: ");
      const char* expectedLabels[] = {"Course: ", "Time: ", "Attend: ", "Room: "};
      int separator = 0;
      for (int i = 0; hasExpectedFields && i < 4; i++) {
        separator = payload.indexOf('|', separator);
        hasExpectedFields = separator >= 0
            && payload.substring(separator + 1).startsWith(expectedLabels[i]);
        separator++;
      }
      hasExpectedFields = hasExpectedFields
          && payload.indexOf('|', separator) < 0
          && payload.indexOf('<') < 0;

      if (hasExpectedFields) {
        String displayText = payload;
        String lines[5];
        int start = 0;

        for (int i = 0; i < 5; i++) {
          int separator = displayText.indexOf('|', start);
          int end = separator < 0 ? displayText.length() : separator;
          lines[i] = displayText.substring(start, end);
          start = end + 1;
        }

        if ((long)(millis() - attendanceDisplayUntil) >= 0
            && (classDisplayNeedsRefresh || displayText != lastClassDisplayPayload)) {
          updateTftLines(lines);
          lastClassDisplayPayload = displayText;
          classDisplayNeedsRefresh = false;
        }
      } else {
        Serial.println("[LCD] Ignored unexpected response; expected five plain-text room fields.");
      }
    } else {
      Serial.printf("[LCD] Request failed with HTTP status %d\n", responseCode);
    }
    http.end();
  }
}

void setup() {
  Serial.begin(115200);

  // Initialize hardware
  SPI.begin();
  mfrc522.PCD_Init();

  pinMode(BUZZER_PIN, OUTPUT);
  digitalWrite(BUZZER_PIN, LOW);

  // Initialize TFT Display properly
  tft.begin();          
  tft.fillScreen(ILI9341_BLACK);
  tft.setRotation(2);   // Change rotation (0, 1, 2, or 3) if needed
  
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
  } else {
    wasConnected = false;
    Serial.println("[WiFi] Could not join the configured local network.");
    updateTftText("WiFi unavailable", "Retrying...");
  }
}

void loop() {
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

  // Build JSON Payload
  String jsonPayload = "{\"uid\":\"" + cardUID + "\",\"room\":\"" + String(room) + "\"}";

  // Send requests based on your chosen scan mode
  if (scanMode == SETTINGS_MODE || scanMode == BOTH_MODE) {
    postScan("/rfid-scan", jsonPayload, false);
  }
  if (scanMode == ATTENDANCE_MODE || scanMode == BOTH_MODE) {
    postScan("/attendance-scan?format=lcd", jsonPayload, true);
  }

  mfrc522.PICC_HaltA();

  // Cooldown delay before resetting display prompt (unless overridden by active message)
  delay(1000);
  if ((long)(millis() - attendanceDisplayUntil) >= 0) {
    updateTftText("RFInsiDe Active", "Scan RFID Card..");
  }
}