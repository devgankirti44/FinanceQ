<?php
header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "", "financial_db");

if ($conn->connect_error) {
    die(json_encode(["error" => "db error"]));
}

$sql = "SELECT id, title, amount, created_at FROM savings ORDER BY id DESC";
$result = $conn->query($sql);

$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);

$conn->close();
?>