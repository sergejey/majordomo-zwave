<?php

$dictionary = array(
	'ZWAVE_TAB_PROPERTIES' => 'Властивості',
	'ZWAVE_CONFIG' => 'Налаштування',
	'ZWAVE_RAW_DATA' => 'Вихідні дані',
	'ZWAVE_VENDOR_PRODUCT' => 'Виробник/модель',
	'ZWAVE_MORE_INFO' => 'Детальніше...',
	'ZWAVE_PARAM_NUM' => '№',
	'ZWAVE_PARAM_NAME' => 'НАЗВА',
	'ZWAVE_PARAM_DESCRIPTION' => 'ОПИС',
	'ZWAVE_DEFAULT' => 'За замовчуванням',
	'ZWAVE_SIZE' => 'Розмір',
	'ZWAVE_SET' => 'Значення',
	'ZWAVE_SET_DEFAULT' => 'встановити за замовчуванням',
	'ZWAVE_CUSTOM_PARAM_NUMBER' => 'Номер довільного параметра',
	'ZWAVE_CUSTOM_PARAM_VALUE' => 'Значення довільного параметра',
	'ZWAVE_CUSTOM_PARAM_SIZE' => 'Розмір довільного параметра (байт)',
	'ZWAVE_BASIC' => 'Базовий',
	'ZWAVE_LEVEL' => 'Рівень',
	'ZWAVE_SENSOR_DATA' => 'Дані датчика',
	'ZWAVE_THERMOSTAT_MODE' => 'Режим термостата',
	'ZWAVE_BATTERY_LEVEL' => 'Заряд батареї, %',
	'ZWAVE_CODE' => 'Код',
	'ZWAVE_VALID_RANGE' => 'Допустимий діапазон',
	'ZWAVE_CORRECTION' => 'Поправка',
	'ZWAVE_CONNECTION_STATUS' => 'статус підключення',
	'ZWAVE_ONLINE' => 'У МЕРЕЖІ',
	'ZWAVE_OFFLINE' => 'НЕ В МЕРЕЖІ',
	'ZWAVE_API_URL' => 'URL API',
	'ZWAVE_AUTH_REQUIRED' => 'потрібна авторизація',
	'ZWAVE_API_USERNAME' => 'Користувач API',
	'ZWAVE_API_PASSWORD' => 'Пароль API',
	'ZWAVE_REMOVE_MISSING' => 'Видаляти відсутні пристрої',
	'ZWAVE_REFRESH_NETWORK' => 'Оновити мережу',
	'ZWAVE_SHOW_CONTROLLER' => 'Показати контролер',
	'ZWAVE_LINKED' => 'Пов’язано',
	'ZWAVE_STATUS' => 'СТАТУС',
	'ZWAVE_LATEST_UPDATE' => 'ОСТАННЄ ОНОВЛЕННЯ',
	'ZWAVE_LOG_ERROR_DATA' => 'Помилка отримання даних!',
	'ZWAVE_LOG_COMMAND' => 'Команда: %s',
	'ZWAVE_LOG_ERROR_UPDATES' => 'Помилка отримання оновлень!',
	'ZWAVE_LOG_UNKNOWN_DEVICE' => 'Невідомий пристрій (%s)',
	'ZWAVE_LOG_POLLING' => 'Опитування пристрою (%s) ...',
	'ZWAVE_LOG_CONNECT_FAIL' => 'Не вдалося підключитися до API Z-Wave',
	'ZWAVE_LOG_RUNNING' => 'запущено %s',
	'ZWAVE_LOG_UNEXPECTED_CLOSE' => 'Несподіване завершення циклу: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
