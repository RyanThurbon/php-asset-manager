<?php

$db_host = "localhost";
$db_name = "php_asset_management";
$db_username = "root";
$db_password = "";

$dsn = "mysql:host={$db_host};dbname={$db_name}";

$options = [
	PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
	PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
	$pdo = new PDO($dsn, $db_username, $db_password, $options);
} catch (PDOException $exception) {
	die("PDO connection failed: " . $exception->getMessage());
}
