<?php
require 'header.php';
require_once 'functions.php';

$successMsg = "";
$fileErr = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_FILES["file"]) || $_FILES["file"]["error"] == UPLOAD_ERR_NO_FILE) {
        $fileErr = "Please select a file to upload.";
    } else {
        try {
            if ($_FILES["file"]["error"] !== UPLOAD_ERR_OK) {
                throw new Exception("File upload failed with error code: " . $_FILES["file"]["error"]);
            }
            
            $msg = uploadPortfolioFile($_FILES["file"]);
            $successMsg = $msg;
            
        } catch (Exception $e) {
            $fileErr = $e->getMessage();
        }
    }
}
?>

<section id="main">
    <div class="container">
        <h1 class="page-title">Upload Portfolio File</h1>

        <?php if ($successMsg): ?>
            <div class="success"><?php echo "<p>Uploaded File: <a href='uploads/$successMsg'>$successMsg</a></p>"; ?></div>
        <?php endif; ?>
        
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data">
            <div>
                <label>Select Portfolio File (PDF, JPG, PNG only, Max 2MB)</label>
                <input type="file" name="file" accept=".pdf,.jpg,.jpeg,.png">
                <span class="error"><?php echo htmlspecialchars($fileErr); ?></span>
            </div>
            <button type="submit" name="submit">Upload File</button>
        </form>
    </div>
</section>

<?php require 'footer.php'; ?>
