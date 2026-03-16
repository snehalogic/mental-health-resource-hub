<?php

$servername = "localhost";
$username = "root"; 
$password = "";     
$dbname = "mentalhealth"; 
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

session_start();
$user_name = isset($_SESSION['username']) ? $_SESSION['username'] : 'Anonymous';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $complaint_text = trim($_POST['complaint']);

    if (!empty($complaint_text)) {
        $stmt = $conn->prepare("INSERT INTO complaints (user_name, complaint_text) VALUES (?, ?)");
        $stmt->bind_param("ss", $user_name, $complaint_text);

        if ($stmt->execute()) {
            $message = "Thank you for your cooperation. We will look into this matter.";
        } else {
            $message = "Error submitting your complaint. Please try again.";
        }

        $stmt->close();
    } else {
        $message = "Please enter a complaint before submitting.";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complaint Page</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .complaint-container {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            width: 500px;
            text-align: center;
        }
        h2 {
            color: #0057B7;
            margin-bottom: 15px;
        }
        textarea {
            width: 100%;
            height: 250px;
            border-radius: 8px;
            border: 1px solid #ccc;
            resize: none;
            font-size: 16px;
            padding: 10px;
            margin-top: 10px;
        }
        .submit-btn {
            background-color: #0057B7;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 10px;
            width: 100%;
        }
        .submit-btn:hover {
            background: #FFD700;
            color: #0057B7;
        }
        .message {
            margin-top: 15px;
            color: green;
            font-weight: bold;
        }
        .sidebar {
            position: fixed;
            left: -270px;
            top: 0;
            width: 250px;
            height: 100%;
            background: #0057B7;
            color: white;
            transition: 0.3s;
            padding-top: 60px;
            box-shadow: 4px 0 10px rgba(0, 0, 0, 0.1);
        }
        .sidebar a {
            display: block;
            padding: 15px;
            text-decoration: none;
            color: white;
            font-size: 18px;
            transition: 0.3s;
        }
        .sidebar a:hover {
            background: #FFD700;
            color: #0057B7;
        }
        .sidebar.active {
            left: 0;
        }
        .menu-btn {
            position: fixed;
            top: 15px;
            left: 15px;
            background-color: #0057B7;
            color: white;
            border: none;
            font-size: 24px;
            padding: 10px 15px;
            cursor: pointer;
            border-radius: 5px;
        }
        .menu-btn:hover {
            background-color: #FFD700;
            color: #0057B7;
        }
        .close-btn {
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 24px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <button class="menu-btn" onclick="toggleMenu()">☰</button>
    <div class="sidebar" id="sidebar">
        <span class="close-btn" onclick="toggleMenu()">✖</span>
        <a href="dashboard.html">Home</a>
        <a href="mood-tracker.html">Mood Tracker</a>
        <a href="journal.php">Journal</a>
        <a href="blog_display.php">View Blogs</a>
        <a href="blog_submit.php">Write Blogs</a>
        <a href="self-care.html">Self-Care</a>
        <a href="rate-us.html">Rate Us</a>
        <a href="events_calender.php">Events & Seminars</a>
    </div>

    <div class="complaint-container">
        <h2>Submit Your Complaint</h2>
        <p>We value your feedback and are committed to improving our services. If you have any concerns, issues, or suggestions, please submit a complaint below. Your voice matters!</p>

        <form method="POST" action="">
            <textarea name="complaint" placeholder="Write your complaint here..."></textarea>
            <button class="submit-btn" type="submit">Submit</button>
        </form>

        <?php if (!empty($message)) : ?>
            <div class="message"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
    </div>

    <script>
        function toggleMenu() {
            var sidebar = document.getElementById("sidebar");
            sidebar.classList.toggle("active");
        }
    </script>
</body>
</html>
