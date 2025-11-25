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
$limit = 2; // jumlah data per halaman
$page  = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$start = ($page - 1) * $limit;

// hitung total data
$totalQuery = mysqli_query($connect, "SELECT COUNT(*) as total FROM abouts");
$totalData  = mysqli_fetch_assoc($totalQuery)['total'];
$totalPage  = ceil($totalData / $limit);

// ambil data sesuai halaman
$abouts = "SELECT * FROM abouts ORDER BY create_at DESC LIMIT $start, $limit";
$result = mysqli_query($connect, $abouts) or die(mysqli_error($connect));
?>
<style>
    .col-12 {
        margin-top: 100px;
        margin-bottom: 100px;
    }

    .card-body {
        min-height: 430px;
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
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="text-capitalize">tentang sekolah</h5>
                    <?php if ($_SESSION['role'] === 'superadmin'): ?>
                        <a href="create.php" class="btn btn-primary">Tambah Data</a>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" style="table-layout: fixed; width: 100%;">
                            <thead>
                                <tr class="text-capitalize text-center">
                                    <th style="width: 4%;">No</th>
                                    <th style="width: 7%;">Logo</th>
                                    <th style="width: 8%;">Sekolah</th>
                                    <th style="width: 5%;">Sejak</th>
                                    <th style="width: 15%;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = $start + 1;
                                while ($item = $result->fetch_object()):
                                ?>
                                    <tr class="align-middle">
                                        <td class="text-center"><?= $no ?></td>
                                        <td class="text-center">
                                            <img src="../../../img/logo/<?= $item->logoschool ?>" alt="Gambar" width="100" height="100">
                                        </td>
                                        <td class="text-center"><?= $item->nameschool ?></td>
                                        <td class="text-center"><?= date("d-m-Y", strtotime($item->since)) ?></td>
                                        <td class="text-center align-middle">
                                            <a href="edit.php?id=<?= $item->id ?>" class="btn btn-warning text-white">Ubah</a>
                                            <a href="detail.php?id=<?= $item->id ?>" class="btn btn-secondary">Detail</a>
                                            <?php if ($_SESSION['role'] === 'superadmin'): ?>
                                                <a href="../../actions/about/destroy.php?id=<?= $item->id ?>" class="btn btn-danger" onclick="return confirm('Apakah anda yakin?')">Hapus</a>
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

<?php
include '../../partials/script.php';
include '../../partials/footer.php';
?>
