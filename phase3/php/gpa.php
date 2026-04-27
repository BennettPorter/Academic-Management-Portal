<?php

$conn = new mysqli("localhost", "root", "", "db2");

if ($conn->connect_error) {
    die("Connection failed");
}

$student_id = $_POST["student_id"] ?? "";

$class_result = $conn->query("SELECT course_id, section_id, semester, year, grade FROM takes WHERE student_id = '$student_id'");
$grade_points = 0;
$credit_hours = 0;
while ($class_row = $class_result->fetch_assoc()) {
    $indiv_result = $conn->query("SELECT credits FROM course WHERE course_id = '$class_row[course_id]'");
    while ($indiv_row = $indiv_result->fetch_assoc()) {
        if ($class_row["grade"] !== null) {
            $credit_hours += $indiv_row["credits"];
            if ($class_row["grade"] == "F" || $class_row["grade"] == "F-" || $class_row["grade"] == "F+") {
                $grade_points += 0;
            } else {
                $modifier = 0;
                if (strlen($class_row["grade"]) > 1) {
                    if ($class_row["grade"][1] == '-') {
                        $modifier = -0.33;
                    } else if ($class_row["grade"][0] !== "A") {
                        $modifier = 0.33;
                    }
                }
                $grade_points += (abs(ord($class_row["grade"][0]) - ord("E")) + $modifier) * $indiv_row["credits"];
            }
        }
    }
}
$data = array();
$data[] = $grade_points/$credit_hours;

echo json_encode($data);

$conn->close();

?>
