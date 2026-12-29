# MQTT-Dashboard-MMDVM-Host

This is a lightweight Dash for monitoring your MMDVM-Host and manipulating static TGs linked to your hotspot via a running apache instance. 

The Dash shows in the main tile 

- with a green frame the person currently talking with callsign, ID, path, TG, Slot, periodically updated BER/RSSI and your local time
- with a frame the person talked as last with callsign, ID, duriation of call, TG, Slot, average BER/RSSI and stop time of call

The dash shows in the tile below

- the 10 last callsigns with TG, Slot, average BER/RSSI and stop time of call

Everything is pure MQTT, so the history is stored in your browsers cache. If you close the browser no history is available.


The Bransmeister API shows you the currently static TGs linked to your hotspot. With the self explaining icons you can add or remove static TGs to different slots, remove them or drop all dynamic TGs from a slot.

Current configuration is for two instances of MMDVM-Host (DMR and C4FM) as used together with MMDVM-IQ and MMDVM-Multi. See mentioned projects for more details.

The Dash also has an interface to Brandmeister in order to add / remove static TGs or drop dynamic TGs from your computer, tablet or phone.


# Prerequisites:

Running instance of mosquitto with enabled websocket (listener 9001, protocol websockets, allow_anonymous true)

Running instance of MMDVM-Host with enabled MQTT functionality

Brandmeister ApiKey V2 and your deviceid of your hotspot stored in /etc/bm-manager/api.key. Format: apikey=xxx in first line, deviceid=yyy in second line.

Downloaded mqtt.min.js, e.g. from https://cdnjs.com/libraries/mqtt/5.18.1

Running apache instance with document root in /var/www/html

# Setup:

Copy files of this repo and the downloaded mqtt.min.js to document root from apache

Current code matches MQTT Topics "host/json" and "host-c4fm/json", adjust to your needs in index.html

Store your BM Api Key in file /etc/bm-manager/api.key

# Usage:

Point your browser to the IP of the apache machine and enjoy


This software is primarily intended for amateur and educational use.
