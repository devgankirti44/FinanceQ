<?php
header("Content-Type: application/json");
$conn = new mysqli("localhost", "root", "", "financial_db");

// ORDER BY id DESC puts the newest transfer at the top
$result = $conn->query("SELECT * FROM transfer ORDER BY id DESC");
$rows = [];

while($r = $result->fetch_assoc()) {
    $rows[] = $r;
}

echo json_encode($rows);
?>