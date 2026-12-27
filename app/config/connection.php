<?php
	$db_host = getenv('DB_HOST') ?: 'localhost';
	$db_port = (int) (getenv('DB_PORT') ?: 3306);
	$db_user = getenv('DB_USER') ?: 'root';
	$db_pass = getenv('DB_PASSWORD') ?: '';
	$db_name = getenv('DB_NAME') ?: 'cv';

	$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name, $db_port);
	if (!$conn) {
		error_log('Database connection failed: ' . mysqli_connect_error());
		die('Database connection error. Please contact administrator.');
		exit;
	}