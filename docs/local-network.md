# Running RFInsiDe without internet

The ESP32 scanners can communicate with RFInsiDe when the router has no internet connection, provided the router's local Wi-Fi is still running and the Laravel server is connected to that same network. The scanners use local HTTP requests; they do not need DNS, HTTPS, or access to Vercel.

## Configure the local server

1. Connect the computer running Laravel to the same Wi-Fi network as the ESP32 scanners. Avoid guest Wi-Fi or router settings that isolate wireless clients.
2. Find the computer's local IPv4 address and, if possible, reserve that address in the router so it does not change.
3. Start Laravel so it listens on the local network:

   ```sh
   php artisan serve --host=0.0.0.0 --port=8000
   ```

4. Allow inbound TCP connections to port `8000` in the computer's firewall.
5. Open the dashboard using the computer's local address, for example `http://192.168.100.2:8000`, rather than the Vercel URL.
6. Confirm the local Laravel app is using the database that should receive attendance and RFID scans.

## Configure the ESP32 sketches

In each sketch below, `apiBaseUrl` points to `http://192.168.100.2:8000/api`, matching the local server address used for this setup. If your server's IP is different, update the value in all three sketches and use that same address to open the dashboard.

- `ARduino backup(original)/Iteration 2/ESPROOM/ESPROOM.ino`
- `ARduino backup(original)/Iteration 2/ESPSETTINGS/ESPSETTINGS.ino`
- `ARduino backup(original)/Iteration 2/EVALUATION/EVALUATION.ino`

Set each sketch's Wi-Fi name and password to the same 2.4 GHz network (the sketches currently use `Our2.4G`), then upload the sketch to its ESP32. In particular, make sure the settings sketch's password matches that network. The room name and scan mode remain configured in the sketch.

The room and evaluation scanners send attendance and poll `/api/live-classrooms`; the settings scanner sends RFID scans to `/api/rfid-scan`. A Wi-Fi connection is a local network connection and does not imply internet access, so these requests continue to work when the WAN is down.

## Limits

This setup covers loss of internet access only. If the router/Wi-Fi or local Laravel server is also unavailable, scanners cannot reach the application; scans are not queued for later delivery. The room display also cannot receive live classroom updates while the local server is unavailable.
