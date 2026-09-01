<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>
        body {
            font-family: Calibri, Arial, sans-serif;
            margin: 20px;
            padding: 10px;
        }

        input, select {
            margin-bottom: 10px;
            padding: 5px;
        }

        button {
            padding: 7px 15px;
        }
    </style>
</head>

<body>

<?php

/* FORM FIRST */

if (!isset($_POST["generate"])) {

    echo "<h1>Resume Generator Form</h1>";

    echo "<form method='POST'>";

    echo "<p><strong>Full Name : </strong>";
    echo "<input type='text' name='fullName' required></p>";

    echo "<p><strong>Email : </strong>";
    echo "<input type='email' name='email' required></p>";

    echo "<p><strong>Address : </strong>";
    echo "<input type='text' name='address' required></p>";

    echo "<p><strong>Phone Number : </strong>";
    echo "<input type='text' name='phoneNumber' required></p>";

    echo "<p><strong>Father's Name : </strong>";
    echo "<input type='text' name='fathersName' required></p>";

    echo "<p><strong>Mother's Name : </strong>";
    echo "<input type='text' name='mothersName' required></p>";

    echo "<p><strong>Parents Contact : </strong>";
    echo "<input type='text' name='parentsContact' required></p>";

    echo "<p><strong>Program : </strong>";

    echo "<select name='program' required>";
    echo "<option value=''>Select Program</option>";
    echo "<option value='BS Information Technology'>BS Information Technology</option>";
    echo "<option value='BS Computer Science'>BS Computer Science</option>";
    echo "</select></p>";

    echo "<button type='submit' name='generate'>Generate Resume</button>";

    echo "</form>";

} else {

    $fullName = $_POST["fullName"];
    $email = $_POST["email"];
    $address = $_POST["address"];
    $phoneNumber = $_POST["phoneNumber"];
    $fathersName = $_POST["fathersName"];
    $mothersName = $_POST["mothersName"];
    $parentsContact = $_POST["parentsContact"];
    $program = $_POST["program"];
    $photo = "photo.jpg";


    echo "<h1>$fullName</h1>";

    echo "<p><strong>Email : </strong>$email</p>";

    echo "<p><strong>Address : </strong>$address</p>";

    echo "<p><strong>Phone Number : </strong>$phoneNumber</p>";

    echo "<p><strong>Fathers' Name : </strong>$fathersName</p>";

    echo "<p><strong>Mothers' Name : </strong>$mothersName</p>";

    echo "<p><strong>Parents Contact : </strong>$parentsContact</p>";

    echo "<p><strong>Program : </strong>$program</p>";

    echo "<hr>";



    /* Task 2 - Career Objective */


    if ($program == "BS Information Technology") {

        $careerTrack = "Systems Administrator";

    } else if ($program == "BS Computer Science") {

        $careerTrack = "Software Developer";

    } else {

        $careerTrack = "Undetermined";
    }


    echo "<h2>Career Objective</h2>";

    echo "<p><strong>Career Track : </strong>$careerTrack</p>";

    echo "<hr>";



    /* Task 3 - Technical Skills */


    if ($careerTrack == "Systems Administrator") {

        $coreSkills = "Linux OS, Apache Server Configuration, Hardware Troubleshooting";

    } else if ($careerTrack == "Software Developer") {

        $coreSkills = "PHP, MySQL, Conditional Logic, Object-Oriented Programming";

    } else {

        $coreSkills = "Undetermined";
    }


    echo "<h2>Technical Skills </h2>";

    $listItems = str_replace(", ", "</li><li>", $coreSkills);

    echo "<ul><li>$listItems</li></ul>";

}

?>

</body>
</html>