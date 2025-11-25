<?php
session_start();
include "../../../config/connection.php";

// Cek apakah sudah login
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../anu_mas/login.php");
    exit();
}

// Cek role, hanya superadmin yang boleh hapus user
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'superadmin') {
    echo "<p style='color:red;'>Anda tidak punya akses untuk menghapus user</p>";
    exit();
}

// Pastikan ada parameter id
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('ID user tidak ditemukan'); window.location.href='index.php';</script>";
    exit();
}

$id = intval($_GET['id']);

// Jangan hapus akun superadmin sendiri
if ($id == $_SESSION['user_id']) {
    echo "<script>alert('Anda tidak bisa menghapus akun Anda sendiri'); window.location.href='index.php';</script>";
    exit();
}

// Proses hapus user
$query = "DELETE FROM users WHERE id = $id";
if (mysqli_query($connect, $query)) {
    echo "<script>alert('User berhasil dihapus'); window.location.href='index.php';</script>";
} else {
    echo "Error: " . mysqli_error($connect);
}
?>
