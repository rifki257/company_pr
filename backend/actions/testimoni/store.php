<?php

include '../../app.php';

if (isset($_POST['tombol'])) {
    $imgFile = $_FILES['img']['tmp_name'];
    $imgName = time() . '.png';
    $imgPath = '../../../img/testimoni/';
    $name = escapeString($_POST['name']);
    $status = escapeString($_POST['status']);
    $rating = escapeString($_POST['rating']);
    $message = escapeString($_POST['message']);
    $date = date("Y-m-d H:i:s");
    $now = date("Y-m-d H:i:s");

    if (move_uploaded_file($imgFile, $imgPath . $imgName)) {
        $qInsert = "INSERT INTO testimonis(img, name, status, rating, message, created_at,updated_at) 
            VALUES('$imgName','$name','$status','$rating','$message','$date','$now')";

        mysqli_query($connect, $qInsert) or exit(mysqli_error($connect));
        echo "
    <script>
    alert('Data berhasil ditambah');
    window.location.href = '../../pages/testimoni/index.php';
    </script>
    ";
    } else {
        echo "
    <script>
    alert('Data gagal ditambah');
    window.location.href = '../../pages/testimoni/create.php';
    </script>
    ";
    }
}
