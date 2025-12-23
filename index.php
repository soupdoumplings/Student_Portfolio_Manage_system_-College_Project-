<?php 
// Homepage of Student Portfolio Manager
// Uses header and footer via require
require 'header.php'; 
?>

<section id="showcase">
    <div class="container">
        <h1>Student Portfolio Manager: Chaos. Caffeine. Code.</h1>
        <p>Powered by espresso, Red Bull, and pure chaos.</p>
    </div>
</section>

<section id="main">
    <div class="container">
        <article id="main-col">
            <h1 class="page-title">About This Application</h1>
            <p>
                Add students, check portfolios, upload files — all in one place!.
            </p>
            <ul class="actions">
                <li><a href="add_student.php"><button>Add Student Info</button></a></li>
                <li><a href="upload.php"><button>Upload Portfolio File</button></a></li>
                <li><a href="students.php"><button>View Students</button></a></li>
            </ul>
        </article>
    </div>
</section>

<?php require 'footer.php'; ?>
