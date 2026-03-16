<?php
session_start();
$host = "localhost";
$user = "root";
$password = "";
$database = "mentalhealth";

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_name = htmlspecialchars($_POST['user_name']);
    $feedback_text = htmlspecialchars($_POST['feedback_text']);
    $rating = isset($_POST['rating']) ? intval($_POST['rating']) : 0;

    if ($rating > 0 && !empty($feedback_text)) {
        $sql = "INSERT INTO feedback (user_name, feedback_text, rating) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssi", $user_name, $feedback_text, $rating);

        if ($stmt->execute()) {
            echo "Feedback submitted successfully!";
        } else {
            echo "Error: " . $conn->error;
        }

        $stmt->close();
    } else {
        echo "Invalid rating or feedback.";
    }
    $conn->close();
}
?>
