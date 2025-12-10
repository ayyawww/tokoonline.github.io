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
    <h1 class="h2">Kelola Artikel</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="form_artikel.php" class="btn btn-sm btn-outline-primary">Tambah Artikel Baru</a>
    </div>
</div>

<?php
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'saved') {
        echo '<div class="alert alert-success">Artikel berhasil disimpan.</div>';
    }
    if ($_GET['status'] == 'deleted') {
        echo '<div class="alert alert-success">Artikel berhasil dihapus.</div>';
    }
}
?>

<div class="table-responsive">
    <table class="table table-striped table-sm">
        <thead>
            <tr>
                <th>#</th>
                <th>Gambar</th>
                <th>Judul</th>
                <th>Tanggal Dibuat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            try {
                $stmt = $pdo->query("SELECT id_artikel, judul, gambar_header, DATE_FORMAT(tgl_dibuat, '%d-%m-%Y') as tgl FROM artikel ORDER BY tgl_dibuat DESC");
                $no = 1;
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    echo "<tr>";
                    echo "<td>" . $no++ . "</td>";
                    echo "<td><img src='../img/artikel/" . htmlspecialchars($row['gambar_header']) . "' width='100' alt='" . htmlspecialchars($row['judul']) . "'></td>";
                    echo "<td>" . htmlspecialchars($row['judul']) . "</td>";
                    echo "<td>" . $row['tgl'] . "</td>";
                    echo "<td>";
                    echo "<a href='form_artikel.php?id=" . $row['id_artikel'] . "' class='btn btn-sm btn-outline-secondary'>Edit</a> ";
                    echo "<a href='index.php?page=artikel&action=delete_artikel&id=" . $row['id_artikel'] . "' class='btn btn-sm btn-outline-danger' onclick='return confirm(\"Yakin ingin menghapus artikel ini?\")'>Hapus</a>";
                    echo "</td>";
                    echo "</tr>";
                }
            } catch (PDOException $e) {
                echo "<tr><td colspan='5'>Error: " . $e->getMessage() . "</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>
