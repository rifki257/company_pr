<?php

include '../../app.php';
include './show.php';

$img_path = '../../../img/testimoni/';

// Hapus gambar logo jika ada
if (!empty($testimoni->img) && file_exists($img_path . $testimoni->img)) {
    unlink($img_path . $testimoni->img);
}

// hapus data
$qDelete = "DELETE FROM testimonis WHERE id = '$testimoni->id'";
$result = mysqli_query($connect, $qDelete) or exit(mysqli_error($connect));

// cek apakah data berhasil di hapus
if ($result) {
    echo "
        <script>
        alert('data berhasil dihapus');
        window.location.href='../../pages/testimoni/index.php';
        </script>
        ";
} else {
    echo "
        <script>
        alert('data gagal dihapus');
        window.location.href='../../pages/testimoni/index.php';
        </script>";
}
