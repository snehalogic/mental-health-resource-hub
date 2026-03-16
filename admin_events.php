<?php
$conn = new mysqli("localhost", "root", "", "mentalhealth");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $event_name = $_POST['event_name'];
    $description = $_POST['description'];
    $venue = $_POST['venue'];
    $event_date = $_POST['event_date'];
    $event_time = $_POST['event_time'];

    $stmt = $conn->prepare("INSERT INTO events (event_name, description, venue, event_date, event_time) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $event_name, $description, $venue, $event_date, $event_time);
    $stmt->execute();
    $stmt->close();
    $message = "Event added successfully!";
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Event Management</title>
    <style>
        body { font-family: Arial, sans-serif; background: #e9ecef; padding: 20px; }
        form { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); max-width: 500px; margin: auto; }
        input, textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px; }
        button { background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .message { text-align: center; color: green; }
        h1 {
            color: #0057B7;
            text-align: center;
            margin-bottom: 20px;
        }
        .back-btn {
    display: inline-block;
    background-color: #0057B7;
    color: white;
    padding: 10px 20px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 16px;
    transition: background-color 0.3s ease, transform 0.3s ease;
    margin-top: 20px;
    display: block;
    text-align: center;
    width: 150px;
    margin: 20px auto; 
}

.back-btn:hover {
    background-color: #FFD700;
    color: #0057B7;
    transform: translateY(-3px);
}
    </style>
</head>
<body>
<a href="admin.php" class="back-btn">← Back to Admin</a>
    <h1>Add New Event</h1>
    <?php if (isset($message)) echo "<p class='message'>$message</p>"; ?>
    <form method="POST">
        <input type="text" name="event_name" placeholder="Event Name" required>
        <textarea name="description" placeholder="Event Description" required></textarea>
        <input type="text" name="venue" placeholder="Venue" required>
        <input type="date" name="event_date" required>
        <input type="time" name="event_time" required>
        <button type="submit">Add Event</button>
    </form>
</body>
</html>
