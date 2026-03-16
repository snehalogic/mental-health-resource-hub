<?php
include 'db_connect.php';

$id = $_POST['id'];

$sql = "DELETE FROM blogs WHERE id = $id";

if ($conn->query($sql) === TRUE) {
    echo "Blog deleted successfully.";
} else {
    echo "Error: " . $conn->error;
}
?>
