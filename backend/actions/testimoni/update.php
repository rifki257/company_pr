<?php
include '../../app.php';
include './show.php'; // biar $testimoni terisi

if (isset($_POST['tombol'])) {
    $imgPath = '../../../img/testimoni/';
    $imgName = $testimoni->img; // default pakai gambar lama
    $name = escapeString($_POST['name']);
    $status = escapeString($_POST['status']);
    $rating = escapeString($_POST['rating']);
    $message = escapeString($_POST['message']);

    // cek apakah user upload gambar baru
    if (!empty($_FILES['img']['tmp_name'])) {
        $imgFile = $_FILES['img']['tmp_name'];
        $newImgName = time() . '_img.png';

        if (!empty($testimoni->img) && file_exists($imgPath . $testimoni->img)) {
            unlink($imgPath . $testimoni->img);
        }

        move_uploaded_file($imgFile, $imgPath . $newImgName);
        $imgName = $newImgName;
    }

    // update sesuai id
    $qUpdate = "UPDATE testimonis SET img='$imgName', name='$name', status='$status', rating='$rating', message='$message' WHERE id='$id'";
    $result = mysqli_query($connect, $qUpdate) or exit(mysqli_error($connect));

    if ($result) {
        $admin_id = $_SESSION['admin_id'];
        $desc = "Mengedit testimoni dari: $name";
        mysqli_query($connect, "INSERT INTO activity_logs (admin_id, action, section, description) 
                                VALUES ('$admin_id','Update','Testimoni','$desc')");

        echo "
        <script>
            alert('Data berhasil diubah');
            window.location.href='../../pages/testimoni/index.php';
        </script>
        ";
    } else {
        echo "
        <script>
            alert('Data gagal diubah');
            window.location.href='../../pages/testimoni/edit.php';
        </script>
        ";
    }
}
