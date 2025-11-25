<?php

include '../../app.php';

if (isset($_POST['tombol'])) {
    $imageFile = $_FILES['image']['tmp_name'];
    $imageName = time() . '.png';
    $imagePath = '../../../img/galeri/';
    $description = escapeString($_POST['description']);
    $date = date("Y-m-d H:i:s");
    $now = date("Y-m-d H:i:s");

    if (move_uploaded_file($imageFile, $imagePath . $imageName)) {
        $qInsert = "INSERT INTO galeris(image, description, created_at, update_at) 
            VALUES('$imageName','$description','$date','$now')";

        mysqli_query($connect, $qInsert) or exit(mysqli_error($connect));
        echo "
    <script>
    alert('Data berhasil ditambah');
    window.location.href = '../../pages/galeri/index.php';
    </script>
    ";
    } else {
        echo "
    <script>
    alert('Data gagal ditambah');
    window.location.href = '../../pages/galeri/create.php';
    </script>
    ";
    }
}
