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
                $course_id = $_POST['course_id'] ?? "";
                $section_id = $_POST['section_id'] ?? "";
                $semester = $_POST['semester'] ?? "";
                $year = $_POST['year'] ?? "";
                $building = $_POST['building'] ?? "";
                $room_number = $_POST['room_number'] ?? "";
                $time_slot_id = $_POST['time_slot_id'] ?? "";
                $capacity = $_POST['capacity'] ?? "";
                $year = (int)$year;
                $capacity = (int)$capacity;
                $time_slot_count = 0;
                $duplicate = false;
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
                    $error = "You cannot create a semester in the past.";
                }
                else {
                    $check_query = "SELECT COUNT(time_slot_id) as time_slot_count FROM section WHERE time_slot_id = '$time_slot_id' AND semester = '$semester' AND year = '$year'";
                    $check_result = mysqli_query($connection, $check_query);
                    if ($check_result) {
                        $check_number = mysqli_fetch_assoc($check_result);
                        $time_slot_count = $check_number["time_slot_count"];
                    }

                    $section_query = "SELECT building, room_number, time_slot_id FROM section";
                    $section_result = mysqli_query($connection, $section_query);
                    while ($section_row = mysqli_fetch_array($section_result, MYSQLI_ASSOC)) {
                        if ($section_row["building"] !== $building || $section_row["room_number"] !== $room_number || $section_row["time_slot_id"] !== $time_slot_id) {
                            continue;
                        }
                        else {
                            $duplicate = true;
                            break;
                        }
                    }

                    if ($capacity < 15 && $time_slot_count < 2 && !$duplicate) {
                        $query = "INSERT INTO section (course_id, section_id, semester, year, building, room_number, time_slot_id, capacity) VALUES
                        ('$course_id', '$section_id', '$semester', $year, '$building', '$room_number', '$time_slot_id', $capacity)";
                        $result = mysqli_query($connection, $query);

                        if ($result) {
                            $info = 'Record inserted successfully';
                        }
                        else {
                            $error = 'Query failed: ' . mysqli_error($connection);
                        }
                    }
                    else if ($capacity >= 15) {
                        $error = 'Capacity must be under 15';
                    }
                    else if ($time_slot_count >= 2) {
                        $error = 'Each time slot can be used for at most 2 sections.';
                    } 
                    else if ($duplicate) {
                        $error = 'A section already has the same building, room number and time slot.';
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