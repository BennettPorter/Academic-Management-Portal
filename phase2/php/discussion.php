<!DOCTYPE html>
<html lang="en">
<head>
    <title>UML Database</title>
</head>
<body>
<h1>Discussion Page</h1>

<?php if (!empty($error)): ?>
    <p style="color:red;"><?= $error ?></p>
<?php endif; ?>

<?php if (!empty($info)): ?>
    <p><?= $info ?></p>
<?php endif; ?>



<table style="border: 0">
        <tr>
            <td>Your Discussion Boards</td>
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
            $student_id = $_SESSION['id'];
            $new_query = "SELECT course_id, section_id, semester, year FROM takes WHERE student_id = '$student_id' AND semester = 'Spring' AND year = 2026";
            $new_result = mysqli_query($connection, $new_query);

            while ($new_row = mysqli_fetch_array($new_result, MYSQLI_ASSOC)) {
                echo '<table style="border: 1px solid black; border-collapse: collapse;">';
                echo '<tr><td> ' . $new_row["course_id"] . " " . $new_row["section_id"] . " " . $new_row["semester"] . " " . $new_row["year"] . ' </td></tr>';
                echo '<tr><td style="border: 1px solid black">Student ID</td><td style="border: 1px solid black">Content</td></tr>';
                $under_query = "SELECT student_id, content FROM discussion WHERE course_id = '$new_row[course_id]' AND section_id = '$new_row[section_id]' 
                AND semester = '$new_row[semester]' AND year = '$new_row[year]'";
                $under_result = mysqli_query($connection, $under_query);
                while ($under_row = mysqli_fetch_array($under_result, MYSQLI_ASSOC)) {
                    echo '<tr>';
                    echo '<td style="border: 1px solid black">' . $under_row["student_id"] . '</td>';
                    echo '<td style="border: 1px solid black">' . $under_row["content"] . '</td>';
                    echo '<td>
                            <form action="discussion_reply.php" method="post">
                            <input type="hidden" name="student_id" value="'.$student_id.'">
                            <input type="hidden" name="course_id" value="'.$new_row["course_id"].'">
                            <input type="hidden" name="section_id" value="'.$new_row["section_id"].'">
                            <input type="hidden" name="semester" value="'.$new_row["semester"].'">
                            <input type="hidden" name="year" value="'.$new_row["year"].'">
                            <input type="hidden" name="reply_id" value="'.$under_row["student_id"].'">
                            <input type="text" name="content" size="8" maxlength="200" required oninvalid="this.setCustomValidity(Please enter content)" oninput="this.setCustomValidity()"/>
                            <button type="submit">Reply to Post</button>
                            </form></td>';
                    echo '</tr>';
                }
                echo '<tr><td>
                            <form action="discussion_post.php" method="post">
                            <input type="text" name="content" size="8" maxlength="200" required oninvalid="this.setCustomValidity(Please enter content)" oninput="this.setCustomValidity()"/>
                            <input type="hidden" name="student_id" value="'.$student_id.'">
                            <input type="hidden" name="course_id" value="'.$new_row["course_id"].'">
                            <input type="hidden" name="section_id" value="'.$new_row["section_id"].'">
                            <input type="hidden" name="semester" value="'.$new_row["semester"].'">
                            <input type="hidden" name="year" value="'.$new_row["year"].'">
                            <button type="submit">Make New Post</button>
                            </form></td></tr>';
                echo '</table>';
                echo '<br>';
            }

            echo '<table style="border: 1px solid black; border-collapse: collapse;">';
            echo '<tr><td>Discussion Boards You Grade</td></tr>';
            echo '</table>';

            $grade_query = "SELECT course_id, section_id, semester, year FROM grader WHERE student_id = '$student_id' AND semester = 'Spring' AND year = 2026";
            $grade_result = mysqli_query($connection, $grade_query);

            while ($grade_row = mysqli_fetch_array($grade_result, MYSQLI_ASSOC)) {
                echo '<table style="border: 1px solid black; border-collapse: collapse;">';
                echo '<tr><td> ' . $grade_row["course_id"] . " " . $grade_row["section_id"] . " " . $grade_row["semester"] . " " . $grade_row["year"] . ' </td></tr>';
                echo '<tr><td style="border: 1px solid black">Student ID</td><td style="border: 1px solid black">Content</td></tr>';
                $master_query = "SELECT student_id, content FROM discussion WHERE course_id = '$grade_row[course_id]' AND section_id = '$grade_row[section_id]' 
                AND semester = '$grade_row[semester]' AND year = '$grade_row[year]'";
                $master_result = mysqli_query($connection, $master_query);
                while ($master_row = mysqli_fetch_array($master_result, MYSQLI_ASSOC)) {
                    echo '<tr>';
                    echo '<td style="border: 1px solid black">' . $master_row["student_id"] . '</td>';
                    echo '<td style="border: 1px solid black">' . $master_row["content"] . '</td>';
                    echo '<td>
                            <form action="discussion_delete.php" method="post">
                            <input type="hidden" name="student_id" value="'.$master_row["student_id"].'">
                            <input type="hidden" name="course_id" value="'.$grade_row["course_id"].'">
                            <input type="hidden" name="section_id" value="'.$grade_row["section_id"].'">
                            <input type="hidden" name="semester" value="'.$grade_row["semester"].'">
                            <input type="hidden" name="year" value="'.$grade_row["year"].'">
                            <input type="hidden" name="content" value="'.$master_row["content"].'">
                            <button type="submit">Delete Post</button>
                            </form></td>';
                    echo '</tr>';
                }
                echo '</table>';
                echo '<br>';
            }

            echo '<table style="border: 1px solid black; border-collapse: collapse;">';
            echo '<tr><td>Discussion Boards You TA</td></tr>';
            echo '</table>';

            $ta_query = "SELECT course_id, section_id, semester, year FROM teacher_assistant WHERE student_id = '$student_id' AND semester = 'Spring' AND year = 2026";
            $ta_result = mysqli_query($connection, $ta_query);

            while ($ta_row = mysqli_fetch_array($ta_result, MYSQLI_ASSOC)) {
                echo '<table style="border: 1px solid black; border-collapse: collapse;">';
                echo '<tr><td> ' . $ta_row["course_id"] . " " . $ta_row["section_id"] . " " . $ta_row["semester"] . " " . $ta_row["year"] . ' </td></tr>';
                echo '<tr><td style="border: 1px solid black">Student ID</td><td style="border: 1px solid black">Content</td></tr>';
                $master_query = "SELECT student_id, content FROM discussion WHERE course_id = '$ta_row[course_id]' AND section_id = '$ta_row[section_id]' 
                AND semester = '$ta_row[semester]' AND year = '$ta_row[year]'";
                $phd_result = mysqli_query($connection, $phd_query);
                while ($phd_row = mysqli_fetch_array($phd_result, MYSQLI_ASSOC)) {
                    echo '<tr>';
                    echo '<td style="border: 1px solid black">' . $phd_row["student_id"] . '</td>';
                    echo '<td style="border: 1px solid black">' . $phd_row["content"] . '</td>';
                    echo '<td>
                            <form action="discussion_delete.php" method="post">
                            <input type="hidden" name="student_id" value="'.$phd_row["student_id"].'">
                            <input type="hidden" name="course_id" value="'.$ta_row["course_id"].'">
                            <input type="hidden" name="section_id" value="'.$ta_row["section_id"].'">
                            <input type="hidden" name="semester" value="'.$ta_row["semester"].'">
                            <input type="hidden" name="year" value="'.$ta_row["year"].'">
                            <input type="hidden" name="content" value="'.$phd_row["content"].'">
                            <button type="submit">Delete Post</button>
                            </form></td>';
                    echo '</tr>';
                }
                echo '</table>';
                echo '<br>';
            }


            echo '<form action="student.php" method="post">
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