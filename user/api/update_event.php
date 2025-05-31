<?php
header('Content-Type: application/json');
require 'db.php';

$id = $_POST['_id'] ?? null;
$start = $_POST['start'] ?? null;
$end = $_POST['end'] ?? null;
$title = $_POST['title'] ?? '';
$content = $_POST['content'] ?? '';
$category = $_POST['category'] ?? '';

if (!$id || !$start || !$end || !$title) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Missing required fields']);
    exit;
}

try {
    $stmt = $pdo->prepare('UPDATE events SET start=?, end=?, title=?, content=?, category=? WHERE id=?');
    $stmt->execute([$start, $end, $title, $content, $category, $id]);
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Failed to update event']);
}
