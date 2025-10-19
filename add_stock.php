<?php 
// add_stock.php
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
    $quantity = (int)($_POST['quantity'] ?? 0);
    $user_id = (int)$_SESSION['user_id'];
    $action_type = "Stock In";

    if (empty($dimension) || empty($brand) || empty($quality)) {
        $error_message = "⚠️ Please fill in all required fields.";
    } elseif ($quantity <= 0) {
        $error_message = "❌ Quantity must be greater than zero.";
    } else {
        // Check existing stock
        $check_stmt = $mysqli->prepare("SELECT id, quantity FROM stock WHERE dimension=? AND brand=? AND quality=? ORDER BY id DESC LIMIT 1");
        $check_stmt->bind_param("sss", $dimension, $brand, $quality);
        $check_stmt->execute();
        $result = $check_stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $new_quantity = $row['quantity'] + $quantity;

            // Update existing stock
            $update_stmt = $mysqli->prepare("UPDATE stock SET quantity=? WHERE id=?");
            $update_stmt->bind_param("ii", $new_quantity, $row['id']);
            $update_stmt->execute();
        } else {
            // Insert new stock row
            $stmt = $mysqli->prepare("INSERT INTO stock (dimension, brand, quality, quantity, action_type, user_id, created_at) VALUES (?,?,?,?,?,?,NOW())");
            $stmt->bind_param("sssisi", $dimension, $brand, $quality, $quantity, $action_type, $user_id);
            $stmt->execute();
        }

        $success_message = "✅ Stock recorded successfully!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Stock (IN)</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #e9f1fa, #f9f9f9);}
.card { border:none; border-radius:20px; box-shadow:0 5px 15px rgba(0,0,0,0.1);}
.card-header { background:linear-gradient(90deg,#198754,#28a745); color:white; font-weight:500; }
.btn-success { background:linear-gradient(90deg,#198754,#28a745); border:none; border-radius:10px;}
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark" style="background:linear-gradient(90deg,#007bff,#00bfff);">
<div class="container-fluid px-4">
<a class="navbar-brand fw-bold" href="dashboard.php">🏠 Mattress stock system</a>
<div class="d-flex align-items-center">
<span class="navbar-text text-white me-3 fw-semibold">Hello, <?= htmlspecialchars($_SESSION["username"]) ?> 👋</span>
<a href="logout.php" class="btn btn-danger btn-sm px-3">Logout</a>
</div>
</div>
</nav>

<div class="container mt-5">
<div class="card mx-auto" style="max-width:800px;">
<div class="card-header text-center py-3">➕ Add New Stock (IN)</div>
<div class="card-body px-4 py-4">

<?php if (!empty($error_message)): ?>
<div class="alert alert-danger text-center"><?= $error_message ?></div>
<?php elseif (!empty($success_message)): ?>
<div class="alert alert-success text-center"><?= $success_message ?></div>
<?php endif; ?>

<form id="stockForm" method="POST" class="row g-4">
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
<option>Salama</option><option>Sunshine</option><option>Rafiki Faiba</option><option>Fiber</option>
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
<button type="button" id="saveBtn" class="btn btn-success px-5 py-2">💾 Save Record</button>
</div>
</form>
<div class="text-center mt-3">
<a href="dashboard.php" class="btn btn-outline-secondary px-4">⬅ Dashboard</a>
</div>
</div>
</div>
</div>

<script>
document.getElementById("saveBtn").addEventListener("click", function (e) {
    e.preventDefault();
    Swal.fire({
        title: "Confirm Save",
        text: "Are you sure you want to save this record?",
        icon: "question",
        showCancelButton: true,
        confirmButtonText: "Yes, Save",
        cancelButtonText: "Cancel",
        confirmButtonColor: "#198754",
        cancelButtonColor: "#6c757d"
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById("stockForm").submit();
        }
    });
});
</script>
</body>
</html>
