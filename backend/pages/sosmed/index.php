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

$sosmeds = "SELECT * FROM sosmeds ORDER BY created_at DESC";
$result = mysqli_query($connect, $sosmeds) or die(mysqli_error($connect));
?>
<style>
    .col-12 {
        margin-top: 100px;
        margin-bottom: 100px;
    }
</style>
<!-- content -->
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex align-item-center justify-content-between">
                    <h5>Table sosmed</h5>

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
                                    <th>Ikon</th>
                                    <th>Judul</th>
                                    <th>Link Url</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                while ($item = $result->fetch_object()):
                                ?>
                                    <tr class="text-center align-middle">
                                        <td><?= $no ?></td>
                                        <td class="text-center"><i class="<?= $item->icon ?>" style="font-size: 65px"></i></td>
                                        <td><?= $item->tittle ?></td>
                                        <td class="text-truncate" style="max-width: 200px;"><?= $item->link_url ?></td>
                                        <td class="text-center align-middle">
                                            <a href="./edit.php?id=<?= $item->id ?>" class="btn btn-warning text-white">Ubah</a>
                                            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'superadmin'): ?>
                                                <a href="../../actions/sosmed/destroy.php?id=<?= $item->id ?>" class="btn btn-danger" onclick="return confirm('apakah anda yakin?')">Hapus</a>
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
include '../../partials/footer.php';
include '../../partials/script.php';
?>