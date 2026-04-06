<?php /** @noinspection SqlNoDataSourceInspection */

$instructor_id = $_POST['instructor_id'] ?? "";
$course_id = $_POST['course_id_i'] ?? "";
$section_id = $_POST['section_id_i'] ?? "";
$semester = $_POST['semester_i'] ?? "";
$year = $_POST['year_i'] ?? "";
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
                $year = (int)$year;
                $table_check = "SELECT instructor_id, course_id, section_id, semester, year FROM teaches";
                $result_check = mysqli_query($connection, $table_check);
                $truth = true;
                $slot_count = 0;
                $consec_course = "";
                $consec_section = "";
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
                    $truth = false;
                }
                else if (
                    (int)$year < $current_year ||
                    ((int)$year === $current_year && $semester_order[$semester] < $semester_order[$current_semester])
                ) {
                    $error = "Instructors can only be assigned to current or future semesters.";
                    $truth = false;
                }
                else {
                    while ($row_check = mysqli_fetch_array($result_check, MYSQLI_ASSOC)) {
                        if ($instructor_id == $row_check["instructor_id"] && $row_check["section_id"] == $section_id && $row_check["semester"] == $semester && $row_check["year"] == $year && $row_check["course_id"] == $course_id) {
                            $error = 'This instructor already teaches/taught this section.';
                            $truth = false;
                            $slot_count -= 100;
                            break;
                        }
                        if ($instructor_id != $row_check["instructor_id"] && $row_check["section_id"] == $section_id && $row_check["semester"] == $semester && $row_check["year"] == $year && $row_check["course_id"] == $course_id) {
                            $error = 'A different instructor already teaches/taught this section.';
                            $truth = false;
                            $slot_count -= 100;
                            break;
                        }
                        if ($row_check["instructor_id"] == $instructor_id && $row_check["semester"] == $semester && $row_check["year"] == $year) {
                            $slot_count += 1;
                            $consec_course = $row_check["course_id"];
                            $consec_section = $row_check["section_id"];
                        }
                    }
                    if ($slot_count > 1) {
                        $error = 'Query failed, cannot have teach more than 2 sections per semester/year';
                        $truth = false;
                    } else if ($slot_count == 1) {
                        $consec_check = "SELECT time_slot_id FROM section WHERE course_id = '$consec_course' AND section_id = '$consec_section'";
                        $result_consec = mysqli_query($connection, $consec_check);

                        $current_check = "SELECT time_slot_id FROM section WHERE course_id = '$course_id' AND section_id = '$section_id' AND semester = '$semester' AND year = '$year'";
                        $result_current = mysqli_query($connection, $current_check);
                        
                        while ($row_result_consec = mysqli_fetch_array($result_consec, MYSQLI_ASSOC)) {
                            $consec_time_check = "SELECT day, start_hour, start_min, end_hour, end_min FROM time_slot WHERE time_slot_id = '$row_result_consec[time_slot_id]'";
                            $result_consec_time = mysqli_query($connection, $consec_time_check);
                            while ($row_result_current = mysqli_fetch_array($result_current, MYSQLI_ASSOC)) {
                                $current_time_check = "SELECT day, start_hour, start_min, end_hour, end_min FROM time_slot WHERE time_slot_id = '$row_result_current[time_slot_id]'";
                                $result_current_time = mysqli_query($connection, $current_time_check);
                                while ($row_consec = mysqli_fetch_array($result_consec_time, MYSQLI_ASSOC)) {
                                    while ($row_current = mysqli_fetch_array($result_current_time, MYSQLI_ASSOC)) {
                                    if ($row_consec["day"] != $row_current["day"]) {
                                        $error = 'Query failed, sections must be consecutive (within 10 minutes, same day)';
                                        $truth = false;
                                    } else {
                                        $consec_start = (int)$row_consec["start_hour"] * 60 + (int)$row_consec["start_min"];
                                        $consec_end = (int)$row_consec["end_hour"] * 60 + (int)$row_consec["end_min"];
                                        $current_start = (int)$row_current["start_hour"] * 60 + (int)$row_current["start_min"];
                                        $current_end = (int)$row_current["end_hour"] * 60 + (int)$row_current["end_min"];
                                        if (abs($consec_start - $current_end) > 10 && abs($consec_end - $current_start) > 10) {
                                            $error = 'Query failed, sections must be consecutive (within 10 minutes, same day)';
                                            $truth = false;
                                        }
                                    }
                                    }
                                }
                            }
                        }

                    }
                    if ($truth){
                        $query = "INSERT INTO teaches (instructor_id, course_id, section_id, semester, year) VALUES
                        ('$instructor_id', '$course_id', '$section_id', '$semester', $year)";

                        $result = mysqli_query($connection, $query);

                        if ($result) {
                            $info = 'Record inserted successfully';
                        }
                        else {
                            $error = 'Query failed: ' . mysqli_error($connection);
                        }
                    }
                }
            }
        }
        
        mysqli_close($connection);
    }
}
catch (Throwable $e){
    $error = $e->getMessage();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>UML Database</title>
</head>
<body>
<h1>Admin Page</h1>

<?php if (!empty($error)): ?>
    <p style="color:red;"><?= $error ?></p>
<?php endif; ?>

<?php if (!empty($info)): ?>
    <p><?= $info ?></p>
<?php endif; ?>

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
            <td>Capacity (should be 0)</td>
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
                <input type="text" name="instructor_id" size="10" required oninvalid="this.setCustomValidity('Please enter an instructor_id')" oninput="this.setCustomValidity('')"/>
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
</body>
</html>