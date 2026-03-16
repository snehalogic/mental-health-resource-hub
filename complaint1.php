<?php

$servername = "localhost";
$username = "root"; 
$password = "";     
$dbname = "mentalhealth"; 

$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$sql = "SELECT user_name, complaint_text, id, DATE_FORMAT(created_at, '%Y-%m-%d %H:%i:%s') AS complaint_date FROM complaints ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Complaints</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 20px;
        }

        .complaint-container {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            max-width: 800px;
            margin: auto;
        }

        h2 {
            color: #0057B7;
            text-align: center;
            margin-bottom: 20px;
        }

        .complaint-box {
            background: #e9ecef;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .complaint-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .user-name {
            font-weight: bold;
            color: #343a40;
        }

        .complaint-text {
            margin: 10px 0;
            color: #495057;
            white-space: pre-wrap;
        }

        .complaint-date {
            font-size: 12px;
            color: #6c757d;
            text-align: right;
        }

        @media (max-width: 600px) {
            .complaint-container {
                padding: 15px;
            }

            .complaint-box {
                padding: 10px;
            }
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

<div class="complaint-container">
    <h2>All Complaints</h2>

    <?php if ($result->num_rows > 0) : ?>
        <?php while ($row = $result->fetch_assoc()) : ?>
            <div class="complaint-box">
                <p class="user-name">User: <?php echo htmlspecialchars($row['user_name']); ?></p>
                <p class="complaint-text"><?php echo nl2br(htmlspecialchars($row['complaint_text'])); ?></p>
                <p class="complaint-date">Submitted on: <?php echo $row['complaint_date']; ?></p>
            </div>
        <?php endwhile; ?>
    <?php else : ?>
        <p style="text-align: center; color: #6c757d;">No complaints found.</p>
    <?php endif; ?>

</div>

</body>
</html>

<?php
$conn->close();
?>
