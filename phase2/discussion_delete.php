<?php /** @noinspection SqlNoDataSourceInspection */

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
                $course_id = $_POST["course_id"] ?? "";
                $section_id = $_POST["section_id"] ?? "";
                $semester = $_POST["semester"] ?? "";
                $year = $_POST["year"] ?? "";
                $content = $_POST["content"] ?? "";
                $student_id = $_POST["student_id"] ?? "";
                
                $delete_query = "DELETE FROM discussion WHERE student_id = '$student_id' AND course_id = '$course_id' 
                AND section_id = '$section_id' AND semester = '$semester' AND year = '$year' AND content = '$content'";
                $delete_result = mysqli_query($connection, $delete_query);
                echo "Deletion successful";
            }
        }
        mysqli_close($connection);
    }
}
catch (Throwable $e){
    echo $e->getMessage();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>UML Database</title>
</head>
<body>
<h1>Discussion Page</h1>

<form action="discussion.php" method="post">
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