<?php

$name = "Jackal";
$gender = "male";
$age = 20;

if ($gender == "male") {
    echo "<h3 style='color: blue;'>$name</h3>";
} elseif ($gender == "female") {
    echo "<h1 style='color: red;'>$name</h1>";
}

if ($age == 20) {
    echo "<p>Age: <span style='color: blue;'>$age</span></p>";
} elseif ($age == 21) {
    echo "<p>Age: <span style='color: green;'>$age</span></p>";
} elseif ($age == 22) {
    echo "<p>Age: <span style='color: red;'>$age</span></p>";
} elseif ($age == 23) {
    echo "<p style='color: pink;'>Age: </p>" .$age;
}

echo "<p>Gender: $gender</p>";

?>