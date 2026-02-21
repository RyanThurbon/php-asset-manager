<?php

require_once __DIR__ . '/../helpers/dbh.php';

header("Content-Type: application/json");

function handle_delete_request(PDO $pdo, ?string $asset_id)
{
	return delete_asset($pdo, $asset_id);
}

function delete_asset(PDO $pdo, ?string $asset_id): array
{
	if (!$asset_id) {
		http_response_code(400);
		return ["error" => "Missing required parameter: id"];
	}

	try {
		$query = "DELETE FROM assets WHERE id = :id";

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
		return ["message" => "Asset has been deleted (id: $asset_id)"];
	} catch (PDOException $exception) {
		http_response_code(500);
		return ["error" => $exception->getMessage()];
	}
}
