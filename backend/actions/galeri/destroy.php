<?php

include '../../app.php';
include './show.php';

$image_path = '../../../img/galeri/';

// Hapus gambar logo jika ada
if (!empty($galeri->image) && file_exists($image_path . $galeri->image)) {
    unlink($image_path . $galeri->image);
}

// hapus data
$qDelete = "DELETE FROM galeris WHERE id = '$galeri->id'";
$result = mysqli_query($connect, $qDelete) or exit(mysqli_error($connect));

// cek apakah data berhasil di hapus
if ($result) {
    echo "
        <script>
        alert('data berhasil dihapus');
        window.location.href='../../pages/galeri/index.php';
        </script>
        ";
} else {
    echo "
        <script>
        alert('data gagal dihapus');
        window.location.href='../../pages/galeri/index.php';
        </script>";
}
