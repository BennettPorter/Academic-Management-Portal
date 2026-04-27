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
} else if ($rating == "" || $comment == ""){
    $data[] = "Rating or comment is empty and cannot be";
} else {
    $insert_result = $conn->query("INSERT INTO course_evaluation (student_id, course_id, section_id, semester, year, rating, comment) VALUES 
    ('$student_id', '$course_id', '$section_id', '$semester', $year, $rating, '$comment')");
    $data[] = "Course evaluation submitted";
    $new_result = $conn->query("SELECT grade FROM takes WHERE student_id = '$student_id' AND course_id = '$course_id' 
    AND section_id = '$section_id' AND semester = '$semester' AND year = '$year'");

    while ($new_row = $new_result->fetch_assoc()) {
        $data[] = $new_row["grade"];
    }
}

echo json_encode($data);

$conn->close();

?>