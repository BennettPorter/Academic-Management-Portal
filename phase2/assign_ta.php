<!DOCTYPE html>
<html lang="en">
<head>
    <title>UML Database</title>
</head>
<body>
<h1>Admin Page</h1>

<form action="admin.php" method="post">
    <table style="border: 0">
        <tr>
            <td>Create a Section</td>
        </tr>
        <tr>
            <td>Course ID</td>
            <td>Section ID</td>
            <td>Semester</td>
            <td>Year</td>
            <td>Building</td>
            <td>Room Number</td>
            <td>Time Slot ID</td>
            <td>Capacity (Should be 0)</td>
        </tr>
        <tr>
            <td>
                <input type="text" name="course_id" size="10" required oninvalid="this.setCustomValidity('Please enter a course_id')" oninput="this.setCustomValidity('')"/>
            </td>
            <td>
                <input type="text" name="section_id" size="10" required oninvalid="this.setCustomValidity('Please enter a section_id')" oninput="this.setCustomValidity('')"/>
            </td>
            <td>
                <input type="text" name="semester" size="10" required oninvalid="this.setCustomValidity('Please enter a semester')" oninput="this.setCustomValidity('')"/>
            </td>
            <td>
                <input type="text" name="year" size="10" required oninvalid="this.setCustomValidity('Please enter a year')" oninput="this.setCustomValidity('')"/>
            </td>
            <td>
                <input type="text" name="building" size="10" required oninvalid="this.setCustomValidity('Please enter a building')" oninput="this.setCustomValidity('')"/>
            </td>
            <td>
                <input type="text" name="room_number" size="10" required oninvalid="this.setCustomValidity('Please enter a room_number')" oninput="this.setCustomValidity('')"/>
            </td>
            <td>
                <input type="text" name="time_slot_id" size="10" required oninvalid="this.setCustomValidity('Please enter a time_slot_id')" oninput="this.setCustomValidity('')"/>
            </td>
            <td>
                <input type="text" name="capacity" size="10" required oninvalid="this.setCustomValidity('Please enter a capacity')" oninput="this.setCustomValidity('')"/>
            </td>
        </tr>
        <tr>
            <td colspan="2" style="align-items: center">
                <input type="submit" value="Submit"/>
            </td>
        </tr>
    </table>
</form>
<form action="instructor.php" method="post">
    <table style="border: 0">
        <tr>
            <td>Assign Instructor</td>
        </tr>
        <tr>
            <td>Instructor ID</td>
            <td>Course ID</td>
            <td>Section ID</td>
            <td>Semester</td>
            <td>Year</td>
        </tr>
        <tr>
            <td>
                <input type="text" name="instructor_id" size="10" maxlength="8" required oninvalid="this.setCustomValidity('Please enter an instructor_id')" oninput="this.setCustomValidity('')"/>
            </td>
            <td>
                <input type="text" name="course_id_i" size="10" required oninvalid="this.setCustomValidity('Please enter a course_id')" oninput="this.setCustomValidity('')"/>
            </td>
            <td>
                <input type="text" name="section_id_i" size="10" required oninvalid="this.setCustomValidity('Please enter a section_id')" oninput="this.setCustomValidity('')"/>
            </td>
            <td>
                <input type="text" name="semester_i" size="10" required oninvalid="this.setCustomValidity('Please enter a semester')" oninput="this.setCustomValidity('')"/>
            </td>
            <td>
                <input type="text" name="year_i" size="10" required oninvalid="this.setCustomValidity('Please enter a year')" oninput="this.setCustomValidity('')"/>
            </td>
        </tr>
        <tr>
            <td colspan="2" style="align-items: center">
                <input type="submit" value="Submit"/>
            </td>
        </tr>
    </table>
</form>
<form action="assign_ta.php" method="post">
    <table style="border: 0">
        <tr>
            <td>Assign TA</td>
        </tr>
        <tr>
            <td>Student ID</td>
            <td>Course ID</td>
            <td>Section ID</td>
            <td>Semester</td>
            <td>Year</td>
        </tr>
        <tr>
            <td>
                <input type="text" name="student_id" size="10" maxlength="8" required oninvalid="this.setCustomValidity('Please enter a phd student_id')" oninput="this.setCustomValidity('')"/>
            </td>
            <td>
                <input type="text" name="course_id_j" size="10" required oninvalid="this.setCustomValidity('Please enter a course_id')" oninput="this.setCustomValidity('')"/>
            </td>
            <td>
                <input type="text" name="section_id_j" size="10" required oninvalid="this.setCustomValidity('Please enter a section_id')" oninput="this.setCustomValidity('')"/>
            </td>
            <td>
                <input type="text" name="semester_j" size="10" required oninvalid="this.setCustomValidity('Please enter a semester')" oninput="this.setCustomValidity('')"/>
            </td>
            <td>
                <input type="text" name="year_j" size="10" required oninvalid="this.setCustomValidity('Please enter a year')" oninput="this.setCustomValidity('')"/>
            </td>
        </tr>
        <tr>
            <td colspan="2" style="align-items: center">
                <input type="submit" value="Submit"/>
            </td>
        </tr>
    </table>
