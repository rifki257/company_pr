<?php
session_start();
include '../../../config/connection.php';
include '../../app.php';
include './show.php'; // biar $contact terisi
include '../../pages/activity/log_actifity.php';

// cek login
if (!isset($_SESSION['admin_id'])) {
    die("Anda harus login!");
}

$id = $_GET['id'] ?? null;

if (isset($_POST['tombol'])) {
    $phone   = escapeString($_POST['phone']);
    $email   = escapeString($_POST['email']);
    $address = escapeString($_POST['address']);

    $qUpdate = "UPDATE contacts SET phone='$phone', email='$email', address='$address' WHERE id='$id'";
    $result  = mysqli_query($connect, $qUpdate) or exit(mysqli_error($connect));

    if ($result) {
        // 🔹 Bandingkan data lama vs baru
        $changes = [];
        if ($contact->phone !== $phone)   $changes[] = "Phone: {$contact->phone} ➝ {$phone}";
        if ($contact->email !== $email)   $changes[] = "Email: {$contact->email} ➝ {$email}";
        if ($contact->address !== $address) $changes[] = "Alamat: {$contact->address} ➝ {$address}";

        $description = !empty($changes)
            ? "Mengupdate Contact ID $id. Perubahan:\n- " . implode("\n- ", $changes)
            : "Mengupdate Contact ID $id (tidak ada perubahan signifikan)";

        logActivity($connect, $_SESSION['admin_id'], "Update", $description, "Contact");

        echo "<script>
            alert('Data berhasil diubah');
            window.location.href='../../pages/contact/index.php';
        </script>";
    } else {
        echo "<script>
            alert('Data gagal diubah');
            window.location.href='../../pages/contact/edit.php?id=$id';
        </script>";
    }
}
