<?php
include_once '../../app.php';

if (isset($_POST['tombol'])) {
    $icon = escapeString($_POST['icon']);
    $tittle = escapeString($_POST['tittle']);
    $link_url = escapeString($_POST['link_url']);
    $date = date("Y-m-d H:i:s");
    $now = date("Y-m-d H:i:s");

        $qInsert = "INSERT INTO sosmeds (icon, tittle, link_url, created_at, updated_at) VALUES('$icon', '$tittle', '$link_url','$date','$now')";
    if (mysqli_query($connect, $qInsert)) 
        echo "<script>alert('Data berhasil ditambahkan');
        window.location.href = '../../pages/sosmed/index.php';</script>";
    } else {
        echo "<script>alert('Data gagal ditambah'); 
        window.location.href = '../../pages/sosmed/create.php';</script>";
    }

