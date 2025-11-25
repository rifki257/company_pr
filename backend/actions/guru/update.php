<?php
session_start();
include '../../../config/connection.php';
include '../../app.php';
include './show.php'; // biar $guru terisi
include '../../pages/activity/log_actifity.php';

// cek login
if (!isset($_SESSION['admin_id'])) {
    die("Anda harus login!");
}

$id = $_GET['id'] ?? null;

if (isset($_POST['tombol'])) {
    $tc_name     = escapeString($_POST['tc_name']);
    $tc_major    = escapeString($_POST['tc_major']);
    $category    = escapeString($_POST['category']);
    $tc_photoPath = '../../../img/guru/';
    $tc_photoName = $guru->tc_photo; // default foto lama

    // cek upload baru
    if (!empty($_FILES['tc_photo']['tmp_name'])) {
        $tc_photoFile    = $_FILES['tc_photo']['tmp_name'];
        $newtc_photoName = time() . '_tc_photo.png';

        if (!empty($guru->tc_photo) && file_exists($tc_photoPath . $guru->tc_photo)) {
            unlink($tc_photoPath . $guru->tc_photo);
        }

        move_uploaded_file($tc_photoFile, $tc_photoPath . $newtc_photoName);
        $tc_photoName = $newtc_photoName;
    }

    $qUpdate = "UPDATE teachers 
                SET tc_name='$tc_name', tc_photo='$tc_photoName', tc_major='$tc_major', category='$category' 
                WHERE id='$id'";
    $result  = mysqli_query($connect, $qUpdate) or exit(mysqli_error($connect));

    if ($result) {
        $changes = [];
        if ($guru->tc_name !== $tc_name)   $changes[] = "Nama Guru: '{$guru->tc_name}' ➝ '{$tc_name}'";
        if ($guru->tc_major !== $tc_major) $changes[] = "Jurusan: '{$guru->tc_major}' ➝ '{$tc_major}'";
        if ($guru->category !== $category) $changes[] = "Kategori: '{$guru->category}' ➝ '{$category}'";
        if ($guru->tc_photo !== $tc_photoName) $changes[] = "Foto diganti";

        $descriptionLog = !empty($changes)
            ? "Mengupdate Guru ID $id. Perubahan:\n- " . implode("\n- ", $changes)
            : "Mengupdate Guru ID $id (tidak ada perubahan signifikan)";

        logActivity($connect, $_SESSION['admin_id'], "Update", $descriptionLog, "Guru");

        echo "<script>
            alert('Data berhasil diubah');
            window.location.href='../../pages/guru/index.php';
        </script>";
    } else {
        echo "<script>
            alert('Data gagal diubah');
            window.location.href='../../pages/guru/edit.php?id=$id';
        </script>";
    }
}
