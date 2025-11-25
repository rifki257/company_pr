<?php
include __DIR__ . '/../config/connection.php';
include_once __DIR__ . '/../config/escapeString.php';
// Auto reset log setiap minggu (Minggu)
$today = date('w'); // 0 = Minggu, 6 = Sabtu
if ($today == 0) { // jika hari Minggu
    mysqli_query($connect, "TRUNCATE TABLE activity_logs");
}
