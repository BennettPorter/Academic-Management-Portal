<?php

$conn = new mysqli("localhost", "root", "", "db2");

if ($conn->connect_error) {
    die("Connection failed");
}


$course_id = $_POST["course_id"] ?? "";
$section_id = $_POST["section_id"] ?? "";
$semester = $_POST["semester"] ?? "";
$year = $_POST["year"] ?? "";
$student_id = $_POST["student_id"] ?? "";
$prereq_id = "";
$missing_prereqs = [];
$duplicate = false;

$takes_result = $conn->query("SELECT course_id FROM takes WHERE student_id = '$student_id'");
while ($takes_row = $takes_result->fetch_assoc()) {
    if ($takes_row["course_id"] === $course_id){
        $duplicate = true;
    }
}

$result = $conn->query("SELECT prereq_id FROM prereq WHERE course_id = '$course_id'");
while ($row = $result->fetch_assoc()) {
    $prereq_id = $row["prereq_id"];
    $check_result = $conn->query("SELECT 1 FROM takes WHERE student_id = '$student_id' AND course_id = '$prereq_id' LIMIT 1");
    if (!$check_result->fetch_assoc()) {
        $missing_prereqs[] = $prereq_id;
    }
}

if ($duplicate) {
    echo json_encode("You already take/taken this class.");
    } else if (!empty($missing_prereqs)) {
        echo json_encode("You are missing these prerequisite(s): " . implode(", ", $missing_prereqs));
    } else {
        $insert_result = $conn->query("INSERT INTO takes (student_id, course_id, section_id, semester, year, grade) VALUES
        ('$student_id', '$course_id', '$section_id', '$semester', $year, null)");
        if ($insert_result) {
        $new_result = $conn->query("SELECT credits FROM course WHERE course_id = '$course_id'");
        if ($new_result) {
        $new_row = $new_result->fetch_assoc();
        if ($new_row) {
            $new_credits = $new_row["credits"];
            $update_result = $conn->query("UPDATE student SET total_credit = total_credit + '$new_credits' WHERE student_id = '$student_id'");
            $section_result = $conn->query("UPDATE section SET capacity = capacity + 1 WHERE course_id = '$course_id'");
            echo json_encode("Successfully registered for class");
            } 
        }
    } else {
        throw new Exception(mysqli_error($connection));
    }

}

$conn->close();

?>