<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "portfolio_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->query("CREATE DATABASE IF NOT EXISTS portfolio_db");
$conn->select_db("portfolio_db");

// Create tables if not exists
$conn->query("CREATE TABLE IF NOT EXISTS skills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    activity_name VARCHAR(100) NOT NULL,
    skill_type ENUM('soft','hard') NOT NULL
)");
$conn->query("CREATE TABLE IF NOT EXISTS suggestions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    activity_name VARCHAR(100) NOT NULL,
    skill_type ENUM('soft','hard') NOT NULL
)");

// Handle suggestion submission
$suggest_success = '';
if (isset($_POST['suggest_submit'])) {
    $activity = trim($_POST['suggest_activity']);
    $skill_type = $_POST['suggest_type'];

    if (!empty($activity)) {
        $stmt = $conn->prepare("INSERT INTO suggestions (activity_name, skill_type) VALUES (?, ?)");
        $stmt->bind_param("ss", $activity, $skill_type);
        if ($stmt->execute()) {
            $suggest_success = "Thank you for your suggestion!";
        }
        $stmt->close();
    }
}

// Fetch public skills
$result = $conn->query("SELECT * FROM skills ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skills - Jessa Cantila</title>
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
        <h1>Skills</h1>
        <div class="sgrid">
            <div class="sleft">
                <div class="slists">
                    <div class="scategory">
                        <h2>Soft Skills</h2>
                        <ul>
                            <li>Communication</li>
                            <li>Teamwork</li>
                            <li>Problem Solving</li>
                            <li>Adaptability</li>
                        </ul>
                    </div>
                    <div class="scategory">
                        <h2>Hard Skills</h2>
                        <ul>
                            <li>HTML/CSS</li>
                            <li>JavaScript</li>
                            <li>PHP</li>
                            <li>MySQL</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="sright">
                <h3>To Do List</h3>
                <table class="suggesttbl">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Activity Name</th>
                            <th>Skill Achieved</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['activity_name']); ?></td>
                            <td><?php echo $row['skill_type'] == 'soft' ? 'Soft Skill' : 'Hard Skill'; ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>

                <h3>Suggest More</h3>
                <?php if ($suggest_success): ?>
                    <p class="success"><?php echo $suggest_success; ?></p>
                <?php endif; ?>
                <form method="POST" class="sform">
                    <label for="suggest_activity">Activity Name:</label>
                    <input type="text" name="suggest_activity" id="suggest_activity" required>

                    <label for="suggest_type">Skill Achieved:</label>
                    <select name="suggest_type" id="suggest_type" required>
                        <option value="soft">Soft Skill</option>
                        <option value="hard">Hard Skill</option>
                    </select>

                    <button type="submit" name="suggest_submit">Submit Suggestion</button>
                </form>
            </div>
        </div>
    </main>
    <footer class="footer">
        <p>𓇼 ⋆.˚ 𓆉 𓆝 𓆡⋆.˚ 𓇼 © 2026 Jessa Cantila</p>
    </footer>
</body>
</html>
<?php $conn->close(); ?>