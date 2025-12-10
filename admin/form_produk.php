<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}
include '../config.php';

$error = '';
$produk = [
    'id_produk' => '',
    'nama_produk' => '',
    'deskripsi' => '',
    'harga' => '',
    'id_kategori' => null,
    'url_shopee_product' => '',
    'gambar' => ''
];
$page_title = "Tambah Produk Baru";

// Ambil semua kategori untuk dropdown
$kategori_stmt = $pdo->query("SELECT * FROM kategori ORDER BY nama_kategori ASC");
$kategori_list = $kategori_stmt->fetchAll(PDO::FETCH_ASSOC);

// Logika untuk Edit (ambil data produk)
if (isset($_GET['id'])) {
    $page_title = "Edit Produk";
    $id_produk = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM produk WHERE id_produk = ?");
    $stmt->execute([$id_produk]);
    $produk = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$produk) {
        header("Location: index.php?page=produk");
        exit;
    }
}

// Logika untuk Simpan (Create/Update)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_produk = $_POST['id_produk'];
    $nama_produk = $_POST['nama_produk'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];
    $id_kategori = $_POST['id_kategori'] ?: null;
    $url_shopee_product = $_POST['url_shopee_product'];
    $gambar_lama = $_POST['gambar_lama'];
    $gambar = $gambar_lama;

    if (empty($nama_produk) || empty($harga) || empty($url_shopee_product)) {
        $error = 'Nama Produk, Harga, dan URL Shopee wajib diisi.';
    } else {
        // Handle upload gambar baru
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
            $target_dir = "../img/produk/"; // Direktori umum untuk semua produk
            
            // Buat nama file yang unik untuk menghindari penimpaan file
            $image_name = uniqid() . '_' . basename($_FILES["gambar"]["name"]);
            
            $gambar = 'produk/' . $image_name;
            $target_file = $target_dir . $image_name;
            
            move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file);
        }

        try {
            if (empty($id_produk)) { // Buat baru
                $sql = "INSERT INTO produk (nama_produk, deskripsi, harga, id_kategori, url_shopee_product, gambar) VALUES (?, ?, ?, ?, ?, ?)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$nama_produk, $deskripsi, $harga, $id_kategori, $url_shopee_product, $gambar]);
            } else { // Update
                $sql = "UPDATE produk SET nama_produk=?, deskripsi=?, harga=?, id_kategori=?, url_shopee_product=?, gambar=? WHERE id_produk=?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$nama_produk, $deskripsi, $harga, $id_kategori, $url_shopee_product, $gambar, $id_produk]);
            }
            header("Location: index.php?page=produk&status=saved");
            exit;
        } catch (PDOException $e) {
            $error = "Database error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/style.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3><?php echo $page_title; ?></h3>
                </div>
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    <form action="form_produk.php<?php echo isset($produk['id_produk']) && $produk['id_produk'] ? '?id='.$produk['id_produk'] : ''; ?>" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id_produk" value="<?php echo $produk['id_produk']; ?>">
                        <input type="hidden" name="gambar_lama" value="<?php echo htmlspecialchars($produk['gambar']); ?>">

                        <div class="mb-3">
                            <label for="nama_produk" class="form-label">Nama Produk</label>
                            <input type="text" class="form-control" id="nama_produk" name="nama_produk" value="<?php echo htmlspecialchars($produk['nama_produk']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Deskripsi</label>
                            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"><?php echo htmlspecialchars($produk['deskripsi']); ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="harga" class="form-label">Harga</label>
                            <input type="number" class="form-control" id="harga" name="harga" value="<?php echo htmlspecialchars($produk['harga']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="id_kategori" class="form-label">Kategori</label>
                            <select class="form-select" id="id_kategori" name="id_kategori">
                                <option value="">-- Pilih Kategori --</option>
                                <?php foreach ($kategori_list as $kat): ?>
                                    <option value="<?php echo $kat['id_kategori']; ?>" <?php echo (isset($produk['id_kategori']) && $produk['id_kategori'] == $kat['id_kategori']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($kat['nama_kategori']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="url_shopee_product" class="form-label">URL Shopee</label>
                            <input type="url" class="form-control" id="url_shopee_product" name="url_shopee_product" value="<?php echo htmlspecialchars($produk['url_shopee_product']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="gambar" class="form-label">Gambar Produk</label>
                            <input class="form-control" type="file" id="gambar" name="gambar">
                            <?php if ($produk['gambar']): ?>
                                <div class="mt-2">
                                    <small>Gambar saat ini:</small><br>
                                    <img src="../img/<?php echo htmlspecialchars($produk['gambar']); ?>" width="100">
                                </div>
                            <?php endif; ?>
                        </div>
                        <hr>
                        <a href="index.php?page=produk" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan Produk</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
