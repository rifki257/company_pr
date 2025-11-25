<?php

include '../../app.php';

if (isset($_POST['tombol'])) {
    $ac_imgFile = $_FILES['ac_img']['tmp_name'];
    $ac_imgName = time() . '.png';
    $ac_imgPath = '../../../img/pengumuman/';
    $ac_tittle = escapeString($_POST['ac_tittle']);
    $link = escapeString($_POST['link']);
    $ac_description = escapeString($_POST['ac_description']);
    $date = date("Y-m-d H:i:s");
    $now = date("Y-m-d H:i:s");

    if (move_uploaded_file($ac_imgFile, $ac_imgPath . $ac_imgName)) {
        $qInsert = "INSERT INTO ancements(ac_img, ac_tittle, link, ac_description, created_at, updated_at) 
            VALUES('$ac_imgName','$ac_tittle','$link','$ac_description','$date','$now')";

        mysqli_query($connect, $qInsert) or exit(mysqli_error($connect));
        echo "
    <script>
    alert('Data berhasil ditambah');
    window.location.href = '../../pages/pengumuman/index.php';
    </script>
    ";
    } else {
        echo "
    <script>
    alert('Data gagal ditambah');
    window.location.href = '../../pages/pengumuman/create.php';
    </script>
    ";
    }
}
