<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Education - Jessa Cantila</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="name">Jessa Cantila</a>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="education.php">Education</a></li>
                <li><a href="skills.php">Skills</a></li>
                <li><a href="contact.php">Contact</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="admin_skills.php">Admin Skills</a></li>
                    <li><a href="admin_contact.php">Admin Contact</a></li>
                    <li><a href="logout.php" onclick="return confirm('Log out?');">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <main class="container">
        <h1>Education</h1>
        <div class="education-item">
            <h3>Bachelor of Science in Information Technology</h3>
            <p class="institution">University of Mindanao (2024 - Present)</p>
            <p>Web Development, Database Management, Programming Fundamentals.</p>
        </div>
        <div class="education-item">
            <h3>Holy Cross College of Calinan</h3>
            <p class="institution">Kindergarten, Grade School, Junior High, Senior High (2011 - 2024)</p>
            <p>Graduated with honors, President of Communicator's Club, Best OJT Awardee.</p>
        </div>
    </main>

    <footer class="footer">
        <p>𓇼 ⋆.˚ 𓆉 𓆝 𓆡⋆.˚ 𓇼 © 2026 Jessa Cantila 𓇼 ⋆.˚ 𓆉 𓆝 𓆡⋆.˚ 𓇼</p>
    </footer>
</body>
</html>