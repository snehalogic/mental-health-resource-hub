<?php

$conn = new mysqli("localhost", "root", "", "mentalhealth");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$month = isset($_GET['month']) ? $_GET['month'] : date('m');
$year = isset($_GET['year']) ? $_GET['year'] : date('Y');

$events = [];
$result = $conn->query("SELECT * FROM events WHERE MONTH(event_date) = $month AND YEAR(event_date) = $year ORDER BY event_date ASC");
while ($row = $result->fetch_assoc()) {
    $events[$row['event_date']][] = $row;
}

$conn->close();

$firstDay = new DateTime("$year-$month-01");
$lastDay = clone $firstDay;
$lastDay->modify('last day of this month');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Calendar</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f0f4f8;
            padding: 20px;
            margin: 0;
            text-align: center;
            color: #333;
        }

        .calendar-container {
            max-width: 1000px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding: 10px;
        }

        .calendar-header a {
            text-decoration: none;
            color: #007bff;
            font-weight: bold;
            transition: color 0.3s ease;
        }

        .calendar-header a:hover {
            color: #0056b3;
        }

        .calendar {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 15px;
        }

        .day {
            background: #fff;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            position: relative;
            cursor: pointer;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .day:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .event {
            background: #007bff;
            color: #fff;
            padding: 10px;
            border-radius: 8px;
            margin-top: 5px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .event:hover {
            background: #0056b3;
        }

        .details {
            display: none;
            padding: 12px;
            background: #f8f9fa;
            border-radius: 8px;
            margin-top: 8px;
            transition: max-height 0.5s ease;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .active .details {
            display: block;
        }

        .details p {
            margin: 5px 0;
        }

        .close-btn {
            background: #dc3545;
            color: #fff;
            border: none;
            padding: 5px 10px;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 10px;
            transition: background 0.3s ease;
        }

        .close-btn:hover {
            background: #c82333;
        }

        .no-event {
            color: #dc3545;
            font-weight: bold;
            font-size: 14px;
            margin-top: 8px;
        }

        .weekday {
            font-weight: bold;
            background: #007bff;
            color: #fff;
            padding: 8px;
            border-radius: 6px;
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
    <div class="calendar-container">
        <div class="calendar-header">
            <a href="?month=<?= $month - 1 ?>&year=<?= $year ?>">&lt; Previous</a>
            <h2><?= $firstDay->format('F Y') ?></h2>
            <a href="?month=<?= $month + 1 ?>&year=<?= $year ?>">Next &gt;</a>
        </div>

        <div class="calendar">
            <?php
            $currentDate = clone $firstDay;
            $daysOfWeek = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];

            foreach ($daysOfWeek as $day) {
                echo "<div class='weekday'>$day</div>";
            }

            $blankDays = $currentDate->format('w');
            for ($i = 0; $i < $blankDays; $i++) {
                echo "<div></div>";
            }

            while ($currentDate <= $lastDay) {
                $dateStr = $currentDate->format('Y-m-d');
                echo "<div class='day' onclick='toggleDetails(this)'>";
                echo "<div><strong>{$currentDate->format('d')}</strong></div>";

                if (isset($events[$dateStr])) {
                    foreach ($events[$dateStr] as $event) {
                        echo "<div class='event'>{$event['event_name']}</div>
                              <div class='details'>
                                <p><strong>Venue:</strong> {$event['venue']}</p>
                                <p><strong>Time:</strong> {$event['event_time']}</p>
                                <p><strong>Description:</strong> {$event['description']}</p>
                                <button class='close-btn' onclick='toggleDetails(this.parentElement)'>Close</button>
                              </div>";
                    }
                } else {
                    echo "<p class='no-event'>No Event Scheduled</p>";
                }

                echo "</div>";
                $currentDate->modify('+1 day');
            }
            ?>
        </div>
    </div>

    <script>
        function toggleDetails(dayElement) {
            dayElement.classList.toggle('active');
        }
    </script>
</body>
</html>
