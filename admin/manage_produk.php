<?php
// Pastikan file ini tidak diakses secara langsung
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['admin_id'])) {
    exit('Akses ditolak');
}
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Kelola Produk</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="form_produk.php" class="btn btn-sm btn-outline-primary">Tambah Produk Baru</a>
    </div>
</div>

<?php
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'saved') {
        echo '<div class="alert alert-success">Produk berhasil disimpan.</div>';
    }
    if ($_GET['status'] == 'deleted') {
        echo '<div class="alert alert-success">Produk berhasil dihapus.</div>';
    }
}
?>

<div class="table-responsive">
    <table class="table table-striped table-sm">
        <thead>
            <tr>
                <th>#</th>
                <th>Gambar</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>URL Shopee</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            try {
                $stmt = $pdo->query("SELECT * FROM produk ORDER BY id_produk DESC");
                $no = 1;
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    echo "<tr>";
                    echo "<td>" . $no++ . "</td>";
                    echo "<td><img src='../img/" . htmlspecialchars($row['gambar']) . "' width='50' alt='" . htmlspecialchars($row['nama_produk']) . "'></td>";
                    echo "<td>" . htmlspecialchars($row['nama_produk']) . "</td>";
                    echo "<td>Rp " . number_format($row['harga'], 0, ',', '.') . "</td>";
                    echo "<td><a href='" . htmlspecialchars($row['url_shopee_product']) . "' target='_blank'>Link</a></td>";
                    echo "<td>";
                    echo "<a href='form_produk.php?id=" . $row['id_produk'] . "' class='btn btn-sm btn-outline-secondary'>Edit</a> ";
                    echo "<a href='index.php?page=produk&action=delete&id=" . $row['id_produk'] . "' class='btn btn-sm btn-outline-danger' onclick='return confirm(\"Yakin ingin menghapus produk ini?\")'>Hapus</a>";
                    echo "</td>";
                    echo "</tr>";
                }
            } catch (PDOException $e) {
                echo "<tr><td colspan='6'>Error: " . $e->getMessage() . "</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>
