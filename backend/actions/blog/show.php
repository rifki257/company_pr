<?php

if (!isset($_GET['id'])) {
    echo "
        <script>
        alert('tidak bias memilih id ini');
        window.location.href='../../pages/blog/index.php';
        </script>
        ";
}

$id = $_GET['id'];

$qSelect = "SELECT * FROM blogs WHERE id='$id'";
$result = mysqli_query($connect, $qSelect) or exit(mysqli_error($connect));

$blog = $result->fetch_object();
if (!$blog) {
    exit('data tidak di temukan');
}
