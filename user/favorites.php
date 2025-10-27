<?php
require_once '../config.php';

// Cek login dan bukan admin
if (!isLoggedIn() || isAdmin()) {
    redirect('../login.php');
}

$user_id = $_SESSION['user_id'];

// Ambil konten favorit
$sql = "SELECT c.*, u.username as creator,
        (SELECT COUNT(*) FROM comments WHERE content_id = c.id) as comment_count
        FROM content c 
        JOIN users u ON c.created_by = u.id 
        JOIN favorites f ON c.id = f.content_id
        WHERE f.user_id = $user_id
        ORDER BY f.created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Favorit Saya - CMS App</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h2>❤️ Konten Favorit Saya</h2>
            <div class="nav-right">
                <a href="index.php" class="btn btn-secondary">← Kembali ke Beranda</a>
                <span>Halo, <?php echo $_SESSION['username']; ?></span>
                <a href="../logout.php" class="btn btn-danger">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <h1>Konten yang Saya Favoritkan</h1>

        <?php if (isset($_GET['msg'])): ?>
            <div class="alert alert-success">
                <?php 
                    if ($_GET['msg'] == 'unfavorited') echo '✓ Dihapus dari favorit!';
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
                            <a href="toggle_favorite.php?id=<?php echo $row['id']; ?>&return=favorites" class="btn btn-danger">❤️ Hapus dari Favorit</a>
                        </div>
                        <p class="content-stats">
                            💬 <?php echo $row['comment_count']; ?> Komentar
                        </p>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-state">
                    <p>Anda belum memiliki konten favorit.</p>
                    <a href="index.php" class="btn btn-primary">Jelajahi Konten</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
