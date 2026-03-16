<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "portfolio_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->query("CREATE DATABASE IF NOT EXISTS portfolio_db");
$conn->select_db("portfolio_db");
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

if (isset($_POST['save'])) {
    $id     = $_POST['id'] ?? '';
    $activity = $_POST['activity_name'];
    $skill_type = $_POST['skill_type'];

    if ($id == '') {
        $conn->query("INSERT INTO skills (activity_name, skill_type) VALUES ('$activity', '$skill_type')");
        $msg = "Activity added.";
    } else {
        $conn->query("UPDATE skills SET activity_name='$activity', skill_type='$skill_type' WHERE id=$id");
        $msg = "Activity updated.";
    }
    echo "<p class='success'>$msg</p>";
}

if (isset($_POST['delete_id'])) {
    $id = (int)$_POST['delete_id'];
    $conn->query("DELETE FROM skills WHERE id=$id");
    echo "<p class='success'>Activity deleted.</p>";
}

$edit_id = $edit_activity = $edit_type = '';
if (isset($_POST['edit_id'])) {
    $edit_id = (int)$_POST['edit_id'];
    $result = $conn->query("SELECT * FROM skills WHERE id=$edit_id");
    $row = $result->fetch_assoc();
    $edit_activity = $row['activity_name'];
    $edit_type = $row['skill_type'];
}

if (isset($_POST['delete_suggestion'])) {
    $sid = (int)$_POST['suggestion_id'];
    $conn->query("DELETE FROM suggestions WHERE id=$sid");
    echo "<p class='success'>Suggestion deleted.</p>";
}

$skills = $conn->query("SELECT * FROM skills ORDER BY id ASC");
$suggestions = $conn->query("SELECT * FROM suggestions ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Skills</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="name">Jessaa Cantila</a>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="education.php">Education</a></li>
                <li><a href="skills.php">Skills</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="admin_skills.php">Admin Skills</a></li>
                <li><a href="admin_contacts.php">Admin Contacts</a></li>
                <li><a href="logout.php" onclick="return confirm('Log out?');">Logout</a></li>
            </ul>
        </div>
    </nav>
    <main class="container">
        <h1>Manage Skills</h1>

        <h2><?php echo $edit_id ? 'Edit Activity' : 'Add New Activity'; ?></h2>
        <form method="POST" class="sform">
            <input type="hidden" name="id" value="<?php echo $edit_id; ?>">
            <label>Activity Name:</label>
            <input type="text" name="activity_name" value="<?php echo htmlspecialchars($edit_activity); ?>" required>
            <label>Skill Type:</label>
            <select name="skill_type" required>
                <option value="soft" <?php echo $edit_type == 'soft' ? 'selected' : ''; ?>>Soft Skill</option>
                <option value="hard" <?php echo $edit_type == 'hard' ? 'selected' : ''; ?>>Hard Skill</option>
            </select>
            <button type="submit" name="save"><?php echo $edit_id ? 'Update' : 'Save'; ?></button>
            <?php if ($edit_id): ?><a href="admin_skills.php" class="btn-cancel">Cancel</a><?php endif; ?>
        </form>

        <h3>Current Activities</h3>
        <table class="suggesttbl">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Activity Name</th>
                    <th>Skill Type</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $skills->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['activity_name']); ?></td>
                    <td><?php echo ucfirst($row['skill_type']); ?></td>
                    <td class="actions">
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="edit_id" value="<?php echo $row['id']; ?>">
                            <button type="submit" class="btn-edit">Edit</button>
                        </form>
                        <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this activity?');">
                            <input type="hidden" name="delete_id" value="<?php echo $row['id']; ?>">
                            <button type="submit" class="btn-delete">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <h3>Public Suggestions</h3>
        <?php if ($suggestions->num_rows > 0): ?>
        <table class="suggesttbl">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Activity Name</th>
                    <th>Skill Type</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $suggestions->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['activity_name']); ?></td>
                    <td><?php echo ucfirst($row['skill_type']); ?></td>
                    <td class="actions">
                        <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this suggestion?');">
                            <input type="hidden" name="suggestion_id" value="<?php echo $row['id']; ?>">
                            <button type="submit" name="delete_suggestion" class="btn-delete">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
            <p>No suggestions yet.</p>
        <?php endif; ?>
    </main>
    <footer class="footer">
        <p>𓇼 ⋆.˚ 𓆉 𓆝 𓆡⋆.˚ 𓇼 © 2026 Jessa Cantila</p>
    </footer>
</body>
</html>
<?php $conn->close(); ?>