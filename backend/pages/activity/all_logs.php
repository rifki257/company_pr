<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'superadmin') {
    die("Akses ditolak!");
}

include "../../../config/connection.php";
include '../../partials/heade.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
$sql = "
    SELECT l.*, u.username 
    FROM activity_logs l
    JOIN users u ON l.admin_id = u.id
    ORDER BY l.created_at DESC
";
$logs = mysqli_query($connect, $sql);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Log Aktivitas Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<style>
    .col-12 {
        margin-top: 100px;
        margin-bottom: 100px;
    }
</style>

<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h3>Log Aktivitas</h3>
                        <div class="table-responsive mt-3">
                            <table class="table table-bordered table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Admin</th>
                                        <th>Status</th>
                                        <th>Bagian</th>
                                        <th>Keterangan</th>
                                        <th>Waktu</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (mysqli_num_rows($logs) > 0): ?>
                                        <?php while ($log = mysqli_fetch_assoc($logs)): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($log['username']) ?></td>
                                                <td><?= htmlspecialchars($log['action']) ?></td>
                                                <td><?= htmlspecialchars($log['section']) ?></td>
                                                <td class="text-truncate" style="max-width: 150px;"><?= htmlspecialchars($log['description']) ?></td>
                                                <td><?= date('d-m-Y H:i:s', strtotime($log['created_at'])) ?></td>
                                                <td>
                                                    <a href="detail.php?id=<?= $log['id'] ?>" class="btn btn-secondary">Detail</a>

                                                    <a href="delete.php?id=<?= $log['id'] ?>"
                                                        class="btn btn-danger"
                                                        onclick="return confirm('Yakin ingin menghapus log ini?')">
                                                        Hapus
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center">Tidak ada data log</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>