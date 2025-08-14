<?php
require_once __DIR__ . '/../src/bootstrap.php';
$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: index.php'); exit; }
$ev = $db->prepare('SELECT * FROM events WHERE id = :id');
$ev->execute([':id'=>$id]);
$event = $ev->fetch(PDO::FETCH_ASSOC);
if (!$event) { header('Location: index.php'); exit; }
$regStmt = $db->prepare('SELECT * FROM registrations WHERE event_id = :id ORDER BY created_at DESC');
$regStmt->execute([':id'=>$id]);
$regs = $regStmt->fetchAll(PDO::FETCH_ASSOC);
$countStmt = $db->prepare('SELECT COUNT(*) FROM registrations WHERE event_id = :id');
$countStmt->execute([':id'=>$id]);
$regCount = (int)$countStmt->fetchColumn();
$canRegister = ($event['status'] !== 'cancelled') && ($regCount < (int)$event['capacity']) && (strtotime($event['start_at']) > time());
$errors=[]; $success='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $name = trim($_POST['name'] ?? ''); $email = trim($_POST['email'] ?? '');
    if ($name==='') $errors[]='Name required';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[]='Valid email required';
    $countStmt->execute([':id'=>$id]); $regCount = (int)$countStmt->fetchColumn();
    if ($event['status']==='cancelled') $errors[]='Event is cancelled. Registrations blocked.';
    if ($regCount >= (int)$event['capacity']) $errors[]='Event is full.';
    $dupStmt = $db->prepare('SELECT COUNT(*) FROM registrations WHERE event_id = :id AND LOWER(email)=LOWER(:email)');
    $dupStmt->execute([':id'=>$id, ':email'=>$email]);
    if ($dupStmt->fetchColumn() > 0) $errors[]='This email is already registered for this event.';
    if (!$errors) {
        $ins = $db->prepare('INSERT INTO registrations (event_id, name, email) VALUES (:id,:name,:email)');
        $ins->execute([':id'=>$id, ':name'=>$name, ':email'=>$email]);
        $success = 'Registered successfully.';
        $regStmt->execute([':id'=>$id]); $regs = $regStmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
function h($s){ return htmlspecialchars($s); }
?>
<!doctype html><html><head><meta charset="utf-8"><title><?php echo h($event['title']); ?></title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css" />
<!--<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">--></head><body class="p-3">
<div class="container"><a href="index.php" class="btn btn-primary btn-back">&laquo; Back</a>
  <h1><?php echo h($event['title']); ?> <?php if($event['status']==='cancelled') echo '<span class="badge bg-danger">Cancelled</span>'; ?></h1>
  <p><?php echo nl2br(h($event['description'])); ?></p>
  <p>Start: <?php echo h($event['start_at']); ?> | End: <?php echo h($event['end_at']); ?> | Capacity: <?php echo (int)$event['capacity']; ?></p>
  <p>Registered: <?php echo $regCount; ?></p>
  <?php if($success): ?><div class="alert alert-success"><?php echo h($success); ?></div><?php endif; ?>
  <?php if($errors): ?><div class="alert alert-danger"><ul><?php foreach($errors as $err) echo '<li>'.h($err).'</li>'; ?></ul></div><?php endif; ?>
  <?php if($canRegister): ?>
    <h4>Register</h4>
    <form method="post" class="mb-3">
      <div class="mb-2"><input name="name" class="form-control" placeholder="Name" value="<?php echo h($_POST['name'] ?? ''); ?>"></div>
      <br>
      <div class="mb-2"><input name="email" class="form-control" placeholder="Email" value="<?php echo h($_POST['email'] ?? ''); ?>"></div>
    <br> 
      <div><button class="btn btn-primary">Register</button></div>
    </form>
  <?php else: ?>
    <div class="alert alert-warning">Registration is closed for this event (either full, cancelled, or event started).</div>
  <?php endif; ?>
  <h4>Registrations</h4>
  <ul class="list-group mb-3"><?php foreach($regs as $r): ?>
    <li class="list-group-item"><?php echo h($r['name']); ?> — 
    <?php echo h($r['email']); ?> <small class="text-muted">at <?php echo h($r['created_at']); ?></small></li>
  <?php endforeach; ?></ul>
  <?php if($event['status']!=='cancelled'): ?>
   
   <!-- <form method="post" action="cancel_event.php" onsubmit="return confirm('Cancel event?');">
      <input type="hidden" name="id" value="<?php echo $event['id']; ?>">
      <button style ="background-color:red" class="btn btn-danger">Cancel Event</button>
    </form>--<form method="POST" action="cancel_event.php" style="display:inline;">
  <input type="hidden" name="id" value="<?= $eventId ?>">
  <button type="submit" class="btn-cancel">Cancel Event</button>
</form>-->
<form method="POST" action="cancel_event.php" style="display:inline;">
  <input type="hidden" name="id" value="<?= $eventId ?>">
  <button type="submit" class="btn-cancel">Cancel Event</button>
</form>


    
  <?php endif; ?>
</div></body></html>