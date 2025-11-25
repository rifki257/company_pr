<?php
session_start();
include '../../app.php'; // koneksi databases

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = escapeString($_POST['username']);
    $password = $_POST['password'];

    $qlogin = "SELECT * FROM users WHERE username='$username' LIMIT 1";
    $result = mysqli_query($connect, $qlogin) or die(mysqli_error($connect));

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {
            // simpan session
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $user['id'];   // tambahin id biar bisa dipakai
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            echo "<script>
                alert('Selamat datang kembali, {$user['username']}!');
                window.location.href='../../pages/dashboard/index.php';
            </script>";
            exit();
        } else {
            echo "<script>
                alert('Password salah');
                window.location.href='../../pages/anu_mas/login.php';
            </script>";
        }
    } else {
        echo "<script>
            alert('Username tidak ditemukan');
            window.location.href='../../pages/anu_mas/login.php';
        </script>";
    }
}
