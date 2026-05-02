<?php
include 'db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Design & Architecture</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <!-- Services Section -->
    <section id="services">
        <div class="container">
            <h2>Our Services</h2>
            <div class="services-grid">
                <?php
                $services = $conn->query("SELECT * FROM services");
                while ($row = $services->fetch_assoc()) {
                    echo '<div class="service-card">';
                    echo '<img src="' . $row['image'] . '" alt="Service Image">';
                    echo '<h3>' . $row['name'] . '</h3>';
                    echo '<p>' . $row['description'] . '</p>';
                    echo '</div>';
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Projects Section -->
    <section id="projects">
        <div class="container">
            <h2>Recent Projects</h2>
            <div class="projects-grid">
                <?php
                $projects = $conn->query("SELECT * FROM projects");
                while ($row = $projects->fetch_assoc()) {
                    echo '<div class="project-card">';
                    echo '<img src="' . $row['image'] . '" alt="Project Image">';
                    echo '<h3>' . $row['name'] . '</h3>';
                    echo '<p>' . $row['description'] . '</p>';
                    echo '</div>';
                }
                ?>
            </div>
        </div>
    </section>
</body>
</html>
