<?php
session_start();

if (!isset($_SESSION['role'])) {
    header("Location: ../../pages/anu_mas/login.php");
    exit();
}
include "../../../config/connection.php";



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = $_POST['username'];
  $password = $_POST['password'];

  $query = "SELECT * FROM users WHERE username='$username' LIMIT 1";
  $result = mysqli_query($connect, $query);
  $user = mysqli_fetch_assoc($result);

  if ($user && password_verify($password, $user['password'])) {
    // Hanya superadmin yang boleh akses halaman user
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'superadmin') {
      echo "<p style='color:red;'>Anda tidak punya akses ke halaman ini</p>";
      exit();
    }

    $_SESSION['admin_logged_in'] = true;
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];  // ⬅️ ini yang wajib
    header("Location: ../dashboard/index.php");
    exit();
  } else {
    echo "Login gagal!";
  }
}
?>


<?php
include '../../partials/heade.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
?>

<?php
include '../../../config/connection.php';

// Hitung jumlah guru laki-laki
$sqlL = "SELECT COUNT(*) as total FROM teachers WHERE category='L'";
$resL = mysqli_query($connect, $sqlL);
$rowL = mysqli_fetch_assoc($resL);
$totalL = $rowL['total'];

// Hitung jumlah guru perempuan
$sqlP = "SELECT COUNT(*) as total FROM teachers WHERE category='P'";
$resP = mysqli_query($connect, $sqlP);
$rowP = mysqli_fetch_assoc($resP);
$totalP = $rowP['total'];
?>
<?php
$totalTeachersQuery = "SELECT COUNT(*) as total FROM teachers";
$totalTeachersResult = mysqli_query($connect, $totalTeachersQuery) or die(mysqli_error($connect));
$totalTeachers = mysqli_fetch_object($totalTeachersResult)->total;

$totalancementsQuery = "SELECT COUNT(*) as total FROM ancements";
$totalancementsResult = mysqli_query($connect, $totalancementsQuery) or die(mysqli_error($connect));
$totalancements = mysqli_fetch_object($totalancementsResult)->total;

// Hitung total penghargaan
$totalAchivmentsQuery = "SELECT COUNT(*) as total FROM achivmens";
$totalAchivmentsResult = mysqli_query($connect, $totalAchivmentsQuery) or die(mysqli_error($connect));
$totalAchivments = mysqli_fetch_object($totalAchivmentsResult)->total;

// Query jumlah jurusan
$query_majors = "SELECT COUNT(*) as total_majors FROM majors";
$result_majors = mysqli_query($connect, $query_majors);
$data_majors = mysqli_fetch_assoc($result_majors);
$total_majors = $data_majors['total_majors'];

$pesanPerBulan = [];
$namaBulan = [];

for ($i = 1; $i <= 12; $i++) {
  $query = "SELECT COUNT(*) as total FROM messages 
            WHERE MONTH(created_at) = $i AND YEAR(created_at) = YEAR(CURRENT_DATE())";
  $result = mysqli_query($connect, $query);
  $row = mysqli_fetch_assoc($result);

  $pesanPerBulan[] = $row['total'];
  $namaBulan[] = date('F', mktime(0, 0, 0, $i, 10));
}

