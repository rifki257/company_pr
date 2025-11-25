<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'superadmin') {
}
if (!isset($_SESSION['role'])) {
    header("Location: ../../pages/anu_mas/login.php");
    exit();
}

include '../../partials/heade.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';

$v_missions = "SELECT * FROM v_missions ORDER BY created_at DESC";
$result = mysqli_query($connect, $v_missions) or die(mysqli_error($connect));
?>
<style>
    .col-12 {
        margin-top: 100px;
        margin-bottom: 100px;
    }
</style>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="text-capitalize">visi & misi sekolah</h5>

                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'superadmin'): ?>
                        <a href="create.php" class="btn btn-primary">Tambah Data</a>
                    <?php endif; ?>
                </div>
                <div class="card-body mb-5">
                    <div class="tabel-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr class="text-capitalize text-center">
                                    <th>no</th>
                                    <th>Kategori</th>
                                    <th>Text</th>
                                    <th style="width: 40%;">aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                while ($item = $result->fetch_object()):
                                ?>
                                    <tr class="align-middle">
                                        <td class="text-center"><?= $no ?></td>
                                        <td class="text-center"><?= $item->category ?></td>
                                        <td class="text-center  text-truncate" style="max-width: 150px;"><?= $item->text ?></td>
                                        <td class="text-center align-middle">
                                            <a href="edit.php?id=<?= $item->id ?>" class="btn btn-warning text-white">Ubah</a>
                                            <a href="detail.php?id=<?= $item->id ?>" class="btn btn-secondary">Detail</a>
                                            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'superadmin'): ?>
                                                <a href="../../actions/visimisi/destroy.php?id=<?= $item->id ?>" class="btn btn-danger" onclick="return confirm('Apakah anda yakin')">Hapus</a>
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
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include '../../partials/script.php';
include '../../partials/footer.php';
?>