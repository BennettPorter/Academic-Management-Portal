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

<form action="student.php" method="post">
    <table style="border: 0">
        <tr>
            <td>Click a Section to Register</td>
        </tr>
    </table>
</form>
</body>
</html>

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
