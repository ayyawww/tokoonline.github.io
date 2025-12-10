<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}
include '../config.php';

$error = '';
$artikel = [
    'id_artikel' => '',
    'judul' => '',
    'konten' => '',
    'gambar_header' => ''
];
$page_title = "Tambah Artikel Baru";

// Logika untuk Edit (ambil data artikel)
if (isset($_GET['id'])) {
    $page_title = "Edit Artikel";
    $id_artikel = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM artikel WHERE id_artikel = ?");
    $stmt->execute([$id_artikel]);
    $artikel = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$artikel) {
        header("Location: index.php?page=artikel");
        exit;
    }
}

// Logika untuk Simpan (Create/Update)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_artikel = $_POST['id_artikel'];
    $judul = trim($_POST['judul']);
    $konten = trim($_POST['konten']);
    $gambar_lama = $_POST['gambar_lama'];
    $gambar_header = $gambar_lama;

    if (empty($judul) || empty($konten)) {
        $error = 'Judul dan Konten wajib diisi.';
    } else {
        // Handle upload gambar baru
        if (isset($_FILES['gambar_header']) && $_FILES['gambar_header']['error'] == 0) {
            $target_dir = "../img/artikel/";
            if (!file_exists($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            $image_name = uniqid() . '_' . basename($_FILES["gambar_header"]["name"]);
            $gambar_header = $image_name;
            $target_file = $target_dir . $image_name;
            move_uploaded_file($_FILES["gambar_header"]["tmp_name"], $target_file);
        }

        try {
            if (empty($id_artikel)) { // Buat baru
                $sql = "INSERT INTO artikel (judul, konten, gambar_header) VALUES (?, ?, ?)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$judul, $konten, $gambar_header]);
            } else { // Update
                $sql = "UPDATE artikel SET judul=?, konten=?, gambar_header=? WHERE id_artikel=?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$judul, $konten, $gambar_header, $id_artikel]);
            }
            header("Location: index.php?page=artikel&status=saved");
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
                    <form action="form_artikel.php<?php echo isset($artikel['id_artikel']) && $artikel['id_artikel'] ? '?id='.$artikel['id_artikel'] : ''; ?>" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id_artikel" value="<?php echo $artikel['id_artikel']; ?>">
                        <input type="hidden" name="gambar_lama" value="<?php echo htmlspecialchars($artikel['gambar_header']); ?>">

                        <div class="mb-3">
                            <label for="judul" class="form-label">Judul Artikel</label>
                            <input type="text" class="form-control" id="judul" name="judul" value="<?php echo htmlspecialchars($artikel['judul']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="konten" class="form-label">Konten</label>
                            <textarea class="form-control" id="konten" name="konten" rows="10" required><?php echo htmlspecialchars($artikel['konten']); ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="gambar_header" class="form-label">Gambar Header</label>
                            <input class="form-control" type="file" id="gambar_header" name="gambar_header">
                            <?php if ($artikel['gambar_header']): ?>
                                <div class="mt-2">
                                    <small>Gambar saat ini:</small><br>
                                    <img src="../img/artikel/<?php echo htmlspecialchars($artikel['gambar_header']); ?>" width="200">
                                </div>
                            <?php endif; ?>
                        </div>
                        <hr>
                        <a href="index.php?page=artikel" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan Artikel</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
