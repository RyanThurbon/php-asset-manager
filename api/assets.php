<?php
require_once __DIR__ . "/../includes/helpers/dbh.php";
require_once __DIR__ . "/../includes/api/GET.php";
require_once __DIR__ . "/../includes/api/DELETE.php";

header("Content-Security-Policy: default-src 'none'");

$request_method = $_SERVER["REQUEST_METHOD"];

$asset_id = $_GET["id"] ?? null;

switch ($request_method) {
	case "GET": {
			echo json_encode(handle_get_request($pdo, $asset_id));
			break;
		}
	case "DELETE": {
			echo json_encode(handle_delete_request($pdo, $asset_id));
			break;
		}
	default:
		http_response_code(405);
		echo json_encode(["error" => "Method Not Allowed"]);
}
