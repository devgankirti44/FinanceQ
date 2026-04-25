<?php
$conn = new mysqli("localhost", "root", "", "financial_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$source = $_POST['source'];
$amount = $_POST['amount'];

$sql = "INSERT INTO income (source, amount) VALUES ('$source', '$amount')";

if ($conn->query($sql)) {
    echo "success";
} else {
    echo "error";
}
?>