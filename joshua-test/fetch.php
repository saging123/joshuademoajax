<?php
// fetch.php
require 'db.php';

$stmt = $pdo->query("SELECT id, name FROM users ORDER BY id DESC");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($rows);
