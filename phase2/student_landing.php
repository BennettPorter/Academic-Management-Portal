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
                $prereq_id = "";
                $missing_prereqs = [];
                $duplicate = false;
                $student_id = $_SESSION['id'];
                
                $takes_query = "SELECT course_id FROM takes WHERE student_id = '$student_id'";
                $takes_result = mysqli_query($connection, $takes_query);
                while ($takes_row = mysqli_fetch_array($takes_result, MYSQLI_ASSOC)) {
                    if ($takes_row["course_id"] === $course_id){
                        $duplicate = true;
                    }
                }

                $query = "SELECT prereq_id FROM prereq WHERE course_id = '$course_id'";
                $result = mysqli_query($connection, $query);
                while ($row = mysqli_fetch_assoc($result)) {
                    $prereq_id = $row["prereq_id"];
                    $check_query = "SELECT 1 FROM takes WHERE student_id = '$student_id' AND course_id = '$prereq_id' LIMIT 1";
                    $check_result = mysqli_query($connection, $check_query);
                    if (!mysqli_fetch_assoc($check_result)) {
                        $missing_prereqs[] = $prereq_id;
                    }
                }

                if ($duplicate) {
                    echo "You already take/taken this class.";
                } else if (!empty($missing_prereqs)) {
                    echo "You are missing these prerequisite(s): " . implode(", ", $missing_prereqs);
                } else {
                    $insert_query = "INSERT INTO takes (student_id, course_id, section_id, semester, year, grade) VALUES
                    ('$student_id', '$course_id', '$section_id', '$semester', $year, null)";
                    $insert_result = mysqli_query($connection, $insert_query);
                    if ($insert_result) {
                        $new_query = "SELECT credits FROM course WHERE course_id = '$course_id'";
                        $new_result = mysqli_query($connection, $new_query);
                        if ($new_result) {
                            $new_row = mysqli_fetch_assoc($new_result);
                            if ($new_row) {
                                $new_credits = $new_row["credits"];
                                $update_query = "UPDATE student SET total_credit = total_credit + '$new_credits' WHERE student_id = '$student_id'";
                                $update_result = mysqli_query($connection, $update_query);
                                $section_query = "UPDATE section SET capacity = capacity + 1 WHERE course_id = '$course_id'";
                                $section_result = mysqli_query($connection, $section_query);
                                echo "Successfully registered class";
                            } 
                        }
                    } else {
                        throw new Exception(mysqli_error($connection));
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

<!DOCTYPE html>
<html lang="en">
<head>
    <title>UML Database</title>
</head>
<body>
<h1>Student Page</h1>

<form action="student.php" method="post">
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