<?php
/**
 * File: edit.php
 * 
 * Halaman untuk mengedit data menu
 */

require_once 'config/Database.php';
require_once 'interfaces/MenuInterface.php';
require_once 'models/Menu.php';
require_once 'models/MenuSpesial.php';
require_once 'services/MenuService.php';
require_once 'helpers/Validator.php';

use Services\MenuService;
use Helpers\Validator;

$service = new MenuService();
$errors  = [];

// ARRAY kategori
$kategori_list = [
    'Makanan Utama' => '🍚 Makanan Utama',
    'Minuman'       => '🥤 Minuman',
    'Snack'         => '🍪 Snack',
    'Dessert'       => '🍨 Dessert'
];

// PERCABANGAN: validasi ID dari URL
if (!isset($_GET['id']) || !Validator::validasiId($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id   = $_GET['id'];
$menu = $service->getById($id);

if (!$menu) {
    header("Location: index.php");
    exit();
}

// PERCABANGAN: proses update jika form disubmit
if (isset($_POST['update'])) {
    $nama  = $_POST['nama']  ?? '';
    $harga = $_POST['harga'] ?? 0;

    $validNama  = Validator::validasiNama($nama);
    $validHarga = Validator::validasiHarga($harga);

    if (!$validNama[0])  { $errors['nama']  = $validNama[1]; }
    if (!$validHarga[0]) { $errors['harga'] = $validHarga[1]; }

    if (empty($errors)) {
        if ($service->update($id, $nama, $harga)) {
            header("Location: index.php?status=update");
            exit();
        } else {
            $errors['global'] = "Gagal mengupdate data";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background:linear-gradient(135deg,#f093fb 0%,#f5576c 100%); min-height:100vh; padding:50px 0; }
        .form-container { max-width:600px; margin:0 auto; }
        .card { border:none; border-radius:15px; box-shadow:0 10px 30px rgba(0,0,0,.2); }
        .card-header { background:linear-gradient(135deg,#f093fb 0%,#f5576c 100%); color:white; padding:20px; border:none; border-radius:15px 15px 0 0 !important; }
        .btn-update { background:linear-gradient(135deg,#f093fb 0%,#f5576c 100%); color:white; padding:12px 30px; border:none; border-radius:10px; font-weight:600; transition:all .3s; }
        .btn-update:hover { transform:translateY(-2px); box-shadow:0 5px 15px rgba(240,147,251,.4); color:white; }
        .form-control { border-radius:10px; border:2px solid #e0e0e0; padding:12px 15px; }
        .form-control:focus { border-color:#f5576c; box-shadow:0 0 0 3px rgba(245,87,108,.1); }
    </style>
</head>
<body>
<div class="container form-container">
    <div class="card">
        <div class="card-header">
            <h4 class="mb-0"><i class="fas fa-edit me-2"></i>Edit Menu</h4>
        </div>
        <div class="card-body p-4">
            <?php if (isset($errors['global'])): ?>
                <div class="alert alert-danger"><?= $errors['global'] ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-4">
                    <label class="form-label fw-bold">Nama Menu</label>
                    <input type="text" class="form-control <?= isset($errors['nama']) ? 'is-invalid' : '' ?>"
                           name="nama" value="<?= htmlspecialchars($_POST['nama'] ?? $menu['nama_makanan']) ?>">
                    <?php if (isset($errors['nama'])): ?>
                        <div class="invalid-feedback"><?= $errors['nama'] ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Harga (Rp)</label>
                    <input type="number" class="form-control <?= isset($errors['harga']) ? 'is-invalid' : '' ?>"
                           name="harga" value="<?= $_POST['harga'] ?? $menu['harga'] ?>">
                    <?php if (isset($errors['harga'])): ?>
                        <div class="invalid-feedback"><?= $errors['harga'] ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Kategori</label>
                    <input type="text" class="form-control" value="<?= $kategori_list[$menu['kategori']] ?>" readonly disabled>
                    <small class="text-muted">Kategori tidak dapat diubah</small>
                </div>

                <div class="d-flex gap-3">
                    <button type="submit" name="update" class="btn btn-update flex-grow-1">
                        <i class="fas fa-save me-2"></i>Update Menu
                    </button>
                    <a href="index.php" class="btn btn-secondary flex-grow-1">
                        <i class="fas fa-arrow-left me-2"></i>Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
