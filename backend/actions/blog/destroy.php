<?php

include '../../app.php';
include './show.php';

$img_path = '../../../img/blog/';

// Hapus gambar logo jika ada
if (!empty($blog->img) && file_exists($img_path . $blog->img)) {
    unlink($img_path . $blog->img);
}

// hapus data
$qDelete = "DELETE FROM blogs WHERE id = '$blog->id'";
$result = mysqli_query($connect, $qDelete) or exit(mysqli_error($connect));

// cek apakah data berhasil di hapus
if ($result) {
    echo "
        <script>
        alert('data berhasil dihapus');
        window.location.href='../../pages/blog/index.php';
        </script>
        ";
} else {
    echo "
        <script>
        alert('data gagal dihapus');
        window.location.href='../../pages/blog/index.php';
        </script>";
}
