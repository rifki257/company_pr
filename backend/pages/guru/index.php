<?php
session_start();

if (!isset($_SESSION['role'])) {
    header("Location: ../../pages/anu_mas/login.php");
    exit();
}

include '../../partials/heade.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';

// === Konfigurasi Pagination ===
$limit = 2; // jumlah guru per halaman
$page  = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$start = ($page - 1) * $limit;

// Search
$search = isset($_GET['search']) ? trim($_GET['search']) : "";

$where = "";
if (!empty($search)) {
    $search_esc = mysqli_real_escape_string($connect, $search);
    $where = "WHERE tc_name LIKE '%$search_esc%' OR tc_major LIKE '%$search_esc%'";
}

// Hitung total data guru
$totalQuery = mysqli_query($connect, "SELECT COUNT(*) as total FROM teachers $where");
$totalData  = mysqli_fetch_assoc($totalQuery)['total'];
$totalPage  = ceil($totalData / $limit);

// Ambil data guru sesuai halaman + search
$query  = "SELECT * FROM teachers $where ORDER BY created_at DESC LIMIT $start, $limit";
$result = mysqli_query($connect, $query) or die(mysqli_error($connect));
?>
<style>
    .col-12 {
        margin-top: 100px;
        margin-bottom: 100px;
    }
    .card-body {
        min-height: 450px; /* supaya pagination tetap di bawah */
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .table-responsive {
        flex: 1;
    }
</style>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="text-capitalize">Tentang Guru</h5>
                    <?php if ($_SESSION['role'] === 'superadmin'): ?>
                        <a href="create.php" class="btn btn-primary">Tambah Data</a>
                    <?php endif; ?>
                </div>

                <div class="card-body">
                    <!-- Form Search -->
                    <form method="GET" class="mb-3" id="searchForm">
                        <div class="input-group">
                            <input type="text" name="search" id="searchInput" class="form-control"
                                   placeholder="Cari nama atau jurusan guru..."
                                   value="<?= htmlspecialchars($search) ?>">
                            <?php if (!empty($search)): ?>
                                <a href="index.php" class="btn btn-secondary">Reset</a>
                            <?php endif; ?>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable">
                            <thead>
                                <tr class="text-capitalize text-center">
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Jurusan</th>
                                    <th>Gambar</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = $start + 1;
                                if ($totalData == 0) {
                                    echo '<tr><td colspan="5" class="text-center">Data tidak ditemukan</td></tr>';
                                } else {
                                    while ($item = $result->fetch_object()):
                                ?>
                                    <tr class="align-middle">
                                        <td class="text-center"><?= $no ?></td>
                                        <td class="text-center"><?= $item->tc_name ?></td>
                                        <td class="text-center" style="width: 10%;"><?= $item->tc_major ?></td>
                                        <td class="text-center">
                                            <img src="../../../img/guru/<?= $item->tc_photo ?>" alt="Gambar" width="100" height="100">
                                        </td>
                                        <td class="text-center align-middle">
                                            <a href="edit.php?id=<?= $item->id ?>" class="btn btn-warning text-white">Ubah</a>
                                            <a href="detail.php?id=<?= $item->id ?>" class="btn btn-secondary">Detail</a>
                                            <?php if ($_SESSION['role'] === 'superadmin'): ?>
                                                <a href="../../actions/guru/destroy.php?id=<?= $item->id ?>" class="btn btn-danger" onclick="return confirm('Apakah anda yakin?')">Hapus</a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php
                                        $no++;
                                    endwhile;
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <nav>
                        <ul class="pagination justify-content-center">
                            <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                                <a class="page-link" href="?search=<?= urlencode($search) ?>&page=<?= $page - 1 ?>">«</a>
                            </li>

                            <?php for ($i = 1; $i <= $totalPage; $i++): ?>
                                <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                                    <a class="page-link" href="?search=<?= urlencode($search) ?>&page=<?= $i ?>"><?= $i ?></a>
                                </li>
                            <?php endfor; ?>

                            <li class="page-item <?= ($page >= $totalPage) ? 'disabled' : '' ?>">
                                <a class="page-link" href="?search=<?= urlencode($search) ?>&page=<?= $page + 1 ?>">»</a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Enter langsung submit search
    document.getElementById('searchInput').addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            document.getElementById('searchForm').submit();
        }
    });
</script>

<?php
include '../../partials/script.php';
include '../../partials/footer.php';
?>
