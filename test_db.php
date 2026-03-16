<?php
require 'db_connect.php';

if ($conn) {
    echo "Connected successfully!";
} else {
    die("Connection failed: " . mysqli_connect_error());
}
?>
