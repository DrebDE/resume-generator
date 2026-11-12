<?php
require_once 'config.php';

$firstname = $_POST['firstname'];
$middlename = $_POST['middlename'];
$lastname = $_POST['lastname'];
$birthdate = $_POST['birthdate'];
$gender = $_POST['gender'];
$email = $_POST['email'];
$course_id = $_POST['course_id'];

$check = mysqli_query($mysqli, "SELECT user_ID FROM users WHERE Email = '$email'");
if (mysqli_num_rows($check) > 0) {
    die('Email already exists. <a href="add.php">Go back</a>');
}

$sql = "INSERT INTO users
(Firstname, Middlename, Lastname, Birthdate, Gender, Email, Date_Created)
VALUES
('$firstname', '$middlename', '$lastname', '$birthdate', '$gender', '$email', NOW())";

if (!mysqli_query($mysqli, $sql)) {
    die('Could not add user: ' . mysqli_error($mysqli));
}

$user_id = mysqli_insert_id($mysqli);

$sql = "INSERT INTO user_course (user_ID, course_ID)
VALUES ('$user_id', '$course_id')";

if (!mysqli_query($mysqli, $sql)) {
    die('Could not add course: ' . mysqli_error($mysqli));
}

header("Location: index.php");
?>
