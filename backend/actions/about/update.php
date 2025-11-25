<?php
session_start();
include '../../../config/connection.php';
include '../../app.php';
include './show.php'; // ambil data $about berdasarkan $id
include '../../pages/activity/log_actifity.php';

// cek login
if (!isset($_SESSION['admin_id'])) {
    die("Anda harus login!");
}

$id = $_GET['id'] ?? null;

if (isset($_POST['tombol'])) {
    $nameschool       = escapeString($_POST['nameschool']);
    $taglineschool    = escapeString($_POST['taglineschool']);
    $descriptionschool= escapeString($_POST['descriptionschool']);
    $since            = escapeString($_POST['since']);
    $address          = escapeString($_POST['address']);

    // default file lama
    $logoName   = $about->logoschool;
    $bannerName = $about->bannerschool;

    $logoPath   = '../../../img/logo/';
    $bannerPath = '../../../img/banner/';

    // cek logo baru
    if (!empty($_FILES['logoschool']['tmp_name'])) {
        $logoFile = $_FILES['logoschool']['tmp_name'];
        $logoName = time() . '_logo.png';

        if (!empty($about->logoschool) && file_exists($logoPath . $about->logoschool)) {
            unlink($logoPath . $about->logoschool);
        }
        move_uploaded_file($logoFile, $logoPath . $logoName);
    }

    // cek banner baru
    if (!empty($_FILES['bannerschool']['tmp_name'])) {
        $bannerFile = $_FILES['bannerschool']['tmp_name'];
        $bannerName = time() . '_banner.png';

        if (!empty($about->bannerschool) && file_exists($bannerPath . $about->bannerschool)) {
            unlink($bannerPath . $about->bannerschool);
        }
        move_uploaded_file($bannerFile, $bannerPath . $bannerName);
    }

    // update DB
    $qUpdate = "UPDATE abouts SET 
                    nameschool='$nameschool', 
                    logoschool='$logoName', 
                    bannerschool='$bannerName', 
                    taglineschool='$taglineschool', 
                    descriptionschool='$descriptionschool', 
                    since='$since', 
                    address='$address'
                WHERE id='$id'";

    $result = mysqli_query($connect, $qUpdate) or exit(mysqli_error($connect));

   if ($result) {
    // 🔹 Bandingkan data lama vs baru untuk detail log
    $changes = [];

    if ($about->nameschool !== $nameschool) {
        $changes[] = "Nama sekolah: '{$about->nameschool}' ➝ '{$nameschool}'";
    }
    if ($about->taglineschool !== $taglineschool) {
        $changes[] = "Tagline: '{$about->taglineschool}' ➝ '{$taglineschool}'";
    }
    if ($about->descriptionschool !== $descriptionschool) {
        $changes[] = "Deskripsi: '{$about->descriptionschool}' ➝ '{$descriptionschool}'";
    }
    if ($about->since !== $since) {
        $changes[] = "Sejak: '{$about->since}' ➝ '{$since}'";
    }
    if ($about->address !== $address) {
        $changes[] = "Alamat: '{$about->address}' ➝ '{$address}'";
    }
    if ($about->logoschool !== $logoName) {
        $changes[] = "Logo diganti";
    }
    if ($about->bannerschool !== $bannerName) {
        $changes[] = "Banner diganti";
    }

    // jika ada perubahan, buat deskripsi log
    if (!empty($changes)) {
        $description = "Mengupdate data Tentang Kami ID $id. Perubahan:\n- " . implode("\n- ", $changes);
    } else {
        $description = "Mengupdate data Tentang Kami ID $id (tidak ada perubahan signifikan)";
    }

    // 🔹 Simpan log
    logActivity($connect, $_SESSION['admin_id'], "Update", $description, "Tentang Kami");

    echo "<script>
        alert('Data berhasil diubah');
        window.location.href='../../pages/about/index.php';
    </script>";
}
 else {
        echo "<script>
            alert('Data gagal diubah');
            window.location.href='../../pages/about/edit.php?id=$id';
        </script>";
    }
}
