<?php

if (!isset($_GET['id'])) {
    echo "
        <script>
        alert('tidak bias memilih id ini');
        window.location.href='../../pages/user/index.php';
        </script>
        ";
}

$id = $_GET['id'];

$qSelect = "SELECT * FROM users WHERE id='$id'";
$result = mysqli_query($connect, $qSelect) or exit(mysqli_error($connect));

$user = $result->fetch_object();
if (!$user) {
    exit('data tidak di temukan');
}
