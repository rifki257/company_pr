<?php

include '../../app.php';

if (isset($_POST['tombol'])) {
    $name = escapeString($_POST['name']);
    $imageFile = $_FILES['image']['tmp_name'];
    $imageName = time() . '.png';
    $imagePath = '../../../img/organisasi/';
    $advisor = escapeString($_POST['advisor']);
    $description = escapeString($_POST['description']);
    $date = date("Y-m-d H:i:s");
    $now = date("Y-m-d H:i:s");

    if (move_uploaded_file($imageFile, $imagePath . $imageName)) {
        $qInsert = "INSERT INTO organisasis(name, image, advisor, description, created_at, updated_at) 
            VALUES('$name','$imageName','$advisor','$description','$date','$now')";

        mysqli_query($connect, $qInsert) or exit(mysqli_error($connect));
        echo "
    <script>
    alert('Data berhasil ditambah');
    window.location.href = '../../pages/organisasi/index.php';
    </script>
    ";
    } else {
        echo "
    <script>
    alert('Data gagal ditambah');
    window.location.href = '../../pages/organisasi/create.php';
    </script>
    ";
    }
}
