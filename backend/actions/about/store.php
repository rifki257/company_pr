<?php
include '../../app.php';

if (isset($_POST['tombol'])) {
    $nameschool      = escapeString($_POST['nameschool']);
    $taglineschool   = escapeString($_POST['taglineschool']);
    $descriptionschool = escapeString($_POST['descriptionschool']);
    $since           = escapeString($_POST['since']);
    $address         = escapeString($_POST['address']);
    $create_at       = date('Y-m-d H:i:s');
    $update_at       = date('Y-m-d H:i:s');

    // upload logo
    $logoFile  = $_FILES['logoschool']['tmp_name'];
    $logoName  = time() . '_logo.png';
    $logoPath  = '../../../img/logo/';

    // upload banner
    $bannerFile = $_FILES['bannerschool']['tmp_name'];
    $bannerName = time() . '_banner.png';
    $bannerPath = '../../../img/banner/';

    $logo   = move_uploaded_file($logoFile, $logoPath . $logoName);
    $banner = move_uploaded_file($bannerFile, $bannerPath . $bannerName);

    if ($logo && $banner) {
        $qInsert = "INSERT INTO abouts(nameschool, logoschool, bannerschool, taglineschool, descriptionschool, since, address, create_at, update_at) 
                    VALUES('$nameschool','$logoName', '$bannerName', '$taglineschool', '$descriptionschool', '$since', '$address','$create_at','$update_at')";
        mysqli_query($connect, $qInsert) or exit(mysqli_error($connect));

        echo "<script>
            alert('Data berhasil ditambah');
            window.location.href = '../../pages/about/index.php';
        </script>";
    } else {
        echo "<script>
            alert('Data gagal ditambah');
            window.location.href = '../../pages/about/create.php';
        </script>";
    }
}
