<?php

$conn = new mysqli("localhost", "root", "", "db2");

if ($conn->connect_error) {
    die("Connection failed");
}

$student_id = $_POST["student_id"] ?? "";
$new_result = $conn->query("SELECT course_id, section_id, semester, year FROM takes WHERE student_id = '$student_id' AND semester = 'Spring' AND year = 2026");

$data = array();

while ($new_row = $new_result->fetch_assoc()) {
    $data[] = "|";
    $data[] = $new_row["course_id"];
    $data[] = "^";
    $data[] = $new_row["section_id"];
    $data[] = "^";
    $data[] = $new_row["semester"];
    $data[] = "^";
    $data[] = $new_row["year"];
    $data[] = "|";
    $under_result = $conn->query("SELECT student_id, content FROM discussion WHERE course_id = '$new_row[course_id]' AND section_id = '$new_row[section_id]' 
    AND semester = '$new_row[semester]' AND year = '$new_row[year]'");
    while ($under_row = $under_result->fetch_assoc()) {
        $data[] = $under_row["student_id"];
        $data[] = "~";
        $data[] = $under_row["content"];
        $data[] = "~";

    }
}


echo json_encode($data);

$conn->close();

?>