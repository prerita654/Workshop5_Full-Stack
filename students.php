<?php
require 'header.php';

echo "<h2>Student List</h2>";

if (!file_exists("students.txt")) {
    echo "No student records found.";
} else {
    $lines = file("students.txt");

    foreach ($lines as $line) {
        list($name, $email, $skills) = explode("|", trim($line));
        $skillsArray = explode(",", $skills);

        echo "<strong>Name:</strong> $name <br>";
        echo "<strong>Email:</strong> $email <br>";
        echo "<strong>Skills:</strong> ";
        echo "<pre>";
        print_r($skillsArray);
        echo "</pre><hr>";
    }
}

require 'footer.php';
?>
