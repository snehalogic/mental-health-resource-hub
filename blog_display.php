<?php
$conn = new mysqli("localhost", "root", "", "MENTALHEALTH");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$user_health_issue = "Anxiety"; 

$sql = "SELECT * FROM blogs ORDER BY 
        CASE WHEN health_issue='$user_health_issue' THEN 1 ELSE 2 END, created_at DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blogs</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color:#F8F9FA;
            margin: 0;
            padding: 0;
        }

        .menu-btn {
            position: absolute;
            top: 10px;
            left: 10px;
            background-color: #0057B7;
            color: white;
            border: none;
            font-size: 24px;
            padding: 10px 15px;
            cursor: pointer;
            border-radius: 5px;
            transition:  0.3s ease;
        }
        .menu-btn:hover {
            background-color: #FFD700;
            color: #0057B7;
        }
        .sidebar {
            position: fixed;
            left: -250px;
            top: 0;
            width: 250px;
            height: 100%;
            background: #0057B7;
            color: white;
            transition: 0.3s;
            padding-top: 60px;
        }
        .sidebar a {
            display: block;
            padding: 12px;
            text-decoration: none;
            color: white;
            font-size: 18px;
            transition: 0.2s;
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

        .container {
            padding: 40px;
            text-align: center;
        }

        .container h2 {
            font-size: 36px;
            margin-bottom: 40px;
            font-weight: bold;
            color: #333;
        }

        .blog-cards {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            
        }

        .blog-card {
            width: 30%;
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            cursor: pointer;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            padding: 20px;
            text-align: left;
            border: 4px solid #FFD700;
        }

        .blog-card:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
        }

        .blog-card h3 {
            font-size: 24px;
            color: #333;
            margin: 0;
        }

        .blog-card p {
            color: #555;
            margin-top: 10px;
            font-size: 16px;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
            z-index: 1001;
        }

        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 10px;
            max-width: 600px;
            width: 80%;
            text-align: left;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
            position: relative;
            max-height: 80vh;
            overflow-y: auto;
            transition: transform 0.3s ease;
        }

        .modal-content h3 {
            font-size: 28px;
            color: #333;
        }

        .modal-content p {
            font-size: 18px;
            color: #555;
        }

        .modal .close-btn {
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 24px;
            cursor: pointer;
            color: #333;
        }

        .zoomable {
            transform-origin: center center;
            transition: transform 0.2s ease-in-out;
        }
    </style>
</head>
<body>
    <button class="menu-btn" onclick="toggleMenu()">☰</button>

    <div class="container">
        <h2>All Blogs</h2>
        <div class="blog-cards">
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="blog-card" onclick="showModal(<?php echo $row['id']; ?>)">
                    <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                    <p><strong>Category:</strong> <?php echo htmlspecialchars($row['health_issue']); ?></p>
                    <p><strong>Posted on:</strong> <?php echo htmlspecialchars($row['created_at']); ?></p> 
                    <p><?php echo nl2br(htmlspecialchars(substr($row['content'], 0, 100))); ?>...</p>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <div id="modal" class="modal">
        <div id="modal-content" class="modal-content zoomable">
            <span class="close-btn" onclick="closeModal()">✖</span>
            <h3 id="modal-title"></h3>
            <p id="modal-date"></p> 
            <p id="modal-text"></p>
        </div>
    </div>

    <div class="sidebar" id="sidebar">
        <span class="close-btn" onclick="toggleMenu()">✖</span>
        <a href="dashboard.html">Home</a>
        <a href="mood-tracker.html">Mood Tracker</a>
        <a href="journal.php">Journal</a>
        <a href="blog_submit.php">Write blogs</a>
        <a href="self-care.html">Self-Care</a>
        <a href="events_calender.php">Events & Seminars</a>
        <a href="rate-us.html">Rate Us</a>
        <a href="complaint.php
        ">Grievances</a>
        <a href="login.html">logout</a>
    </div>

    <script>
        function toggleMenu() {
            const sidebar = document.getElementById("sidebar");
            sidebar.classList.toggle("active");
        }

        function showModal(blogId) {
            const modal = document.getElementById("modal");
            const modalTitle = document.getElementById("modal-title");
            const modalDate = document.getElementById("modal-date"); // Date element
            const modalText = document.getElementById("modal-text");

            // AJAX to fetch the blog details using the ID
            fetch('get_blog.php?id=' + blogId)
                .then(response => response.json())
                .then(data => {
                    modalTitle.textContent = data.title;
                    modalDate.textContent = "Posted on: " + data.created_at; // Populating the date and time
                    modalText.textContent = data.content;
                    modal.style.display = 'flex';
                });
        }

        function closeModal() {
            const modal = document.getElementById("modal");
            modal.style.display = 'none';
        }

        
    </script>
</body>
</html>
