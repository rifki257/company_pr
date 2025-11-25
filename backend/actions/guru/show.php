<?php

if (!isset($_GET['id'])) {
    echo "
        <script>
        alert('tidak bias memilih id ini');
        window.location.href='../../pages/guru/index.php';
        </script>
        ";
}

$id = $_GET['id'];

$qSelect = "SELECT * FROM teachers WHERE id='$id'";
$result = mysqli_query($connect, $qSelect) or exit(mysqli_error($connect));

$guru = $result->fetch_object();
if (!$guru) {
    exit('data tidak di temukan');
}
