<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}
include '../config.php';

$error = '';
$kategori = [
    'id_kategori' => '',
    'nama_kategori' => ''
];
$page_title = "Tambah Kategori Baru";

// Logika untuk Edit (ambil data kategori)
if (isset($_GET['id'])) {
    $page_title = "Edit Kategori";
    $id_kategori = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM kategori WHERE id_kategori = ?");
    $stmt->execute([$id_kategori]);
    $kategori = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$kategori) {
        header("Location: index.php?page=kategori");
        exit;
    }
}

// Logika untuk Simpan (Create/Update)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_kategori = $_POST['id_kategori'];
    $nama_kategori = trim($_POST['nama_kategori']);

    if (empty($nama_kategori)) {
        $error = 'Nama Kategori wajib diisi.';
    } else {
        try {
            if (empty($id_kategori)) { // Buat baru
                $sql = "INSERT INTO kategori (nama_kategori) VALUES (?)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$nama_kategori]);
            } else { // Update
                $sql = "UPDATE kategori SET nama_kategori=? WHERE id_kategori=?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$nama_kategori, $id_kategori]);
            }
            header("Location: index.php?page=kategori&status=saved");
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
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3><?php echo $page_title; ?></h3>
                </div>
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    <form action="form_kategori.php<?php echo isset($kategori['id_kategori']) && $kategori['id_kategori'] ? '?id='.$kategori['id_kategori'] : ''; ?>" method="POST">
                        <input type="hidden" name="id_kategori" value="<?php echo $kategori['id_kategori']; ?>">

                        <div class="mb-3">
                            <label for="nama_kategori" class="form-label">Nama Kategori</label>
                            <input type="text" class="form-control" id="nama_kategori" name="nama_kategori" value="<?php echo htmlspecialchars($kategori['nama_kategori']); ?>" required>
                        </div>
                        <hr>
                        <a href="index.php?page=kategori" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan Kategori</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
