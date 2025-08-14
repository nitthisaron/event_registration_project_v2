<?php
require_once __DIR__ . '/../src/bootstrap.php';
$event_id = (int)($_GET['event_id'] ?? 0);
$errors = []; $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $event_id = (int)($_POST['event_id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    if (!$event_id) $errors[] = 'Select an event.';
    if ($name === '') $errors[] = 'Name required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required.';
    // load event
    if (!$errors) {
        $ev = $db->prepare('SELECT * FROM events WHERE id = :id');
        $ev->execute([':id'=>$event_id]);
        $event = $ev->fetch(PDO::FETCH_ASSOC);
        if (!$event) { $errors[] = 'Event not found.'; }
        else {
            if ($event['status'] === 'cancelled') $errors[] = 'Event is cancelled.';
            if (strtotime($event['start_at']) <= time()) $errors[] = 'Event already started.';
            $countStmt = $db->prepare('SELECT COUNT(*) FROM registrations WHERE event_id = :id');
            $countStmt->execute([':id'=>$event_id]);
            $regCount = (int)$countStmt->fetchColumn();
            if ($regCount >= (int)$event['capacity']) $errors[] = 'Event is full.';
            $dup = $db->prepare('SELECT COUNT(*) FROM registrations WHERE event_id = :id AND LOWER(email)=LOWER(:email)');
            $dup->execute([':id'=>$event_id, ':email'=>$email]);
            if ($dup->fetchColumn() > 0) $errors[] = 'This email already registered.';
        }
    }
    if (!$errors) {
        $ins = $db->prepare('INSERT INTO registrations (event_id, name, email) VALUES (:id, :name, :email)');
        $ins->execute([':id'=>$event_id, ':name'=>$name, ':email'=>$email]);
        $success = 'Registered successfully.';
    }
}
// fetch active/upcoming events for dropdown
$eventsStmt = $db->query("SELECT id, title, start_at, capacity, status FROM events ORDER BY start_at ASC");
$eventsList = $eventsStmt->fetchAll(PDO::FETCH_ASSOC);
function h($s){ return htmlspecialchars($s); }
?>
<!doctype html><html><head><meta charset="utf-8"><title>Register Attendee</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css" />

<!--<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">--></head><body class="p-3">
<div class="container"><a href="index.php" class="btn btn-primary btn-back">&laquo; Back</a>
<h1>Register Attendee</h1>
<?php if($success): ?><div class="alert alert-success"><?php echo h($success); ?></div><?php endif; ?>
<?php if($errors): ?><div class="alert alert-danger"><ul><?php foreach($errors as $err) echo '<li>'.h($err).'</li>'; ?></ul></div><?php endif; ?>
<form method="post">
  <div class="mb-2">
    <label>Select Event</label>
    <select name="event_id" class="form-select">
      <option value="">-- Select event --</option>
      <?php foreach($eventsList as $e): ?>
        <option value="<?php echo $e['id']; ?>" <?php if($e['id']==$event_id) echo 'selected'; ?> 
        <?php if($e['status']==='cancelled') echo 'disabled'; ?>>
        <?php echo h($e['title']); ?> — <?php echo h($e['start_at']); ?> (cap: <?php echo (int)$e['capacity']; ?>)
        </option>
      <?php endforeach; ?>
    </select>
  </div>
  <br>
  <div class="mb-2"><input name="name" class="form-control" placeholder="Your name" value="<?php echo h($_POST['name'] ?? ''); ?>"></div>
  <br>
  <div class="mb-2"><input name="email" class="form-control" placeholder="Email" value="<?php echo h($_POST['email'] ?? ''); ?>"></div>
  <br>
  <div><button class="btn btn-primary">Register</button></div>
</form></div></body></html>