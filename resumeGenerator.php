<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
     body {
        font-family: Calibri, Arial, sans-serif; /* one font for everything */
        margin: 20px;
        padding: 10px;
    }
</style>
</head>
<body>
    <?php
    /* Task ! - General Information 
        Variables:
        Fullname, email, address, phone number, parents name and contact number, program*/

    $fullName = "Dranrev L. Eslao";
    $email = "24ur0307@psu.edu.ph";
    $address = "Zone 4 Cabuloan, Urdaneta City, Pangasinan";
    $phoneNumber = "09631554063";
    $fathersName = "Bernardo B. Eslao Jr.";
    $mothersName = "Rhea G. Lanuza";
    $parentsContact = "09300962932";
    $program = "BS Information Technology";
    $photo = "photo.jpg";

    echo "<h1>$fullName</h1>";
    echo "<p><strong>Email : </strong>$email</p>";
    echo "<p><strong>Address : </strong>$address</p>";
    echo "<p><strong>Phone Number : </strong>$phoneNumber</p>";
    echo "<p><strong>Fathers' Name : </strong>$fathersName</p>";
    echo "<p><strong>Mothers' Name : </strong>$mothersName</p>";
    echo "<p><strong>Program : </strong>$program</p>";
    echo "<hr>";


    /* Task 2 - Career Objective */


    if ($program == "BS Information Technology") {
        $careerTrack = "Systems Administrator";
    }else if ($program == "BS Computer Science") {
        $careerTrack = "Software Developer";
    }else {
        $careerTrack = "Undetermined";
    }

    echo "<h2>Career Objective</h2>";
    echo "<p><strong>Career Track : </strong>$careerTrack</P>";
    echo "<hr>";


    /*Task 3 - Technical Skills*/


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

?>
</body>
</html>