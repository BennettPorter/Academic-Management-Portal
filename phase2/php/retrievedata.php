<?php /** @noinspection SqlNoDataSourceInspection */

$email1 = $_POST['email1'] ?? "";
$error = "";
$info = "";

if (!empty($email1)) {
    $file = file_get_contents("dbii_user_data.txt");

    if ($file !== false) {
        $lines = explode(PHP_EOL, $file);
        $found = false;

        foreach ($lines as $line) {
            list($fileEmail, $fileID, $filePassword) = explode(" ", $line);

            if ($fileEmail === $email1) {
                $found = true;
                $info = "UML ID: $fileID<br>Password: $filePassword";
            }
        }

        if (!$found) {
            $error = "Invalid Email";
        }
    }
    else {
        $error = "Error: Unable to open file.";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>UML Database</title>
</head>
<body>
<h1>Welcome</h1>
<h2>UML Database</h2>

<?php if (!empty($error)): ?>
    <p style="color:red;"><?= $error ?></p>
<?php endif; ?>

<?php if (!empty($info)): ?>
    <p><?= $info ?></p>
<?php endif; ?>

<form action="index.php" method="post">
    <table style="border: 0">
        <tr>
            <td>Enter UML ID</td>
        </tr>
        <tr>
            <td>
                <input type="text" name="id1" size="8" maxlength="8" required oninvalid="this.setCustomValidity('Please enter an ID')" oninput="this.setCustomValidity('')"/>
            </td>
        </tr>
        <tr>
            <td>Enter Password</td>
        </tr>
        <tr>
            <td>
                <input type="text" name="password" size="25" required oninvalid="this.setCustomValidity('Please enter a password')" oninput="this.setCustomValidity('')"/>
            </td>
        </tr>
        <tr>
            <td colspan="2" style="align-items: center">
                <input type="submit" value="Submit"/>
            </td>
        </tr>
    </table>
</form>
<form action="retrievedata.php" method="post">
    <table style="border: 0">
        <tr>
            <td>Forgot Info? Enter Email to Retrieve</td>
        </tr>
        <tr>
            <td>
                <input type="text" name="email1" size="25" required oninvalid="this.setCustomValidity('Please enter an email')" oninput="this.setCustomValidity('')"/>
            </td>
        </tr>
        <tr>
            <td colspan="2" style="align-items: center">
                <input type="submit" value="Submit"/>
            </td>
        </tr>
    </table>
</form>
<form action="resetpassword.php" method="post">
    <table style="border: 0">
        <tr>
            <td>Reset Password? Enter UML ID</td>
        </tr>
        <tr>
            <td>
                <input type="text" name="id2" size="8" maxlength="8" required oninvalid="this.setCustomValidity('Please enter an ID')" oninput="this.setCustomValidity('')"/>
            </td>
        </tr>
        <tr>
            <td>Enter Email</td>
        </tr>
        <tr>
            <td>
                <input type="text" name="email2" size="25" required oninvalid="this.setCustomValidity('Please enter an email')" oninput="this.setCustomValidity('')"/>
            </td>
        </tr>
        <tr>
            <td>Enter New Password</td>
        </tr>
        <tr>
            <td>
                <input type="text" name="newPassword" size="25" required oninvalid="this.setCustomValidity('Please enter a password')" oninput="this.setCustomValidity('')"/>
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