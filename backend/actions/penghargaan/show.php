<?php

if (!isset($_GET['id'])) {
    echo "
        <script>
        alert('tidak bias memilih id ini');
        window.location.href='../../pages/penghargaan/index.php';
        </script>
        ";
}

$id = $_GET['id'];

$qSelect = "SELECT * FROM achivmens WHERE id='$id'";
$result = mysqli_query($connect, $qSelect) or exit(mysqli_error($connect));

$penghargaan = $result->fetch_object();
if (!$penghargaan) {
    exit('data tidak di temukan');
}
