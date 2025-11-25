<?php

if (!isset($_GET['id'])) {
    echo "
        <script>
        alert('tidak bias memilih id ini');
        window.location.href='../../pages/galeri/index.php';
        </script>
        ";
}

$id = $_GET['id'];

$qSelect = "SELECT * FROM galeris WHERE id='$id'";
$result = mysqli_query($connect, $qSelect) or exit(mysqli_error($connect));

$galeri = $result->fetch_object();
if (!$galeri) {
    exit('data tidak di temukan');
}
