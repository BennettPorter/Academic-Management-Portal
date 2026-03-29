<?php /** @noinspection SqlNoDataSourceInspection */

$course_id = $_POST['course_id'] ?? "";
$section_id = $_POST['section_id'] ?? "";
$semester = $_POST['semester'] ?? "";
$year = $_POST['year'] ?? "";
$building = $_POST['building'] ?? "";
$room_number = $_POST['room_number'] ?? "";
$time_slot_id = $_POST['time_slot_id'] ?? "";
$capacity = $_POST['capacity'] ?? "";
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
                $capacity = (int)$capacity;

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
            <td>Capactiy (Should be 0)</td>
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
</body>
</html>