</form>
<form action="assign_grader.php" method="post">
    <table style="border: 0">
        <tr>
            <td>Assign Grader</td>
        </tr>
        <tr>
            <td>Student ID</td>
            <td>Course ID</td>
            <td>Section ID</td>
            <td>Semester</td>
            <td>Year</td>
        </tr>
        <tr>
            <td>
                <input type="text" name="student_id_g" size="10" maxlength="8" required oninvalid="this.setCustomValidity('Please enter a phd student_id')" oninput="this.setCustomValidity('')"/>
            </td>
            <td>
                <input type="text" name="course_id_g" size="10" required oninvalid="this.setCustomValidity('Please enter a course_id')" oninput="this.setCustomValidity('')"/>
            </td>
            <td>
                <input type="text" name="section_id_g" size="10" required oninvalid="this.setCustomValidity('Please enter a section_id')" oninput="this.setCustomValidity('')"/>
            </td>
            <td>
                <input type="text" name="semester_g" size="10" required oninvalid="this.setCustomValidity('Please enter a semester')" oninput="this.setCustomValidity('')"/>
            </td>
            <td>
                <input type="text" name="year_g" size="10" required oninvalid="this.setCustomValidity('Please enter a year')" oninput="this.setCustomValidity('')"/>
            </td>
        </tr>
        <tr>
            <td colspan="2" style="align-items: center">
                <input type="submit" value="Submit"/>
            </td>
        </tr>
    </table>
</form>
<form action="index.html" method="post">
    <table style="border: 0">
        <tr>
            <td colspan="2" style="align-items: center">
                <input type="submit" value="Go Back"/>
            </td>
        </tr>
    </table>
</form>

<?php /** @noinspection SqlNoDataSourceInspection */

$error = "";
$info = "";

try {
    $connection = mysqli_connect('localhost', 'root', '');

    if (!$connection) {
        throw new Exception('Could not connect: ' . mysqli_error($connection));
    }
    else {
        if (!mysqli_select_db($connection, 'db2')) {
            throw new Exception('Could not select database' . mysqli_error($connection));
        }
        else {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $student_id = $_POST["student_id"] ?? "";
                $course_id = $_POST["course_id_j"] ?? "";
                $section_id = $_POST["section_id_j"] ?? "";
                $semester = $_POST["semester_j"] ?? "";
                $year = $_POST["year_j"] ?? "";
                $current_semester = "Spring";
                $current_year = 2026;
                $semester_order = [
                    "Spring" => 1,
                    "Summer" => 2,
                    "Fall"   => 3,
                    "Winter" => 4
                ];

                if (!isset($semester_order[$semester])) {
                    $error = "Invalid semester";
                }
                else if (
                    (int)$year < $current_year ||
                    ((int)$year === $current_year && $semester_order[$semester] < $semester_order[$current_semester])
                ) {
                    $error = "TAs can only be assigned to current or future semesters.";
                }
                else {
                    $query = "SELECT student_id FROM phd WHERE student_id = '$student_id'";
                    $result = mysqli_query($connection, $query);
                    if ($result && mysqli_num_rows($result) > 0) {
                        $student_query = "SELECT student_id FROM teacher_assistant WHERE student_id = '$student_id'";
                        $student_result = mysqli_query($connection, $student_query);
                        if ($student_result && mysqli_num_rows($student_result) > 0) {
                            $error = 'A PhD student may TA at most one section.';
                        }
                        else {
                            $check_query = "SELECT course_id, section_id, semester, year FROM teacher_assistant WHERE course_id = '$course_id' AND section_id = '$section_id' AND semester = '$semester' AND year = '$year'";
                            $check_result = mysqli_query($connection, $check_query);
                            if ($check_result && mysqli_num_rows($check_result) > 0) {
                                $error = "A PhD student is already assigned to that section.";
                            }
                            else {
                                $capacity_query = "SELECT capacity FROM section WHERE course_id = '$course_id' AND section_id = '$section_id' AND semester = '$semester' AND year = '$year'";
                                $capacity_result = mysqli_query($connection, $capacity_query);
                                if ($capacity_result && mysqli_num_rows($capacity_result) > 0) {
                                    $capacity_row = mysqli_fetch_assoc($capacity_result);
                                    if ($capacity_row["capacity"] <= 10) {
                                        $error = "Section must have more than 10 students.";
                                    }
                                    else {
                                        $insert_query = "INSERT INTO teacher_assistant (student_id, course_id, section_id, semester, year) VALUES
                                        ('$student_id', '$course_id', '$section_id', '$semester', $year)";
                                        $insert_result = mysqli_query($connection, $insert_query);
                                        if ($insert_result) {
                                            $info = "Successfully assigned TA.";
                                        }
                                        else {
                                            $error = "An error occured.";
                                        }
                                    }
                                }
                                else {
                                    $error = "Could not find section.";
                                }
                            }
                        }
                    }
                    else {
                        $error = "Inputed student is not a PhD student.";
                    }
                }
            }
        }
        mysqli_close($connection);
    }
}
catch (Throwable $e){
    echo $e->getMessage();
}

?>

<?php if (!empty($error)): ?>
    <p style="color:red;"><?= $error ?></p>
<?php endif; ?>

<?php if (!empty($info)): ?>
    <p><?= $info ?></p>
<?php endif; ?>

</body>
</html>