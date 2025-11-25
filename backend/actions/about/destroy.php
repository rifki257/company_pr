<?php

include '../../app.php';
include './show.php';

$logo_path = '../../../img/logo/';
$banner_path = '../../../img/banner/';

// Hapus gambar logo jika ada
if (!empty($about->logoschool) && file_exists($logo_path . $about->logoschool)) {
    unlink($logo_path . $about->logoschool);
}

// Hapus gambar banner jika ada
if (!empty($about->bannerschool) && file_exists($banner_path . $about->bannerschool)) {
    unlink($banner_path . $about->bannerschool);
}

// hapus data
$qDelete = "DELETE FROM abouts WHERE id = '$about->id'";
$result = mysqli_query($connect, $qDelete) or exit(mysqli_error($connect));

// cek apakah data berhasil di hapus
if ($result) {
    echo "
        <script>
        alert('data berhasil dihapus');
        window.location.href='../../pages/about/index.php';
        </script>
        ";
} else {
    echo "
        <script>
        alert('data gagal dihapus');
        window.location.href='../../pages/about/index.php';
        </script>";
}
