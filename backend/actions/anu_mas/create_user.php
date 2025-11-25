<?php
session_start();
include "../../../config/connection.php";

// Cek apakah sudah login
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../../../pages/anu_mas/login.php");
    exit();
}

// Cek role, hanya superadmin yang boleh tambah user
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'superadmin') {
    echo "<p style='color:red;'>Anda tidak punya akses untuk menambah user</p>";
    exit();
}

// Proses simpan user baru
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = isset($_POST['email']) ? mysqli_real_escape_string($connect, $_POST['email']) : null;
    $username = isset($_POST['username']) ? mysqli_real_escape_string($connect, $_POST['username']) : null;
    $password = isset($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : null;
    $role     = isset($_POST['role']) ? mysqli_real_escape_string($connect, $_POST['role']) : null;

    if ($email && $username && $password && $role) {
        // Tambahkan created_at ke query
        $query = "INSERT INTO users (email, username, password, role, created_at, update_at) 
          VALUES ('$email', '$username', '$password', '$role', NOW(), NOW())";


        if (mysqli_query($connect, $query)) {
            echo "<script>alert('User berhasil ditambahkan'); window.location.href='../../pages/user/index.php';</script>";
            exit();
        } else {
            echo "Error: " . mysqli_error($connect);
        }
    } else {
        echo "<p style='color:red;'></p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Create User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <h2>Tambah User Baru</h2>
        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Role</label>
                <select name="role" class="form-control" required>
                    <option value="admin">Admin</option>
                    <option value="superadmin">Super Admin</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Tambah User</button>
            <a href="../../pages/user/index.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</body>

</html>