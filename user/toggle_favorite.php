<?php
require_once '../config.php';

// Cek login dan bukan admin
if (!isLoggedIn() || isAdmin()) {
    redirect('../login.php');
}

$content_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$return = isset($_GET['return']) ? $_GET['return'] : 'index';

if ($content_id > 0) {
    $user_id = $_SESSION['user_id'];
    
    // Cek apakah sudah di favorit
    $check_sql = "SELECT * FROM favorites WHERE user_id = $user_id AND content_id = $content_id";
    $check_result = $conn->query($check_sql);
    
    if ($check_result->num_rows > 0) {
        // Hapus dari favorit
        $delete_sql = "DELETE FROM favorites WHERE user_id = $user_id AND content_id = $content_id";
        $conn->query($delete_sql);
        $msg = 'unfavorited';
    } else {
        // Tambah ke favorit
        $insert_sql = "INSERT INTO favorites (user_id, content_id) VALUES ($user_id, $content_id)";
        $conn->query($insert_sql);
        $msg = 'favorited';
    }
    
    if ($return == 'view') {
        redirect("view_content.php?id=$content_id&msg=$msg");
    } elseif ($return == 'favorites') {
        redirect("favorites.php?msg=$msg");
    } else {
        redirect("index.php?msg=$msg");
    }
}

redirect('index.php');
?>
