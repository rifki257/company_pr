<?php
session_start();
include '../../../config/connection.php';
include '../../app.php';
include './show.php'; // biar $blog terisi
include '../../pages/activity/log_actifity.php';

// cek login
if (!isset($_SESSION['admin_id'])) {
    die("Anda harus login!");
}

$id = $_GET['id'] ?? null;

if (isset($_POST['tombol'])) {
    $imgPath = '../../../img/blog/';
    $imgName = $blog->img; // default pakai gambar lama

    $tittle = escapeString($_POST['tittle']);
    $content = escapeString($_POST['content']);

    // cek apakah user upload gambar baru
    if (!empty($_FILES['img']['tmp_name'])) {
        $imgFile = $_FILES['img']['tmp_name'];
        $newImgName = time() . '_img.png';

        // hapus gambar lama
        if (!empty($blog->img) && file_exists($imgPath . $blog->img)) {
            unlink($imgPath . $blog->img);
        }

        move_uploaded_file($imgFile, $imgPath . $newImgName);
        $imgName = $newImgName;
    }

    // update sesuai id
    $qUpdate = "UPDATE blogs SET img='$imgName', tittle='$tittle', content='$content' WHERE id='$id'";
    $result = mysqli_query($connect, $qUpdate) or exit(mysqli_error($connect));

    if ($result) {
        // 🔹 Bandingkan data lama vs baru
        $changes = [];

        if ($blog->tittle !== $tittle) {
            $changes[] = "Judul: '{$blog->tittle}' ➝ '{$tittle}'";
        }
        if ($blog->content !== $content) {
            $changes[] = "Konten diubah";
        }
        if ($blog->img !== $imgName) {
            $changes[] = "Gambar diganti";
        }

        $description = !empty($changes)
            ? "Mengupdate Blog ID $id. Perubahan:\n- " . implode("\n- ", $changes)
            : "Mengupdate Blog ID $id (tidak ada perubahan signifikan)";

        // 🔹 Simpan log
        logActivity($connect, $_SESSION['admin_id'], "Update", $description, "Blog");

        echo "<script>
            alert('Data berhasil diubah');
            window.location.href='../../pages/blog/index.php';
        </script>";
    } else {
        echo "<script>
            alert('Data gagal diubah');
            window.location.href='../../pages/blog/edit.php?id=$id';
        </script>";
    }
}
