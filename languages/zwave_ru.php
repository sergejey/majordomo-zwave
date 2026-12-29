<?php

$dictionary = array(
	'ZWAVE_TAB_PROPERTIES' => 'Свойства',
	'ZWAVE_CONFIG' => 'Настройка',
	'ZWAVE_RAW_DATA' => 'Исходные данные',
	'ZWAVE_VENDOR_PRODUCT' => 'Производитель/модель',
	'ZWAVE_MORE_INFO' => 'Подробнее...',
	'ZWAVE_PARAM_NUM' => '№',
	'ZWAVE_PARAM_NAME' => 'НАЗВАНИЕ',
	'ZWAVE_PARAM_DESCRIPTION' => 'ОПИСАНИЕ',
	'ZWAVE_DEFAULT' => 'По умолчанию',
	'ZWAVE_SIZE' => 'Размер',
	'ZWAVE_SET' => 'Значение',
	'ZWAVE_SET_DEFAULT' => 'установить по умолчанию',
	'ZWAVE_CUSTOM_PARAM_NUMBER' => 'Номер произвольного параметра',
	'ZWAVE_CUSTOM_PARAM_VALUE' => 'Значение произвольного параметра',
	'ZWAVE_CUSTOM_PARAM_SIZE' => 'Размер произвольного параметра (байт)',
	'ZWAVE_BASIC' => 'Базовый',
	'ZWAVE_LEVEL' => 'Уровень',
	'ZWAVE_SENSOR_DATA' => 'Данные датчика',
	'ZWAVE_THERMOSTAT_MODE' => 'Режим термостата',
	'ZWAVE_BATTERY_LEVEL' => 'Заряд батареи, %',
	'ZWAVE_CODE' => 'Код',
	'ZWAVE_VALID_RANGE' => 'Допустимый диапазон',
	'ZWAVE_CORRECTION' => 'Поправка',
	'ZWAVE_CONNECTION_STATUS' => 'статус подключения',
	'ZWAVE_ONLINE' => 'В СЕТИ',
	'ZWAVE_OFFLINE' => 'НЕ В СЕТИ',
	'ZWAVE_API_URL' => 'URL API',
	'ZWAVE_AUTH_REQUIRED' => 'требуется авторизация',
	'ZWAVE_API_USERNAME' => 'Пользователь API',
	'ZWAVE_API_PASSWORD' => 'Пароль API',
	'ZWAVE_REMOVE_MISSING' => 'Удалять отсутствующие устройства',
	'ZWAVE_REFRESH_NETWORK' => 'Обновить сеть',
	'ZWAVE_SHOW_CONTROLLER' => 'Показать контроллер',
	'ZWAVE_LINKED' => 'Связано',
	'ZWAVE_STATUS' => 'СТАТУС',
	'ZWAVE_LATEST_UPDATE' => 'ПОСЛЕДНЕЕ ОБНОВЛЕНИЕ',
	'ZWAVE_LOG_ERROR_DATA' => 'Ошибка получения данных!',
	'ZWAVE_LOG_COMMAND' => 'Команда: %s',
	'ZWAVE_LOG_ERROR_UPDATES' => 'Ошибка получения обновлений!',
	'ZWAVE_LOG_UNKNOWN_DEVICE' => 'Неизвестное устройство (%s)',
	'ZWAVE_LOG_POLLING' => 'Опрос устройства (%s) ...',
	'ZWAVE_LOG_CONNECT_FAIL' => 'Не удалось подключиться к API Z-Wave',
	'ZWAVE_LOG_RUNNING' => 'запущен %s',
	'ZWAVE_LOG_UNEXPECTED_CLOSE' => 'Неожиданное завершение цикла: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
