<?php

include '../../app.php';

if (isset($_POST['tombol'])) {
    $category = escapeString($_POST['category']);
    $text = escapeString($_POST['text']);
    $date = date("Y-m-d H:i:s");
    $now = date("Y-m-d H:i:s");


        $qInsert = "INSERT INTO v_missions(category, text, created_at,update_at) 
            VALUES('$category','$text','$date','$now')";

        mysqli_query($connect, $qInsert) or exit(mysqli_error($connect));
        echo "
    <script>
    alert('Data berhasil ditambah');
    window.location.href = '../../pages/visimisi/index.php';
    </script>
    ";
    } else {
        echo "
    <script>
    alert('Data gagal ditambah');
    window.location.href = '../../pages/visimisi/create.php';
    </script>
    ";
    }

