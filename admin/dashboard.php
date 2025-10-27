<?php
require_once '../config.php';

// Cek login dan role admin
if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

// Ambil data konten
$sql = "SELECT c.*, u.username as creator 
        FROM content c 
        JOIN users u ON c.created_by = u.id 
        ORDER BY c.created_at DESC";
$result = $conn->query($sql);

// Ambil statistik
$stats_sql = "SELECT 
    (SELECT COUNT(*) FROM content) as total_content,
    (SELECT COUNT(*) FROM users WHERE role='user') as total_users,
    (SELECT COUNT(*) FROM comments) as total_comments,
    (SELECT COUNT(*) FROM favorites) as total_favorites";
$stats = $conn->query($stats_sql)->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - CMS App</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h2>Admin Dashboard</h2>
            <div class="nav-right">
                <span>Halo, <?php echo $_SESSION['username']; ?></span>
                <a href="../logout.php" class="btn btn-danger">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="stats-grid">
            <div class="stat-card">
                <h3><?php echo $stats['total_content']; ?></h3>
                <p>Total Konten</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $stats['total_users']; ?></h3>
                <p>Total User</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $stats['total_comments']; ?></h3>
                <p>Total Komentar</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $stats['total_favorites']; ?></h3>
                <p>Total Favorit</p>
            </div>
        </div>

        <div class="content-header">
            <h2>Kelola Konten</h2>
            <a href="add_content.php" class="btn btn-success">+ Tambah Konten</a>
        </div>

        <?php if (isset($_GET['msg'])): ?>
            <div class="alert alert-success">
                <?php 
                    if ($_GET['msg'] == 'added') echo 'Konten berhasil ditambahkan!';
                    if ($_GET['msg'] == 'updated') echo 'Konten berhasil diupdate!';
                    if ($_GET['msg'] == 'deleted') echo 'Konten berhasil dihapus!';
                ?>
            </div>
        <?php endif; ?>

        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Judul</th>
                        <th>Deskripsi</th>
                        <th>Dibuat Oleh</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo htmlspecialchars($row['title']); ?></td>
                                <td><?php echo htmlspecialchars(substr($row['description'], 0, 50)) . '...'; ?></td>
                                <td><?php echo htmlspecialchars($row['creator']); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($row['created_at'])); ?></td>
                                <td>
                                    <a href="edit_content.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                                    <a href="delete_content.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">Belum ada konten</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
