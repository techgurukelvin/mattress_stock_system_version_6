<?php
session_start();
if (!isset($_SESSION["username"]) || !isset($_SESSION["user_id"])) {
    exit("Unauthorized");
}

require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $stock_id = intval($_POST['stock_id'] ?? 0);
    $quantity = intval($_POST['quantity'] ?? 0);

    if ($stock_id <= 0 || $quantity < 0) {
        exit("Invalid input");
    }

    $stmt = $mysqli->prepare("UPDATE stock SET quantity = ? WHERE id = ?");
    $stmt->bind_param("ii", $quantity, $stock_id);
    if ($stmt->execute()) {
        echo "Stock quantity updated successfully!";
    } else {
        echo "Error updating stock.";
    }
} else {
    echo "Invalid request method.";
}
