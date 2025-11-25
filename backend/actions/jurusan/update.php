<?php
session_start();
include '../../../config/connection.php';
include '../../app.php';
include './show.php'; // biar $jurusan terisi
include '../../pages/activity/log_actifity.php';

if (!isset($_SESSION['admin_id'])) die("Anda harus login!");

$id = $_GET['id'] ?? null;

if (isset($_POST['tombol'])) {
    $m_name        = escapeString($_POST['m_name']);
    $m_description = escapeString($_POST['m_description']);
    $head          = escapeString($_POST['head']);
    $m_imagePath   = '../../../img/jurusan/';
    $m_imageName   = $jurusan->m_image;

    if (!empty($_FILES['m_image']['tmp_name'])) {
        $m_imageFile    = $_FILES['m_image']['tmp_name'];
        $newm_imageName = time() . '_m_image.png';

        if (!empty($jurusan->m_image) && file_exists($m_imagePath . $jurusan->m_image)) {
            unlink($m_imagePath . $jurusan->m_image);
        }
        move_uploaded_file($m_imageFile, $m_imagePath . $newm_imageName);
        $m_imageName = $newm_imageName;
    }

    $qUpdate = "UPDATE majors 
                SET m_name='$m_name', m_image='$m_imageName', m_description='$m_description', head='$head' 
                WHERE id='$id'";
    $result = mysqli_query($connect, $qUpdate) or exit(mysqli_error($connect));

    if ($result) {
        $changes = [];
        if ($jurusan->m_name !== $m_name)             $changes[] = "Nama Jurusan: '{$jurusan->m_name}' ➝ '{$m_name}'";
        if ($jurusan->m_description !== $m_description) $changes[] = "Deskripsi: '{$jurusan->m_description}' ➝ '{$m_description}'";
        if ($jurusan->head !== $head)                 $changes[] = "Kepala Jurusan: '{$jurusan->head}' ➝ '{$head}'";
        if ($jurusan->m_image !== $m_imageName)       $changes[] = "Logo jurusan diganti";

        $descriptionLog = !empty($changes)
            ? "Mengupdate Jurusan ID $id. Perubahan:\n- " . implode("\n- ", $changes)
            : "Mengupdate Jurusan ID $id (tidak ada perubahan signifikan)";

        logActivity($connect, $_SESSION['admin_id'], "Update", $descriptionLog, "Jurusan");

        echo "<script>alert('Data berhasil diubah');window.location.href='../../pages/jurusan/index.php';</script>";
    } else {
        echo "<script>alert('Data gagal diubah');window.location.href='../../pages/jurusan/edit.php?id=$id';</script>";
    }
}
