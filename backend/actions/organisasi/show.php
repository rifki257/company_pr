<?php

if (!isset($_GET['id'])) {
    echo "
        <script>
        alert('tidak bias memilih id ini');
        window.location.href='../../pages/organisasi/index.php';
        </script>
        ";
}

$id = $_GET['id'];

$qSelect = "SELECT * FROM organisasis WHERE id='$id'";
$result = mysqli_query($connect, $qSelect) or exit(mysqli_error($connect));

$organisasi = $result->fetch_object();
if (!$organisasi) {
    exit('data tidak di temukan');
}
