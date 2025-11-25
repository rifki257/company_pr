<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'superadmin') {
    die("Akses ditolak!");
}

include "../../../config/connection.php";
include '../../partials/heade.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';

// ambil id log dari parameter URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$sql = "
    SELECT l.*, u.username 
    FROM activity_logs l
    JOIN users u ON l.admin_id = u.id
    WHERE l.id = $id
    LIMIT 1
";
$result = mysqli_query($connect, $sql);
$log = mysqli_fetch_assoc($result);

if (!$log) {
    echo "<script>
        alert('Data log tidak ditemukan');
        window.location.href='all_logs.php';
    </script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Detail Log Aktivitas</title>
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
                <div class="card shadow">
                    <div class="card-header bg-dark text-white">
                        <h4>Detail Log Aktivitas</h4>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <tr>
                                <th>Admin</th>
                                <td><?= htmlspecialchars($log['username']) ?></td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td><?= htmlspecialchars($log['action']) ?></td>
                            </tr>
                            <tr>
                                <th>Bagian</th>
                                <td><?= htmlspecialchars($log['section']) ?></td>
                            </tr>
                            <tr>
                                <th>Keterangan</th>
                                <td><?= nl2br(htmlspecialchars($log['description'])) ?></td>
                            </tr>
                            <tr>
                                <th>Waktu</th>
                                <td><?= date('d-m-Y H:i:s', strtotime($log['created_at'])) ?></td>
                            </tr>
                        </table>
                        <a href="all_logs.php" class="btn btn-primary">Kembali</a>
                        <a href="delete.php?id=<?= $log['id'] ?>"
                            class="btn btn-danger"
                            onclick="return confirm('Yakin ingin menghapus log ini?')">
                            Hapus
                        </a>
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