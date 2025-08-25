<?php

	/**
	 * token setting
	 */
	return [
		'is_token'			=> in_array(getenv('JWT_IS_TOKEN'),['true','1']) ? true : false,
		'algorithms'		=> getenv('JWT_ALGORITHMS'),
		'access_key'		=> getenv('JWT_ACCESS_SECRET_KEY'),
		'expire_time' 		=> getenv('JWT_ACCESS_EXPIRE_TIME'),
		'refresh_key'		=> getenv('JWT_REFRESH_SECRET_KEY'),
		'refresh_time' 		=> getenv('JWT_REFRESH_EXPIRE_TIME'),
		'refresh_disable' 	=> getenv('JWT_REFRESH_DISABLE'),
		'is_single' 		=> getenv('JWT_IS_SINGLE')
	];
?>