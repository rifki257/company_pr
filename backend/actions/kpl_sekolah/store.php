<?php

include '../../app.php';

if (isset($_POST['tombol'])) {
    $hm_name = escapeString($_POST['hm_name']);
    $hm_photoFile = $_FILES['hm_photo']['tmp_name'];
    $hm_photoName = time() . '.png';
    $hm_photoPath = '../../../img/kpl_sekolah/';
    $hm_description = escapeString($_POST['hm_description']);
    $date = date("Y-m-d H:i:s");
    $now = date("Y-m-d H:i:s");

    if (move_uploaded_file($hm_photoFile, $hm_photoPath . $hm_photoName)) {
        $qInsert = "INSERT INTO headmasters(hm_name, hm_photo, hm_description, created_at, updated_at) 
            VALUES('$hm_name','$hm_photoName','$hm_description','$date','$now')";

        mysqli_query($connect, $qInsert) or exit(mysqli_error($connect));
        echo "
    <script>
    alert('Data berhasil ditambah');
    window.location.href = '../../pages/kpl_sekolah/index.php';
    </script>
    ";
    } else {
        echo "
    <script>
    alert('Data gagal ditambah');
    window.location.href = '../../pages/kpl_sekolah/create.php';
    </script>
    ";
    }
}
