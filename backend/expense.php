<?php
$conn = new mysqli("localhost", "root", "", "financial_db");

if ($conn->connect_error) {
    die("Connection failed");
}

$data = $_POST;

if(empty($data)){
    $data = json_decode(file_get_contents("php://input"), true);
}

$category = $_POST['category'] ?? '';
$amount = $_POST['amount'] ?? '';

if($category == '' || $amount == ''){
    echo "error: missing data";
    exit;
}

$sql = "INSERT INTO expense (category, amount) VALUES ('$category', '$amount')";

if ($conn->query($sql)) {
    echo "success";
} else {
    echo "error: " . $conn->error;
}
?>