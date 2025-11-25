<?php

include '../../app.php';
include './show.php';

$image_path = '../../../img/organisasi/';

// Hapus gambar logo jika ada
if (!empty($organisasi->image) && file_exists($image_path . $organisasi->image)) {
    unlink($image_path . $organisasi->image);
}

// hapus data
$qDelete = "DELETE FROM organisasis WHERE id = '$organisasi->id'";
$result = mysqli_query($connect, $qDelete) or exit(mysqli_error($connect));

// cek apakah data berhasil di hapus
if ($result) {
    echo "
        <script>
        alert('data berhasil dihapus');
        window.location.href='../../pages/organisasi/index.php';
        </script>
        ";
} else {
    echo "
        <script>
        alert('data gagal dihapus');
        window.location.href='../../pages/organisasi/index.php';
        </script>";
}
