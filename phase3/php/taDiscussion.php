<?php

$conn = new mysqli("localhost", "root", "", "db2");

if ($conn->connect_error) {
    die("Connection failed");
}

$student_id = $_POST["student_id"] ?? "";

$ta_result = $conn->query("SELECT course_id, section_id, semester, year FROM teacher_assistant WHERE student_id = '$student_id' AND semester = 'Spring' AND year = 2026");
$data = array();
while ($ta_row = $ta_result->fetch_assoc()) {
    $data[] = "|";
    $data[] = $ta_row["course_id"];
    $data[] = "^";
    $data[] = $ta_row["section_id"];
    $data[] = "^";
    $data[] = $ta_row["semester"];
    $data[] = "^";
    $data[] = $ta_row["year"];
    $data[] = "|";
    $master_result = $conn->query("SELECT student_id, content FROM discussion WHERE course_id = '$ta_row[course_id]' AND section_id = '$ta_row[section_id]' 
    AND semester = '$ta_row[semester]' AND year = '$ta_row[year]'");
    while ($master_row = $master_result->fetch_assoc()) {
        $data[] = $master_row["student_id"];
        $data[] = "~";
        $data[] = $master_row["content"];
        $data[] = "~";
    }
}

echo json_encode($data);

$conn->close();

?>