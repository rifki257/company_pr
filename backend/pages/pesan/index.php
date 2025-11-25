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
$limit = 3; // jumlah pesan per halaman
$page  = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$start = ($page - 1) * $limit;

// Search
$search = isset($_GET['search']) ? $_GET['search'] : "";

$where = "";
if (!empty($search)) {
    $where = "WHERE name LIKE '%$search%' OR phone LIKE '%$search%'";
}

// Hitung total data
$totalQuery = mysqli_query($connect, "SELECT COUNT(*) as total FROM messages $where");
$totalData  = mysqli_fetch_assoc($totalQuery)['total'];
$totalPage  = ceil($totalData / $limit);

// Ambil data sesuai halaman + search
$sql = "SELECT * FROM messages $where ORDER BY created_at DESC LIMIT $start, $limit";
$result = mysqli_query($connect, $sql) or die(mysqli_error($connect));
?>
<style>
    .col-12 {
        margin-top: 100px;
        margin-bottom: 100px;
    }

    .card-body {
        min-height: 400px;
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
                    <h5 class="text-capitalize">Pesan</h5>
                </div>

                <div class="card-body mb-5">
                    <!-- Input Search -->
                    <div class="mb-3">
                        <input type="text" id="searchInput" class="form-control" placeholder="Cari Nama atau No Telepon...">
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable">
                            <thead>
                                <tr class="text-capitalize text-center">
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>No Telepon</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = $start + 1;
                                while ($item = $result->fetch_object()):
                                ?>
                                    <tr class="align-middle">
                                        <td class="text-center"><?= $no ?></td>
                                        <td class="text-center"><?= $item->name ?></td>
                                        <td class="text-center"><?= $item->phone ?></td>
                                        <td class="text-center align-middle">
                                            <a href="detail.php?id=<?= $item->id ?>" class="btn btn-secondary">Detail</a>
                                            <?php if ($_SESSION['role'] === 'superadmin'): ?>
                                                <a href="../../actions/pesan/destroy.php?id=<?= $item->id ?>" class="btn btn-danger" onclick="return confirm('Apakah anda yakin?')">Hapus</a>
                                            <?php endif; ?>

                                        </td>
                                    </tr>
                                <?php
                                    $no++;
                                endwhile;
                                ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <nav>
                        <ul class="pagination justify-content-center">
                            <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                                <a class="page-link" href="?page=<?= $page - 1 ?>">«</a>
                            </li>

                            <?php for ($i = 1; $i <= $totalPage; $i++): ?>
                                <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                                    <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                                </li>
                            <?php endfor; ?>

                            <li class="page-item <?= ($page >= $totalPage) ? 'disabled' : '' ?>">
                                <a class="page-link" href="?page=<?= $page + 1 ?>">»</a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById("searchInput").addEventListener("input", function() {
        const input = this.value.toLowerCase();
        const rows = document.querySelectorAll("#dataTable tbody tr");

        rows.forEach(function(row) {
            const name = row.cells[1].innerText.toLowerCase();
            const phone = row.cells[2].innerText.toLowerCase();

            if (name.includes(input) || phone.includes(input)) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }
        });
    });
</script>

<?php
include '../../partials/script.php';
include '../../partials/footer.php';
?>