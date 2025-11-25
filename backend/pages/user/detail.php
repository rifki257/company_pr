<?php
session_start();
include '../../../config/connection.php'; // sesuaikan path koneksi
include '../../partials/heade.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
if (!isset($_GET['id'])) {
    die('ID user tidak ditemukan.');
}

$id = (int)$_GET['id'];

$query = "SELECT * FROM users WHERE id = $id";
$result = mysqli_query($connect, $query);

if (mysqli_num_rows($result) === 0) {
    die('User tidak ditemukan.');
}

$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <title>Detail User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<style>
    .col-12 {
        margin-top: 100px;
        margin-left: 30px;
    }
</style>

<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h2>Detail User</h2>
                        <table class="table table-bordered">
                            <tr>
                                <th>Email</th>
                                <td><?= htmlspecialchars($user['email']) ?></td>
                            </tr>
                            <tr>
                                <th>Username</th>
                                <td><?= htmlspecialchars($user['username']) ?></td>
                            </tr>
                            <tr>
                                <th>Role</th>
                                <td><?= htmlspecialchars($user['role']) ?></td>
                            </tr>
                            <tr>
                                <th>Dibuat Pada</th>
                                <td><?= htmlspecialchars($user['created_at']) ?></td>
                            </tr>
                            <tr>
                                <th>Diubah Pada</th>
                                <td><?= htmlspecialchars($user['update_at']) ?></td>
                            </tr>
                        </table>
                        <a href="index.php" class="btn btn-primary">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- <a href="edit.php?id=<?= $user['id'] ?>" class="btn btn-primary">Edit User</a> -->
    </div>
</body>

</html>
<?php
include '../../partials/script.php';
include '../../partials/footer.php';
?>