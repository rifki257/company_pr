<?php
session_start();
include '../../../config/connection.php';
include '../../app.php';
include './show.php'; // biar $penghargaan terisi
include '../../pages/activity/log_actifity.php';

if (!isset($_SESSION['admin_id'])) die("Anda harus login!");

$id = $_GET['id'] ?? null;

if (isset($_POST['tombol'])) {
    $tittle      = escapeString($_POST['tittle']);
    $winner      = escapeString($_POST['winner']);
    $description = escapeString($_POST['description']);
    $imagePath   = '../../../img/penghargaan/';
    $imageName   = $penghargaan->image;

    if (!empty($_FILES['image']['tmp_name'])) {
        $imageFile    = $_FILES['image']['tmp_name'];
        $newImageName = time() . '_award.png';

        if (!empty($penghargaan->image) && file_exists($imagePath . $penghargaan->image)) {
            unlink($imagePath . $penghargaan->image);
        }
        move_uploaded_file($imageFile, $imagePath . $newImageName);
        $imageName = $newImageName;
    }

    $qUpdate = "UPDATE achivmens 
                SET image='$imageName', tittle='$tittle', winner='$winner', description='$description' 
                WHERE id='$id'";
    $result = mysqli_query($connect, $qUpdate) or exit(mysqli_error($connect));

    if ($result) {
        $changes = [];
        if ($penghargaan->tittle !== $tittle)         $changes[] = "Judul: '{$penghargaan->tittle}' ➝ '{$tittle}'";
        if ($penghargaan->winner !== $winner)         $changes[] = "Pemenang: '{$penghargaan->winner}' ➝ '{$winner}'";
        if ($penghargaan->description !== $description) $changes[] = "Deskripsi: '{$penghargaan->description}' ➝ '{$description}'";
        if ($penghargaan->image !== $imageName)       $changes[] = "Gambar penghargaan diganti";

        $descriptionLog = !empty($changes)
            ? "Mengupdate Penghargaan ID $id. Perubahan:\n- " . implode("\n- ", $changes)
            : "Mengupdate Penghargaan ID $id (tidak ada perubahan signifikan)";

        logActivity($connect, $_SESSION['admin_id'], "Update", $descriptionLog, "Penghargaan");

        echo "<script>alert('Data berhasil diubah');window.location.href='../../pages/penghargaan/index.php';</script>";
    } else {
        echo "<script>alert('Data gagal diubah');window.location.href='../../pages/penghargaan/edit.php?id=$id';</script>";
    }
}
