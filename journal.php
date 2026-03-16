<?php
$conn = new mysqli("localhost", "root", "", "mentalhealth");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

function fetchEntries($conn) {
    $sql = "SELECT * FROM journal_entries ORDER BY created_at DESC";
    $result = $conn->query($sql);
    if (!$result) {
        die("Error fetching entries: " . $conn->error);
    }
    return $result;
}


$entries = fetchEntries($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Journal</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-color: #F8F9FA;
        }
        .journal-container {
            width: 50%;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            position: relative;
            border: 3px solid #0057B7;
            overflow-y: auto;
        }

        .entries-container {
            display: none; 
            margin-top: 20px;
            max-height: 300px;
            overflow-y: auto;
        }

        .entry {
            border: 1px solid #0057B7;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 5px;
            background-color: #F0F8FF;
        }

        .entry .entry-time {
            font-size: 12px;
            color: gray;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        .header-buttons {
            display: flex;
            gap: 10px;
        }
        .timestamp {
            font-size: 14px;
            color: gray;
        }
        .delete-btn, .menu-btnj {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 18px;
            color: red;
        }
        .menu-btnj {
            color: black;
        }
        textarea {
            width: 100%;
            height: 100%;
            padding: 10px;
            font-size: 16px;
            border: 2px solid #FFD700;
            border-radius: 5px;
            resize: none;
            box-sizing: border-box;
        }
        .word-count {
            position: absolute;
            bottom: 5px;
            left: 10px;
            font-size: 14px;
            color: gray;
        }
        .mood-suggestions {
            margin-top: 10px;
            font-size: 14px;
            color: #0057B7;
            font-weight: bold;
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
        .save-btn {
            margin-top: 10px;
            background-color: #FFD700;
            color: #0057B7;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 5px;
            font-size: 16px;
            transition :  0.3s ease;
        }
        .save-btn:hover {
            background-color: #0057B7;
            color: #FFD700;
        }
    </style>
</head>
<body>

<button class="menu-btn" onclick="toggleMenu()">☰</button>
<div class="sidebar" id="sidebar">
    <span class="close-btn" onclick="toggleSidebar()">✖</span>
    <a href="dashboard.html">Home</a>
    <a href="self-care.html">Self-Care</a>
    <a href="mood-tracker.html">Mood Tracker</a>
    <a href="events_calender.php">Events & Seminars</a>
    <a href ="blog_submit.php">Write blog</a>
    <a href="blog_display.php">View Blog</a>
    <a href="rate-us.html">Rate Us</a>
    <a href="complaint.php">Grievances</a>
</div>

<div class="journal-container">
    <div class="header">
        <span class="timestamp" id="timestamp"></span>
        <div class="header-buttons">
            <button class="menu-btnj" onclick="toggleEntries()">📜</button>
        </div>
    </div>
    <textarea id="journalEntry" placeholder="Write your thoughts here..." oninput="updateWordCount()"></textarea>
    <button class="save-btn" onclick="saveEntry()">Save</button>
    <div class="word-count" id="wordCount">Word Count: 0</div>
    <div class="mood-suggestions" id="moodSuggestions"></div>

    <div class="entries-container" id="entriesContainer">
        <?php if ($entries->num_rows > 0): ?>
            <?php while ($row = $entries->fetch_assoc()): ?>
                <div class="entry">
                    <p><?php echo nl2br(htmlspecialchars($row['entry'])); ?></p>
                    <div class="entry-time">
                        <?php echo date('l, F j, Y g:i A', strtotime($row['created_at'])); ?>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No journal entries found.</p>
        <?php endif; ?>
    </div>
</div>

<script>
    function toggleMenu() {
        var sidebar = document.getElementById("sidebar");
        sidebar.classList.toggle("active");
    }

    function toggleEntries() {
        const entriesContainer = document.getElementById("entriesContainer");
        entriesContainer.style.display = (entriesContainer.style.display === "none" || entriesContainer.style.display === "") ? "block" : "none";
    }

    

    function updateWordCount() {
        const journalText = document.getElementById("journalEntry").value;
        document.getElementById("wordCount").textContent = "Word Count: " + journalText.split(' ').filter(Boolean).length;
    }

   
    function saveEntry() {
    const journalText = document.getElementById("journalEntry").value;
    if (!journalText.trim()) {
        alert("Please write something before saving.");
        return;
    }

    fetch('save_journal.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: 'entry=' + encodeURIComponent(journalText)
    })
    .then(response => response.text())
    .then(data => {
        console.log(data); 
        alert("Journal entry saved!");
        location.reload(); 
    })
    .catch(error => console.error("Error:", error));
}


function loadJournalEntries() {
    fetch('load_journals.php')
    .then(response => response.text())
    .then(data => {
        document.getElementById("journalEntries").innerHTML = data;
    });
}

window.onload = loadJournalEntries;

</script>
</body>
</html>
