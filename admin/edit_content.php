<?php
require_once '../config.php';

// Cek login dan role admin
if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

$error = '';
$content_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Ambil data konten
$sql = "SELECT * FROM content WHERE id = $content_id";
$result = $conn->query($sql);

if ($result->num_rows === 0) {
    redirect('dashboard.php');
}

$content = $result->fetch_assoc();

// Proses update konten
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = clean_input($_POST['title']);
    $description = clean_input($_POST['description']);
    $body = clean_input($_POST['body']);
    
    if (empty($title) || empty($body)) {
        $error = "Judul dan isi konten harus diisi!";
    } else {
        $update_sql = "UPDATE content 
                       SET title = '$title', description = '$description', body = '$body' 
                       WHERE id = $content_id";
        
        if ($conn->query($update_sql)) {
            redirect('dashboard.php?msg=updated');
        } else {
            $error = "Terjadi kesalahan saat update konten!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Konten - Admin</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h2>Edit Konten</h2>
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
                    <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($content['title']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="description">Deskripsi Singkat</label>
                    <textarea id="description" name="description" rows="3"><?php echo htmlspecialchars($content['description']); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="body">Isi Konten</label>
                    <textarea id="body" name="body" rows="10" required><?php echo htmlspecialchars($content['body']); ?></textarea>
                </div>

                <button type="submit" class="btn btn-success">Update Konten</button>
                <a href="dashboard.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</body>
</html>
