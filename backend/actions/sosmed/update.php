<?php
include '../../app.php';
include './show.php';

if (isset($_POST['tombol'])) {
    $icon = escapeString($_POST['icon']);
    $tittle = escapeString($_POST['tittle']);
    $link_url = escapeString($_POST['link_url']);

    // update sesuai id
    $qUpdate = "UPDATE sosmeds SET icon='$icon', tittle='$tittle', link_url='$link_url' WHERE id='$id'";
    $result = mysqli_query($connect, $qUpdate) or die(mysqli_error($connect));

    if ($result) {
        // log activity
        $admin_id = $_SESSION['admin_id'];
        $desc = "Mengedit sosmed: $tittle";
        mysqli_query($connect, "INSERT INTO activity_logs (admin_id, action, section, description) 
                                VALUES ('$admin_id','Update','Sosmed','$desc')");

        echo "
            <script>
                alert('Data berhasil diubah');
                window.location.href='../../pages/sosmed/index.php';
            </script>
        ";
    } else {
        echo "
            <script>
            alert('Data gagal diubah');
            window.location.href='../../pages/sosmed/edit.php';
            </script>
        ";
    }
}
