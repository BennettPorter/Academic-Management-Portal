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
                <input type="text" name="student_id1" size="8" maxlength="8" required oninvalid="this.setCustomValidity('Please enter a student_id')" oninput="this.setCustomValidity('')"/>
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

$student_id1 = $_POST['student_id1'] ?? "";
$error = "";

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
                $query = "SELECT instructor_id FROM advising WHERE student_id = '$student_id1'";
                $result = mysqli_query($connection, $query);
                while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
                    if ($row['instructor_id'] !== $_SESSION['id']) {
                        $error = 'Query failed, cannot view students who are not your advisee';
                    } else {
                        $class_query = "SELECT course_id, section_id, semester, year, grade FROM takes WHERE student_id = '$student_id1'";
                        $class_result = mysqli_query($connection, $class_query);
                        $grade_points = 0;
                        $credit_hours = 0;
                        while ($class_row = mysqli_fetch_array($class_result, MYSQLI_ASSOC)) {
                            echo $class_row["course_id"] . " " . $class_row["section_id"] . " " . $class_row["semester"] . " " . $class_row["year"] . " " . $class_row["grade"] . "<br>";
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
                        echo " GPA: " . $grade_points/$credit_hours . "<br>";
                        $undergrad_query = "SELECT student_id FROM undergraduate WHERE student_id = '$student_id1'";
                        $undergrad_result = mysqli_query($connection, $undergrad_query);
                        if ($undergrad_result->num_rows !== 0) {
                            echo "Credits remaining: ";
                            if (120-$credit_hours < 0) {
                                echo "0";
                            } else {
                                echo 120-$credit_hours;
                            }
                        } else {
                            $masters_query = "SELECT student_id FROM master WHERE student_id = '$student_id1'";
                            $masters_result = mysqli_query($connection, $masters_query);
                            if ($masters_result->num_rows !== 0) {
                            echo "Credits remaining: ";
                            if (30-$credit_hours < 0) {
                                echo "0";
                            } else {
                                echo 30-$credit_hours;
                            }
                            } else {
                                echo "Credits remaining: ";
                            if (42-$credit_hours < 0) {
                                echo "0";
                            } else {
                                echo 42-$credit_hours;
                            }
                            }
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