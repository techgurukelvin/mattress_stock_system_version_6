<?php
session_start();
if (!isset($_SESSION["username"]) || !isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

require_once "config.php";

// Stats
$totalStock = $mysqli->query("SELECT SUM(quantity) AS total FROM stock")->fetch_assoc()["total"] ?? 0;
$lowStock   = $mysqli->query("SELECT COUNT(*) AS low FROM stock WHERE quantity < 5")->fetch_assoc()["low"] ?? 0;
$newToday   = $mysqli->query("SELECT COUNT(*) AS newToday FROM stock WHERE DATE(created_at) = CURDATE()")->fetch_assoc()["newToday"] ?? 0;

// Stock trends (last 7 days)
$trendData = [];
$result = $mysqli->query("
    SELECT DATE(created_at) as date, SUM(quantity) as qty
    FROM stock
    WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
    GROUP BY DATE(created_at)
    ORDER BY date ASC
");
while ($row = $result->fetch_assoc()) {
    $trendData[$row['date']] = $row['qty'];
}
$dates = [];
$quantities = [];
for ($i=6; $i>=0; $i--) {
    $date = date("Y-m-d", strtotime("-$i days"));
    $dates[] = $date;
    $quantities[] = $trendData[$date] ?? 0;
}

// Stock by brand
$brandLabels = [];
$brandValues = [];
$res2 = $mysqli->query("SELECT brand, SUM(quantity) as qty FROM stock GROUP BY brand");
while ($row = $res2->fetch_assoc()) {
    $brandLabels[] = $row['brand'];
    $brandValues[] = $row['qty'];
}

// Stock Overview (combine stock, out, return)
$categoryData = $mysqli->query("
    SELECT 
        s.dimension,
        s.quality,
        s.brand,
        SUM(s.quantity) AS total_stock,
        COALESCE(SUM(so.quantity_out), 0) AS total_out,
        COALESCE(SUM(sr.quantity_return), 0) AS total_return,
        (SUM(s.quantity) - COALESCE(SUM(so.quantity_out), 0) + COALESCE(SUM(sr.quantity_return), 0)) AS available_stock
    FROM stock s
    LEFT JOIN stock_out so ON s.dimension = so.dimension AND s.quality = so.quality AND s.brand = so.brand
    LEFT JOIN stock_return sr ON s.dimension = sr.dimension AND s.quality = sr.quality AND s.brand = sr.brand
    GROUP BY s.dimension, s.quality, s.brand
    ORDER BY s.brand, s.dimension, s.quality
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard | Mattress Stock System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
body { background-color: #f4f6f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
.sidebar { height: 100vh; background: #1e293b; color: #fff; padding: 20px; position: fixed; width: 250px; }
.sidebar .brand { font-size: 22px; font-weight: bold; margin-bottom: 30px; }
.sidebar a { color: #cbd5e1; text-decoration: none; display: block; padding: 10px 15px; border-radius: 8px; margin-bottom: 10px; transition: background 0.3s; }
.sidebar a:hover { background: #334155; color: #fff; }
.main { margin-left: 260px; padding: 30px; }
.card { border: none; border-radius: 15px; box-shadow: 0px 3px 10px rgba(0,0,0,0.08); transition: transform 0.2s; }
.card:hover { transform: translateY(-4px); }
.stats-card { display: flex; align-items: center; justify-content: space-between; padding: 20px; color: #fff; border-radius: 15px; box-shadow: 0 3px 8px rgba(0,0,0,0.1); }
.stats-card i { font-size: 2.5rem; opacity: 0.8; }
.search-box input { border-radius: 50px; padding: 12px 20px; }
.navbar { border-radius: 12px; }
.table-hover tbody tr:hover { cursor: pointer; background-color: #e2e8f0; }
</style>
</head>
<body>

<div class="sidebar">
  <div class="brand"><i class="fas fa-bed"></i> Mattress Stock</div>
  <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
  <a href="view_stock.php"><i class="fas fa-box"></i> Stock</a>
  <a href="add_stock.php"><i class="fas fa-plus-circle"></i> Add Stock</a>
  <a href="stock_out.php"><i class="fas fa-arrow-up"></i> Stock Out</a>
  <a href="stock_return.php"><i class="fas fa-undo"></i> Stock Return</a>
  <a href="report.php"><i class="fas fa-chart-line"></i> Reports</a>
  <a href="logout.php" class="text-danger"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<div class="main">
  <nav class="navbar navbar-light bg-white shadow-sm mb-4 px-3">
    <span class="navbar-text">
      Welcome, <strong><?php echo htmlspecialchars($_SESSION["username"]); ?></strong> 👋
    </span>
    <form class="d-flex search-box">
      <input type="text" id="search" class="form-control" placeholder="Search..." onkeyup="autoSearch()">
    </form>
  </nav>

  <!-- Stats -->
  <div class="row g-4 mb-4">
    <div class="col-md-4">
      <div class="stats-card bg-primary">
        <div><h5>Total Stock</h5><h3><?php echo $totalStock; ?></h3></div>
        <i class="fas fa-boxes"></i>
      </div>
    </div>
    <div class="col-md-4">
      <div class="stats-card bg-danger">
        <div><h5>Low Stock</h5><h3><?php echo $lowStock; ?></h3></div>
        <i class="fas fa-exclamation-triangle"></i>
      </div>
    </div>
    <div class="col-md-4">
      <div class="stats-card bg-success">
        <div><h5>New Today</h5><h3><?php echo $newToday; ?></h3></div>
        <i class="fas fa-calendar-day"></i>
      </div>
    </div>
  </div>

  <!-- Navigation Cards -->
  <div class="row g-4 mb-4">
    <div class="col-md-3">
      <div class="card text-center p-4">
        <i class="fas fa-box fa-3x text-primary mb-3"></i>
        <h5>View Stock</h5>
        <p>Manage mattress stock records</p>
        <a href="view_stock.php" class="btn btn-outline-primary">Go</a>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-center p-4">
        <i class="fas fa-plus-circle fa-3x text-success mb-3"></i>
        <h5>Add Stock</h5>
        <p>Insert new mattress entries</p>
        <a href="add_stock.php" class="btn btn-outline-success">Go</a>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-center p-4">
        <i class="fas fa-arrow-up fa-3x text-danger mb-3"></i>
        <h5>Stock Out</h5>
        <p>Record mattresses going out</p>
        <a href="stock_out.php" class="btn btn-outline-danger">Go</a>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-center p-4">
        <i class="fas fa-undo fa-3x text-warning mb-3"></i>
        <h5>Stock Return</h5>
        <p>Record returned mattresses</p>
        <a href="stock_return.php" class="btn btn-outline-warning">Go</a>
      </div>
    </div>
  </div>

  <!-- Charts -->
  <div class="row g-4 mb-4">
    <div class="col-md-8">
      <div class="card p-3">
        <h5 class="mb-3">📈 Stock Trends (Last 7 Days)</h5>
        <canvas id="trendChart"></canvas>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card p-3">
        <h5 class="mb-3">🥧 Stock by Brand</h5>
        <canvas id="brandChart"></canvas>
      </div>
    </div>
  </div>

  <!-- Stock Overview Table -->
  <div class="card p-3 mt-4">
    <h5 class="mb-3">📦 Stock Overview </h5>
    <div class="table-responsive">
      <table class="table table-bordered table-hover align-middle">
        <thead class="table-dark">
          <tr>
            <th>Dimension</th>
            <th>Quality</th>
            <th>Brand</th>
            <th>Total Stock(In)</th>
            <th>Stock Out</th>
            <th>Stock Returned</th>
            <th>Available Stock</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $categoryData->fetch_assoc()): ?>
          <tr data-id="<?php echo htmlspecialchars($row['dimension'].'-'.$row['quality'].'-'.$row['brand']); ?>">
            <td><?php echo htmlspecialchars($row['dimension']); ?></td>
            <td><?php echo htmlspecialchars($row['quality']); ?></td>
            <td><?php echo htmlspecialchars($row['brand']); ?></td>
            <td><span class="badge bg-primary"><?php echo $row['total_stock']; ?></span></td>
            <td><span class="badge bg-danger"><?php echo $row['total_out']; ?></span></td>
            <td><span class="badge bg-warning text-dark"><?php echo $row['total_return']; ?></span></td>
            <td><span class="badge bg-success"><?php echo $row['available_stock']; ?></span></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>

<script>
// Search filter
function autoSearch() {
  let query = document.getElementById("search").value.toLowerCase();
  document.querySelectorAll("table tbody tr").forEach(row => {
    let text = row.innerText.toLowerCase();
    row.style.display = text.includes(query) ? "" : "none";
  });
}

// Charts
const ctx1 = document.getElementById('trendChart').getContext('2d');
new Chart(ctx1, {
  type: 'line',
  data: { labels: <?php echo json_encode($dates); ?>, datasets: [{ label: 'Stock Quantity', data: <?php echo json_encode($quantities); ?>, borderColor: '#007bff', backgroundColor: 'rgba(0,123,255,0.2)', tension: 0.3, fill: true }] },
  options: { responsive: true, plugins: { legend: { display: false } } }
});
const ctx2 = document.getElementById('brandChart').getContext('2d');
new Chart(ctx2, {
  type: 'pie',
  data: { labels: <?php echo json_encode($brandLabels); ?>, datasets: [{ data: <?php echo json_encode($brandValues); ?>, backgroundColor: ['#0d6efd','#198754','#ffc107','#dc3545','#6f42c1','#20c997'] }] },
  options: { responsive: true }
});
</script>

</body>
</html>