<?php
session_start();
session_unset(); // Hapus semua data session
session_destroy(); // Hancurkan session
header("Location: ../../pages/anu_mas/login.php"); // Arahkan kembali ke login
exit;
?>