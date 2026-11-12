
<?php
require 'config.php';

$id = $_POST['user_id'];
$firstname = $_POST['firstname'];
$middlename = $_POST['middlename'];
$lastname = $_POST['lastname'];
$birthdate = $_POST['birthdate'];
$gender = $_POST['gender'];
$email = $_POST['email'];
$course_id = $_POST['course_id'];


$check = mysqli_query($mysqli, "SELECT user_ID FROM users WHERE Email = '$email' AND user_ID != '$id'");
if (mysqli_num_rows($check) > 0) {
    die('Email already exists. <a href="edit.php?id=' . $id . '">Go back</a>');
}

$sql = "UPDATE users SET
        Firstname = '$firstname',
        Middlename = '$middlename',
        Lastname = '$lastname',
        Birthdate = '$birthdate',
        Gender = '$gender',
        Email = '$email'
        WHERE user_ID = '$id'";

mysqli_query($mysqli, $sql);


$sql = "UPDATE user_course SET
        course_ID = '$course_id'
        WHERE user_ID = '$id'";

mysqli_query($mysqli, $sql);


header("Location: index.php");
exit();
?>
