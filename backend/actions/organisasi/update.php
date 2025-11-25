<?php
session_start();
include '../../../config/connection.php';
include '../../app.php';
include './show.php'; // biar $organisasi terisi
include '../../pages/activity/log_actifity.php';

if (!isset($_SESSION['admin_id'])) die("Anda harus login!");

$id = $_GET['id'] ?? null;

if (isset($_POST['tombol'])) {
    $name        = escapeString($_POST['name']);
    $advisor     = escapeString($_POST['advisor']);
    $description = escapeString($_POST['description']);
    $imagePath   = '../../../img/organisasi/';
    $imageName   = $organisasi->image;

    if (!empty($_FILES['image']['tmp_name'])) {
        $imageFile    = $_FILES['image']['tmp_name'];
        $newImageName = time() . '_org.png';

        if (!empty($organisasi->image) && file_exists($imagePath . $organisasi->image)) {
            unlink($imagePath . $organisasi->image);
        }
        move_uploaded_file($imageFile, $imagePath . $newImageName);
        $imageName = $newImageName;
    }

    $qUpdate = "UPDATE organisasis 
                SET name='$name', advisor='$advisor', description='$description', image='$imageName' 
                WHERE id='$id'";
    $result = mysqli_query($connect, $qUpdate) or exit(mysqli_error($connect));

    if ($result) {
        $changes = [];
        if ($organisasi->name !== $name)           $changes[] = "Nama Organisasi: '{$organisasi->name}' ➝ '{$name}'";
        if ($organisasi->advisor !== $advisor)     $changes[] = "Pembina: '{$organisasi->advisor}' ➝ '{$advisor}'";
        if ($organisasi->description !== $description) $changes[] = "Deskripsi: '{$organisasi->description}' ➝ '{$description}'";
        if ($organisasi->image !== $imageName)     $changes[] = "Logo organisasi diganti";

        $descriptionLog = !empty($changes)
            ? "Mengupdate Organisasi ID $id. Perubahan:\n- " . implode("\n- ", $changes)
            : "Mengupdate Organisasi ID $id (tidak ada perubahan signifikan)";

        logActivity($connect, $_SESSION['admin_id'], "Update", $descriptionLog, "Organisasi");

        echo "<script>alert('Data berhasil diubah');window.location.href='../../pages/organisasi/index.php';</script>";
    } else {
        echo "<script>alert('Data gagal diubah');window.location.href='../../pages/organisasi/edit.php?id=$id';</script>";
    }
}
