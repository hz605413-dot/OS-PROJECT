<?php
header('Content-Type: application/json');
require_once __DIR__ . '/db.php';
$stmt = $pdo->query("SELECT * FROM tasks ORDER BY created_at DESC");
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
?>
