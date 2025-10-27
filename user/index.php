<?php
require_once '../config.php';

// Cek login dan role user
if (!isLoggedIn()) {
    redirect('../login.php');
}

// Jika admin, redirect ke dashboard admin
if (isAdmin()) {
    redirect('../admin/dashboard.php');
}

// Ambil semua konten
$sql = "SELECT c.*, u.username as creator,
        (SELECT COUNT(*) FROM comments WHERE content_id = c.id) as comment_count,
        (SELECT COUNT(*) FROM favorites WHERE content_id = c.id AND user_id = {$_SESSION['user_id']}) as is_favorited
        FROM content c 
        JOIN users u ON c.created_by = u.id 
        ORDER BY c.created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - CMS App</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h2>📚 Content Management System</h2>
            <div class="nav-right">
                <a href="favorites.php" class="btn btn-secondary">❤️ Favorit Saya</a>
                <span>Halo, <?php echo $_SESSION['username']; ?></span>
                <a href="../logout.php" class="btn btn-danger">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <h1>Konten Terbaru</h1>

        <?php if (isset($_GET['msg'])): ?>
            <div class="alert alert-success">
                <?php 
                    if ($_GET['msg'] == 'favorited') echo '✓ Ditambahkan ke favorit!';
                    if ($_GET['msg'] == 'unfavorited') echo '✓ Dihapus dari favorit!';
                    if ($_GET['msg'] == 'commented') echo '✓ Komentar berhasil ditambahkan!';
                ?>
            </div>
        <?php endif; ?>

        <div class="content-grid">
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="content-card">
                        <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                        <p class="content-meta">
                            Oleh: <?php echo htmlspecialchars($row['creator']); ?> | 
                            <?php echo date('d M Y', strtotime($row['created_at'])); ?>
                        </p>
                        <p class="content-description">
                            <?php echo htmlspecialchars($row['description']); ?>
                        </p>
                        <div class="content-actions">
                            <a href="view_content.php?id=<?php echo $row['id']; ?>" class="btn btn-primary">Baca Selengkapnya</a>
                            
                            <?php if ($row['is_favorited'] > 0): ?>
                                <a href="toggle_favorite.php?id=<?php echo $row['id']; ?>" class="btn btn-danger">❤️ Hapus dari Favorit</a>
                            <?php else: ?>
                                <a href="toggle_favorite.php?id=<?php echo $row['id']; ?>" class="btn btn-success">🤍 Tambah ke Favorit</a>
                            <?php endif; ?>
                        </div>
                        <p class="content-stats">
                            💬 <?php echo $row['comment_count']; ?> Komentar
                        </p>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="text-center">Belum ada konten tersedia.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
