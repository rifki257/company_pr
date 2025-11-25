<?php

include '../../app.php';
include './show.php';

$tc_photo_path = '../../../img/guru/';

// Hapus gambar logo jika ada
if (!empty($guru->tc_photo) && file_exists($tc_photo_path . $guru->tc_photo)) {
    unlink($tc_photo_path . $guru->tc_photo);
}

// hapus data
$qDelete = "DELETE FROM teachers WHERE id = '$guru->id'";
$result = mysqli_query($connect, $qDelete) or exit(mysqli_error($connect));

// cek apakah data berhasil di hapus
if ($result) {
    echo "
        <script>
        alert('data berhasil dihapus');
        window.location.href='../../pages/guru/index.php';
        </script>
        ";
} else {
    echo "
        <script>
        alert('data gagal dihapus');
        window.location.href='../../pages/guru/index.php';
        </script>";
}
