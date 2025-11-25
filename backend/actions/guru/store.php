<?php

include '../../app.php';

if (isset($_POST['tombol'])) {
    $tc_name = escapeString($_POST['tc_name']);
    $tc_photoFile = $_FILES['tc_photo']['tmp_name'];
    $tc_photoName = time() . '.png';
    $tc_photoPath = '../../../img/guru/';
    $tc_major = escapeString($_POST['tc_major']);
    $category = escapeString($_POST['category']);
    $date = date("Y-m-d H:i:s");
    $now = date("Y-m-d H:i:s");

    if (move_uploaded_file($tc_photoFile, $tc_photoPath . $tc_photoName)) {
        $qInsert = "INSERT INTO teachers(tc_name, tc_photo, tc_major, category, created_at, updated_at) 
            VALUES('$tc_name','$tc_photoName','$tc_major','$category','$date','$now')";

        mysqli_query($connect, $qInsert) or exit(mysqli_error($connect));
        echo "
    <script>
    alert('Data berhasil ditambah');
    window.location.href = '../../pages/guru/index.php';
    </script>
    ";
    } else {
        echo "
    <script>
    alert('Data gagal ditambah');
    window.location.href = '../../pages/guru/create.php';
    </script>
    ";
    }
}
