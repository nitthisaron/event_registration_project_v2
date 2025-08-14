<?php
require_once __DIR__ . '/../src/bootstrap.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $start_at = trim($_POST['start_at'] ?? '');
    $end_at = trim($_POST['end_at'] ?? '');
    $capacity = (int)($_POST['capacity'] ?? 0);
    if ($title === '') $errors[] = 'Title required';
    if ($start_at === '' || $end_at === '') $errors[] = 'Start and end required';
    if (strtotime($start_at) === false || strtotime($end_at) === false) $errors[] = 'Invalid date format';
    if (strtotime($start_at) <= time()) $errors[] = 'Start time must be in the future';
    if (strtotime($end_at) <= strtotime($start_at)) $errors[] = 'End time must be after start time';
    if ($capacity <= 0) $errors[] = 'Capacity must be at least 1';
    if (!$errors) {
        $stmt = $db->prepare('INSERT INTO events (title, description, start_at, end_at, capacity, status) VALUES (:t,:d,:s,:e,:c,"active")');
        $stmt->execute([':t'=>$title,':d'=>$description,':s'=>$start_at,':e'=>$end_at,':c'=>$capacity]);
        header('Location: index.php');
        exit;
    }
}
function h($s){ return htmlspecialchars($s); }
  $tomorrowDate = date('Y-m-d', strtotime('+1 day'));
  $minDateTime = $tomorrowDate . 'T00:00';
  $maxDateTime = $tomorrowDate . 'T23:59';

?>
<!doctype html><html><head><meta charset="utf-8"><title>Create Event</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css" />

<!--<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head>-->
<body class="p-3"><div class="container">
  <a href="index.php" class="btn btn-primary btn-back">&laquo; Back</a>
<h1>Create Event</h1>


<?php if($errors): ?><div class="alert alert-danger"><ul><?php foreach($errors as $err) echo '<li>'.h($err).'</li>'; ?></ul></div><?php endif; ?>
<form method="post">
  <div class="mb-2"><input name="title" value="<?php echo h($_POST['title'] ?? ''); ?>" class="form-control" placeholder="Title"></div>
  <br>
  <div class="mb-2"><textarea name="description" class="form-control" placeholder="Description"><?php echo h($_POST['description'] ?? ''); ?></textarea></div>
<?php
$tomorrowDate = date('Y-m-d', strtotime('+1 day'));
 $minDateTime = $tomorrowDate . 'T00:00';
  $maxDateTime = $tomorrowDate . 'T23:59';
?>
<div class="mb-2">
  <label>Start Date & Time</label>
  <input
    type="datetime-local"
    id="startDate"
    name="start_at"
    value="<?php echo isset($_POST['start_at']) ? date('Y-m-d\TH:i', strtotime($_POST['start_at'])) : ''; ?>"
    class="form-control"
  >
</div>

<div class="mb-2">
  <label>End Date & Time</label>
  <input
    type="datetime-local"
    id="endDate"
    name="end_at"
    value="<?php echo isset($_POST['end_at']) ? date('Y-m-d\TH:i', strtotime($_POST['end_at'])) : ''; ?>"
    class="form-control"
  >
</div>

<script>
  // Run after inputs exist
  const today = new Date();
  const tomorrow = new Date(today);
  tomorrow.setDate(tomorrow.getDate() + 1);

  const tomorrowStr = tomorrow.toISOString().split("T")[0];

  const startInput = document.getElementById("startDate");
  const endInput = document.getElementById("endDate");

  // Set min date as tomorrow
  startInput.min = tomorrowStr + "T00:00";
  endInput.min = tomorrowStr + "T00:00";

  // Make end date dependent on start date
  startInput.addEventListener("change", () => {
    endInput.min = startInput.value || tomorrowStr + "T00:00";
  });
</script>

<br>
<div class="mb-2"><input name="capacity" value="<?php echo h($_POST['capacity'] ?? ''); ?>" class="form-control" placeholder="Capacity"></div>
  <br>
  <div><button class="btn btn-primary">Create</button> <a class="btn btn-secondary" href="index.php">Cancel</a></div>
</form></div></body></html>