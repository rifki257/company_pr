<?php
session_start();
include '../../../config/connection.php';
include '../../app.php';
include './show.php'; // biar $kpl_sekolah terisi
include '../../pages/activity/log_actifity.php';

if (!isset($_SESSION['admin_id'])) die("Anda harus login!");

$id = $_GET['id'] ?? null;

if (isset($_POST['tombol'])) {
    $hm_name        = escapeString($_POST['hm_name']);
    $hm_description = escapeString($_POST['hm_description']);
    $hm_photoPath   = '../../../img/kpl_sekolah/';
    $hm_photoName   = $kpl_sekolah->hm_photo;

    if (!empty($_FILES['hm_photo']['tmp_name'])) {
        $hm_photoFile    = $_FILES['hm_photo']['tmp_name'];
        $newhm_photoName = time() . '_hm_photo.png';

        if (!empty($kpl_sekolah->hm_photo) && file_exists($hm_photoPath . $kpl_sekolah->hm_photo)) {
            unlink($hm_photoPath . $kpl_sekolah->hm_photo);
        }
        move_uploaded_file($hm_photoFile, $hm_photoPath . $newhm_photoName);
        $hm_photoName = $newhm_photoName;
    }

    $qUpdate = "UPDATE headmasters 
                SET hm_name='$hm_name', hm_photo='$hm_photoName', hm_description='$hm_description' 
                WHERE id='$id'";
    $result = mysqli_query($connect, $qUpdate) or exit(mysqli_error($connect));

    if ($result) {
        $changes = [];
        if ($kpl_sekolah->hm_name !== $hm_name)           $changes[] = "Nama Kepala Sekolah: '{$kpl_sekolah->hm_name}' ➝ '{$hm_name}'";
        if ($kpl_sekolah->hm_description !== $hm_description) $changes[] = "Deskripsi: '{$kpl_sekolah->hm_description}' ➝ '{$hm_description}'";
        if ($kpl_sekolah->hm_photo !== $hm_photoName)     $changes[] = "Foto Kepala Sekolah diganti";

        $descriptionLog = !empty($changes)
            ? "Mengupdate Kepala Sekolah ID $id. Perubahan:\n- " . implode("\n- ", $changes)
            : "Mengupdate Kepala Sekolah ID $id (tidak ada perubahan signifikan)";

        logActivity($connect, $_SESSION['admin_id'], "Update", $descriptionLog, "Kepala Sekolah");

        echo "<script>alert('Data berhasil diubah');window.location.href='../../pages/kpl_sekolah/index.php';</script>";
    } else {
        echo "<script>alert('Data gagal diubah');window.location.href='../../pages/kpl_sekolah/edit.php?id=$id';</script>";
    }
}
