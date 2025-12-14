<?php
require 'header.php';

// CUSTOM FUNCTIONS

function formatName($name) {
    return ucwords(trim($name));
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function cleanSkills($string) {
    $skills = explode(",", $string);
    return array_map('trim', $skills);
}

function saveStudent($name, $email, $skillsArray) {
    $data = $name . "|" . $email . "|" . implode(",", $skillsArray) . PHP_EOL;
    file_put_contents("students.txt", $data, FILE_APPEND);
}

// FORM HANDLING 

$message = "";

try {
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $name = formatName($_POST['name']);
        $email = $_POST['email'];
        $skillsString = $_POST['skills'];

        if (empty($name) || empty($email) || empty($skillsString)) {
            throw new Exception("All fields are required.");
        }

        if (!validateEmail($email)) {
            throw new Exception("Invalid email format.");
        }

        $skillsArray = cleanSkills($skillsString);
        saveStudent($name, $email, $skillsArray);

        $message = "Student information saved successfully!";
    }
} catch (Exception $e) {
    $message = "Error: " . $e->getMessage();
}
?>

<h2>Add Student Info</h2>

<p><?php echo $message; ?></p>

<form method="post">
    Name: <input type="text" name="name"><br><br>
    Email: <input type="text" name="email"><br><br>
    Skills (comma separated): <input type="text" name="skills"><br><br>
    <input type="submit" value="Save Student">
</form>

<?php
require 'footer.php';
?>
