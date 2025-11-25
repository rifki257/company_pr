<?php

include '../../app.php';
include './show.php';

$image_path = '../../../img/penghargaan/';

// Hapus gambar logo jika ada
if (!empty($penghargaan->image) && file_exists($image_path . $penghargaan->image)) {
    unlink($image_path . $penghargaan->image);
}

// hapus data
$qDelete = "DELETE FROM achivmens WHERE id = '$penghargaan->id'";
$result = mysqli_query($connect, $qDelete) or exit(mysqli_error($connect));

// cek apakah data berhasil di hapus
if ($result) {
    echo "
        <script>
        alert('data berhasil dihapus');
        window.location.href='../../pages/penghargaan/index.php';
        </script>
        ";
} else {
    echo "
        <script>
        alert('data gagal dihapus');
        window.location.href='../../pages/penghargaan/index.php';
        </script>";
}
