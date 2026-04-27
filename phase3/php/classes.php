<?php

$conn = new mysqli("localhost", "root", "", "db2");

if ($conn->connect_error) {
    die("Connection failed");
}

$result = $conn->query("SELECT * FROM section WHERE semester = 'Spring' AND year = 2026 AND capacity < 15");

$data = array();

while($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);

$conn->close();

?>