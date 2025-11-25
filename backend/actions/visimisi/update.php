<?php
include '../../app.php';
include './show.php'; // biar $visiMisi terisi

if (isset($_POST['tombol'])) {
    $category = escapeString($_POST['category']);
    $text = escapeString($_POST['text']);

    // update sesuai id
    $qUpdate = "UPDATE v_missions SET category='$category', text='$text' WHERE id='$id'";
    $result = mysqli_query($connect, $qUpdate) or exit(mysqli_error($connect));

    if ($result) {
        $admin_id = $_SESSION['admin_id'];
        $desc = "Mengedit visi/misi kategori: $category";
        mysqli_query($connect, "INSERT INTO activity_logs (admin_id, action, section, description) 
                                VALUES ('$admin_id','Update','Visi Misi','$desc')");

        echo "
        <script>
            alert('Data berhasil diubah');
            window.location.href='../../pages/visi_misi/index.php';
        </script>
        ";
    } else {
        echo "
        <script>
            alert('Data gagal diubah');
            window.location.href='../../pages/visi_misi/edit.php';
        </script>
        ";
    }
}
