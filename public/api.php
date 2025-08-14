<?php
require_once __DIR__ . '/../src/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');
$action = $_GET['action'] ?? '';
if ($action === 'events') {
    $stmt = $db->query('SELECT * FROM events ORDER BY start_at ASC');
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}
if ($action === 'event' && isset($_GET['id'])) {
    $stmt = $db->prepare('SELECT * FROM events WHERE id=:id');
    $stmt->execute([':id'=> (int)$_GET['id']]);
    echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
    exit;
}
http_response_code(400); echo json_encode(['error'=>'Invalid action']);