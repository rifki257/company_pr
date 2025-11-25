<?php
session_start();
include '../../app.php';
include './show.php'; // biar $pengumuman terisi

if (isset($_POST['tombol'])) {
    $ac_imgPath = '../../../img/pengumuman/';
    $ac_imgName = $pengumuman->ac_img; // default pakai gambar lama

    $ac_tittle = escapeString($_POST['ac_tittle']);
    $link = escapeString($_POST['link']);
    $ac_description = escapeString($_POST['ac_description']);

    // cek apakah user upload gambar baru
    if (!empty($_FILES['ac_img']['tmp_name'])) {
        $ac_imgFile = $_FILES['ac_img']['tmp_name'];
        $newac_imgName = time() . '_ac_img.png';

        if (!empty($pengumuman->ac_img) && file_exists($ac_imgPath . $pengumuman->ac_img)) {
            unlink($ac_imgPath . $pengumuman->ac_img);
        }

        // simpan gambar baru
        move_uploaded_file($ac_imgFile, $ac_imgPath . $newac_imgName);
        $ac_imgName = $newac_imgName;
    }

    // update sesuai id
    $qUpdate = "UPDATE ancements SET ac_img='$ac_imgName', ac_tittle='$ac_tittle', link='$link', ac_description='$ac_description' WHERE id='$id'";
    $result = mysqli_query($connect, $qUpdate) or exit(mysqli_error($connect));

    if ($result) {
        // log activity
        $admin_id = $_SESSION['admin_id'];
        $desc = "Mengedit pengumuman: $ac_tittle";
        mysqli_query($connect, "INSERT INTO activity_logs (admin_id, action, section, description) 
                                VALUES ('$admin_id','Update','Pengumuman','$desc')");

        echo "
        <script>
            alert('Data berhasil diubah');
            window.location.href='../../pages/pengumuman/index.php';
        </script>
        ";
    } else {
        echo "
        <script>
            alert('Data gagal diubah');
            window.location.href='../../pages/pengumuman/edit.php';
        </script>
        ";
    }
}
