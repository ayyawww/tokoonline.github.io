<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
include 'config.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: artikel.php");
    exit;
}

$id_artikel = $_GET['id'];

try {
    $stmt = $pdo->prepare("SELECT *, DATE_FORMAT(tgl_dibuat, '%d %M %Y') AS tgl FROM artikel WHERE id_artikel = ?");
    $stmt->execute([$id_artikel]);
    $artikel = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$artikel) {
        header("Location: artikel.php");
        exit;
    }
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($artikel['judul']); ?> - Toko Ayyaww</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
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
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <article>
                    <header class="mb-4">
                        <h1><?php echo htmlspecialchars($artikel['judul']); ?></h1>
                        <div class="text-muted">Dipublikasikan pada <?php echo $artikel['tgl']; ?></div>
                    </header>
                    <figure class="mb-4">
                        <img src="img/artikel/<?php echo htmlspecialchars($artikel['gambar_header']); ?>" class="img-fluid rounded" alt="<?php echo htmlspecialchars($artikel['judul']); ?>">
                    </figure>
                    <section class="fs-5" style="white-space: pre-wrap;">
                        <?php echo nl2br(htmlspecialchars($artikel['konten'])); ?>
                    </section>
                </article>
                <hr class="my-5">
                <button onclick="history.back()" class="btn btn-outline-secondary" title="Kembali ke halaman sebelumnya"><i class="bi bi-arrow-left"></i> Kembali</button>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-white text-center p-3 mt-5">
        <p>&copy; 2025 Toko Ayyaww</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
