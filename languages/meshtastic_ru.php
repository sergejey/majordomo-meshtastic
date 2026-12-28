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
	'MESHTASTIC_LOG_MQTT_LIB_MISSING' => 'Библиотека MQTT не найдена. Убедитесь, что установлен модуль MQTT.',
	'MESHTASTIC_LOG_CYCLE_START' => 'запущен',
	'MESHTASTIC_LOG_CONNECTING_AUTH' => 'Подключение к %s:%s с логином/паролем',
	'MESHTASTIC_LOG_CONNECTING' => 'Подключение к %s:%s',
	'MESHTASTIC_LOG_CONNECT_FAILED' => 'Не удалось подключиться к MQTT',
	'MESHTASTIC_LOG_CONNECTED' => 'MQTT подключён',
	'MESHTASTIC_LOG_TOPICS_TO_WATCH' => 'Отслеживаемые топики: %s (Всего: %s)',
	'MESHTASTIC_LOG_PATH' => 'Путь: %s',
	'MESHTASTIC_LOG_SUBSCRIBING' => 'Подписка на: %s',
	'MESHTASTIC_LOG_ENTER_LOOP' => 'Вход в цикл обработки',
	'MESHTASTIC_LOG_PUBLISHING' => 'Публикация в %s : %s',
	'MESHTASTIC_LOG_QUEUE_ERROR' => 'Ошибка записи из очереди \'%s\' в %s',
	'MESHTASTIC_LOG_RESTART' => 'Получена команда перезапуска.',
	'MESHTASTIC_LOG_CYCLE_CLOSED' => 'Неожиданное завершение цикла: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
