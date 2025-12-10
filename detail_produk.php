<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
include 'config.php';

// Cek apakah ID produk ada
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id_produk = $_GET['id'];

// Ambil data produk dari database
try {
    $stmt = $pdo->prepare("SELECT * FROM produk WHERE id_produk = ?");
    $stmt->execute([$id_produk]);
    $produk = $stmt->fetch(PDO::FETCH_ASSOC);

    // Jika produk tidak ditemukan, kembali ke halaman utama
    if (!$produk) {
        header("Location: index.php");
        exit;
    }
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($produk['nama_produk']); ?> - Toko Ayyaww</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">Toko Ayyaww</a>
            <div class="collapse navbar-collapse" id="navbarNav">
                <form class="d-flex me-auto" action="search.php" method="GET">
                    <input class="form-control me-2" type="search" name="query" placeholder="Cari produk..." aria-label="Search">
                    <button class="btn btn-outline-light" type="submit">Cari</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row">
            <div class="col-md-6">
                <img src="img/<?php echo htmlspecialchars($produk['gambar']); ?>" class="img-fluid rounded" alt="<?php echo htmlspecialchars($produk['nama_produk']); ?>">
            </div>
            <div class="col-md-6">
                <h2><?php echo htmlspecialchars($produk['nama_produk']); ?></h2>
                <h3 class="text-danger"><strong>Rp <?php echo number_format($produk['harga'], 0, ',', '.'); ?></strong></h3>
                <hr>
                <h4>Deskripsi Produk</h4>
                <p style="white-space: pre-wrap;"><?php echo htmlspecialchars($produk['deskripsi']); ?></p>
                <hr>
                <div class="d-grid gap-2">
                    <a href="<?php echo htmlspecialchars($produk['url_shopee_product']); ?>" class="btn btn-primary btn-lg" target="_blank">Beli di Shopee</a>
                    <button onclick="history.back()" class="btn btn-outline-secondary" title="Kembali ke halaman sebelumnya"><i class="bi bi-arrow-left"></i> Kembali</button>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-white text-center p-3 mt-5">
        <p>&copy; 2025 Toko Ayyaww</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
