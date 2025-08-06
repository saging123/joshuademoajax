<!DOCTYPE html>
<html>
<head>
    <title>Live Table from JSON</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
    </style>
</head>
<body>

<h2>User Table</h2>
<div id="data-table">Loading...</div>

<script>
function loadTable() {
    fetch('fetch.php')
        .then(response => response.json())
        .then(data => {
            const table = document.createElement('table');

            const thead = table.createTHead();
            const headRow = thead.insertRow();
            ['ID', 'Name'].forEach(text => {
                const th = document.createElement('th');
                th.textContent = text;
                headRow.appendChild(th);
            });

            const tbody = table.createTBody();
            data.forEach(row => {
                const tr = tbody.insertRow();
                const tdId = tr.insertCell();
                tdId.textContent = row.id;

                const tdName = tr.insertCell();
                tdName.textContent = row.name;
            });

            const container = document.getElementById('data-table');
            container.innerHTML = '';
            container.appendChild(table);
        })
        .catch(err => {
            console.error("Error loading table:", err);
            document.getElementById('data-table').textContent = "Failed to load data.";
        });
}

// Load immediately
loadTable();

// Reload every 5 seconds
setInterval(loadTable, 5000);
</script>

</body>
</html>
