<?php

if (!isset($_GET['id'])) {
    echo "
        <script>
        alert('tidak bias memilih id ini');
        window.location.href='../../pages/contact/index.php';
        </script>
        ";
}

$id = $_GET['id'];

$qSelect = "SELECT * FROM contacts WHERE id='$id'";
$result = mysqli_query($connect, $qSelect) or exit(mysqli_error($connect));

$contact = $result->fetch_object();
if (!$contact) {
    exit('data tidak di temukan');
}
