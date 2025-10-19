<?php
session_start();
if (!isset($_SESSION["username"]) || !isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
require_once "config.php";

$id = $_GET['id'];
$sql = "DELETE FROM stock WHERE id=?";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
header("Location: view_stock.php?success=1");
exit();
?>