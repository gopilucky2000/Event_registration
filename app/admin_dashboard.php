<?php
require 'db_connect.php';

// --- AUTHORIZATION CHECK ---
// If the user is not logged in, redirect them to the login page.
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin_login.php');
    exit;
}

$message = '';

// --- LOGOUT LOGIC ---
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin_login.php');
    exit;
}


// --- CRUD LOGIC ---

// 1. CREATE Logic
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
    $name = $_POST['name'] ?? '';
    $date = $_POST['date'] ?? '';
    $location = $_POST['location'] ?? '';
    $description = $_POST['description'] ?? '';

    $stmt = $conn->prepare("INSERT INTO events (name, date, location, description) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $date, $location, $description);
    if ($stmt->execute()) {
        $message = "Event created successfully!";
    } else {
        $message = "Error creating event: " . $stmt->error;
    }
    $stmt->close();
}

// 2. DELETE Logic
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $conn->prepare("DELETE FROM events WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $message = "Event deleted successfully!";
    } else {
        $message = "Error deleting event: " . $stmt->error;
    }
    $stmt->close();
    // Redirect to clear the GET parameters and prevent re-deletion on refresh
    header('Location: admin_dashboard.php?message=' . urlencode($message));
    exit;
}

// 3. UPDATE Logic
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    $id = (int)$_POST['id'];
    $name = $_POST['name'] ?? '';
    $date = $_POST['date'] ?? '';
    $location = $_POST['location'] ?? '';
    $description = $_POST['description'] ?? '';

    $stmt = $conn->prepare("UPDATE events SET name = ?, date = ?, location = ?, description = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $name, $date, $location, $description, $id);
    if ($stmt->execute()) {
        $message = "Event updated successfully!";
    } else {
        $message = "Error updating event: " . $stmt->error;
    }
    $stmt->close();
}

// Read all events for display
$result = $conn->query("SELECT id, name, date, location, description FROM events ORDER BY date ASC");
$events = $result->fetch_all(MYSQLI_ASSOC);
$conn->close();

// Check for messages passed via GET after a redirect
if (isset($_GET['message'])) {
    $message = htmlspecialchars($_GET['message']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Event Management</title>
</head>
<body>
    <h1>Admin Dashboard</h1>
    <p><a href="admin_dashboard.php?logout=1">Logout</a></p>

    <?php if ($message): ?>
        <p style="color: green; font-weight: bold;"><?php echo $message; ?></p>
    <?php endif; ?>

    <h2>Create New Event</h2>
    <form method="POST">
        <input type="hidden" name="action" value="create">
        Name: <input type="text" name="name" required><br>
        Date: <input type="date" name="date" required><br>
        Location: <input type="text" name="location" required><br>
        Description:<br><textarea name="description"></textarea><br>
        <button type="submit">Add Event</button>
    </form>

    <hr>

    <h2>Manage Existing Events</h2>
    <?php if (empty($events)): ?>
        <p>No events found.</p>
    <?php else: ?>
        <table border="1" width="100%">
            <tr>
                <th>Name</th>
                <th>Date</th>
                <th>Location</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($events as $event): ?>
                <tr>
                    <form method="POST">
                        <input type="hidden" name="action" value="update">
                        <input type="hidden" name="id" value="<?php echo $event['id']; ?>">
                        <td><input type="text" name="name" value="<?php echo htmlspecialchars($event['name']); ?>" required></td>
                        <td><input type="date" name="date" value="<?php echo htmlspecialchars($event['date']); ?>" required></td>
                        <td><input type="text" name="location" value="<?php echo htmlspecialchars($event['location']); ?>" required></td>
                        <td>
                            <button type="submit">Update</button>
                            <a href="?action=delete&id=<?php echo $event['id']; ?>" 
                               onclick="return confirm('Are you sure you want to delete <?php echo htmlspecialchars($event['name']); ?>?')" 
                               style="color: red;">Delete</a>
                        </td>
                    </form>
                </tr>
                <tr>
                    <td colspan="4" style="font-size: small; padding-left: 15px;">
                        Description: <?php echo nl2br(htmlspecialchars($event['description'])); ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

</body>
</html>