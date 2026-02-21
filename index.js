async function fetchAllAssets() {
	try {
		const response = await fetch("/php-asset-management/api/assets.php", {
			method: "GET",
		});

		const data = await response.json();

		renderAllAssets(data);
	} catch (error) {
		console.error(error);
	}
}

function renderAllAssets(assetData) {
	const tableBody = document.getElementById("asset-table-body");
	tableBody.innerHTML = "";

	assetData.forEach((asset) => {
		const row = document.createElement("tr");
		row.innerHTML = `
            <td>${asset.id}</td>
            <td>${asset.asset_tag}</td>
            <td>${asset.name}</td>
            <td>${asset.category}</td>
            <td>${asset.purchase_date}</td>
            <td>${asset.value}</td>
            <td>${asset.status}</td>

        `;
		tableBody.appendChild(row);
	});
}

document.addEventListener("DOMContentLoaded", fetchAllAssets);
