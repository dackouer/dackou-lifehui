<?php
	return [
		'mqtt_host'	 => getenv('MQTT_HOST'),
		'mqtt_port'	 => getenv('MQTT_PORT'),
		'mqtt_user'	 => getenv('MQTT_USER'),
		'mqtt_pass'	 => getenv('MQTT_PASS'),
		'mqtt_topic' => json_decode(getenv('MQTT_TOPIC')),
	];
?>