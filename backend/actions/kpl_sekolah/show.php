<?php

if (!isset($_GET['id'])) {
    echo "
        <script>
        alert('tidak bias memilih id ini');
        window.location.href='../../pages/kpl_sekolah/index.php';
        </script>
        ";
}

$id = $_GET['id'];

$qSelect = "SELECT * FROM headmasters WHERE id='$id'";
$result = mysqli_query($connect, $qSelect) or exit(mysqli_error($connect));

$kpl_sekolah = $result->fetch_object();
if (!$kpl_sekolah) {
    exit('data tidak di temukan');
}
