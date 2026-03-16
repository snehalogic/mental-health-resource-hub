<?php
if (isset($_GET['id'])) {
    $conn = new mysqli("localhost", "root", "", "MENTALHEALTH");
    if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

    $id = $_GET['id'];
    $sql = "SELECT * FROM blogs WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $blog = $result->fetch_assoc();

    echo json_encode([
        'title' => $blog['title'],
        'created_at' => $blog['created_at'],  
        'content' => $blog['content']
    ]);
}
?>
