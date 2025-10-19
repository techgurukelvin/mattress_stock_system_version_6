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

// Total stock out
$stmt = $mysqli->prepare("SELECT SUM(quantity_out) AS total_out FROM stock_out WHERE dimension=? AND brand=? AND quality=?");
$stmt->bind_param("sss", $dimension, $brand, $quality);
$stmt->execute();
$res = $stmt->get_result();
$total_out = (int)($res->fetch_assoc()['total_out'] ?? 0);

// Total returned
$stmt2 = $mysqli->prepare("SELECT SUM(quantity_return) AS total_return FROM stock_return WHERE dimension=? AND brand=? AND quality=?");
$stmt2->bind_param("sss", $dimension, $brand, $quality);
$stmt2->execute();
$res2 = $stmt2->get_result();
$total_returned = (int)($res2->fetch_assoc()['total_return'] ?? 0);

$max_returnable = $total_out - $total_returned;
if ($quantity > $max_returnable) {
    echo json_encode(['status' => 'error', 'message' => "Cannot return more than stock out. Max returnable: $max_returnable"]);
    exit();
}

// Update stock
$stmt3 = $mysqli->prepare("SELECT id, quantity FROM stock WHERE dimension=? AND brand=? AND quality=? ORDER BY id DESC LIMIT 1");
$stmt3->bind_param("sss", $dimension, $brand, $quality);
$stmt3->execute();
$res3 = $stmt3->get_result();

$action_type = "RETURN";

if ($res3->num_rows > 0) {
    $row = $res3->fetch_assoc();
    $stock_id = $row['id'];
    $new_stock = $row['quantity'] + $quantity;

    $upd = $mysqli->prepare("UPDATE stock SET quantity=? WHERE id=?");
    $upd->bind_param("ii", $new_stock, $stock_id);
    $upd->execute();
} else {
    $ins = $mysqli->prepare("INSERT INTO stock (dimension, brand, quality, quantity, action_type, user_id) VALUES (?,?,?,?,?,?)");
    $ins->bind_param("sssisi", $dimension, $brand, $quality, $quantity, $action_type, $user_id);
    $ins->execute();
    $new_stock = $quantity;
}

// Record return
$ins_return = $mysqli->prepare("INSERT INTO stock_return (dimension, brand, quality, quantity_return, date, user_id) VALUES (?,?,?,?,NOW(),?)");
$ins_return->bind_param("sssii", $dimension, $brand, $quality, $quantity, $user_id);
$ins_return->execute();

echo json_encode(['status' => 'success', 'message' => "Stock return recorded! New stock: $new_stock"]);
