<?php
header('Content-Type: application/json');
require_once __DIR__ . '/db.php';
$data = json_decode(file_get_contents('php://input'), true);
$id = (int)($data['id'] ?? 0);
$status = $data['status'] ?? '';
$allowed = ['pending', 'in_progress', 'completed'];
if (!$id || !in_array($status, $allowed)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid data']);
    exit;
}
$stmt = $pdo->prepare("UPDATE tasks SET status = ? WHERE id = ?");
$stmt->execute([$status, $id]);
echo json_encode(['success' => true]);
?>
