<?php
// header('Content-Type: application/json');

$conn = new mysqli("localhost", "root", "", "souledstore"); 

if ($conn->connect_error) {
    echo json_encode([
        'status' => 'error',
        'message' => $conn->connect_error.'Database connection failed'
    ]);
    exit;
}

$sql = "SELECT * FROM category WHERE parent_id IS NULL";
$result = $conn->query($sql);

$data = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
} else {
    $data = [error=>'error']; // return empty array instead of text
}

echo json_encode($data);
$conn->close();
