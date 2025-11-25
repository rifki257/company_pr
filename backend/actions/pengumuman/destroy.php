<?php

include '../../app.php';
include './show.php';

$ac_img_path = '../../../img/pengumuman/';

// Hapus gambar logo jika ada
if (!empty($pengumuman->ac_img) && file_exists($ac_img_path . $pengumuman->ac_img)) {
    unlink($ac_img_path . $pengumuman->ac_img);
}

// hapus data
$qDelete = "DELETE FROM ancements WHERE id = '$pengumuman->id'";
$result = mysqli_query($connect, $qDelete) or exit(mysqli_error($connect));

// cek apakah data berhasil di hapus
if ($result) {
    echo "
        <script>
        alert('data berhasil dihapus');
        window.location.href='../../pages/pengumuman/index.php';
        </script>
        ";
} else {
    echo "
        <script>
        alert('data gagal dihapus');
        window.location.href='../../pages/pengumuman/index.php';
        </script>";
}
