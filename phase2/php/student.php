<!DOCTYPE html>
<html lang="en">
<head>
    <title>UML Database</title>
</head>
<body>
<h1>Student Page</h1>

<?php if (!empty($error)): ?>
    <p style="color:red;"><?= $error ?></p>
<?php endif; ?>

<?php if (!empty($info)): ?>
    <p><?= $info ?></p>
<?php endif; ?>

<table style="border: 0">
    <tr>
        <td>Click a Section to Register</td>
    </tr>
</table>

<?php /** @noinspection SqlNoDataSourceInspection */

$error = "";
$info = "";

session_start();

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
            $query = 'SELECT * FROM section WHERE semester = "Spring" AND year = 2026 AND capacity < 15';
            $result = mysqli_query($connection, $query);

            echo '<table style="border: 1px solid black; border-collapse: collapse;">';
            echo '<tr><td style="border: 1px solid black"></td><td style="border: 1px solid black">Course ID</td><td style="border: 1px solid black">Section ID</td><td style="border: 1px solid black">Semester</td><td style="border: 1px solid black">Year</td><td style="border: 1px solid black">Building</td><td style="border: 1px solid black">Room Number</td><td style="border: 1px solid black">Time Slot ID</td><td style="border: 1px solid black">Capacity</td></tr>';

            while($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
                echo '<tr>';
                echo '<td>
                        <form action="student_landing.php" method="post">
                            <input type="hidden" name="course_id" value="'.$row["course_id"].'">
                            <input type="hidden" name="section_id" value="'.$row["section_id"].'">
                            <input type="hidden" name="semester" value="'.$row["semester"].'">
                            <input type="hidden" name="year" value="'.$row["year"].'">
                            <button type="submit">Register</button>
                        </form>
                    </td>';
                echo '<td style="border: 1px solid black">' . $row["course_id"] . '</td>';
                echo '<td style="border: 1px solid black">' . $row["section_id"] . '</td>';
                echo '<td style="border: 1px solid black">' . $row["semester"] . '</td>';
                echo '<td style="border: 1px solid black">' . $row["year"] . '</td>';
                echo '<td style="border: 1px solid black">' . $row["building"] . '</td>';
                echo '<td style="border: 1px solid black">' . $row["room_number"] . '</td>';
                echo '<td style="border: 1px solid black">' . $row["time_slot_id"] . '</td>';
                echo '<td style="border: 1px solid black">' . $row["capacity"] . '</td>';
                echo '</tr>';
            }

            echo '</table>';
            echo '<br>';
        }
        mysqli_close($connection);
    }
}
catch (Throwable $e){
    $error = $e->getMessage();
}

?>

<table style="border: 0">
        <tr>
            <td>Courses Taken</td>
        </tr>
</table>

<?php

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
            $student_id = $_SESSION['id'];
            $new_query = "SELECT course_id, section_id, semester, year, grade FROM takes WHERE student_id = '$student_id'";
            $student_query = "SELECT total_credit FROM student WHERE student_id = '$student_id'";
            $new_result = mysqli_query($connection, $new_query);
            $student_result = mysqli_query($connection, $student_query);

            echo '<table style="border: 1px solid black; border-collapse: collapse;">';
            echo '<tr><td style="border: 1px solid black">Course ID</td><td style="border: 1px solid black">Section ID</td>
            <td style="border: 1px solid black">Semester</td><td style="border: 1px solid black">Year</td>
            <td style="border: 1px solid black">Grade</td><td style="border: 1px solid black">Enter Rating and Comment: </td></tr>';

            while ($new_row = mysqli_fetch_array($new_result, MYSQLI_ASSOC)) {
                echo '<tr>';
                echo '<td style="border: 1px solid black">' . $new_row["course_id"] . '</td>';
                echo '<td style="border: 1px solid black">' . $new_row["section_id"] . '</td>';
                echo '<td style="border: 1px solid black">' . $new_row["semester"] . '</td>';
                echo '<td style="border: 1px solid black">' . $new_row["year"] . '</td>';
                $eval_query = "SELECT rating, comment FROM course_evaluation WHERE student_id = '$student_id' AND course_id = '$new_row[course_id]' AND 
                section_id = '$new_row[section_id]' AND semester = '$new_row[semester]' AND year = '$new_row[year]'";
                $eval_result = mysqli_query($connection, $eval_query);
                if ($eval_result->num_rows === 0) {
                    echo '<td style="border: 1px solid black">' . "Complete course eval to view grade" . '</td>';
                } else {
                    echo '<td style="border: 1px solid black">' . $new_row["grade"] . '</td>';
                }
                echo '<td>
                            <form action="course_eval.php" method="post">
                            <input type="number" name="rating" size="8" min="1" max="5" required oninvalid="this.setCustomValidity(Please enter rating: 1-5)" oninput="this.setCustomValidity()"/>
                            <input type="text" name="comment" size="8" maxlength="200" required oninvalid="this.setCustomValidity(Please enter comment)" oninput="this.setCustomValidity()"/>
                            <input type="hidden" name="student_id" value="'.$student_id.'">
                            <input type="hidden" name="course_id" value="'.$new_row["course_id"].'">
                            <input type="hidden" name="section_id" value="'.$new_row["section_id"].'">
                            <input type="hidden" name="semester" value="'.$new_row["semester"].'">
                            <input type="hidden" name="year" value="'.$new_row["year"].'">
                            <button type="submit">Submit Course Eval</button>
                            </form></td>';
                echo '</tr>';
            }

            echo '<form action="discussion.php" method="post">
                <button type="submit">View Discussion Boards</button>
                </form>';

            echo '</table>';
            echo '<br>';
            echo '<table style="border: 0px solid black; border-collapse: collapse;">';
            echo '<tr><td tyle="border: 0px solid black">Total Credits Earned</td></tr>';

            if ($student_result) {
                $student_row = mysqli_fetch_assoc($student_result);
                if ($student_row) {
                    echo '<tr>';
                    echo '<td style="border: 0px solid black">' . $student_row["total_credit"] . '</td>';
                    echo '</tr>';
                }
            }

            echo '</table>';
            echo '<br>';
            
            echo '<table style="border: 0px solid black; border-collapse: collapse;">';
            echo '<tr><td tyle="border: 0px solid black">Cumulative GPA</td></tr>';

            $class_query = "SELECT course_id, section_id, semester, year, grade FROM takes WHERE student_id = '$student_id'";
            $class_result = mysqli_query($connection, $class_query);
            $grade_points = 0;
            $credit_hours = 0;
            while ($class_row = mysqli_fetch_array($class_result, MYSQLI_ASSOC)) {
                $indiv_query = "SELECT credits FROM course WHERE course_id = '$class_row[course_id]'";
                $indiv_result = mysqli_query($connection, $indiv_query);
                while ($indiv_row = mysqli_fetch_array($indiv_result, MYSQLI_ASSOC)) {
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
            echo '<tr>';
            echo '<td style="border: 0px solid black">' . $grade_points/$credit_hours . '</td>';
            echo '</tr>';

            echo '</table>';
            echo '<br>';

            echo '<form action="index.html" method="post">
                <button type="submit">Go Back</button>
                </form>';
        }
        mysqli_close($connection);
    }
}
catch (Throwable $e){
    $error = $e->getMessage();
}

?>
</body>
</html>