<?php
include 'db_connect.php';

$title = $_POST['title'];
$content = $_POST['content'];

$sql = "INSERT INTO blogs (title, content) VALUES ('$title', '$content')";

if ($conn->query($sql) === TRUE) {
    echo "Blog added successfully.";
} else {
    echo "Error: " . $conn->error;
}
?>
