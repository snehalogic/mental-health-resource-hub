<?php

$host = "localhost";
$user = "root";
$password = ""; 
$database = "mentalhealth";

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM feedback ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Feedbacks</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; padding: 20px; }
        .feedback { background: white; padding: 15px; border-radius: 8px; margin-bottom: 15px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .feedback h3 { color: #333; }
        .feedback p { margin: 5px 0; }
        .stars { color: #FFD700; }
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
h2 {
            color: #0057B7;
            text-align: center;
            margin-bottom: 20px;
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

    <h2>All Feedback</h2>

    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $stars = str_repeat("★", $row['rating']) . str_repeat("☆", 5 - $row['rating']);
            echo "<div class='feedback'>
                    <h3>{$row['user_name']} - Rating: <span class='stars'>{$stars}</span></h3>
                    <p>Feedback: {$row['feedback_text']}</p>
                  </div>";
        }
    } else {
        echo "<p>No feedback available yet.</p>";
    }
    ?>

</body>
</html>

<?php $conn->close(); ?>
