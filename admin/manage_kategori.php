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
    <h1 class="h2">Kelola Kategori</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="form_kategori.php" class="btn btn-sm btn-outline-primary">Tambah Kategori Baru</a>
    </div>
</div>

<?php
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'saved') {
        echo '<div class="alert alert-success">Kategori berhasil disimpan.</div>';
    }
    if ($_GET['status'] == 'deleted') {
        echo '<div class="alert alert-success">Kategori berhasil dihapus.</div>';
    }
}
?>

<div class="table-responsive">
    <table class="table table-striped table-sm">
        <thead>
            <tr>
                <th>#</th>
                <th>Nama Kategori</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            try {
                $stmt = $pdo->query("SELECT * FROM kategori ORDER BY nama_kategori ASC");
                $no = 1;
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    echo "<tr>";
                    echo "<td>" . $no++ . "</td>";
                    echo "<td>" . htmlspecialchars($row['nama_kategori']) . "</td>";
                    echo "<td>";
                    echo "<a href='form_kategori.php?id=" . $row['id_kategori'] . "' class='btn btn-sm btn-outline-secondary'>Edit</a> ";
                    echo "<a href='index.php?page=kategori&action=delete_kategori&id=" . $row['id_kategori'] . "' class='btn btn-sm btn-outline-danger' onclick='return confirm(\"Yakin ingin menghapus kategori ini? Menghapus kategori akan mengosongkan kategori pada produk terkait.\")'>Hapus</a>";
                    echo "</td>";
                    echo "</tr>";
                }
            } catch (PDOException $e) {
                echo "<tr><td colspan='3'>Error: " . $e->getMessage() . "</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>
