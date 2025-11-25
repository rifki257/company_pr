<?php
session_start();
include '../../../config/connection.php';
include '../../app.php';
include './show.php'; // biar $galeri terisi
include '../../pages/activity/log_actifity.php';

// cek login
if (!isset($_SESSION['admin_id'])) {
    die("Anda harus login!");
}

$id = $_GET['id'] ?? null;

if (isset($_POST['tombol'])) {
    $imagePath  = '../../../img/galeri/';
    $imageName  = $galeri->image; // default gambar lama
    $description = escapeString($_POST['description']);

    // cek upload baru
    if (!empty($_FILES['image']['tmp_name'])) {
        $imageFile    = $_FILES['image']['tmp_name'];
        $newImageName = time() . '_image.png';

        if (!empty($galeri->image) && file_exists($imagePath . $galeri->image)) {
            unlink($imagePath . $galeri->image);
        }

        move_uploaded_file($imageFile, $imagePath . $newImageName);
        $imageName = $newImageName;
    }

    $qUpdate = "UPDATE galeris SET image='$imageName', description='$description' WHERE id='$id'";
    $result  = mysqli_query($connect, $qUpdate) or exit(mysqli_error($connect));

    if ($result) {
        $changes = [];
        if ($galeri->description !== $description) $changes[] = "Deskripsi: '{$galeri->description}' ➝ '{$description}'";
        if ($galeri->image !== $imageName)         $changes[] = "Gambar diganti";

        $descriptionLog = !empty($changes)
            ? "Mengupdate Galeri ID $id. Perubahan:\n- " . implode("\n- ", $changes)
            : "Mengupdate Galeri ID $id (tidak ada perubahan signifikan)";

        logActivity($connect, $_SESSION['admin_id'], "Update", $descriptionLog, "Galeri");

        echo "<script>
            alert('Data berhasil diubah');
            window.location.href='../../pages/galeri/index.php';
        </script>";
    } else {
        echo "<script>
            alert('Data gagal diubah');
            window.location.href='../../pages/galeri/edit.php?id=$id';
        </script>";
    }
}
