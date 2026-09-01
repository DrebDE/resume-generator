<?php
/* ============================================================
   DYNAMIC RESUME GENERATOR
   Demonstrates: variable assignment, sequential logic,
   and nested if...elseif...else conditional statements.
   ============================================================ */

/* ------------------------------------------------------------
   TASK 1 — PART 1: GENERAL INFORMATION
   Declare variables for personal/general details.
   ------------------------------------------------------------ */
$fullName        = "Juan Dela Cruz";
$email           = "juan.delacruz@email.com";
$address         = "123 Mabini St., Quezon City, Philippines";
$phoneNumber     = "0917-123-4567";
$parentsName     = "Pedro Dela Cruz & Maria Dela Cruz";
$parentsContact  = "0918-765-4321";
$program         = "BS Information Technology"; // change to "BS Computer Science" to test the other branch
$photo           = "photo.jpg"; // path to photo file

/* ------------------------------------------------------------
   TASK 2 — PART 2: CAREER OBJECTIVE (depends on Part 1)
   Sequential/simple if...else based on $program.
   ------------------------------------------------------------ */
if ($program == "BS Information Technology") {
    $careerTrack = "Systems Administrator";
} elseif ($program == "BS Computer Science") {
    $careerTrack = "Software Developer";
} else {
    $careerTrack = "Undetermined";
}

$careerObjective = "To obtain a position as a " . $careerTrack .
    " where I can apply my academic knowledge and skills gained from my " .
    $program . " program, while contributing to organizational growth and " .
    "further developing my professional expertise.";

/* ------------------------------------------------------------
   TASK 3 — PART 3: TECHNICAL SKILLS (depends on Part 2)
   Nested if...elseif that evaluates $careerTrack.
   ------------------------------------------------------------ */
if ($program == "BS Information Technology") {

    if ($careerTrack == "Systems Administrator") {
        $coreSkills = "Linux OS, Apache Server Configuration, Hardware Troubleshooting, Network Administration";
    } else {
        $coreSkills = "General IT Support";
    }

} elseif ($program == "BS Computer Science") {

    if ($careerTrack == "Software Developer") {
        $coreSkills = "PHP, MySQL, Conditional Logic, Object-Oriented Programming";
    } else {
        $coreSkills = "General Programming Concepts";
    }

} else {
    $coreSkills = "No skill set defined.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $fullName; ?> - Resume</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 750px; margin: 30px auto; color: #222; }
        h1 { margin-bottom: 0; }
        .subtitle { color: #555; margin-top: 2px; }
        h2 { border-bottom: 2px solid #333; padding-bottom: 4px; margin-top: 25px; }
        .photo { float: right; width: 120px; border: 1px solid #ccc; margin-left: 15px; }
        .contact p { margin: 3px 0; }
    </style>
</head>
<body>

    <img class="photo" src="<?php echo $photo; ?>" alt="Photo of <?php echo $fullName; ?>">

    <h1><?php echo $fullName; ?></h1>
    <p class="subtitle"><?php echo $program; ?></p>

    <!-- ===================== GENERAL INFORMATION ===================== -->
    <h2>General Information</h2>
    <div class="contact">
        <p><strong>Email:</strong> <?php echo $email; ?></p>
        <p><strong>Address:</strong> <?php echo $address; ?></p>
        <p><strong>Phone Number:</strong> <?php echo $phoneNumber; ?></p>
        <p><strong>Parents' Name:</strong> <?php echo $parentsName; ?></p>
        <p><strong>Parents' Contact Number:</strong> <?php echo $parentsContact; ?></p>
    </div>

    <!-- ===================== CAREER OBJECTIVE ===================== -->
    <h2>Career Objective</h2>
    <p><?php echo $careerObjective; ?></p>
    <p><em>Career Track:</em> <?php echo $careerTrack; ?></p>

    <!-- ===================== TECHNICAL SKILLS ===================== -->
    <h2>Technical Skills</h2>
    <ul>
        <?php
        // Split the comma-separated $coreSkills string into individual <li> items
        $skillsArray = explode(",", $coreSkills);
        foreach ($skillsArray as $skill) {
            echo "<li>" . trim($skill) . "</li>";
        }
        ?>
    </ul>

</body>
</html>