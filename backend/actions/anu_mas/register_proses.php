<?php
session_start();
include '../../app.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email    = escapeString($_POST['email']);
    $username = escapeString($_POST['user']);
    $password = escapeString($_POST['password']);

    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // cek email sudah terdaftar atau belum
    $cekQuery = "SELECT * FROM users WHERE email='$email' ";
    $result = mysqli_query($connect, $cekQuery);

    if (mysqli_num_rows($result) > 0) {
        echo "<script>
            alert('Email sudah terdaftar');
            window.location.href='../../pages/anu_mas/register.php';
        </script>";
        exit();
    }

    $rememberToken = '';
    $sql = "INSERT INTO users (username, email, password, email_verified_at, remember_token, created_at, update_at) 
            VALUES ('$username', '$email', '$hashedPassword', NOW(), '$rememberToken', NOW(), NOW())";

    $userId = mysqli_insert_id($connect);
    $_SESSION['admin_logged_in'] = true;
    $_SESSION['user_id'] = $userId;
    $_SESSION['username'] = $username;
    $_SESSION['email'] = $email;


    if (mysqli_query($connect, $sql)) {
        // ambil ID user yang baru didaftarkan
        $userId = mysqli_insert_id($connect);

        // set session biar otomatis login
        $_SESSION['user_id'] = $userId;
        $_SESSION['username'] = $username;
        $_SESSION['email'] = $email;

        echo "<script>
            alert('Register berhasil, selamat datang $username!');
            window.location.href='../../pages/dashboard/index.php';
        </script>";
    } else {
        echo "<script>
            alert('Register gagal: " . mysqli_error($connect) . "');
            window.location.href='../../pages/anu_mas/register.php';
        </script>";
    }
}
