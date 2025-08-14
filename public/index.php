<?php
require_once __DIR__ . '/../src/bootstrap.php';
$page = isset($_GET['page']) ? max(1,(int)$_GET['page']) : 1;
$perPage = 5;
$search = trim($_GET['q'] ?? '');
$filter = $_GET['filter'] ?? 'all';
$sort = $_GET['sort'] ?? 'start_at';
$dir = ($_GET['dir'] ?? 'asc') === 'asc' ? 'ASC' : 'DESC';
$params = []; $where = [];
if ($filter === 'upcoming') { $where[] = "datetime(start_at) > datetime('now') AND status='active'"; }
elseif ($filter === 'past') { $where[] = "datetime(end_at) < datetime('now')"; }
elseif ($filter === 'cancelled') { $where[] = "status = 'cancelled'"; }
if ($search !== '') { $where[] = "(title LIKE :q OR description LIKE :q)"; $params[':q'] = "%$search%"; }
$whereSql = count($where) ? 'WHERE ' . implode(' AND ', $where) : '';
$totalStmt = $db->prepare("SELECT COUNT(*) as cnt FROM events $whereSql");
$totalStmt->execute($params);
$total = $totalStmt->fetchColumn();
$offset = ($page-1)*$perPage;
$listStmt = $db->prepare("SELECT * FROM events $whereSql ORDER BY $sort $dir LIMIT :limit OFFSET :offset");
foreach ($params as $k=>$v) $listStmt->bindValue($k,$v);
$listStmt->bindValue(':limit',$perPage,PDO::PARAM_INT);
$listStmt->bindValue(':offset',$offset,PDO::PARAM_INT);
$listStmt->execute();
$events = $listStmt->fetchAll(PDO::FETCH_ASSOC);
function h($s){ return htmlspecialchars($s); }
?>
<!doctype html><html><head><meta charset="utf-8"><title >Events</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body style ="background-color:#001219"class="p-3" >
<!-- HERO SECTION: OUTSIDE THE EVENTS CARDS -->
<div style="
    background: linear-gradient(135deg, rgba(0,0,0,0.4), rgba(0,0,0,0.2)),
                url('https://images.unsplash.com/photo-1564869737546-31efb6a0f049?auto=format&fit=crop&w=1470&q=80');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    padding: 120px 0;
    color: white;
    text-align: center;
">
    <div style="max-width: 700px; margin: 0 auto;">
        <h1 class="fw-bold mb-3">Empower Your Event Growth</h1>
        <p class="lead mb-4">
            With our event registration platform, you can bring convenience to all formats of events. 
            Capture valuable data and deploy easy check-ins with self-check-in kiosks and volunteer-based services 
            to maximize the success and revenue of your events.
        </p>
        <a class="btn btn-primary btn-lg me-2" href="create_event.php">Create Event</a>
        <a class="btn btn-outline-light btn-lg" href="register.php">Register Attendee</a>
    </div>
</div>


<div class="container">
  
  <div class="d-flex justify-content-between align-items-center mb-3">  
  <h1>Events</h1>
    <div><a class="btn btn-primary" href="create_event.php">Create Event</a>
    <a class="btn btn-success" href="register.php">Register Attendee</a>  
    <a class="btn btn-primary" href="stats.php">Stats</a></div></div>
  <form class="row g-2 mb-3" method="get">
    <br>
    <div class="col-md-4"><input name="q" value="<?php echo h($search); ?>" class="form-control" placeholder="Search"></div>
   <br>
    <div class="col-md-2"><select name="filter" class="form-select">
      <option value="all" <?php if($filter==='all') echo 'selected'; ?>>All</option>
      <option value="upcoming" <?php if($filter==='upcoming') echo 'selected'; ?>>Upcoming</option>
      <option value="past" <?php if($filter==='past') echo 'selected'; ?>>Past</option>
      <option value="cancelled" <?php if($filter==='cancelled') echo 'selected'; ?>>Cancelled</option>
    </select></div>
    <div class="col-md-2"><select name="sort" class="form-select">
      <option value="start_at" <?php if($sort==='start_at') echo 'selected'; ?>>Start Date</option>
      <option value="title" <?php if($sort==='title') echo 'selected'; ?>>Title</option>
    </select></div>
    <div class="col-md-1"><select name="dir" class="form-select">
      <option value="asc" <?php if($dir==='ASC') echo 'selected'; ?>>Asc</option>
      <option value="desc" <?php if($dir==='DESC') echo 'selected'; ?>>Desc</option>
    </select></div>
    <br>
    <div class="col-md-1"><button class="btn btn-secondary">Apply</button></div>
  </form>
  <div class="list-group">
    <?php foreach($events as $e): ?>
      <div class="list-group-item">
        <div class="d-flex justify-content-between">
          <div>
            <h5><?php echo h($e['title']); ?> <?php if($e['status']==='cancelled') echo '<span class="badge bg-danger">Cancelled</span>'; ?></h5>
            <div><?php echo nl2br(h($e['description'])); ?></div>
            <small>Start: <?php echo h($e['start_at']); ?> | Capacity: <?php echo (int)$e['capacity']; ?></small>
          </div>
          <div class="text-end">
            <a class="btn btn-sm btn-outline-primary" href="view_event.php?id=<?php echo $e['id']; ?>">View</a>
            <a class="btn btn-sm btn-outline-success" href="register.php?event_id=<?php echo $e['id']; ?>">Register</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
  <nav class="mt-3"><ul class="pagination">
  <?php $pages = max(1, ceil($total / $perPage));
    for($p=1;$p<=$pages;$p++):
      $qs = http_build_query(array_merge($_GET, ['page'=>$p]));
  ?>
    <li class="page-item <?php if($p==$page) echo 'active'; ?>"><a class="page-link" href="?<?php echo $qs; ?>"><?php echo $p; ?></a></li>
  <?php endfor; ?>
  </ul></nav>
</div></body></html>