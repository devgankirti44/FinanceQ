<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

$conn = new mysqli("localhost", "root", "", "financial_db");

if($conn->connect_error){
    echo json_encode(["total_transfer" => 0]);
    exit;
}

// Get the SUM of all transfers
$sql = "SELECT SUM(amount) as total_transfer FROM transfer";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

// If the table is empty, SUM returns null, so we default to 0
echo json_encode([
    "total_transfer" => $row['total_transfer'] ?? 0
]);
?>