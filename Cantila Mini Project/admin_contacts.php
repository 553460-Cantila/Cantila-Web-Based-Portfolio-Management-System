<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "portfolio_db");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);
$conn->query("CREATE DATABASE IF NOT EXISTS portfolio_db");
$conn->select_db("portfolio_db");
$conn->query("CREATE TABLE IF NOT EXISTS contact_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    platform VARCHAR(50) NOT NULL,
    value VARCHAR(255) NOT NULL
)");

if (isset($_POST['save'])) {
    $id       = $_POST['id'] ?? '';
    $platform = $_POST['platform'];
    $value    = $_POST['value'];

    if ($id == '') {
        $query = $conn->prepare("INSERT INTO contact_items (platform, value) VALUES (?, ?)");
        $query->bind_param("ss", $platform, $value);
        $query->execute();
        $query->close();
        $msg = "Contact added.";
    } else {
        $query = $conn->prepare("UPDATE contact_items SET platform=?, value=? WHERE id=?");
        $query->bind_param("ssi", $platform, $value, $id);
        $query->execute();
        $query->close();
        $msg = "Contact updated.";
    }
    echo "<p class='success'>$msg</p>";
}

if (isset($_POST['delete_id'])) {
    $id = (int)$_POST['delete_id'];
    $conn->query("DELETE FROM contact_items WHERE id=$id");
    echo "<p class='success'>Contact deleted.</p>";
}

$edit_id = $edit_platform = $edit_value = '';
if (isset($_POST['edit_id'])) {
    $edit_id = (int)$_POST['edit_id'];
    $result = $conn->query("SELECT * FROM contact_items WHERE id=$edit_id");
    $row = $result->fetch_assoc();
    $edit_platform = $row['platform'];
    $edit_value    = $row['value'];
}

$items = $conn->query("SELECT * FROM contact_items ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Contact</title>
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
                <li><a href="admin_contact.php">Admin Contact</a></li>
                <li><a href="logout.php" onclick="return confirm('Log out?');">Logout</a></li>
            </ul>
        </div>
    </nav>

    <main class="container">
        <h1>Manage Contact Information</h1>

        <h2><?php echo $edit_id ? 'Edit Contact' : 'Add New Contact'; ?></h2>
        <form method="POST" class="sform">
            <input type="hidden" name="id" value="<?php echo $edit_id; ?>">
            <label>Platform (e.g., Email, GitHub, Facebook):</label>
            <input type="text" name="platform" value="<?php echo htmlspecialchars($edit_platform); ?>" required>
            <label>Value (link or text):</label>
            <input type="text" name="value" value="<?php echo htmlspecialchars($edit_value); ?>" required>
            <button type="submit" name="save"><?php echo $edit_id ? 'Update' : 'Save'; ?></button>
            <?php if ($edit_id): ?><a href="admin_contact.php" class="btn-cancel">Cancel</a><?php endif; ?>
        </form>

        <h3>Current Contact Items</h3>
        <?php if ($items->num_rows > 0): ?>
        <table class="suggesttbl">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Platform</th>
                    <th>Value</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $items->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['platform']); ?></td>
                    <td><?php echo htmlspecialchars($row['value']); ?></td>
                    <td class="actions">
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="edit_id" value="<?php echo $row['id']; ?>">
                            <button type="submit" class="btn-edit">Edit</button>
                        </form>
                        <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this contact?');">
                            <input type="hidden" name="delete_id" value="<?php echo $row['id']; ?>">
                            <button type="submit" class="btn-delete">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
            <p>No contact items yet. Add one using the form above.</p>
        <?php endif; ?>
    </main>

    <footer class="footer">
        <p>𓇼 ⋆.˚ 𓆉 𓆝 𓆡⋆.˚ 𓇼 © 2026 Jessa Cantila</p>
    </footer>
</body>
</html>
<?php $conn->close(); ?>