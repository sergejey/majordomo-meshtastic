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
	'MESHTASTIC_LOG_MQTT_LIB_MISSING' => 'Бібліотеку MQTT не знайдено. Переконайтеся, що встановлено модуль MQTT.',
	'MESHTASTIC_LOG_CYCLE_START' => 'запущено',
	'MESHTASTIC_LOG_CONNECTING_AUTH' => 'Підключення до %s:%s з логіном/паролем',
	'MESHTASTIC_LOG_CONNECTING' => 'Підключення до %s:%s',
	'MESHTASTIC_LOG_CONNECT_FAILED' => 'Не вдалося підключитися до MQTT',
	'MESHTASTIC_LOG_CONNECTED' => 'MQTT підключено',
	'MESHTASTIC_LOG_TOPICS_TO_WATCH' => 'Відстежувані топіки: %s (Усього: %s)',
	'MESHTASTIC_LOG_PATH' => 'Шлях: %s',
	'MESHTASTIC_LOG_SUBSCRIBING' => 'Підписка на: %s',
	'MESHTASTIC_LOG_ENTER_LOOP' => 'Вхід у цикл обробки',
	'MESHTASTIC_LOG_PUBLISHING' => 'Публікація в %s : %s',
	'MESHTASTIC_LOG_QUEUE_ERROR' => 'Помилка запису з черги \'%s\' у %s',
	'MESHTASTIC_LOG_RESTART' => 'Отримано команду перезапуску.',
	'MESHTASTIC_LOG_CYCLE_CLOSED' => 'Неочікуване завершення циклу: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
