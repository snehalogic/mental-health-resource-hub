<?php
include 'db_connect.php';

$sql = "SELECT * FROM blogs";
$result = $conn->query($sql);

$blogs = array();
while ($row = $result->fetch_assoc()) {
    $blogs[] = $row;
}

echo json_encode($blogs);
?>
