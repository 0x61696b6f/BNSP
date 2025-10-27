<?php
require_once '../config.php';

// Cek login dan role admin
if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

$error = '';

// Proses tambah konten
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = clean_input($_POST['title']);
    $description = clean_input($_POST['description']);
    $body = clean_input($_POST['body']);
    $created_by = $_SESSION['user_id'];
    
    if (empty($title) || empty($body)) {
        $error = "Judul dan isi konten harus diisi!";
    } else {
        $sql = "INSERT INTO content (title, description, body, created_by) 
                VALUES ('$title', '$description', '$body', $created_by)";
        
        if ($conn->query($sql)) {
            redirect('dashboard.php?msg=added');
        } else {
            $error = "Terjadi kesalahan saat menambah konten!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Konten - Admin</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h2>Tambah Konten</h2>
            <div class="nav-right">
                <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
                <a href="../logout.php" class="btn btn-danger">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="form-container">
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="title">Judul</label>
                    <input type="text" id="title" name="title" required>
                </div>

                <div class="form-group">
                    <label for="description">Deskripsi Singkat</label>
                    <textarea id="description" name="description" rows="3"></textarea>
                </div>

                <div class="form-group">
                    <label for="body">Isi Konten</label>
                    <textarea id="body" name="body" rows="10" required></textarea>
                </div>

                <button type="submit" class="btn btn-success">Simpan Konten</button>
                <a href="dashboard.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</body>
</html>
