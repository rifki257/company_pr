<?php
session_start();
include "../../../config/connection.php";
include '../../partials/heade.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
// Cek apakah sudah login
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../anu_mas/login.php");
    exit();
}

// Cek role, hanya superadmin yang boleh edit user
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'superadmin') {
    echo "<p style='color:red;'>Anda tidak punya akses untuk edit user</p>";
    exit();
}

// Cek apakah ada ID user yang akan diedit
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('ID user tidak ditemukan'); window.location.href='index.php';</script>";
    exit();
}

$id = intval($_GET['id']);

// Ambil data user berdasarkan ID
$result = mysqli_query($connect, "SELECT * FROM users WHERE id = $id LIMIT 1");
if (!$result || mysqli_num_rows($result) == 0) {
    echo "<script>alert('User tidak ditemukan'); window.location.href='index.php';</script>";
    exit();
}
$user = mysqli_fetch_assoc($result);

// Proses update jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mysqli_real_escape_string($connect, $_POST['email']);
    $username = mysqli_real_escape_string($connect, $_POST['username']);
    $role = mysqli_real_escape_string($connect, $_POST['role']);

    // Jika password diisi, update password juga
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $query = "UPDATE users 
                SET email='$email', username='$username', password='$password', role='$role', created_at=created_at, update_at=NOW()
                WHERE id=$id";
    } else {
        $query = "UPDATE users 
                SET email='$email', username='$username', role='$role', created_at=created_at, update_at=NOW()
                WHERE id=$id";
    }

    if (mysqli_query($connect, $query)) {
        echo "<script>alert('User berhasil diperbarui'); window.location.href='index.php';</script>";
        exit();
    } else {
        echo "Error: " . mysqli_error($connect);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<style>
    .col-12 {
        margin-top: 130px;
        margin-left: 30px;
    }
</style>

<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h2>Edit User</h2>
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password (kosongkan jika tidak ingin diubah)</label>
                                <input type="password" name="password" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Role</label>
                                <select name="role" class="form-control" required>
                                    <option value="admin" <?= ($user['role'] == 'admin') ? 'selected' : '' ?>>Admin</option>
                                    <option value="superadmin" <?= ($user['role'] == 'superadmin') ? 'selected' : '' ?>>Super Admin</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-warning text-white">Ubah</button>
                            <a href="index.php" class="btn btn-primary">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
        </form>
    </div>
</body>

</html>
<?php
include '../../partials/script.php';
include '../../partials/footer.php';
?>