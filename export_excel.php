<?php
session_start();
if (!isset($_SESSION["username"]) || !isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
require_once "config.php";

$filter = $_GET['filter'] ?? 'all';

// Build date condition
$dateCondition = "";
if ($filter === 'day') {
    $dateCondition = "WHERE DATE(s.created_at) = CURDATE()";
} elseif ($filter === 'week') {
    $dateCondition = "WHERE YEARWEEK(s.created_at, 1) = YEARWEEK(CURDATE(), 1)";
} elseif ($filter === 'month') {
    $dateCondition = "WHERE YEAR(s.created_at) = YEAR(CURDATE()) AND MONTH(s.created_at) = MONTH(CURDATE())";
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

// Set headers for Excel
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=stock_overview_".date('Ymd_His').".xls");
header("Pragma: no-cache");
header("Expires: 0");

// Output table header
echo "Dimension\tQuality\tBrand\tTotal Stock\tTotal Out\tTotal Return\tAvailable Stock\n";

$total_stock_sum = $total_out_sum = $total_return_sum = $available_stock_sum = 0;

// Output rows
while ($row = $result->fetch_assoc()) {
    $total_stock_sum += $row['total_stock'];
    $total_out_sum += $row['total_out'];
    $total_return_sum += $row['total_return'];
    $available_stock_sum += $row['available_stock'];

    echo $row['dimension']."\t".$row['quality']."\t".$row['brand']."\t".
         $row['total_stock']."\t".$row['total_out']."\t".$row['total_return']."\t".
         $row['available_stock']."\n";
}

// Grand totals
echo "Totals\t\t\t$total_stock_sum\t$total_out_sum\t$total_return_sum\t$available_stock_sum\n";
exit();
?>
