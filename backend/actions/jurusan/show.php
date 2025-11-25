<?php

if (!isset($_GET['id'])) {
    echo "
        <script>
        alert('tidak bias memilih id ini');
        window.location.href='../../pages/jurusan/index.php';
        </script>
        ";
}

$id = $_GET['id'];

$qSelect = "SELECT * FROM majors WHERE id='$id'";
$result = mysqli_query($connect, $qSelect) or exit(mysqli_error($connect));

$jurusan = $result->fetch_object();
if (!$jurusan) {
    exit('data tidak di temukan');
}
