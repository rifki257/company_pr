<?php
// backend/pages/functions/log_activity.php

if (!function_exists("logActivity")) {
    function logActivity($connect, $admin_id, $action, $description, $section) {
        if (!$connect) {
            die("Koneksi database tidak tersedia!");
        }

        $stmt = $connect->prepare("
            INSERT INTO activity_logs (admin_id, action, description, section) 
            VALUES (?, ?, ?, ?)
        ");
        $stmt->bind_param("isss", $admin_id, $action, $description, $section);
        $stmt->execute();
        $stmt->close();
    }
}
