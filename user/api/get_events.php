<?php
header('Content-Type: application/json');
require 'db.php';

try {
    $start = isset($_GET['start']) ? $_GET['start'] : null;
    $end = isset($_GET['end']) ? $_GET['end'] : null;

    if ($start && $end) {
        $stmt = $pdo->prepare('SELECT id AS _id, start, end, title, content, category FROM events WHERE start >= :start AND end <= :end');
        $stmt->execute(['start' => $start, 'end' => $end]);
    } else {
        $stmt = $pdo->query('SELECT id AS _id, start, end, title, content, category FROM events');
    }

    $events = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $mappedEvents = array_map(function ($event) {
        return [
            'id' => $event['_id'],
            'title' => $event['title'],
            'start' => $event['start'],
            'end' => $event['end'],
            'description' => $event['content'],
            'category' => $event['category'],
        ];
    }, $events);

    echo json_encode($mappedEvents);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Failed to fetch events']);
}
