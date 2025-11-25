<?php
include_once '../../../config/connection.php';

if (isset($_POST['id'])) {
    $id = intval($_POST['id']);
    $update = "UPDATE messages SET is_read = 1 WHERE id = $id";
} elseif (isset($_POST['all'])) {
    $update = "UPDATE messages SET is_read = 1 WHERE is_read = 0";
}

$connect->query($update);

echo json_encode(["success" => true]);
    