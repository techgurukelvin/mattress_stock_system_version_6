<?php
// Show all errors during development (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// Redirect if user not logged in
if (!isset($_SESSION["username"]) || !isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

require_once "config.php";

// Fetch stock records
$sql = "SELECT s.id, s.dimension, s.brand, s.quality, s.quantity, 
               s.action_type, s.created_at, u.username
        FROM stock s
        JOIN users u ON s.user_id = u.id
        ORDER BY s.created_at DESC";

$result = $mysqli->query($sql);

// Handle query errors
if (!$result) {
    die("<div style='margin:50px auto;max-width:600px;' class='alert alert-danger'>
            <strong>Error:</strong> Failed to load stock records. 
            <br><small>" . htmlspecialchars($mysqli->error) . "</small>
         </div>");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Stock Records | Mattress Stock System</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- ✅ Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- ✅ Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <!-- ✅ Custom Styling -->
  <style>
    body {
      background-color: #f4f6f9;
      font-family: "Segoe UI", sans-serif;
    }
    .navbar-brand {
      font-weight: 600;
      letter-spacing: 0.5px;
    }
    .card {
      border: none;
      border-radius: 15px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .card-header {
      border-top-left-radius: 15px !important;
      border-top-right-radius: 15px !important;
    }
    table {
      border-radius: 12px;
      overflow: hidden;
    }
    .table-dark th {
      background-color: #0d6efd !important;
    }
    .badge {
      font-size: 0.85rem;
      padding: 8px 10px;
      border-radius: 8px;
    }
    footer {
      margin-top: 50px;
      text-align: center;
      color: #777;
      font-size: 0.9rem;
    }
  </style>
</head>
<body>

<!-- ✅ Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
  <div class="container-fluid px-4">
    <a class="navbar-brand" href="dashboard.php">
      🛏️ Mattress Stock System
    </a>
    <div class="d-flex align-items-center">
      <span class="navbar-text text-white me-3">
        Welcome, <strong><?php echo htmlspecialchars($_SESSION["username"]); ?></strong> 👋
      </span>
      <a href="logout.php" class="btn btn-light btn-sm">
        <i class="fa-solid fa-right-from-bracket"></i> Logout
      </a>
    </div>
  </div>
</nav>

<div class="container mt-5 mb-5">

  <!-- ✅ Success Alert -->
  <?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
      ✅ Record saved successfully!
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <!-- ✅ Stock Records Table -->
  <div class="card shadow-lg">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
      <h5 class="mb-0"><i class="fa-solid fa-boxes-stacked"></i> Stock Records</h5>
      <a href="dashboard.php" class="btn btn-light btn-sm">
        <i class="fa-solid fa-arrow-left"></i> Back
      </a>
    </div>
    <div class="card-body table-responsive">
      <table class="table table-striped align-middle text-center">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Dimension</th>
            <th>Brand</th>
            <th>Quality</th>
            <th>Quantity</th>
            <th>Action</th>
            <th>User</th>
            <th>Date</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
              <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['dimension']); ?></td>
                <td><?php echo htmlspecialchars($row['brand']); ?></td>
                <td><?php echo htmlspecialchars($row['quality']); ?></td>
                <td><?php echo (int)$row['quantity']; ?></td>
                <td>
                  <?php if ($row['action_type'] === 'Added'): ?>
                    <span class="badge bg-success"><i class="fa-solid fa-circle-plus"></i> Added</span>
                  <?php elseif ($row['action_type'] === 'Removed'): ?>
                    <span class="badge bg-danger"><i class="fa-solid fa-circle-minus"></i> Removed</span>
                  <?php else: ?>
                    <span class="badge bg-secondary"><?php echo htmlspecialchars($row['action_type']); ?></span>
                  <?php endif; ?>
                </td>
                <td><?php echo htmlspecialchars($row['username']); ?></td>
                <td><?php echo date("M d, Y h:i A", strtotime($row['created_at'])); ?></td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="8" class="text-center text-muted py-4">
                <i class="fa-solid fa-inbox"></i> No records found
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>

<footer>© <?php echo date("Y"); ?> Mattress Stock System | All rights reserved.</footer>

<!-- ✅ Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
