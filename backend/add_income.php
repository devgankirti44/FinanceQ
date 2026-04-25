<?php
$conn = new mysqli("localhost", "root", "", "financial_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 🔥 FIX: handle both normal POST and raw input
$data = $_POST;

if(empty($data)){
    $data = json_decode(file_get_contents("php://input"), true);
}

$source = $data['source'] ?? '';
$amount = $data['amount'] ?? '';

if($source == '' || $amount == ''){
    echo "error: missing data";
    exit;
}

$sql = "INSERT INTO income (source, amount) VALUES ('$source', '$amount')";

if ($conn->query($sql)) {
    echo "success";
} else {
    echo "error: " . $conn->error;
}
?>