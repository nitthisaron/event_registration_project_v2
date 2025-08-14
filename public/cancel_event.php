<?php
require_once __DIR__ . '/../src/bootstrap.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id) {
        $stmt = $db->prepare("UPDATE events SET status='cancelled' WHERE id = :id");
        $stmt->execute([':id'=>$id]);
    }
}
header('Location: view_event.php?id=' . ($id ?? '0'));
exit;
?>