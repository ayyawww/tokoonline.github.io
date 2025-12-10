<?php
// Pastikan file ini tidak diakses secara langsung
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['admin_id'])) {
    exit('Akses ditolak');
}

// Ambil data statistik sederhana
$total_produk = $pdo->query("SELECT count(*) FROM produk")->fetchColumn();
$total_pelanggan = $pdo->query("SELECT count(*) FROM pengguna WHERE level = 'pelanggan'")->fetchColumn();


?>

<h1 class="h2">Dashboard</h1>
<p>Selamat datang di panel admin Toko Ayyaww, <?php echo htmlspecialchars($_SESSION['admin_nama']); ?>.</p>

<div class="row">
    <div class="col-md-4">
        <div class="card text-white bg-primary mb-3">
            <div class="card-header">Total Produk</div>
            <div class="card-body">
                <h5 class="card-title"><?php echo $total_produk; ?></h5>
                <p class="card-text">Jumlah produk yang dikelola.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success mb-3">
            <div class="card-header">Total Pelanggan</div>
            <div class="card-body">
                <h5 class="card-title"><?php echo $total_pelanggan; ?></h5>
                <p class="card-text">Jumlah pelanggan terdaftar.</p>
            </div>
        </div>
    </div>
    
</div>

<div class="mt-4">
    <h4>Akses Cepat</h4>
    <a href="index.php?page=produk" class="btn btn-lg btn-secondary">Kelola Produk</a>
    
</div>
