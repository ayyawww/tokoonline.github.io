<?php
session_start();
include 'config.php';

// Redirect to login if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Hevyna Azalya Putri-!!</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="img/Gemini_Generated_Image_lb6yinlb6yinlb6y.png" alt="Profile" class="navbar-profile-img me-2">
               Toko Hevyna Azalya Putri - !!
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <form class="d-flex me-auto" action="index.php" method="GET">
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
        <?php
        if (isset($_GET['query']) && !empty(trim($_GET['query']))) {
            $search_query = trim($_GET['query']);
            echo '<div class="search-results-container mb-5">';
            echo '<h2 class="mb-4">Hasil Pencarian untuk \"' . htmlspecialchars($search_query) . '\"</h2>';
            echo '<div class="row">';
            try {
                $stmt = $pdo->prepare("SELECT * FROM produk WHERE nama_produk LIKE ? OR deskripsi LIKE ? ORDER BY nama_produk ASC");
                $stmt->execute(['%' . $search_query . '%', '%' . $search_query . '%']);
                $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

                if ($results) {
                    foreach ($results as $row) {
                        echo '<div class="col-md-4 mb-4">';
                        echo '    <div class="card h-100">';
                        echo '        <img src="img/' . htmlspecialchars($row['gambar']) . '" class="card-img-top" alt="'.htmlspecialchars($row['nama_produk']).'">';
                        echo '        <div class="card-body d-flex flex-column">';
                        echo '            <h5 class="card-title">'.htmlspecialchars($row['nama_produk']).'</h5>';
                        echo '            <p class="card-text"><strong>Rp '.number_format($row['harga'], 0, ',', '.').'</strong></p>';
                        echo '            <a href="detail_produk.php?id='.$row['id_produk'].'" class="btn btn-outline-primary w-100 mt-auto">Lihat Detail</a>';
                        echo '        </div>';
                        echo '    </div>';
                        echo '</div>';
                    }
                } else {
                    echo '<div class="col-12"><div class="alert alert-info">Tidak ada produk yang cocok dengan kata kunci \"' . htmlspecialchars($search_query) . '\".</div></div>';
                }
            } catch (PDOException $e) {
                echo '<div class="col-12"><div class="alert alert-danger">Database error: ' . $e->getMessage() . '</div></div>';
            }
            echo '</div>'; // end .row
            echo '</div>'; // end .search-results-container
            echo '<hr class="my-5">';
        }
        ?>

        <div class="text-center hero-section">
            <h1>Selamat datang di Toko Ayyaa-!!</h1>
            <p class="lead">Kami senang sekali Anda bergabung. Ada yang bisa kami bantu atau ada produk spesifik yang Anda cari?</p>
        </div>

        <!-- Category Section -->
        <div class="text-center my-5">
            <h3 class="mb-4">Jelajahi Berdasarkan Kategori</h3>
            <?php
            include_once 'config.php';
            $kategori_stmt = $pdo->query("SELECT * FROM kategori ORDER BY nama_kategori ASC");
            while ($kat = $kategori_stmt->fetch(PDO::FETCH_ASSOC)) {
                echo '<a href="index.php?kategori='.$kat['id_kategori'].'" class="btn btn-secondary m-1"> '.htmlspecialchars($kat['nama_kategori']).'</a>';
            }
            ?>
        </div>
        <!-- End Category Section -->

        <div class="row mt-5">
            <?php
            // Logika baru untuk index.php: Hanya menampilkan berdasarkan kategori atau pesan default
            if (isset($_GET['kategori']) && !empty($_GET['kategori'])) {
                try {
                    $id_kategori = $_GET['kategori'];
                    $sql = "SELECT * FROM produk WHERE id_kategori = ? ORDER BY id_produk DESC";
                    
                    // Ambil nama kategori untuk judul
                    $kat_name_stmt = $pdo->prepare("SELECT nama_kategori FROM kategori WHERE id_kategori = ?");
                    $kat_name_stmt->execute([$id_kategori]);
                    $kategori_nama = $kat_name_stmt->fetchColumn();
                    $title = 'Menampilkan Kategori: '.htmlspecialchars($kategori_nama);

                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([$id_kategori]);

                    echo '<div class="col-12"><h2 class="mb-4">'.$title.'</h2></div>';

                    if ($stmt->rowCount() === 0) {
                        echo '<div class="col-12"><div class="alert alert-info">Belum ada produk di kategori ini.</div></div>';
                    } else {
                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            echo '<div class="col-md-4 mb-4">';
                            echo '    <div class="card h-100">';
                            echo '        <img src="img/' . htmlspecialchars($row['gambar']) . '" class="card-img-top" alt="'.htmlspecialchars($row['nama_produk']).'">';
                            echo '        <div class="card-body d-flex flex-column">';
                            echo '            <h5 class="card-title">'.htmlspecialchars($row['nama_produk']).'</h5>';
                            echo '            <p class="card-text"><strong>Rp '.number_format($row['harga'], 0, ',', '.').'</strong></p>';
                            echo '            <a href="detail_produk.php?id='.$row['id_produk'].'" class="btn btn-outline-primary w-100 mt-auto">Lihat Detail</a>';
                            echo '        </div>';
                            echo '    </div>';
                            echo '</div>';
                        }
                    }
                } catch (PDOException $e) {
                    echo '<div class="col-12"><div class="alert alert-danger">Error: ' . $e->getMessage() . '</div></div>';
                }
            } else {
                // Jika tidak ada kategori yang dipilih, tampilkan produk acak
                try {
                    echo '<div class="col-12"><h2 class="mb-4">Produk Pilihan Untukmu</h2></div>';
                    $stmt = $pdo->query("SELECT * FROM produk ORDER BY RAND() LIMIT 6");

                    if ($stmt->rowCount() === 0) {
                        echo '<div class="col-12"><div class="alert alert-info">Belum ada produk yang bisa ditampilkan.</div></div>';
                    } else {
                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            echo '<div class="col-md-4 mb-4">';
                            echo '    <div class="card h-100">';
                            echo '        <img src="img/' . htmlspecialchars($row['gambar']) . '" class="card-img-top" alt="'.htmlspecialchars($row['nama_produk']).'">';
                            echo '        <div class="card-body d-flex flex-column">';
                            echo '            <h5 class="card-title">'.htmlspecialchars($row['nama_produk']).'</h5>';
                            echo '            <p class="card-text"><strong>Rp '.number_format($row['harga'], 0, ',', '.').'</strong></p>';
                            echo '            <a href="detail_produk.php?id='.$row['id_produk'].'" class="btn btn-outline-primary w-100 mt-auto">Lihat Detail</a>';
                            echo '        </div>';
                            echo '    </div>';
                            echo '</div>';
                        }
                    }
                } catch (PDOException $e) {
                    echo '<div class="col-12"><div class="alert alert-danger">Error: ' . $e->getMessage() . '</div></div>';
                }
            }
            ?>
        </div>
    </div>

    <footer class="bg-dark text-white text-center p-3 mt-5">
        <p>&copy; 2025 Toko Ayyaa-!!</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
