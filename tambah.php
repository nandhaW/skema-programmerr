<?php
/**
 * File: tambah.php
 * 
 * Halaman untuk menambah menu baru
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

// ARRAY kategori yang tersedia
$kategori_list = [
    'Makanan Utama' => '🍚 Makanan Utama',
    'Minuman'       => '🥤 Minuman',
    'Snack'         => '🍪 Snack',
    'Dessert'       => '🍨 Dessert'
];

// PERCABANGAN: cek apakah form sudah disubmit
if (isset($_POST['simpan'])) {
    $nama     = $_POST['nama']     ?? '';
    $harga    = $_POST['harga']    ?? 0;
    $kategori = $_POST['kategori'] ?? 'Makanan Utama';

    // Validasi menggunakan Validator
    $validNama  = Validator::validasiNama($nama);
    $validHarga = Validator::validasiHarga($harga);

    if (!$validNama[0])  { $errors['nama']  = $validNama[1]; }
    if (!$validHarga[0]) { $errors['harga'] = $validHarga[1]; }

    // Jika tidak ada error, simpan ke database
    if (empty($errors)) {
        if ($service->tambah($nama, $harga, $kategori)) {
            header("Location: index.php?status=sukses");
            exit();
        } else {
            $errors['global'] = "Gagal menyimpan data ke database";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height:100vh; padding:50px 0; }
        .form-container { max-width:600px; margin:0 auto; }
        .card { border:none; border-radius:15px; box-shadow:0 10px 30px rgba(0,0,0,.2); }
        .card-header { background:linear-gradient(135deg,#667eea 0%,#764ba2 100%); color:white; padding:20px; border:none; border-radius:15px 15px 0 0 !important; }
        .btn-submit { background:linear-gradient(135deg,#667eea 0%,#764ba2 100%); color:white; padding:12px 30px; border:none; border-radius:10px; font-weight:600; transition:all .3s; }
        .btn-submit:hover { transform:translateY(-2px); box-shadow:0 5px 15px rgba(102,126,234,.4); color:white; }
        .form-control, .form-select { border-radius:10px; border:2px solid #e0e0e0; padding:12px 15px; }
        .form-control:focus, .form-select:focus { border-color:#667eea; box-shadow:0 0 0 3px rgba(102,126,234,.1); }
        .required:after { content:" *"; color:red; }
    </style>
</head>
<body>
<div class="container form-container">
    <div class="card">
        <div class="card-header">
            <h4 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Tambah Menu Baru</h4>
        </div>
        <div class="card-body p-4">
            <?php if (isset($errors['global'])): ?>
                <div class="alert alert-danger"><?= $errors['global'] ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-4">
                    <label class="form-label fw-bold required">Nama Menu</label>
                    <input type="text" class="form-control <?= isset($errors['nama']) ? 'is-invalid' : '' ?>"
                           name="nama" value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>"
                           placeholder="Contoh: Nasi Goreng Spesial">
                    <?php if (isset($errors['nama'])): ?>
                        <div class="invalid-feedback"><?= $errors['nama'] ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold required">Harga (Rp)</label>
                    <input type="number" class="form-control <?= isset($errors['harga']) ? 'is-invalid' : '' ?>"
                           name="harga" value="<?= $_POST['harga'] ?? '' ?>" placeholder="25000">
                    <?php if (isset($errors['harga'])): ?>
                        <div class="invalid-feedback"><?= $errors['harga'] ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Kategori</label>
                    <select name="kategori" class="form-select">
                        <?php
                        // PERULANGAN foreach untuk menampilkan opsi dari array $kategori_list
                        foreach ($kategori_list as $key => $label):
                        ?>
                        <option value="<?= $key ?>" <?= ($_POST['kategori'] ?? '') == $key ? 'selected' : '' ?>>
                            <?= $label ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="d-flex gap-3">
                    <button type="submit" name="simpan" class="btn btn-submit flex-grow-1">
                        <i class="fas fa-save me-2"></i>Simpan Menu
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
