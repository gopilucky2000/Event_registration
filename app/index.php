<?php
require 'db_connect.php'; // Includes the database connection ($conn) and starts session

// Fetch all events from the database
$sql = "SELECT id, name, date, location, description FROM events ORDER BY date ASC";
$result = $conn->query($sql);
$events = $result->fetch_all(MYSQLI_ASSOC);

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Event Registration Portal</title>
</head>
<body>
    <h1>Upcoming Events </h1>

    <?php if (empty($events)): ?>
        <p>No events are currently scheduled. Please check back later!</p>
    <?php else: ?>
        <?php foreach ($events as $event): ?>
            <div style="border: 1px solid #ddd; padding: 15px; margin-bottom: 20px; border-radius: 5px;">
                <h2><?php echo htmlspecialchars($event['name']); ?></h2>
                <p><strong> Date:</strong> <?php echo date('F j, Y', strtotime($event['date'])); ?></p>
                <p><strong> Location:</strong> <?php echo htmlspecialchars($event['location']); ?></p>
                
                <p><strong>Description:</strong></p>
                <p style="font-style: italic;"><?php echo nl2br(htmlspecialchars($event['description'])); ?></p>
                
                <p>
                    <a href="register.php?event_id=<?php echo $event['id']; ?>">
                        ➡️ Click here to Register for this Event
                    </a>
                </p>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <p style="margin-top: 40px;"><a href="admin_login.php">Admin Login</a></p>
</body>
</html>