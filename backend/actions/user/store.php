<?php

include '../../app.php';

if (isset($_POST['tombol'])) {
    $username = escapeString($_POST['username']);
    $email = escapeString($_POST['email']);
    $role = escapeString($_POST['role']);
    $date = date("Y-m-d H:i:s");
    $now = date("Y-m-d H:i:s");


        $qInsert = "INSERT INTO users (username, email, role, created_at,update_at) 
            VALUES('$username','$email','$role','$date','$now')";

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

