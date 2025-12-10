<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
include 'config.php';

try {
    $stmt = $pdo->query("SELECT id_artikel, judul, LEFT(konten, 150) AS cuplikan, gambar_header, DATE_FORMAT(tgl_dibuat, '%d %M %Y') AS tgl FROM artikel ORDER BY tgl_dibuat DESC");
    $artikel_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Jika tabel belum ada, tampilkan pesan atau array kosong
    if ($e->getCode() == '42S02') {
        $artikel_list = [];
        $error_db = "Fitur artikel sedang dalam pengembangan. Silakan cek kembali nanti.";
    } else {
        die("Database error: " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artikel - Toko Ayyaww</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="img/Gemini_Generated_Image_lb6yinlb6yinlb6y.png" alt="Profile" class="navbar-profile-img me-2">
                Toko Ayyaa-!!
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <form class="d-flex me-auto" action="search.php" method="GET">
                    <input class="form-control me-2" type="search" name="query" placeholder="Cari produk..." aria-label="Search">
                    <button class="btn btn-outline-light" type="submit">Cari</button>
                </form>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="artikel.php">Artikel</a>
                    </li>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="logout.php">Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="register.php">Register</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="text-center hero-section">
            <h1>Artikel & Wawasan</h1>
            <p class="lead">Baca artikel terbaru dari kami untuk mendapatkan tips, trik, dan wawasan menarik.</p>
        </div>

        <div class="row mt-5">
            <?php if (!empty($error_db)): ?>
                <div class="col-12">
                    <div class="alert alert-info"><?php echo $error_db; ?></div>
                </div>
            <?php elseif (empty($artikel_list)):
            ?>
                <div class="col-12">
                    <div class="alert alert-info">Belum ada artikel yang dipublikasikan.</div>
                </div>
            <?php else:
                foreach ($artikel_list as $artikel):
            ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <img src="img/artikel/<?php echo htmlspecialchars($artikel['gambar_header']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($artikel['judul']); ?>">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?php echo htmlspecialchars($artikel['judul']); ?></h5>
                            <p class="card-text"><small class="text-muted">Dipublikasikan pada <?php echo $artikel['tgl']; ?></small></p>
                            <p class="card-text"><?php echo htmlspecialchars($artikel['cuplikan']); ?>...</p>
                            <a href="detail_artikel.php?id=<?php echo $artikel['id_artikel']; ?>" class="btn btn-outline-primary w-100 mt-auto">Baca Selengkapnya</a>
                        </div>
                    </div>
                </div>
            <?php 
                endforeach;
            endif; 
            ?>
        </div>
    </div>

    <footer class="bg-dark text-white text-center p-3 mt-5">
        <p>&copy; 2025 Toko Ayyaww</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
