<?php
session_start();
if (!isset($_SESSION["username"]) || !isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
require_once "config.php";

$id = $_GET['id'] ?? 0;

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $dimension = $_POST["dimension"] ?? '';
    $brand     = $_POST["brand"] ?? '';
    $quality   = $_POST["quality"] ?? '';
    $quantity  = (int)($_POST["quantity"] ?? 0);
    $action    = $_POST["action_type"] ?? '';

    $sql = "UPDATE stock SET dimension=?, brand=?, quality=?, quantity=?, action_type=? WHERE id=?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("sssisi", $dimension, $brand, $quality, $quantity, $action, $id);
    $stmt->execute();
    header("Location: view_stock.php?success=1");
    exit();
}

// Fetch existing record
$sql = "SELECT * FROM stock WHERE id=?";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$record = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Stock</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="card shadow">
    <div class="card-header bg-primary text-white">
      ✏️ Edit Stock
    </div>
    <div class="card-body">
      <form method="POST" class="row g-3">

        <!-- Dimension Dropdown -->
        <div class="col-md-6">
          <label class="form-label">Dimension</label>
          <select name="dimension" class="form-select" required>
            <option value="">-- Select Dimension --</option>
            <?php
              $dimensions = ["72*8","72*6","60*8","60*6","54*8","54*6","48*8","48*6","42*8","42*6","36*8","36*6","36*4","30*4","30*3"];
              foreach ($dimensions as $d) {
                  $selected = ($record['dimension'] == $d) ? "selected" : "";
                  echo "<option value='$d' $selected>$d</option>";
              }
            ?>
          </select>
        </div>

        <!-- Brand Dropdown -->
        <div class="col-md-6">
          <label class="form-label">Brand</label>
          <select name="brand" class="form-select" required>
            <option value="">-- Select Brand --</option>
            <?php
              $brands = ["Salama","Sunshine","Fiber","Rafiki Fiber"];
              foreach ($brands as $b) {
                  $selected = ($record['brand'] == $b) ? "selected" : "";
                  echo "<option value='$b' $selected>$b</option>";
              }
            ?>
          </select>
        </div>

        <!-- Quality Dropdown -->
        <div class="col-md-6">
          <label class="form-label">Quality</label>
          <select name="quality" class="form-select" required>
            <option value="">-- Select Quality --</option>
            <?php
              $qualities = ["Standard","Medium","High Quality"];
              foreach ($qualities as $q) {
                  $selected = ($record['quality'] == $q) ? "selected" : "";
                  echo "<option value='$q' $selected>$q</option>";
              }
            ?>
          </select>
        </div>

        <!-- Quantity -->
        <div class="col-md-6">
          <label class="form-label">Quantity</label>
          <input type="number" name="quantity" class="form-control" value="<?php echo $record['quantity']; ?>" required>
        </div>

        <!-- Action Dropdown -->
        <div class="col-md-12">
          <label class="form-label">Action</label>
          <select name="action_type" class="form-select" required>
            <option value="">-- Select Action --</option>
            <?php
              $actions = ["IN" => "IN (Purchase)", "OUT" => "OUT (Sale)", "RETURN" => "RETURN"];
              foreach ($actions as $val => $label) {
                  $selected = ($record['action_type'] == $val) ? "selected" : "";
                  echo "<option value='$val' $selected>$label</option>";
              }
            ?>
          </select>
        </div>

        <div class="col-12 d-flex justify-content-between">
          <button type="submit" class="btn btn-success">💾 Update</button>
          <a href="view_stock.php" class="btn btn-secondary">Cancel</a>
        </div>
      </form>
    </div>
  </div>
</div>

</body>
</html>
 