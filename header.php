<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Portfolio Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container">
            <div id="branding">
                <h1><span class="highlight">Student</span> Portfolio</h1>
            </div>
            <nav>
                <ul>
                    <li>
                        <a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF'])=='index.php' ? 'active' : ''; ?>">Home</a>
                    </li>
                    <li>
                        <a href="add_student.php" class="<?php echo basename($_SERVER['PHP_SELF'])=='add_student.php' ? 'active' : ''; ?>">Add Student</a>
                    </li>
                    <li>
                        <a href="upload.php" class="<?php echo basename($_SERVER['PHP_SELF'])=='upload.php' ? 'active' : ''; ?>">Upload Portfolio</a>
                    </li>
                    <li>
                        <a href="students.php" class="<?php echo basename($_SERVER['PHP_SELF'])=='students.php' ? 'active' : ''; ?>">View Students</a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>
    <div class="container">
