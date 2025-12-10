<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}
include '../config.php';

// Hapus Produk
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id_produk = $_GET['id'];
    $stmt = $pdo->prepare("DELETE FROM produk WHERE id_produk = ?");
    $stmt->execute([$id_produk]);
    header("Location: index.php?page=produk&status=deleted");
    exit;
}

// Hapus Kategori
if (isset($_GET['action']) && $_GET['action'] == 'delete_kategori' && isset($_GET['id'])) {
    $id_kategori = $_GET['id'];
    // Note: Products in this category will have their id_kategori set to NULL due to the constraint.
    $stmt = $pdo->prepare("DELETE FROM kategori WHERE id_kategori = ?");
    $stmt->execute([$id_kategori]);
    header("Location: index.php?page=kategori&status=deleted");
    exit;
}

// Hapus Artikel
if (isset($_GET['action']) && $_GET['action'] == 'delete_artikel' && isset($_GET['id'])) {
    $id_artikel = $_GET['id'];
    $stmt = $pdo->prepare("DELETE FROM artikel WHERE id_artikel = ?");
    $stmt->execute([$id_artikel]);
    header("Location: index.php?page=artikel&status=deleted");
    exit;
}



$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Toko Ayyaww</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/style.css" rel="stylesheet">
</head>
<body>
<div class="d-flex">
    <nav class="d-flex flex-column flex-shrink-0 p-3 text-white bg-dark" style="width: 280px; min-height: 100vh;">
        <a href="index.php" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
            <span class="fs-4">Admin Panel</span>
        </a>
        <hr>
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item">
                <a href="index.php?page=dashboard" class="nav-link text-white <?php echo ($page == 'dashboard' || $page == '') ? 'active' : ''; ?>">
                    Dashboard
                </a>
            </li>
            <li>
                <a href="index.php?page=produk" class="nav-link text-white <?php echo ($page == 'produk') ? 'active' : ''; ?>">
                    Kelola Produk
                </a>
            </li>
            <li>
                <a href="index.php?page=kategori" class="nav-link text-white <?php echo ($page == 'kategori') ? 'active' : ''; ?>">
                    Kelola Kategori
                </a>
            </li>
            <li>
                <a href="index.php?page=artikel" class="nav-link text-white <?php echo ($page == 'artikel') ? 'active' : ''; ?>">
                    Kelola Artikel
                </a>
            </li>
            
        </ul>
        <hr>
        <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
                <strong><?php echo htmlspecialchars($_SESSION['admin_nama']); ?></strong>
            </a>
            <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser1">
                <li><a class="dropdown-item" href="../index.php" target="_blank">Lihat Toko</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="logout.php">Sign out</a></li>
            </ul>
        </div>
    </nav>

    <main class="container-fluid p-4">
        <?php 
        // Router sederhana untuk konten admin
        switch ($page) {
            case 'produk':
                include 'manage_produk.php';
                break;
            case 'kategori':
                include 'manage_kategori.php';
                break;
            case 'artikel':
                include 'manage_artikel.php';
                break;
            
            case 'dashboard':
            default:
                include 'dashboard_content.php';
                break;
        }
        ?>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
