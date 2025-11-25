<?php

include '../../app.php';

if (isset($_POST['tombol'])) {
    $phone = escapeString($_POST['phone']);
    $email = escapeString($_POST['email']);
    $address = escapeString($_POST['address']);
    $date = date("Y-m-d H:i:s");
    $now = date("Y-m-d H:i:s");

    $qInsert = "INSERT INTO contacts(phone, email, address, created_at, updated_at) 
            VALUES('$phone','$email','$address','$date','$now')";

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
