<?php

require_once __DIR__ . '/../helpers/dbh.php';

header("Content-Type: application/json");

function handle_get_request(PDO $pdo, ?string $asset_id)
{
	if ($asset_id) {
		return get_asset($pdo, $asset_id);
	}

	return get_all_assets($pdo);
}

function get_all_assets(PDO $pdo): array
{
	try {
		$query = "SELECT * FROM assets;";

		$statement = $pdo->prepare($query);

		if ($statement->execute()) {
			if ($statement->rowCount() > 0) {
				http_response_code(200);
				return $statement->fetchAll();
			} else {
				http_response_code(200);
				return [
					"message" => "No assets found"
				];
			}
		}

		http_response_code(500);
		return ["error" => "Internal server error"];
	} catch (PDOException $exception) {
		http_response_code(500);
		return ["error" => $exception->getMessage()];
	}
}

function get_asset(PDO $pdo, string $asset_id): mixed
{
	try {
		$query = "SELECT * FROM assets WHERE id = :id;";

		$statement = $pdo->prepare($query);

		if (!$statement->execute(["id" => $asset_id])) {
			http_response_code(500);
			return ["error" => "Internal server error"];
		}

		if ($statement->rowCount() <= 0) {
			http_response_code(404);
			return [
				"error" => "Asset not found"
			];
		}

		http_response_code(200);
		return $statement->fetch();
	} catch (PDOException $exception) {
		http_response_code(500);
		return ["error" => $exception->getMessage()];
	}
}
