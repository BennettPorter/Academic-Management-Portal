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
                $reply_id = $_POST["reply_id"] ?? "";
                $student_id = $_POST["student_id"] ?? "";
                $content = $_POST["content"] ?? "";
                $content = "Replying to " . $reply_id . ": " . $content;
                
                $insert_query = "INSERT INTO discussion (student_id, course_id, section_id, semester, year, content) VALUES 
                ('$student_id', '$course_id', '$section_id', '$semester', $year, '$content')";
                $insert_result = mysqli_query($connection, $insert_query);
                echo "Post successful";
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