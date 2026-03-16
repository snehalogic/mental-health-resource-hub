<?php
include 'db_connect.php';

$user_id = 1; 

$query = "SELECT entry, created_at FROM journal_entries WHERE user_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    echo "<div class='journal-entry'>";
    echo "<p>" . htmlspecialchars($row['entry']) . "</p>";
    echo "<small>" . date("l, F j, Y g:i A", strtotime($row['created_at'])) . "</small>";
    echo "</div>";
}

$stmt->close();
$conn->close();
?>
