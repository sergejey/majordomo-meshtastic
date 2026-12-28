<?php

$dictionary = array(
	'MESHTASTIC_MQTT_HOST' => 'Хост MQTT',
	'MESHTASTIC_MQTT_PORT' => 'Порт MQTT',
	'MESHTASTIC_AUTH_REQUIRED' => 'Потрібна авторизація',
	'MESHTASTIC_BASE_TOPIC' => 'Базовий топік',
	'MESHTASTIC_TRACK_GPS' => 'Відстежувати',
	'MESHTASTIC_GPS_DATA' => 'GPS-дані',
	'MESHTASTIC_ALLOW_CONTROL' => 'Дозволити керування системою прямими повідомленнями на шлюз',
	'MESHTASTIC_SHORT_NAME' => 'Коротке ім\'я',
	'MESHTASTIC_LONG_NAME' => 'Довге ім\'я',
	'MESHTASTIC_HARDWARE' => 'Обладнання',
	'MESHTASTIC_PLACEHOLDER_MESSAGE' => 'Повідомлення...',
	'MESHTASTIC_FROM' => 'Від',
	'MESHTASTIC_TO' => 'Кому',
	'MESHTASTIC_MESSAGE' => 'Повідомлення',
	'MESHTASTIC_CHANNEL' => 'Канал',
	'MESHTASTIC_CHANNELS' => 'Канали',
	'MESHTASTIC_GATEWAY' => '(Шлюз)',
	'MESHTASTIC_BATTERY' => 'батарея',
	'MESHTASTIC_MESSAGE_SENT' => 'Повідомлення надіслано.',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
