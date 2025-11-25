<?php
include '../../app.php';
include './show.php'; // biar $user terisi

if (isset($_POST['tombol'])) {
    $username = escapeString($_POST['username']);
    $email = escapeString($_POST['email']);
    $role = escapeString($_POST['role']);

    // update sesuai id
    $qUpdate = "UPDATE users SET username='$username', email='$email', role='$role' WHERE id='$id'";
    $result = mysqli_query($connect, $qUpdate) or exit(mysqli_error($connect));

    if ($result) {
        echo "
        <script>
            alert('Data berhasil diubah');
            window.location.href='../../pages/user/index.php';
        </script>
        ";
    } else {
        echo "
        <script>
            alert('Data gagal diubah');
            window.location.href='../../pages/user/edit.php';
        </script>
        ";
    }
}
