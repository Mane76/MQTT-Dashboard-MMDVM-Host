# MQTT-Dashboard-MMDVM-Host

This is a lightweight Dash for monitoring your MMDVM-Host via a running apache instance. 

Current configuration is for two instances of MMDVM-Host as used together with MMDVM-IQ and MMDVM-Multi. See mentioned projects for more details.


# Prerequisites:

Running instance of mosquitto with enabled websocket (listener 9001, protocol websockets, allow_anonymous true)

Running instance of MMDVM-Host with enabled MQTT functionality

Brandmeister ApiKey V2 stored in /etc/bm-manager/api.key

Downloaded mqtt.min.js, e.g. from https://cdnjs.com/libraries/mqtt/5.18.1

Running apache instance with document root in /var/www/html

# Setup:

Copy files of this repo and the downloaded mqtt.min.js to document root from apache

Current code matches MQTT Topics "host/json" and "host-c4fm/json", adjust to your needs in index.html

Store your BM Api Key in file /etc/bm-manager/api.key

# Usage:

Point your browser to the IP of the apache machine and enjoy


This software is primarily intended for amateur and educational use.
