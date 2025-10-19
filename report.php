<?php 
session_start();
if (!isset($_SESSION["username"]) || !isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

require_once "config.php";

// Get filter option and export request
$filter = $_GET['filter'] ?? 'all';
$export = isset($_GET['export']) ? true : false;

// Detect current folder dynamically
$currentFolder = dirname($_SERVER['PHP_SELF']);

// Build date condition and title
$dateCondition = "";
$title = "📊 All Stock Overview";

if ($filter === 'day') {
    $dateCondition = "WHERE DATE(s.created_at) = CURDATE()";
    $title = "📅 Today's Stock Overview";
} elseif ($filter === 'week') {
    $dateCondition = "WHERE YEARWEEK(s.created_at, 1) = YEARWEEK(CURDATE(), 1)";
    $title = "📅 This Week's Stock Overview";
} elseif ($filter === 'month') {
    $dateCondition = "WHERE YEAR(s.created_at) = YEAR(CURDATE()) AND MONTH(s.created_at) = MONTH(CURDATE())";
    $title = "📅 This Month's Stock Overview";
}

// Fetch combined stock overview
$sql = "
    SELECT 
        s.dimension,
        s.quality,
        s.brand,
        SUM(s.quantity) AS total_stock,
        COALESCE(SUM(so.quantity_out), 0) AS total_out,
        COALESCE(SUM(sr.quantity_return), 0) AS total_return,
        (SUM(s.quantity) - COALESCE(SUM(so.quantity_out), 0) + COALESCE(SUM(sr.quantity_return), 0)) AS available_stock
    FROM stock s
    LEFT JOIN stock_out so 
        ON s.dimension = so.dimension 
        AND s.quality = so.quality 
        AND s.brand = so.brand
    LEFT JOIN stock_return sr 
        ON s.dimension = sr.dimension 
        AND s.quality = sr.quality 
        AND s.brand = sr.brand
    $dateCondition
    GROUP BY s.dimension, s.quality, s.brand
    ORDER BY s.brand, s.dimension, s.quality
";

$result = $mysqli->query($sql);
if (!$result) die("Query failed: ".$mysqli->error);

// Store rows and calculate totals
$total_stock_sum = $total_out_sum = $total_return_sum = $available_stock_sum = 0;
$allRows = [];
while ($row = $result->fetch_assoc()) {
    $total_stock_sum += $row['total_stock'];
    $total_out_sum += $row['total_out'];
    $total_return_sum += $row['total_return'];
    $available_stock_sum += $row['available_stock'];
    $allRows[] = $row;
}

// If export requested, generate Excel
if ($export) {
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=stock_overview_".date('Ymd_His').".xls");
    header("Pragma: no-cache");
    header("Expires: 0");

    echo "Dimension\tQuality\tBrand\tTotal Stock\tTotal Out\tTotal Return\tAvailable Stock\n";
    foreach ($allRows as $row) {
        echo $row['dimension']."\t".$row['quality']."\t".$row['brand']."\t".
             $row['total_stock']."\t".$row['total_out']."\t".$row['total_return']."\t".
             $row['available_stock']."\n";
    }
    echo "Totals\t\t\t$total_stock_sum\t$total_out_sum\t$total_return_sum\t$available_stock_sum\n";
    exit();
}

// Last update
$lastUpdateRow = $mysqli->query("SELECT MAX(created_at) AS last_update FROM stock")->fetch_assoc();
$last_update = $lastUpdateRow['last_update'] ?? '';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Stock Overview</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .card { border-radius: 12px; }
        .table-hover tbody tr:hover { background-color: #f1f1f1; }
        .badge { font-size: 0.9rem; }
        .table-responsive { max-height: 600px; overflow-y: auto; }
        .filter-btns a { margin-right: 5px; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="#">🛏 Mattress Stock System</a>
        <div class="d-flex">
            <span class="navbar-text text-white me-3">Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?> 👋</span>
            <a href="<?php echo $currentFolder; ?>/logout.php" class="btn btn-danger">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><?php echo $title; ?></h5>
            <div class="filter-btns">
                <a href="<?php echo $currentFolder; ?>/report.php?filter=day" class="btn btn-light btn-sm">Today</a>
                <a href="<?php echo $currentFolder; ?>/report.php?filter=week" class="btn btn-light btn-sm">This Week</a>
                <a href="<?php echo $currentFolder; ?>/report.php?filter=month" class="btn btn-light btn-sm">This Month</a>
                <a href="<?php echo $currentFolder; ?>/report.php?filter=all" class="btn btn-light btn-sm">All</a>
                <a href="<?php echo $currentFolder; ?>/report.php?filter=<?php echo $filter; ?>&export=1" class="btn btn-success btn-sm">⬇ Export Excel</a>
            </div>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Dimension</th>
                        <th>Quality</th>
                        <th>Brand</th>
                        <th>Total Stock</th>
                        <th>Total Out</th>
                        <th>Total Return</th>
                        <th>Available Stock</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($allRows)): ?>
                        <?php foreach ($allRows as $row): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['dimension']); ?></td>
                                <td><?php echo htmlspecialchars($row['quality']); ?></td>
                                <td><?php echo htmlspecialchars($row['brand']); ?></td>
                                <td><span class="badge bg-success"><?php echo $row['total_stock']; ?></span></td>
                                <td><span class="badge bg-danger"><?php echo $row['total_out']; ?></span></td>
                                <td><span class="badge bg-warning text-dark"><?php echo $row['total_return']; ?></span></td>
                                <td>
                                    <span class="badge <?php echo ($row['available_stock'] < 20) ? 'bg-danger' : 'bg-primary'; ?>">
                                        <?php echo $row['available_stock']; ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <tr class="table-secondary fw-bold">
                            <td colspan="3" class="text-center">Totals</td>
                            <td><span class="badge bg-success"><?php echo $total_stock_sum; ?></span></td>
                            <td><span class="badge bg-danger"><?php echo $total_out_sum; ?></span></td>
                            <td><span class="badge bg-warning text-dark"><?php echo $total_return_sum; ?></span></td>
                            <td><span class="badge bg-primary"><?php echo $available_stock_sum; ?></span></td>
                        </tr>
                    <?php else: ?>
                        <tr><td colspan="7" class="text-center">No records found</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
            <div class="text-end text-muted mt-2">Last updated: <?php echo date("Y-m-d H:i", strtotime($last_update)); ?></div>
        </div>
    </div>

    <div class="mt-3 text-center">
        <a href="<?php echo $currentFolder; ?>/dashboard.php" class="btn btn-secondary">⬅ Back to Dashboard</a>
    </div>
</div>
</body>
</html>
