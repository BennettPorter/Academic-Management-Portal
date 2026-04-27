<?php

$conn = new mysqli("localhost", "root", "", "db2");

if ($conn->connect_error) {
    die("Connection failed");
}

$student_id = $_POST["student_id"] ?? "";

$student_result = $conn->query("SELECT total_credit FROM student WHERE student_id = '$student_id'");
$data = array();
if ($student_result) {
                $student_row = $student_result->fetch_assoc();
                if ($student_row) {
                    $data[] = $student_row["total_credit"];
                }
            }

echo json_encode($data);

$conn->close();

?>