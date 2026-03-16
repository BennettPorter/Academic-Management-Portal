<?php /** @noinspection SqlNoDataSourceInspection */

$id1 = $_POST['id1'];
$password = $_POST['password'];
$email1 = $_POST['email1'];
$id2 = $_POST['id2'];
$email2 = $_POST['email2'];
$file = fopen("dbii_user_data.txt", "r") or die("Error: Unable to open file!");

if (!empty($id1) && !empty($password)) {
   echo 'Success';
}

echo fgets($file);
fclose($file);
?>