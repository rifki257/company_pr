<?php
include_once '../../../config/connection.php';
$query = "SELECT id, name, message, created_at FROM messages WHERE is_read = 0 ORDER BY created_at DESC";

$result = $connect->query($query);

$messages = [];

while ($row = $result->fetch_assoc()) {
    $messages[] = $row;
}

header('Content-Type: application/json');
echo json_encode($messages);
