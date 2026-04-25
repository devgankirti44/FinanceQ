<?php
error_reporting(0);
ini_set('display_errors', 0);

header("Content-Type: application/json");

$conn = new mysqli("localhost","root","","financial_db");

if ($conn->connect_error) {
    echo json_encode(["total_expense" => 0]);
    exit;
}

/* ⚠️ CHECK TABLE NAME HERE */
$res = $conn->query("SELECT IFNULL(SUM(amount),0) AS total FROM expense");

if (!$res) {
    echo json_encode(["total_expense" => 0]);
    exit;
}

$row = $res->fetch_assoc();

echo json_encode([
    "total_expense" => $row["total"]
]);
?>