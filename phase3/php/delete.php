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

$delete_result = $conn->query("DELETE FROM discussion WHERE student_id = '$student_id' AND course_id = '$course_id' 
AND section_id = '$section_id' AND semester = '$semester' AND year = '$year' AND content = '$content'");
$data = array();
$data[] = "Deletion successful";

echo json_encode($data);

$conn->close();

?>