<?php

$conn = new mysqli("localhost", "root", "", "db2");

if ($conn->connect_error) {
    die("Connection failed");
}

$student_id = $_POST["student_id"] ?? "";
$new_result = $conn->query("SELECT course_id, section_id, semester, year, grade FROM takes WHERE student_id = '$student_id'");
$student_result = $conn->query("SELECT total_credit FROM student WHERE student_id = '$student_id'");

$data = array();

while ($new_row = $new_result->fetch_assoc()) {
    $eval_result = $conn->query("SELECT rating, comment FROM course_evaluation WHERE student_id = '$student_id' AND course_id = '$new_row[course_id]' AND 
    section_id = '$new_row[section_id]' AND semester = '$new_row[semester]' AND year = '$new_row[year]'");
    if ($eval_result->num_rows === 0) {
        $data[] = $new_row["course_id"];
        $data[] = $new_row["section_id"];
        $data[] = $new_row["semester"];
        $data[] = $new_row["year"];
        $data[] = "Submit course eval for grade";
    } else {
        $data[] = $new_row["course_id"];
        $data[] = $new_row["section_id"];
        $data[] = $new_row["semester"];
        $data[] = $new_row["year"];
        $data[] = $new_row["grade"];
    }
}

echo json_encode($data);

$conn->close();

?>