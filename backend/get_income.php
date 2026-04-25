<?php
$conn = new mysqli("localhost", "root", "", "financial_db");

$income = $conn->query("SELECT SUM(amount) AS total FROM income")->fetch_assoc()['total'] ?? 0;
$expense = $conn->query("SELECT SUM(amount) AS total FROM expense")->fetch_assoc()['total'] ?? 0;
$transfer = $conn->query("SELECT SUM(amount) AS total FROM transfer")->fetch_assoc()['total'] ?? 0;

echo json_encode([
    "total_income" => (float)$income,
    "total_expense" => (float)$expense,
    "total_transfer" => (float)$transfer
]);
?>