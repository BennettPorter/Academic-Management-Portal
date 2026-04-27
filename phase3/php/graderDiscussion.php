<?php

$conn = new mysqli("localhost", "root", "", "db2");

if ($conn->connect_error) {
    die("Connection failed");
}

$student_id = $_POST["student_id"] ?? "";

$grade_result = $conn->query("SELECT course_id, section_id, semester, year FROM grader WHERE student_id = '$student_id' AND semester = 'Spring' AND year = 2026");
$data = array();
while ($grade_row = $grade_result->fetch_assoc()) {
    $data[] = "|";
    $data[] = $grade_row["course_id"];
    $data[] = "^";
    $data[] = $grade_row["section_id"];
    $data[] = "^";
    $data[] = $grade_row["semester"];
    $data[] = "^";
    $data[] = $grade_row["year"];
    $data[] = "|";
    $master_result = $conn->query("SELECT student_id, content FROM discussion WHERE course_id = '$grade_row[course_id]' AND section_id = '$grade_row[section_id]' 
    AND semester = '$grade_row[semester]' AND year = '$grade_row[year]'");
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