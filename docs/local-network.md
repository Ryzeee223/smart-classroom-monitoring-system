# Running RFInsiDe without internet

The ESP32 scanners can communicate with RFInsiDe when the router has no internet connection, provided the router's local Wi-Fi is still running and the Laravel server is connected to that same network. The scanners discover the server with mDNS using the stable name `ryzee.local`; they do not need internet DNS, HTTPS, or access to Vercel.

## Configure the local server

1. Connect the computer running Laravel to the same Wi-Fi network as the ESP32 scanners. Avoid guest Wi-Fi or router settings that isolate wireless clients.
2. The current server computer advertises `ryzee.local`. On macOS, confirm its local name with:

   ```sh
   scutil --get LocalHostName
   ```

   The name should be `Ryzee`. If presenting from a different computer, set that computer's local hostname to `Ryzee` once and ensure mDNS/Bonjour is enabled. The name must resolve from the ESP32's Wi-Fi network.
3. Start Laravel so it listens on the local network:

   ```sh
   php artisan serve --host=0.0.0.0 --port=8000
   ```

4. Allow inbound TCP connections to port `8000` in the computer's firewall.
5. Open the dashboard using `http://ryzee.local:8000` rather than the Vercel URL. Check name resolution from another device on the Wi-Fi before presenting.
6. Confirm the local Laravel app is using the database that should receive attendance and RFID scans.

## Configure the ESP32 sketches

The sketches resolve `ryzee.local` automatically and build their local API URLs from the discovered address. They no longer need a server IP edited for each Wi-Fi network.

- `ARduino backup(original)/Iteration 2/ESPROOM/ESPROOM.ino`
- `ARduino backup(original)/Iteration 2/ESPSETTINGS/ESPSETTINGS.ino`
- `ARduino backup(original)/Iteration 2/EVALUATION/EVALUATION.ino`

Set each sketch's Wi-Fi name and password to the same 2.4 GHz network, then upload it to its ESP32. For a different presentation network, update only those Wi-Fi credentials. The room name and scan mode remain configured in the sketch.

The room and evaluation scanners send attendance and poll `/api/live-classrooms`; the settings scanner sends RFID scans to `/api/rfid-scan`. A Wi-Fi connection is a local network connection and does not imply internet access, so these requests continue to work when the WAN is down.

## Limits

This setup covers loss of internet access only. If the router/Wi-Fi or local Laravel server is also unavailable, scanners cannot reach the application; scans are not queued for later delivery. The room display also cannot receive live classroom updates while the local server is unavailable. mDNS discovery will not work on guest Wi-Fi or networks that block multicast traffic.
