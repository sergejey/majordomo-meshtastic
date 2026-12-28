<?php

$dictionary = array(
	'MESHTASTIC_MQTT_HOST' => 'Хост MQTT',
	'MESHTASTIC_MQTT_PORT' => 'Порт MQTT',
	'MESHTASTIC_AUTH_REQUIRED' => 'Требуется авторизация',
	'MESHTASTIC_BASE_TOPIC' => 'Базовый топик',
	'MESHTASTIC_TRACK_GPS' => 'Отслеживать',
	'MESHTASTIC_GPS_DATA' => 'GPS-данные',
	'MESHTASTIC_ALLOW_CONTROL' => 'Разрешить управление системой прямыми сообщениями на шлюз',
	'MESHTASTIC_SHORT_NAME' => 'Короткое имя',
	'MESHTASTIC_LONG_NAME' => 'Длинное имя',
	'MESHTASTIC_HARDWARE' => 'Оборудование',
	'MESHTASTIC_PLACEHOLDER_MESSAGE' => 'Сообщение...',
	'MESHTASTIC_FROM' => 'От',
	'MESHTASTIC_TO' => 'Кому',
	'MESHTASTIC_MESSAGE' => 'Сообщение',
	'MESHTASTIC_CHANNEL' => 'Канал',
	'MESHTASTIC_CHANNELS' => 'Каналы',
	'MESHTASTIC_GATEWAY' => '(Шлюз)',
	'MESHTASTIC_BATTERY' => 'батарея',
	'MESHTASTIC_MESSAGE_SENT' => 'Сообщение отправлено.',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
