<?php

$conn = mysqli_connect("localhost", "root", "", "financial_db");

// check connection
if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

?>