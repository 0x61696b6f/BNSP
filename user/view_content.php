<?php
require_once '../config.php';

// Cek login
if (!isLoggedIn()) {
    redirect('../login.php');
}

$content_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Ambil data konten
$sql = "SELECT c.*, u.username as creator,
        (SELECT COUNT(*) FROM favorites WHERE content_id = c.id AND user_id = {$_SESSION['user_id']}) as is_favorited
        FROM content c 
        JOIN users u ON c.created_by = u.id 
        WHERE c.id = $content_id";
$result = $conn->query($sql);

if ($result->num_rows === 0) {
    redirect('index.php');
}

$content = $result->fetch_assoc();

// Ambil komentar
$comments_sql = "SELECT cm.*, u.username 
                 FROM comments cm 
                 JOIN users u ON cm.user_id = u.id 
                 WHERE cm.content_id = $content_id 
                 ORDER BY cm.created_at DESC";
$comments = $conn->query($comments_sql);

// Proses tambah komentar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isAdmin()) {
    $comment = clean_input($_POST['comment']);
    $user_id = $_SESSION['user_id'];
    
    if (!empty($comment)) {
        $insert_sql = "INSERT INTO comments (content_id, user_id, comment) 
                       VALUES ($content_id, $user_id, '$comment')";
        
        if ($conn->query($insert_sql)) {
            redirect("view_content.php?id=$content_id&msg=commented");
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($content['title']); ?> - CMS App</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h2>📚 Content Management System</h2>
            <div class="nav-right">
                <a href="index.php" class="btn btn-secondary">← Kembali</a>
                <a href="../logout.php" class="btn btn-danger">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'commented'): ?>
            <div class="alert alert-success">✓ Komentar berhasil ditambahkan!</div>
        <?php endif; ?>

        <article class="content-detail">
            <h1><?php echo htmlspecialchars($content['title']); ?></h1>
            
            <div class="content-meta">
                <p>
                    <strong>Oleh:</strong> <?php echo htmlspecialchars($content['creator']); ?> | 
                    <strong>Tanggal:</strong> <?php echo date('d F Y, H:i', strtotime($content['created_at'])); ?>
                </p>
            </div>

            <?php if (!isAdmin()): ?>
                <div class="favorite-action">
                    <?php if ($content['is_favorited'] > 0): ?>
                        <a href="toggle_favorite.php?id=<?php echo $content['id']; ?>&return=view" class="btn btn-danger">❤️ Hapus dari Favorit</a>
                    <?php else: ?>
                        <a href="toggle_favorite.php?id=<?php echo $content['id']; ?>&return=view" class="btn btn-success">🤍 Tambah ke Favorit</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <div class="content-body">
                <?php echo nl2br(htmlspecialchars($content['body'])); ?>
            </div>
        </article>

        <div class="comments-section">
            <h2>Komentar (<?php echo $comments->num_rows; ?>)</h2>

            <?php if (!isAdmin()): ?>
                <form method="POST" class="comment-form">
                    <div class="form-group">
                        <textarea name="comment" rows="4" placeholder="Tulis komentar Anda..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Kirim Komentar</button>
                </form>
            <?php endif; ?>

            <div class="comments-list">
                <?php if ($comments->num_rows > 0): ?>
                    <?php while ($comment = $comments->fetch_assoc()): ?>
                        <div class="comment-item">
                            <div class="comment-header">
                                <strong><?php echo htmlspecialchars($comment['username']); ?></strong>
                                <span class="comment-date"><?php echo date('d/m/Y H:i', strtotime($comment['created_at'])); ?></span>
                            </div>
                            <p class="comment-text"><?php echo nl2br(htmlspecialchars($comment['comment'])); ?></p>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="no-comments">Belum ada komentar. Jadilah yang pertama berkomentar!</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
