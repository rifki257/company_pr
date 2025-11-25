<?php
    if(!isset($_GET['id'])){
        echo "
        <script>
        alert('tidak bias memilih id ini');
        window.location.href='../../pages/sosmed/index.php';
        </script>
        ";
    }

    $id = $_GET['id'];

    $qSelect = "SELECT * FROM sosmeds WHERE id='$id'";
    $result = mysqli_query($connect, $qSelect) or die(mysqli_error($connect));

    $sosmed = $result->fetch_object();
    if(!$sosmed){
        die("data tidak di temukan");
    }
    ?>
