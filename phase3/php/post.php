<?php

$conn = new mysqli("localhost", "root", "", "db2");

if ($conn->connect_error) {
    die("Connection failed");
}

$course_id = $_POST["course_id"] ?? "";
$section_id = $_POST["section_id"] ?? "";
$semester = $_POST["semester"] ?? "";
$year = $_POST["year"] ?? "";
$content = $_POST["content"] ?? "";
$student_id = $_POST["student_id"] ?? "";

$insert_result = $conn->query("INSERT INTO discussion (student_id, course_id, section_id, semester, year, content) VALUES 
('$student_id', '$course_id', '$section_id', '$semester', $year, '$content')");
$data = array();
$data[] = "Post successful";

echo json_encode($data);

$conn->close();

?>