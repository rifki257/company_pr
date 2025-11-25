<?php
// koneksi database
include '../../../config/connection.php';
include '../../../config/escapeString.php';

// cek apakah form disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = escapeString($_POST['name']);
    $email   = escapeString($_POST['email']);
    $phone   = escapeString($_POST['phone']);
    $subject = escapeString($_POST['subject']);
    $message = escapeString($_POST['message']);

    if (!empty($name) && !empty($phone) && !empty($subject) && !empty($message)) {
        // query simpan ke database
        $query = "INSERT INTO messages (name, email, phone, subject, message, created_at, update_at) 
            VALUES ('$name', '$email', '$phone', '$subject', '$message', NOW(), NOW())";


        if (mysqli_query($connect, $query)) {
            echo "<script>
        alert('Pesan Berhasil Di Kirim');
        window.location.href='../../index.php#pesan'; // redirect ke halaman login
    </script>";
            exit;
        } else {
            echo "Error: " . mysqli_error($connect);
        }
    } else {
        echo "Semua field wajib diisi!";
    }
} else {
    echo "Invalid request!";
}
