<?php
$conn = new mysqli("localhost", "root", "", "financial_db");

if ($conn->connect_error) {
    die("db error");
}

$title = $_POST['title'] ?? '';
$amount = $_POST['amount'] ?? '';

if ($title == '' || $amount == '') {
    die("missing data");
}

$sql = "INSERT INTO savings (title, amount) VALUES ('$title', '$amount')";

if ($conn->query($sql)) {
    echo "success";
} else {
    echo "error: " . $conn->error;
}

$conn->close();
?>