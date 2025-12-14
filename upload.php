<?php
require 'header.php';

// CUSTOM FUNCTION

function uploadPortfolioFile($file) {
    $allowedTypes = ['application/pdf', 'image/jpeg', 'image/png'];
    $maxSize = 2 * 1024 * 1024; // 2MB
    $uploadDir = "uploads/";

    if ($file['error'] !== 0) {
        throw new Exception("File upload error.");
    }

    if (!in_array($file['type'], $allowedTypes)) {
        throw new Exception("Invalid file type.");
    }

    if ($file['size'] > $maxSize) {
        throw new Exception("File size exceeds 2MB.");
    }

    if (!is_dir($uploadDir)) {
        throw new Exception("Upload directory not found.");
    }

    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $newName = "portfolio_" . time() . "." . $extension;

    if (!move_uploaded_file($file['tmp_name'], $uploadDir . $newName)) {
        throw new Exception("Failed to upload file.");
    }

    return "File uploaded successfully as " . $newName;
}

// FORM HANDLING

$message = "";

try {
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $message = uploadPortfolioFile($_FILES['portfolio']);
    }
} catch (Exception $e) {
    $message = "Error: " . $e->getMessage();
}
?>

<h2>Upload Portfolio File</h2>

<p><?php echo $message; ?></p>

<form method="post" enctype="multipart/form-data">
    Select file:
    <input type="file" name="portfolio"><br><br>
    <input type="submit" value="Upload">
</form>

<?php
require 'footer.php';
?>
