<!DOCTYPE html>
<html lang="en">
<head>
    <title>UML Database</title>
</head>
<body>
<h1>Instructor Page</h1>

<?php if (!empty($error)): ?>
    <p style="color:red;"><?= $error ?></p>
<?php endif; ?>

<form action="instructor_landing.php" method="post">
    <table style="border: 0">
        <tr>
            <td>Input Advisee:</td>
        </tr>
        <tr>
            <td>
                <input type="text" name="student_id1" size="10" required oninvalid="this.setCustomValidity('Please enter a student_id')" oninput="this.setCustomValidity('')"/>
            </td>
        </tr>
        <tr>
            <td colspan="2" style="align-items: center">
                <input type="submit" value="Submit"/>
            </td>
        </tr>
    </table>
</form>
<form action="instructor_section.php" method="post">
    <table style="border: 0">
        <tr>
            <td>Sections List</td>
        </tr>
        <tr>
            <td colspan="2" style="align-items: center">
                <input type="submit" value="View Sections"/>
            </td>
        </tr>
    </table>
</form>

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
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $teaches_query = "SELECT course_id, section_id, semester, year FROM teaches WHERE instructor_id = '$_SESSION[id]'";
                $teaches_result = mysqli_query($connection, $teaches_query);
                while ($teaches_row = mysqli_fetch_array($teaches_result, MYSQLI_ASSOC)) {
                    $section_query = "SELECT course_id, section_id, semester, year, building, room_number, time_slot_id, capacity FROM section WHERE 
                    course_id = '$teaches_row[course_id]' AND section_id = '$teaches_row[section_id]' AND semester = '$teaches_row[semester]' AND year = '$teaches_row[year]'";
                    $section_result = mysqli_query($connection, $section_query);
                    while ($section_row = mysqli_fetch_array($section_result, MYSQLI_ASSOC)) {
                        echo $section_row['course_id'] . " " . $section_row['section_id'] . " " . $section_row['semester'] . " " . $section_row['year'] 
                        . " " . $section_row['building'] . " " . $section_row['room_number'] . " " . $section_row['time_slot_id'] . " " . $section_row['capacity'] . "<br>";
                        $student_query = "SELECT student_id, grade FROM takes WHERE course_id = '$section_row[course_id]' AND section_id = '$section_row[section_id]' 
                        AND semester = '$section_row[semester]' AND year = '$section_row[year]'";
                        $student_result = mysqli_query($connection, $student_query);
                        while ($student_row = mysqli_fetch_array($student_result, MYSQLI_ASSOC)) {
                            $name_query = "SELECT student_id, name FROM student WHERE student_id = '$student_row[student_id]'";
                            $name_result = mysqli_query($connection, $name_query);
                            while ($name_row = mysqli_fetch_array($name_result, MYSQLI_ASSOC)) {
                            echo '<tr>';
                            echo '<td style="border: 1px solid black">' . $name_row["student_id"] . " " . '</td>';
                            echo '<td style="border: 1px solid black">' . $name_row["name"] . " " . '</td>';
                            echo '<td style="border: 1px solid black">' . $student_row["grade"] . " " . '</td>';
                            echo '</tr>';
                            echo "<br>";
                            }
                        }
                        echo "<br>";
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
