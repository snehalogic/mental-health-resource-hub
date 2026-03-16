<?php

$host = "localhost";
$user = "root";
$password = ""; 
$database = "mentalhealth";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body { display: flex; height: 100vh; background-color: #f0f2f5; }
        .dashboard-container { display: flex; width: 100%; }
        .sidebar { width: 250px; background-color: #0057B7; color: white; padding: 20px; display: flex; flex-direction: column; align-items: center; }
        .sidebar h2 { text-align: center; margin-bottom: 20px; }
        .sidebar ul { list-style: none; width: 100%; }
        .sidebar ul li { margin: 15px 0; }
        .sidebar ul li a { color: white; text-decoration: none; display: block; padding: 12px; border-radius: 5px; text-align: center; transition: 0.3s; background: rgba(255, 255, 255, 0.2); }
        .sidebar ul li a:hover { background-color: #003f8a; }
        .main-content { flex: 1; padding: 20px; background: linear-gradient(to right, #e0eafc, #cfdef3); }
        .dashboard-section { background: white; padding: 20px; border-radius: 12px; box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1); margin-bottom: 20px; transition: 0.3s; }
        .dashboard-section:hover { transform: translateY(-3px); box-shadow: 0px 6px 15px rgba(0, 0, 0, 0.2); }
        .stats { display: flex; gap: 20px; justify-content: space-around; }
        .card { background: #FFD700; padding: 20px; border-radius: 12px; font-weight: bold; text-align: center; flex: 1; box-shadow: 3px 3px 15px rgba(0, 0, 0, 0.15); }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #0057B7; color: white; }
        button { background-color: #0057B7; color: white; border: none; padding: 12px 18px; border-radius: 6px; cursor: pointer; transition: 0.3s; font-weight: bold; }
        button:hover { background-color: #003f8a; transform: scale(1.05); }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <h2>Admin Panel</h2>
            <ul>
                <li><a href="#overview">Overview</a></li>
                <li><a href="#users">User Management</a></li>
                <li><a href="#blogs">Blog Management</a></li>
                <li><a href="admin_events.php">Community Calendar</a></li>
                <li><a href="events_calender1.php">Events & Seminars</a></li>
                <li><a href="feedback1.php">Feedback</a></li>
                <li><a href="complaint1.php">Complaints</a></li>
                <li><a href="login.html">Logout</a></li>
            </ul>
        </aside>
        <main class="main-content">
            <section id="overview" class="dashboard-section">
                <h2>Dashboard Overview</h2>
                <div class="stats">
                    <?php
                        $userCount = $conn->query("SELECT COUNT(*) AS count FROM users")->fetch_assoc()['count'];
                        $eventCount = $conn->query("SELECT COUNT(*) AS count FROM events")->fetch_assoc()['count'];
                        $reportCount = $conn->query("SELECT COUNT(*) AS count FROM reports")->fetch_assoc()['count'];
                    ?>
                    <div class="card">Total Users: <span id="user-count"><?= $userCount ?></span></div>
                    <div class="card">Active Events: <span id="event-count"><?= $eventCount ?></span></div>
                    <div class="card">Reports: <span id="report-count"><?= $reportCount ?></span></div>
                </div>
            </section>

            <section id="users" class="dashboard-section">
                <h2>User Management</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = $conn->query("SELECT * FROM users");
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>
                                <td>{$row['id']}</td>
                                <td>{$row['full_name']}</td>
                                <td>{$row['email']}</td>
                                <td><button onclick='deleteUser({$row['id']})'>Remove</button></td>
                            </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </section>

            <section id="blogs" class="dashboard-section">
                <h2>Blog Management</h2>
                <button id="add-blog">Add New Blog</button>
                <table>
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Content</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = $conn->query("SELECT * FROM blogs");
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>
                                <td>{$row['title']}</td>
                                <td>{$row['content']}</td>
                                <td><button onclick='deleteBlog({$row['id']})'>Delete</button></td>
                            </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </section>
        </main>
    </div>

    <script>
        document.getElementById("add-blog").addEventListener("click", () => {
            const title = prompt("Enter blog title:");
            const content = prompt("Enter blog content:");

            fetch("add_blog.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: `title=${title}&content=${content}`
            })
            .then(response => response.text())
            .then(() => {
                location.reload(); 
            });
        });

        function deleteUser(id) {
            fetch("delete_user.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: `id=${id}`
            })
            .then(() => location.reload());
        }

        function deleteBlog(id) {
            fetch("delete_blog.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: `id=${id}`
            })
            .then(() => location.reload());
        }
    </script>
</body>
</html>
