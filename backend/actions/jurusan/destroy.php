<?php

include '../../app.php';
include './show.php';

$m_image_path = '../../../img/jurusan/';

// Hapus gambar logo jika ada
if (!empty($jurusan->m_image) && file_exists($m_image_path . $jurusan->m_image)) {
    unlink($m_image_path . $jurusan->m_image);
}

// hapus data
$qDelete = "DELETE FROM majors WHERE id = '$jurusan->id'";
$result = mysqli_query($connect, $qDelete) or exit(mysqli_error($connect));

// cek apakah data berhasil di hapus
if ($result) {
    echo "
        <script>
        alert('data berhasil dihapus');
        window.location.href='../../pages/jurusan/index.php';
        </script>
        ";
} else {
    echo "
        <script>
        alert('data gagal dihapus');
        window.location.href='../../pages/jurusan/index.php';
        </script>";
}
