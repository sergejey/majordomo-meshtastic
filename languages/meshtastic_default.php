<?php

$dictionary = array(
	'MESHTASTIC_MQTT_HOST' => 'MQTT host',
	'MESHTASTIC_MQTT_PORT' => 'MQTT port',
	'MESHTASTIC_AUTH_REQUIRED' => 'Authorization required',
	'MESHTASTIC_BASE_TOPIC' => 'Base topic',
	'MESHTASTIC_TRACK_GPS' => 'Track',
	'MESHTASTIC_GPS_DATA' => 'GPS data',
	'MESHTASTIC_ALLOW_CONTROL' => 'Allow system control by direct messages to gateway',
	'MESHTASTIC_SHORT_NAME' => 'Short name',
	'MESHTASTIC_LONG_NAME' => 'Long name',
	'MESHTASTIC_HARDWARE' => 'Hardware',
	'MESHTASTIC_PLACEHOLDER_MESSAGE' => 'Message...',
	'MESHTASTIC_FROM' => 'From',
	'MESHTASTIC_TO' => 'To',
	'MESHTASTIC_MESSAGE' => 'Message',
	'MESHTASTIC_CHANNEL' => 'Channel',
	'MESHTASTIC_CHANNELS' => 'Channels',
	'MESHTASTIC_GATEWAY' => '(Gateway)',
	'MESHTASTIC_BATTERY' => 'battery',
	'MESHTASTIC_MESSAGE_SENT' => 'Message sent.',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
