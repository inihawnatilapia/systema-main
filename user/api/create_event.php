<?php
header('Content-Type: application/json');
require 'db.php';

$start = $_POST['start'] ?? null;
$end = $_POST['end'] ?? null;
$title = $_POST['title'] ?? '';
$content = $_POST['content'] ?? '';
$category = $_POST['category'] ?? '';

if (!$start || !$end || !$title) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Missing required fields']);
    exit;
}

try {
    $stmt = $pdo->prepare('INSERT INTO events (start, end, title, content, category) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([$start, $end, $title, $content, $category]);
    $id = $pdo->lastInsertId();
    echo json_encode(['success' => true, 'id' => $id]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Failed to create event']);
}
