<?php

if (!isset($_GET['id'])) {
    echo "
        <script>
        alert('tidak bias memilih id ini');
        window.location.href='../../pages/pesan/index.php';
        </script>
        ";
}

$id = $_GET['id'];

$qSelect = "SELECT * FROM messages WHERE id='$id'";
$result = mysqli_query($connect, $qSelect) or exit(mysqli_error($connect));

$pesan = $result->fetch_object();
if (!$pesan) {
    exit('data tidak di temukan');
}
