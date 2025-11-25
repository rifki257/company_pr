<?php

if (!isset($_GET['id'])) {
    echo "
        <script>
        alert('tidak bias memilih id ini');
        window.location.href='../../pages/pengumuman/index.php';
        </script>
        ";
}

$id = $_GET['id'];

$qSelect = "SELECT * FROM ancements WHERE id='$id'";
$result = mysqli_query($connect, $qSelect) or exit(mysqli_error($connect));

$pengumuman = $result->fetch_object();
if (!$pengumuman) {
    exit('data tidak di temukan');
}
