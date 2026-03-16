<?php
$conn = new mysqli("localhost", "root", "", "MENTALHEALTH");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = 1; 
    $health_issue = $_POST['health_issue'];
    $title = $_POST['title'];
    $content = $_POST['content'];
    $stmt = $conn->prepare("INSERT INTO blogs (user_id, health_issue, title, content) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $user_id, $health_issue, $title, $content);
    $stmt->execute();
    $stmt->close();

    echo "<script>document.getElementById('blogForm').reset();</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Write a Blog</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #fff;
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background: #fff;
            color: black;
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
        input[type="text"], select, textarea {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 16px;
        }
        textarea {
            height: 200px;
            resize: none;
        }
        .submit-btn, button[type="submit"] {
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
        .submit-btn:hover, button[type="submit"]:hover {
            background: #FFD700;
            color: #0057B7;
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
            transition: 0.3s;
        }

        .menu-btn:hover {
            background-color: #FFD700;
            color: #0057B7;
        }

        .sidebar {
            position: fixed;
            left: -270px;
            top: 0;
            width: 250px;
            height: 100%;
            background:#0057B7;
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

    <div class="container">
        <h2>Write a Blog</h2>
        <form id="blogForm" method="POST">
            <input type="text" name="title" placeholder="Blog Title" required>
            <select name="health_issue">
                <option value="Anxiety">Anxiety</option>
                <option value="Depression">Depression</option>
                <option value="Stress">Stress</option>
                <option value="PTSD">PTSD</option>
            </select>
            <textarea name="content" placeholder="Write your blog (max 300 words)..." required></textarea>
            <button type="submit">Submit</button>
        </form>
    </div>
    <div class="sidebar" id="sidebar">
        <span class="close-btn" onclick="toggleMenu()">✖</span>
        <a href="dashboard.html">Home</a>
        <a href="mood-tracker.html">Mood Tracker</a>
        <a href="journal.php">Journal</a>
        <a href="self-care.html">Self-Care</a>
        <a href="blog_display.php">View blogs</a>
        <a href="events_calender.php">Events & Seminars</a>
        <a href="rate-us.html">Rate Us</a>
        <a href="complaint.php">Grievances</a>
        <a href="login.html">logout</a>
    </div>

    <script>
        function toggleMenu() {
            var sidebar = document.getElementById("sidebar");
            sidebar.classList.toggle("active");
        }
    </script>
   
<div id="toast" style="display:none; 
position: fixed; 
bottom: 30px; 
right: 30px; 
background: #0057B7; 
color: white; 
padding: 16px 24px; 
border-radius: 8px; 
box-shadow: 0 4px 8px rgba(0,0,0,0.2); 
font-size: 16px; 
z-index: 1000;">
    Blog submitted successfully!
</div>

<script>
    function toggleMenu() {
        var sidebar = document.getElementById("sidebar");
        sidebar.classList.toggle("active");
    }

    function showToast() {
        const toast = document.getElementById('toast');
        toast.style.display = 'block';
        setTimeout(() => {
            toast.style.display = 'none';
        }, 3000);
    }

    if (window.performance && window.performance.navigation.type === 1) {
        if (document.referrer.includes('blog')) {

            showToast();
        }
    }

    <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            echo "showToast();";
        }
    ?>
</script>

</body>
</html>
