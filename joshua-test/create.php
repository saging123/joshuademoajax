<!DOCTYPE html>
<html>
<head>
    <title>Add User</title>
</head>
<body>

<h2>Add User</h2>
<form id="addForm">
    <input type="text" id="nameInput" placeholder="Enter name" required>
    <button type="submit">Add</button>
</form>

<p><a href="index.html">Back to List</a></p>

<script>
document.getElementById('addForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const name = document.getElementById('nameInput').value.trim();
    if (!name) return alert("Please enter a name.");

    fetch('add.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ name })
    })
    .then(res => res.json())
    .then(result => {
        if (result.status === 'success') {
            alert("User added!");
            document.getElementById('nameInput').value = '';
        } else {
            alert("Error: " + result.message);
        }
    })
    .catch(err => {
        console.error("Add error:", err);
        alert("Failed to add user.");
    });
});
</script>

</body>
</html>
