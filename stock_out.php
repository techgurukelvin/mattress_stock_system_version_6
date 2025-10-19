<?php
// stock_out.php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

if (!isset($_SESSION["username"]) || !isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

require_once "config.php";

$error_message = "";
$success_message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $dimension = trim($_POST['dimension'] ?? '');
    $brand = trim($_POST['brand'] ?? '');
    $quality = trim($_POST['quality'] ?? '');
    $quantity_out = (int)($_POST['quantity'] ?? 0);
    $user_id = (int)$_SESSION['user_id'];

    if (empty($dimension) || empty($brand) || empty($quality)) {
        $error_message = "⚠️ Please fill in all required fields.";
    } elseif ($quantity_out <= 0) {
        $error_message = "❌ Quantity must be greater than zero.";
    } else {
        $stmt = $mysqli->prepare("SELECT id, quantity FROM stock WHERE dimension=? AND brand=? AND quality=? ORDER BY id DESC LIMIT 1");
        $stmt->bind_param("sss", $dimension, $brand, $quality);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res->num_rows > 0) {
            $row = $res->fetch_assoc();
            $current_stock = (int)$row['quantity'];
            $stock_id = $row['id'];

            if ($quantity_out > $current_stock) {
                $error_message = "❌ Not enough stock available. Only $current_stock left.";
            } else {
                $new_stock = $current_stock - $quantity_out;

                $update_stmt = $mysqli->prepare("UPDATE stock SET quantity=? WHERE id=?");
                $update_stmt->bind_param("ii", $new_stock, $stock_id);
                $update_stmt->execute();

                $insert_stmt = $mysqli->prepare("INSERT INTO stock_out (dimension, brand, quality, quantity_out, date, user_id) VALUES (?, ?, ?, ?, NOW(), ?)");
                $insert_stmt->bind_param("sssii", $dimension, $brand, $quality, $quantity_out, $user_id);
                $insert_stmt->execute();

                $success_message = "✅ Stock out recorded successfully! Remaining stock: $new_stock.";
                if ($new_stock <= 5) {
                    $success_message .= " ⚠️ Low stock warning!";
                }
            }
        } else {
            $error_message = "⚠️ No stock found for the selected dimension, brand, or quality.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Stock Out | HMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark" style="background:linear-gradient(90deg,#b71c1c,#dc3545);">
<div class="container-fluid px-4">
<a class="navbar-brand fw-bold" href="dashboard.php">🏠 Mattress Stock System</a>
<div class="d-flex align-items-center">
<span class="navbar-text text-white me-3">Hello, <?= htmlspecialchars($_SESSION["username"]) ?> 👋</span>
<a href="logout.php" class="btn btn-light btn-sm">Logout</a>
</div>
</div>
</nav>

<div class="container mt-5">
<div class="card mx-auto" style="max-width:800px;">
<div class="card-header text-center py-3" style="background:linear-gradient(90deg,#dc3545,#ff4d4d); color:white;">📉 Record Stock Out</div>
<div class="card-body px-4 py-4">

<?php if (!empty($error_message)): ?>
<div class="alert alert-danger text-center"><?= $error_message ?></div>
<?php elseif (!empty($success_message)): ?>
<div class="alert alert-success text-center"><?= $success_message ?></div>
<?php endif; ?>

<form method="POST" class="row g-4">
<div class="col-md-6">
<label class="form-label">📏 Dimension</label>
<select name="dimension" class="form-select" required>
<option value="">-- Select Dimension --</option>
<option>72*8</option><option>72*6</option><option>60*8</option><option>60*6</option>
<option>54*8</option><option>54*6</option><option>48*8</option><option>48*6</option>
<option>42*8</option><option>42*6</option><option>36*8</option><option>36*6</option>
<option>36*4</option><option>30*4</option><option>30*3</option>
</select>
</div>
<div class="col-md-6">
<label class="form-label">🏷️ Brand</label>
<select name="brand" class="form-select" required>
<option value="">-- Select Brand --</option>
<option>Salama</option><option>Sunshine</option><option>Fiber</option><option>Rafiki Faiba</option>
</select>
</div>
<div class="col-md-6">
<label class="form-label">⭐ Quality</label>
<select name="quality" class="form-select" required>
<option value="">-- Select Quality --</option>
<option>Standard</option><option>Medium</option><option>High Quality</option>
</select>
</div>
<div class="col-md-6">
<label class="form-label">📦 Quantity</label>
<input type="number" name="quantity" class="form-control" min="1" required>
</div>
<div class="col-12 text-center mt-4">
<button type="submit" class="btn btn-danger px-5 py-2">💾 Save Stock Out</button>
<a href="dashboard.php" class="btn btn-secondary ms-2">⬅ Dashboard</a>
</div>
</form>
</div>
</div>
</div>
</body>
</html>
