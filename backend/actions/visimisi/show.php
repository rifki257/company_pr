<?php

if (!isset($_GET['id'])) {
    echo "
        <script>
        alert('tidak bias memilih id ini');
        window.location.href='../../pages/visimisi/index.php';
        </script>
        ";
}

$id = $_GET['id'];

$qSelect = "SELECT * FROM v_missions WHERE id='$id'";
$result = mysqli_query($connect, $qSelect) or exit(mysqli_error($connect));

$visimisi = $result->fetch_object();
if (!$visimisi) {
    exit('data tidak di temukan');
}
