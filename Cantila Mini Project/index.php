<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Jessa Cantila</title>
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
                    <li><a href="admin_contacts.php">Admin Contacts</a></li>
                    <li><a href="logout.php" onclick="return confirm('Log out?');">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>
    <main class="container">
        <div class="home-grid">
            <div class="photo">
                <img src="assets/images/pic.png" alt="Profile Photo" class="profile-img">
            </div>
            <div class="intro">
                     <h1>Hello, I'm Jessa Cantila</h1>
                <p>I am currently a second year Information Technology student.
                    This portfolio shows my skills, and education background.
                    I enjoy building simple websites using HTML, CSS, PHP, and MySQL.
                    Feel free to explore my portfolio, suggest new skill activities, or get in touch!</p>
            </div>
        </div>
    </main>
    <footer class="footer">
        <p>𓇼 ⋆.˚ 𓆉 𓆝 𓆡⋆.˚ 𓇼 © 2026 Jessa Cantila</p>
    </footer>
</body>
</html>