<?php

if (!isset($_GET['id'])) {
    echo "
        <script>
        alert('tidak bias memilih id ini');
        window.location.href='../../pages/testimoni/index.php';
        </script>
        ";
}

$id = $_GET['id'];

$qSelect = "SELECT * FROM testimonis WHERE id='$id'";
$result = mysqli_query($connect, $qSelect) or exit(mysqli_error($connect));

$testimoni = $result->fetch_object();
if (!$testimoni) {
    exit('data tidak di temukan');
}
