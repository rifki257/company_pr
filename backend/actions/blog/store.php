<?php

include '../../app.php';

if (isset($_POST['tombol'])) {
    $imgFile = $_FILES['img']['tmp_name'];
    $imgName = time() . '.png';
    $imgPath = '../../../img/blog/';
    $tittle = escapeString($_POST['tittle']);
    $content = escapeString($_POST['content']);
    $date = date("Y-m-d H:i:s");
    $now = date("Y-m-d H:i:s");

    if (move_uploaded_file($imgFile, $imgPath . $imgName)) {
        $qInsert = "INSERT INTO blogs(img, tittle, content, created_at,updated_at) 
            VALUES('$imgName','$tittle','$content','$date','$now')";

        mysqli_query($connect, $qInsert) or exit(mysqli_error($connect));
        echo "
    <script>
    alert('Data berhasil ditambah');
    window.location.href = '../../pages/blog/index.php';
    </script>
    ";
    } else {
        echo "
    <script>
    alert('Data gagal ditambah');
    window.location.href = '../../pages/blog/create.php';
    </script>
    ";
    }
}
