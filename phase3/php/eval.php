<?php

$conn = new mysqli("localhost", "root", "", "db2");

if ($conn->connect_error) {
    die("Connection failed");
}

$course_id = $_POST["course_id"] ?? "";
$section_id = $_POST["section_id"] ?? "";
$semester = $_POST["semester"] ?? "";
$year = $_POST["year"] ?? "";
$rating = $_POST["rating"] ?? "";
$comment = $_POST["comment"] ?? "";
$student_id = $_POST["student_id"] ?? "";

$data = array();

if ($semester == "Spring" && $year == 2026) {
    $data[] = "Cannot submit course evals for an ongoing course";
} else {
    $insert_result = $conn->query("INSERT INTO course_evaluation (student_id, course_id, section_id, semester, year, rating, comment) VALUES 
    ('$student_id', '$course_id', '$section_id', '$semester', $year, $rating, '$comment')");
    $data[] = "Course evaluation submitted";
}

echo json_encode($data);

$conn->close();

?>