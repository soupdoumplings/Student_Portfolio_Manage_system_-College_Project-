<?php
include 'header.php';
require_once 'functions.php';

$name = $email = $skills = "";
$nameErr = $emailErr = $skillsErr = "";
$successMsg = $errorMsg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // For Validating Name
    if (empty($_POST["name"])) {
        $nameErr = "Name is required";
    } else {
        $name = formatName($_POST["name"]);
    }

    // For Validating Email
    if (empty($_POST["email"])) {
        $emailErr = "Email is required";
    } else {
        $email = trim($_POST["email"]);
        if (!validateEmail($email)) {
            $emailErr = "Invalid email format";
            $email = "";
        }
    }

    // For Validating Skills
    if (empty($_POST["skills"])) {
        $skillsErr = "Skills are required";
    } else {
        $skills = $_POST["skills"];
        $skillsArray = cleanSkills($skills);

        if (empty($skillsArray)) {
            $skillsErr = "Please enter at least one valid skill";
        }
    }

    // For Saving if no errors
    if (empty($nameErr) && empty($emailErr) && empty($skillsErr)) {
        try {
            if (saveStudent($name, $email, $skillsArray)) {
                $successMsg = "Student added successfully!";
                // Reset form
                $_POST = array();
                $name = $email = $skills = "";
            }
        } catch (Exception $e) {
            $errorMsg = "Error: " . $e->getMessage();
        }
    }
}
?>

<section id="main">
    <div class="container">
        <h1 class="page-title">Add Student Info</h1>
        
        <?php if ($successMsg): ?>
            <div class="success"><?php echo htmlspecialchars($successMsg); ?></div>
        <?php endif; ?>
        
        <?php if ($errorMsg): ?>
            <div class="error"><?php echo htmlspecialchars($errorMsg); ?></div>
        <?php endif; ?>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <div>
                <label>Name</label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>" placeholder="Full Name">
                <span class="error"><?php echo htmlspecialchars($nameErr); ?></span>
            </div>
            <div>
                <label>Email</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" placeholder="Email Address">
                <span class="error"><?php echo htmlspecialchars($emailErr); ?></span>
            </div>
            <div>
                <label>Skills (comma-separated)</label>
                <textarea name="skills" placeholder="PHP, HTML, CSS"><?php echo htmlspecialchars($skills); ?></textarea>
                <span class="error"><?php echo htmlspecialchars($skillsErr); ?></span>
            </div>
            <button type="submit" name="submit">Add Student</button>
        </form>
    </div>
</section>

<?php include 'footer.php'; ?>
