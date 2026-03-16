<?php
include 'db_connect.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $entry = trim($_POST['entry']);
    $user_id = 1;

    if (!empty($entry)) {
        $stmt = $conn->prepare("INSERT INTO journal_entries (user_id, entry, created_at) VALUES (?, ?, NOW())");
        $stmt->bind_param("is", $user_id, $entry);

        if ($stmt->execute()) {
            echo "Success";
        } else {
            echo "Error saving entry.";
        }
        $stmt->close();
    } else {
        echo "Journal entry cannot be empty.";
    }
}
$conn->close();
?>
