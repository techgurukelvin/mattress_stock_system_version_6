<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');

if (!isset($_SESSION["username"]) || !isset($_SESSION["user_id"])) {
    echo json_encode(['status' => 'error', 'message' => 'Not logged in']);
    exit();
}

require_once "config.php";

$dimension = trim($_POST['dimension'] ?? '');
$brand     = trim($_POST['brand'] ?? '');
$quality   = trim($_POST['quality'] ?? '');
$quantity  = (int)($_POST['quantity'] ?? 0);
$user_id   = (int)$_SESSION['user_id'];

if ($dimension === '' || $brand === '' || $quality === '' || $quantity <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'Please fill all fields correctly']);
    exit();
}

// Get current stock
$stmt = $mysqli->prepare("SELECT id, quantity FROM stock WHERE dimension=? AND brand=? AND quality=? ORDER BY id DESC LIMIT 1");
$stmt->bind_param("sss", $dimension, $brand, $quality);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    echo json_encode(['status' => 'error', 'message' => 'Stock item not found']);
    exit();
}

$row = $res->fetch_assoc();
$stock_id = $row['id'];
$current_qty = $row['quantity'];

if ($quantity > $current_qty) {
    echo json_encode(['status' => 'error', 'message' => "Insufficient stock. Available: $current_qty"]);
    exit();
}

// Update stock
$new_qty = $current_qty - $quantity;
$upd = $mysqli->prepare("UPDATE stock SET quantity=? WHERE id=?");
$upd->bind_param("ii", $new_qty, $stock_id);
$upd->execute();

// Record stock out
$ins_out = $mysqli->prepare("INSERT INTO stock_out (dimension, brand, quality, quantity_out, date, user_id) VALUES (?,?,?,?,NOW(),?)");
$ins_out->bind_param("sssii", $dimension, $brand, $quality, $quantity, $user_id);
$ins_out->execute();

echo json_encode(['status' => 'success', 'message' => "Stock out processed successfully! New stock: $new_qty"]);
