<?php

include '../../app.php';

if (isset($_POST['tombol'])) {
    $m_name = escapeString($_POST['m_name']);
    $m_imageFile = $_FILES['m_image']['tmp_name'];
    $m_imageName = time() . '.png';
    $m_imagePath = '../../../img/jurusan/';
    $m_description = escapeString($_POST['m_description']);
    $head = escapeString($_POST['head']);
    $date = date("Y-m-d H:i:s");
    $now = date("Y-m-d H:i:s");

    if (move_uploaded_file($m_imageFile, $m_imagePath . $m_imageName)) {
        $qInsert = "INSERT INTO majors (m_name, m_image, m_description, head, created_at, update_at) 
            VALUES('$m_name','$m_imageName','$m_description','$head','$date','$now')";

        mysqli_query($connect, $qInsert) or exit(mysqli_error($connect));
        echo "
    <script>
    alert('Data berhasil ditambah');
    window.location.href = '../../pages/jurusan/index.php';
    </script>
    ";
    } else {
        echo "
    <script>
    alert('Data gagal ditambah');
    window.location.href = '../../pages/jurusan/create.php';
    </script>
    ";
    }
}
