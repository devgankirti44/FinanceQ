<?php
header("Content-Type: text/plain");

$conn = new mysqli("localhost", "root", "", "financial_db");

if ($conn->connect_error) {
    echo "error: db connection failed";
    exit;
}

if (!isset($_POST['category']) || !isset($_POST['amount'])) {
    echo "error: missing data";
    exit;
}

$category = $_POST['category'];
$amount = $_POST['amount'];

// simple validation
if ($category == "" || $amount == "") {
    echo "error: empty fields";
    exit;
}

// insert query
$sql = "INSERT INTO expense (category, amount) VALUES ('$category', '$amount')";

if ($conn->query($sql)) {
    echo "success";
} else {
    echo "error: " . $conn->error;
}
?>