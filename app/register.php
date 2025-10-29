<?php
require 'db_connect.php'; // Includes the database connection ($conn)

$message = '';
$event = null;

// 1. Get Event Details
$event_id = isset($_GET['event_id']) ? (int)$_GET['event_id'] : 0;

if ($event_id > 0) {
    // Fetch the specific event details
    $stmt = $conn->prepare("SELECT id, name, date FROM events WHERE id = ?");
    $stmt->bind_param("i", $event_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $event = $result->fetch_assoc();
    $stmt->close();
    
    if (!$event) {
        $message = "Error: Event not found.";
        $event_id = 0; // Prevent registration if event is invalid
    }
} else {
    $message = "Please select an event to register for from the <a href='index.php'>main list</a>.";
}


// 2. Handle Form Submission (Registration)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $event_id > 0) {
    $name = $_POST['user_name'] ?? '';
    $email = $_POST['user_email'] ?? '';

    if (empty($name) || empty($email)) {
        $message = "Please fill in all required fields.";
    } else {
        // Prevent SQL Injection using prepared statement
        $stmt = $conn->prepare("INSERT INTO registrations (event_id, name, email) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $event_id, $name, $email);
        
        if ($stmt->execute()) {
            $message = "🎉 **Success!** You have registered for **" . htmlspecialchars($event['name']) . "** on " . date('F j, Y', strtotime($event['date'])) . ".";
            // Clear POST data after successful registration
            $_POST = array(); 
        } else {
            // Error handling, e.g., if email is already registered
            if ($conn->errno == 1062) {
                $message = "Error: This email is already registered for an event.";
            } else {
                $message = "Registration failed due to a database error: " . $conn->error;
            }
        }
        $stmt->close();
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register for Event</title>
</head>
<body>
    <h1>Event Registration</h1>
    <p><a href="index.php">← Back to Events List</a></p>

    <?php if ($message): ?>
        <p style="color: <?php echo strpos($message, 'Success') !== false ? 'green' : 'red'; ?>; font-weight: bold; padding: 10px; border: 1px solid;">
            <?php echo $message; ?>
        </p>
    <?php endif; ?>

    <?php if ($event): ?>
        <h2>Registering for: <?php echo htmlspecialchars($event['name']); ?></h2>

        <form method="POST">
            <label for="user_name">Your Name (Required):</label><br>
            <input type="text" id="user_name" name="user_name" required 
                   value="<?php echo htmlspecialchars($_POST['user_name'] ?? ''); ?>"><br><br>

            <label for="user_email">Your Email (Required):</label><br>
            <input type="email" id="user_email" name="user_email" required 
                   value="<?php echo htmlspecialchars($_POST['user_email'] ?? ''); ?>"><br><br>

            <button type="submit">Complete Registration</button>
        </form>
    <?php endif; ?>
</body>
</html>