<?php
session_start();
$conn = new mysqli("localhost", "root", "", "portfolio_db");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);
$conn->query("CREATE DATABASE IF NOT EXISTS portfolio_db");
$conn->select_db("portfolio_db");
$conn->query("CREATE TABLE IF NOT EXISTS contact_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    platform VARCHAR(50) NOT NULL,
    value VARCHAR(255) NOT NULL
)");

$result = $conn->query("SELECT * FROM contact_items ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - Jessa Cantila</title>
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
        <h1>Contact Me</h1>
        <p class="summary">
            This portfolio showcases my journey as an IT student.
            I am persevering to become a professional and I always look forward to new opportunities and collaborations.
            I built this portfolio to share my skills, and to connect with like-minded people.
            Take a look around and feel free to get in touch through my contacts below.
        </p>

        <div class="contact-details">
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <p>
                        <strong><?php echo htmlspecialchars($row['platform']); ?>:</strong>
                        <?php if (filter_var($row['value'], FILTER_VALIDATE_URL)): ?>
                            <a href="<?php echo htmlspecialchars($row['value']); ?>" target="_blank"><?php echo htmlspecialchars($row['value']); ?></a>
                        <?php else: ?>
                            <?php echo htmlspecialchars($row['value']); ?>
                        <?php endif; ?>
                    </p>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No contact information available yet.</p>
            <?php endif; ?>
        </div>
    </main>

    <footer class="footer">
        <p>𓇼 ⋆.˚ 𓆉 𓆝 𓆡⋆.˚ 𓇼 © 2026 Jessa Cantila</p>
    </footer>
</body>
</html>
<?php $conn->close(); ?>