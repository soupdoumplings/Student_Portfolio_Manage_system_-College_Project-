<?php
require 'header.php';
?>

<section id="main">
    <div class="container">
        <h1 class="page-title">Registered Students</h1>
        
        <?php
        $file = 'students.txt';
        
        if (file_exists($file) && filesize($file) > 0) {
            echo '<table>';
            echo '<thead><tr><th>Name</th><th>Email</th><th>Skills</th></tr></thead>';
            echo '<tbody>';
            
            $lines = file($file);
            foreach ($lines as $line) {
                // Skip empty lines
                if (trim($line) == "") continue;
                
                $parts = explode(' | ', trim($line));
                if (count($parts) >= 3) {
                    $name = htmlspecialchars($parts[0]);
                    $email = htmlspecialchars($parts[1]);
                    $skills = htmlspecialchars($parts[2]);
                    
                    echo "<tr>";
                    echo "<td>$name</td>";
                    echo "<td>$email</td>";
                    echo "<td>$skills</td>";
                    echo "</tr>";
                }
            }
            
            echo '</tbody>';
            echo '</table>';
        } else {
            echo '<p>No students registered yet.</p>';
        }
        ?>
    </div>
</section>

<?php require 'footer.php'; ?>
