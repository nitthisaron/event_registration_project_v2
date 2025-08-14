<?php
require_once __DIR__ . '/../src/bootstrap.php';
$totalEvents = $db->query('SELECT COUNT(*) FROM events')->fetchColumn();
$upcoming = $db->query("SELECT COUNT(*) FROM events WHERE datetime(start_at) > datetime('now') AND status='active'")->fetchColumn();
$cancelled = $db->query("SELECT COUNT(*) FROM events WHERE status='cancelled'")->fetchColumn();
$totalRegs = $db->query('SELECT COUNT(*) FROM registrations')->fetchColumn();
$topEvent = $db->query('SELECT e.title, COUNT(r.id) as cnt FROM events e LEFT JOIN registrations r ON e.id=r.event_id GROUP BY e.id ORDER BY cnt DESC LIMIT 1')->fetch(PDO::FETCH_ASSOC);
function h($s){ return htmlspecialchars($s); }
?>
<!doctype html><html><head><meta charset="utf-8"><title>Stats</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body style="background-color:#001219" class="p-3"><div class="container"><a href="index.php" class="btn btn-danger">&laquo; Back</a><h1 style="color:#6b7c93">Statistics</h1>
<div class="row text-center mb-4">
  <div class="col-md-3">
    <div class="p-3 rounded shadow-sm" style="background:#e8f5e9;">
      <h4 class="fw-bold text-success"><?php echo $totalEvents; ?></h4>
      <p class="mb-0">Total Events</p>
    </div>
  </div>
  <div class="col-md-3">
    <div class="p-3 rounded shadow-sm" style="background:#e3f2fd;">
      <h4 class="fw-bold text-primary"><?php echo $upcoming; ?></h4>
      <p class="mb-0">Upcoming Events</p>
    </div>
  </div>
  <div class="col-md-3">
    <div class="p-3 rounded shadow-sm" style="background:#fff3e0;">
      <h4 class="fw-bold text-warning"><?php echo $cancelled; ?></h4>
      <p class="mb-0">Cancelled</p>
    </div>
  </div>
  <div class="col-md-3">
    <div class="p-3 rounded shadow-sm" style="background:#fce4ec;">
      <h4 class="fw-bold text-danger"><?php echo $totalRegs; ?></h4>
      <p class="mb-0">Registrations</p>
    </div>
  </div>
</div>

<div class="card p-3 mb-4">
  <h5 class="text-center">Event Overview</h5>
  <canvas id="eventChart" height="100"></canvas>
</div>

<div class="card p-3">
  <h5 class="text-center">Most Popular Event</h5>
  <p class="text-center fw-bold text-success"><?php echo h($topEvent['title'] ?? '-'); ?> (<?php echo $topEvent['cnt'] ?? 0; ?> registrations)</p>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('eventChart').getContext('2d');
new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['Upcoming', 'Cancelled', 'Completed'],
        datasets: [{
            data: [
                <?php echo $upcoming; ?>,
                <?php echo $cancelled; ?>,
                <?php echo ($totalEvents - $upcoming - $cancelled); ?>
            ],
            backgroundColor: ['#4caf50', '#ff9800', '#2196f3'],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom' }
        }
    }
});
</script>
</div></body></html>