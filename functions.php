<?php

// Function: Format student name
function formatName($name) {
    return ucwords(strtolower(trim($name)));
}

// Function: Validate email address
function validateEmail($email) {
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return $email;
    }
    return false;
}

// Function: Clean skills array
function cleanSkills($string) {
    $skills = array_filter(array_map('trim', explode(',', $string)));
    return array_values($skills);
}

// Function: Save student to file
function saveStudent($name, $email, $skillsArray) {
    $file = 'students.txt';
    $skillsString = implode(', ', $skillsArray);
    $data = "$name | $email | $skillsString" . PHP_EOL;
    
    if (file_put_contents($file, $data, FILE_APPEND | LOCK_EX) === false) {
        throw new Exception("Error writing to file.");
    }
    return true;
}

// Function: Upload portfolio file
function uploadPortfolioFile($file) {
    $targetDir = "uploads/";
    
    if (!is_dir($targetDir)) {
        if (!mkdir($targetDir, 0777, true)) {
            throw new Exception("Failed to create upload directory.");
        }
    }

    $fileName = basename($file["name"]);
    $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $fileSize = $file["size"];
    
    if ($fileSize > 2 * 1024 * 1024) {
        throw new Exception("File is too large. Max 2MB allowed.");
    }
    
    $allowedTypes = ["jpg", "png", "pdf"];
    if (!in_array($fileType, $allowedTypes)) {
        throw new Exception("Invalid file format. Only JPG, PNG, and PDF are allowed.");
    }
    
    $newFileName = time() . "_" . str_replace(" ", "_", $fileName);
    $targetFilePath = $targetDir . $newFileName;
    
    if (move_uploaded_file($file["tmp_name"], $targetFilePath)) {
        return $newFileName;
    } else {
        throw new Exception("There was an error moving the uploaded file.");
    }
}
?>
