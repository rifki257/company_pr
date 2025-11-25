<?php

session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../anu_mas/login.php");
    exit();
}
if (!isset($_SESSION['role'])) {
    header("Location: ../../pages/anu_mas/login.php");
    exit();
}

// Hanya superadmin yang boleh akses halaman user
if ($_SESSION['role'] !== 'superadmin') {
    echo "<p style='color:red;'>Anda tidak punya akses ke halaman ini</p>";
    exit();
}
include '../../partials/heade.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
include "../../../config/connection.php";

// Ambil semua user
$result = mysqli_query($connect, "SELECT * FROM users") or die(mysqli_error($connect));
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Manajemen User</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<style>
    .container {
        padding-top: 100px;
        /* sesuaikan dengan tinggi navbar */
    }
</style>

<body class="bg-light">
    <div class="container-fluid" style="margin-top:30px">
        <div class="container">
            <div class="card shadow">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Daftar User</h4>
                    <a href="../../actions/anu_mas/create_user.php" class="btn btn-light btn-sm">Tambah User</a>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Username</th>
                                <th>Role</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($result) > 0): ?>
                                <?php $no = 1;
                                while ($row = mysqli_fetch_assoc($result)): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= htmlspecialchars($row['username']) ?></td>
                                        <td><?= htmlspecialchars($row['role']) ?></td>
                                        <td>
                                            <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning text-white">Ubah</a>
                                            <a href="detail.php?id=<?= $row['id'] ?>" class="btn btn-secondary ">Detail</a>
                                            <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger"
                                                onclick="return confirm('Yakin ingin menghapus user ini?');">Delete</a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center">Belum ada user</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
<?php
include '../../partials/script.php';
include '../../partials/footer.php';
?>