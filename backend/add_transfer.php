<?php
$conn = new mysqli("localhost", "root", "", "financial_db");

if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

// Read input
$data = file_get_contents("php://input");
parse_str($data, $parsed);

$to = $parsed['to'] ?? '';
$amount = $parsed['amount'] ?? '';

if($to == '' || $amount == ''){
    echo "error: missing data";
    exit;
}

// 🔥 EFFICIENCY FIX: Automatically check for the correct column name
$checkColumn = $conn->query("SHOW COLUMNS FROM `transfer` LIKE 'to_name'");
$columnToUse = ($checkColumn->num_rows > 0) ? "to_name" : "`to`";

$sql = "INSERT INTO transfer ($columnToUse, amount) VALUES ('$to', '$amount')";

if($conn->query($sql)){
    echo "success";
} else {
    echo "error: " . $conn->error;
}
?>