<?php
$table_headings = [
	"ID",
	"Tag",
	"Name",
	"Category",
	"Purchase_Date",
	"Value",
	"Status",
];
?>

<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link
		rel="stylesheet"
		href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
	<script src="index.js" defer></script>
	<title>Asset Management System</title>
</head>

<body>
	<div>
		<table>
			<thead id="asset-table-head">
				<tr>
					<?php foreach ($table_headings as $key => $heading): ?>
						<th key="<?php echo $key ?>" scope="col">
							<?php echo $heading ?>
						</th>
					<?php endforeach ?>
				</tr>
			</thead>
			<tbody id="asset-table-body">

			</tbody>
		</table>
	</div>
</body>

</html>