?>
<div class="container-fluid pb-5" style="margin-top:120px">
  <div class="row">
    <!-- Statistik Guru -->
    <div class="col-md-6 mb-4">
      <div class="card h-100">
        <div class="card-header text-white" style="background-color: #7D5FFF;">
          Statistik Guru
        </div>
        <div class="card-body d-flex flex-column align-items-center justify-content-center" style="height:350px;">
          <canvas id="genderPieChart" style="max-width: 250px; max-height: 250px;"></canvas>
          <p class="mt-3 fw-bold text-dark">Total Guru: <?= $totalTeachers ?></p>
        </div>
      </div>
    </div>

    <!-- Total Guru + Total Penghargaan -->
    <div class="col-md-6 mb-4">
      <div class="row">
        <!-- Total Guru -->
        <div class="col-12 mb-4">
          <div class="card text-white shadow h-100" style="background-color: #7D5FFF;">
            <div class="card-body d-flex align-items-center justify-content-between">
              <div>
                <h5 class="card-title">Total Pengumuman</h5>
                <h3 class="card-text"><?= $totalancements ?></h3>
              </div>
              <div>
                <i class="fas fa-chalkboard-teacher fa-3x"></i>
              </div>
            </div>
          </div>
        </div>
        <!-- Total Penghargaan -->
        <div class="col-12 mb-4">
          <div class="card text-white shadow h-100" style="background-color: #161C31;">
            <div class="card-body d-flex align-items-center justify-content-between">
              <div>
                <h5 class="card-title">Total Penghargaan</h5>
                <h3 class="card-text"><?= $totalAchivments ?></h3>
              </div>
              <div>
                <i class="fas fa-trophy fa-3x"></i>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-12">
          <div class="card text-white shadow h-100" style="background-color: #7D5FFF;">
            <div class="card-body d-flex align-items-center justify-content-between">
              <div>
                <h5 class="card-title">Total Jurusan</h5>
                <h3 class="card-text"><?= $total_majors ?></h3>
              </div>
              <div>
                <i class="fas fa-graduation-cap fa-3x"></i>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
    <?php
    if ($_SESSION['role'] === 'super_admin') {
      $logs = mysqli_query($connect, "
        SELECT l.*, u.username 
        FROM activity_logs l 
        JOIN users u ON l.admin_id = u.id 
        WHERE l.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) 
        ORDER BY l.created_at DESC
        LIMIT 10
    ");
    ?>
      <div class="card mt-3">
        <div class="card-header">Aktivitas Admin (7 Hari Terakhir)</div>
        <div class="card-body">
          <ul class="list-group">
            <?php while ($log = mysqli_fetch_assoc($logs)): ?>
              <li class="list-group-item">
                <strong><?= $log['username'] ?></strong>
                <?= $log['action'] ?> di <em><?= $log['section'] ?></em><br>
                <?= $log['description'] ?><br>
                <small class="text-muted"><?= $log['created_at'] ?></small>
              </li>
            <?php endwhile; ?>
          </ul>
          <a href="all_logs.php" class="btn btn-sm btn-primary mt-2">Lihat Semua</a>
        </div>
      </div>
    <?php } ?>

    <!-- Statistik Pesan per Bulan (FULL WIDTH) -->
    <div class="col-12 mb-4">
      <div class="card h-100">
        <div class="card-header text-white" style="background-color: #161C31;">
          Statistik Pesan per Bulan
        </div>
        <div class="card-body" style="height:350px;">
          <canvas id="pesanChart"></canvas>
        </div>
      </div>
    </div>
    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'superadmin'): ?>

      <?php
      // ===== Ambil 7 hari terakhir log =====
      $sqlLog = "
    SELECT l.*, u.username 
    FROM activity_logs l
    JOIN users u ON l.admin_id = u.id
    WHERE l.created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
    ORDER BY l.created_at DESC
    LIMIT 10
";
      $logs7 = mysqli_query($connect, $sqlLog);
      ?>

      <div class="col-lg-6+6 col-md-12 mt-4">
        <div class="card shadow">
          <div class="card-header bg-dark text-white">
            <h5>Log Aktivitas (7 Hari Terakhir)</h5>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-striped table-hover table-bordered">
                <thead class="table-secondary">
                  <tr>
                    <th>Admin</th>
                    <th>Aksi</th>
                    <th>Bagian</th>
                    <th>Waktu</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (mysqli_num_rows($logs7) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($logs7)): ?>
                      <tr>
                        <td><?= htmlspecialchars($row['username']) ?></td>
                        <td><?= htmlspecialchars($row['action']) ?></td>
                        <td><?= htmlspecialchars($row['section']) ?></td>
                        <td><?= date('d-m H:i', strtotime($row['created_at'])) ?></td>
                      </tr>
                    <?php endwhile; ?>
                  <?php else: ?>
                    <tr>
                      <td colspan="4" class="text-center">Tidak ada log minggu ini</td>
                    </tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
            <a href="../activity/all_logs.php" class="btn btn-primary btn-sm mt-2">🔎 Lihat Semua Log Aktivitas</a>
          </div>
        </div>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- Load Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
  const ctx = document.getElementById('genderPieChart').getContext('2d');
  new Chart(ctx, {
    type: 'pie',
    data: {
      labels: ['Laki-Laki', 'Perempuan'],
      datasets: [{
        label: 'Jumlah Guru',
        data: [<?= $totalL ?>, <?= $totalP ?>],
        backgroundColor: ['#36A2EB', '#FF6384'],
        borderColor: '#fff',
        borderWidth: 2
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          position: 'bottom'
        }
      }
    }
  });
</script>
<canvas id="pesanChart" width="100%" height="40"></canvas>
<script>
  const ctxPesan = document.getElementById('pesanChart').getContext('2d');
  const pesanChart = new Chart(ctxPesan, {
    type: 'bar', // Ganti ke 'line' jika ingin garis
    data: {
      labels: <?= json_encode($namaBulan) ?>,
      datasets: [{
        label: 'Jumlah Pesan per Bulan',
        data: <?= json_encode($pesanPerBulan) ?>,
        backgroundColor: 'rgba(125, 95, 255, 0.7)',
        borderColor: 'rgba(22, 28, 49, 1)',
        borderWidth: 1
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      scales: {
        y: {
          beginAtZero: true,
          precision: 0,
          ticks: {
            stepSize: 1
          }
        }
      }
    }
  });
</script>

<style>
  #genderPieChart {
    max-width: 250px;
    max-height: 250px;
    margin: auto;
  }

  html,
  body {
    height: 750px;
    overflow-x: hidden;
  }
</style>

<?php
include '../../partials/script.php';
include '../../partials/footer.php';
?>