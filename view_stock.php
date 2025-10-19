<?php
session_start();
if (!isset($_SESSION["username"]) || !isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

require_once "config.php";

// Fetch all stock grouped by category
$sql = "SELECT * FROM stock ORDER BY dimension, brand, quality";
$result = $mysqli->query($sql);
$stockData = [];
while ($row = $result->fetch_assoc()) {
    $stockData[$row['dimension']][$row['brand']][$row['quality']][] = $row;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Mattress Stock</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: url('assets/bg.jpg') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            position: relative;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.7);
            z-index: 0;
        }
        .content {
            position: relative;
            z-index: 1;
        }
        .category-card {
            border-radius: 15px;
            box-shadow: 0px 4px 12px rgba(0,0,0,0.2);
            background: #fff;
            margin-bottom: 30px;
        }
        .category-card h4 {
            background: #0d6efd;
            color: #fff;
            padding: 12px;
            border-radius: 15px 15px 0 0;
        }
        table {
            margin-bottom: 0;
        }
        th {
            background: #f8f9fa;
        }
        .btn-sm {
            padding: 4px 10px;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#">🛏 Mattress Stock System</a>
    <div class="d-flex">
      <span class="navbar-text text-white me-3">
        Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?> 👋
      </span>
      <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>
  </div>
</nav>

<div class="container content mt-5">
    <h2 class="text-white mb-4">📦 Stock by Category</h2>

    <?php foreach ($stockData as $dimension => $brands): ?>
        <div class="category-card">
            <h4>📏 Dimension: <?php echo htmlspecialchars($dimension); ?></h4>
            <div class="card-body">
                <?php foreach ($brands as $brand => $qualities): ?>
                    <h5 class="mt-3 text-primary">🏷 Brand: <?php echo htmlspecialchars($brand); ?></h5>
                    <?php foreach ($qualities as $quality => $items): ?>
                        <h6 class="mt-2 text-success">⭐ Quality: <?php echo htmlspecialchars($quality); ?></h6>
                        <table class="table table-bordered table-striped align-middle">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Dimension</th>
                                    <th>Brand</th>
                                    <th>Quality</th>
                                    <th>Quantity</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $row): ?>
                                    <tr>
                                        <td><?php echo $row['id']; ?></td>
                                        <td><?php echo htmlspecialchars($row['dimension']); ?></td>
                                        <td><?php echo htmlspecialchars($row['brand']); ?></td>
                                        <td><?php echo htmlspecialchars($row['quality']); ?></td>
                                        <td><?php echo htmlspecialchars($row['quantity']); ?></td>
<td>
    <a href="edit_stock.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">
        View / Edit
    </a>
    <a href="delete_stock.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
</td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>
</body>
</html>