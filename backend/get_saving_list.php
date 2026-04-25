<?php
header("Content-Type: application/json");
error_reporting(0); // This stops the HTML error text from breaking your JSON

$conn = new mysqli("localhost", "root", "", "financial_db");

if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed"]));
}

// Fetch all rows. We will map them to the names JavaScript expects
$result = $conn->query("SELECT * FROM savings ORDER BY id DESC");
$goals = [];

if ($result) {
    while($row = $result->fetch_assoc()) {
        $goals[] = [
            "title"  => $row['title']  ?? $row['goal_name'] ?? 'Untitled',
            "target" => (float)($row['target'] ?? $row['target_amount'] ?? 0),
            "amount" => (float)($row['amount'] ?? $row['current_amount'] ?? 0)
        ];
    }
}

echo json_encode($goals);
$conn->close();
?>