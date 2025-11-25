<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'superadmin') {
    die("Akses ditolak!");
}

include "../../../config/connection.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // keamanan

    // hapus berdasarkan id
    $qDelete = "DELETE FROM activity_logs WHERE id='$id'";
    $result = mysqli_query($connect, $qDelete);

    if ($result) {
        echo "<script>
            alert('Log berhasil dihapus');
            window.location.href='all_logs.php';
        </script>";
    } else {
        echo "<script>
            alert('Log gagal dihapus');
            window.location.href='all_logs.php';
        </script>";
    }
} else {
    header("Location: all_logs.php");
    exit;
}
