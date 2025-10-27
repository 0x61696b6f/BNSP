<?php
require_once '../config.php';

// Cek login dan role admin
if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

$content_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($content_id > 0) {
    // Hapus konten (comments dan favorites akan terhapus otomatis karena ON DELETE CASCADE)
    $sql = "DELETE FROM content WHERE id = $content_id";
    
    if ($conn->query($sql)) {
        redirect('dashboard.php?msg=deleted');
    }
}

redirect('dashboard.php');
?>
