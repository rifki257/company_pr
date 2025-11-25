<?php

include '../../app.php';
include './show.php';

$hm_photo_path = '../../../img/kpl_sekolah/';

// Hapus gambar logo jika ada
if (!empty($kpl_sekolah->hm_photo) && file_exists($hm_photo_path . $kpl_sekolah->hm_photo)) {
    unlink($hm_photo_path . $kpl_sekolah->hm_photo);
}

// hapus data
$qDelete = "DELETE FROM headmasters WHERE id = '$kpl_sekolah->id'";
$result = mysqli_query($connect, $qDelete) or exit(mysqli_error($connect));

// cek apakah data berhasil di hapus
if ($result) {
    echo "
        <script>
        alert('data berhasil dihapus');
        window.location.href='../../pages/kpl_sekolah/index.php';
        </script>
        ";
} else {
    echo "
        <script>
        alert('data gagal dihapus');
        window.location.href='../../pages/kpl_sekolah/index.php';
        </script>";
}
