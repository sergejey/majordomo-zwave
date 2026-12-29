<?php

$dictionary = array(
	'ZWAVE_TAB_PROPERTIES' => 'Properties',
	'ZWAVE_CONFIG' => 'Config',
	'ZWAVE_RAW_DATA' => 'Raw Data',
	'ZWAVE_VENDOR_PRODUCT' => 'Vendor/Product',
	'ZWAVE_MORE_INFO' => 'More info...',
	'ZWAVE_PARAM_NUM' => 'NUM',
	'ZWAVE_PARAM_NAME' => 'NAME',
	'ZWAVE_PARAM_DESCRIPTION' => 'DESCRIPTION',
	'ZWAVE_DEFAULT' => 'Default',
	'ZWAVE_SIZE' => 'Size',
	'ZWAVE_SET' => 'Set',
	'ZWAVE_SET_DEFAULT' => 'set default',
	'ZWAVE_CUSTOM_PARAM_NUMBER' => 'Custom parameter number',
	'ZWAVE_CUSTOM_PARAM_VALUE' => 'Custom parameter value',
	'ZWAVE_CUSTOM_PARAM_SIZE' => 'Custom parameter size (bytes)',
	'ZWAVE_BASIC' => 'Basic',
	'ZWAVE_LEVEL' => 'Level',
	'ZWAVE_SENSOR_DATA' => 'Sensor data',
	'ZWAVE_THERMOSTAT_MODE' => 'Thermostat mode',
	'ZWAVE_BATTERY_LEVEL' => 'Battery level, %',
	'ZWAVE_CODE' => 'Code',
	'ZWAVE_VALID_RANGE' => 'Valid range',
	'ZWAVE_CORRECTION' => 'Correction',
	'ZWAVE_CONNECTION_STATUS' => 'connection status',
	'ZWAVE_ONLINE' => 'ONLINE',
	'ZWAVE_OFFLINE' => 'OFFLINE',
	'ZWAVE_API_URL' => 'API URL',
	'ZWAVE_AUTH_REQUIRED' => 'authorization required',
	'ZWAVE_API_USERNAME' => 'API Username',
	'ZWAVE_API_PASSWORD' => 'API Password',
	'ZWAVE_REMOVE_MISSING' => 'Remove missing devices',
	'ZWAVE_REFRESH_NETWORK' => 'Refresh network',
	'ZWAVE_SHOW_CONTROLLER' => 'Show controller',
	'ZWAVE_LINKED' => 'Linked',
	'ZWAVE_STATUS' => 'STATUS',
	'ZWAVE_LATEST_UPDATE' => 'LATEST_UPDATE',
	'ZWAVE_LOG_ERROR_DATA' => 'Error getting data!',
	'ZWAVE_LOG_COMMAND' => 'Command: %s',
	'ZWAVE_LOG_ERROR_UPDATES' => 'Error getting updates!',
	'ZWAVE_LOG_UNKNOWN_DEVICE' => 'Unknown device (%s)',
	'ZWAVE_LOG_POLLING' => 'Polling device (%s) ...',
	'ZWAVE_LOG_CONNECT_FAIL' => 'Cannot connect to Z-Wave API',
	'ZWAVE_LOG_RUNNING' => 'running %s',
	'ZWAVE_LOG_UNEXPECTED_CLOSE' => 'Unexpected close of cycle: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
