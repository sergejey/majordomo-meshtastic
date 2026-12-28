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
	'MESHTASTIC_LOG_MQTT_LIB_MISSING' => 'MQTT library not found. Please make sure you have MQTT module installed.',
	'MESHTASTIC_LOG_CYCLE_START' => 'running',
	'MESHTASTIC_LOG_CONNECTING_AUTH' => 'Connecting to %s:%s with username/password',
	'MESHTASTIC_LOG_CONNECTING' => 'Connecting to %s:%s',
	'MESHTASTIC_LOG_CONNECT_FAILED' => 'MQTT connection failed',
	'MESHTASTIC_LOG_CONNECTED' => 'MQTT connected OK',
	'MESHTASTIC_LOG_TOPICS_TO_WATCH' => 'Topics to watch: %s (Total: %s)',
	'MESHTASTIC_LOG_PATH' => 'Path: %s',
	'MESHTASTIC_LOG_SUBSCRIBING' => 'Subscribing to: %s',
	'MESHTASTIC_LOG_ENTER_LOOP' => 'Entering processing loop',
	'MESHTASTIC_LOG_PUBLISHING' => 'Publishing to %s : %s',
	'MESHTASTIC_LOG_QUEUE_ERROR' => 'Error writing from queue \'%s\' to %s',
	'MESHTASTIC_LOG_RESTART' => 'Restart command received.',
	'MESHTASTIC_LOG_CYCLE_CLOSED' => 'Unexpected close of cycle: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
