<?php
/**
 * File: index.php
 * 
 * Halaman utama menampilkan daftar menu makanan
 */

// Memuat semua file yang diperlukan
require_once 'config/Database.php';
require_once 'interfaces/MenuInterface.php';
require_once 'models/Menu.php';
require_once 'models/MenuSpesial.php';
require_once 'services/MenuService.php';
require_once 'helpers/Validator.php';

use Services\MenuService;

// Membuat objek service
$service = new MenuService();

// ARRAY kategori yang tersedia
$kategori_list = array(
    'Makanan Utama' => '🍚 Makanan Utama',
    'Minuman'       => '🥤 Minuman',
    'Snack'         => '🍪 Snack',
    'Dessert'       => '🍨 Dessert'
);

// Mengambil semua data menu dari database
$data      = $service->tampil();
$statistik = $service->getStatistik();

// PERCABANGAN untuk fitur pencarian
$hasilPencarian = null;
if (isset($_GET['cari']) && !empty($_GET['cari'])) {
    $hasilPencarian = $service->cari($_GET['cari']);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🍽️ Manajemen Menu Makanan</title>

    <!-- EXTERNAL LIBRARY: Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- EXTERNAL LIBRARY: Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 30px 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            margin-bottom: 25px;
        }
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border: none;
            border-radius: 15px 15px 0 0 !important;
        }
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        .stat-card:hover { transform: translateY(-5px); }
        .stat-card i { font-size: 2.5em; margin-bottom: 10px; }
        .stat-card .jumlah { font-size: 2em; font-weight: bold; color: #667eea; }
        .badge-makananutama { background:#ff6b6b; color:white; padding:5px 10px; border-radius:20px; font-size:.85em; }
        .badge-minuman      { background:#4ecdc4; color:white; padding:5px 10px; border-radius:20px; font-size:.85em; }
        .badge-snack        { background:#ffe66d; color:#333;  padding:5px 10px; border-radius:20px; font-size:.85em; }
        .badge-dessert      { background:#ff9ff3; color:#333;  padding:5px 10px; border-radius:20px; font-size:.85em; }
        .search-box { position: relative; }
        .search-box i { position:absolute; left:15px; top:50%; transform:translateY(-50%); color:#999; }
        .search-box input { padding-left:45px; border-radius:25px; border:2px solid #e0e0e0; }
        .search-box input:focus { border-color:#667eea; box-shadow:0 0 0 3px rgba(102,126,234,.1); }
        .table thead th { background:#f8f9fa; font-weight:600; color:#495057; }
        .table td { vertical-align:middle; }
        .action-buttons .btn { padding:5px 10px; margin:0 2px; border-radius:8px; }
    </style>
</head>
<body>
<div class="container" style="max-width:1100px;">

    <!-- Header -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><i class="fas fa-utensils me-2"></i>Manajemen Menu Makanan</h4>
            <a href="tambah.php" class="btn btn-light fw-bold">
                <i class="fas fa-plus me-1"></i> Tambah Menu
            </a>
        </div>
    </div>

    <!-- Notifikasi status -->
    <?php if (isset($_GET['status'])): ?>
        <?php
        // PERCABANGAN if..elseif untuk notifikasi
        $alertClass = 'info'; $alertMsg = '';
        if ($_GET['status'] == 'sukses') { $alertClass = 'success'; $alertMsg = '<i class="fas fa-check-circle me-2"></i>Data berhasil disimpan!'; }
        elseif ($_GET['status'] == 'update') { $alertClass = 'info';    $alertMsg = '<i class="fas fa-edit me-2"></i>Data berhasil diupdate!'; }
        elseif ($_GET['status'] == 'hapus')  { $alertClass = 'warning'; $alertMsg = '<i class="fas fa-trash me-2"></i>Data berhasil dihapus!'; }
        elseif ($_GET['status'] == 'error')  { $alertClass = 'danger';  $alertMsg = '<i class="fas fa-exclamation-circle me-2"></i>Terjadi kesalahan!'; }
        ?>
        <div class="alert alert-<?= $alertClass ?> alert-dismissible fade show" style="border-radius:10px; border:none;">
            <?= $alertMsg ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Statistik per Kategori -->
    <div class="row mb-4">
        <?php
        $warna = ['#ff6b6b','#4ecdc4','#ffe66d','#ff9ff3'];
        $icons = ['fa-utensils','fa-coffee','fa-cookie','fa-ice-cream'];
        $no = 0;
        // PERULANGAN foreach untuk menampilkan statistik dari array $kategori_list
        foreach ($kategori_list as $key => $label):
        ?>
        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <i class="fas <?= $icons[$no] ?>" style="color:<?= $warna[$no] ?>"></i>
                <div class="jumlah"><?= $statistik[$key] ?? 0 ?></div>
                <div class="text-muted small"><?= $label ?></div>
            </div>
        </div>
        <?php $no++; endforeach; ?>
    </div>

    <!-- Pencarian -->
    <div class="card">
        <div class="card-body">
            <form method="GET" action="" class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" name="cari" class="form-control form-control-lg"
                       placeholder="Cari nama menu..." value="<?= htmlspecialchars($_GET['cari'] ?? '') ?>">
            </form>
        </div>
    </div>

    <!-- Tabel Data Menu -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Menu</th>
                            <th>Harga</th>
                            <th>Kategori</th>
                            <th>Harga Tampil (Polymorphism)</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    // PERCABANGAN: tampilkan hasil pencarian atau semua data
                    if ($hasilPencarian !== null):
                        if (count($hasilPencarian) > 0):
                            $no = 1;
                            foreach ($hasilPencarian as $row):
                    ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['nama_makanan']) ?></td>
                            <td>Rp <?= number_format($row['harga'],0,',','.') ?></td>
                            <td><span class="badge-<?= strtolower(str_replace(' ','',$row['kategori'])) ?>"><?= $kategori_list[$row['kategori']] ?? $row['kategori'] ?></span></td>
                            <td>-</td>
                            <td class="action-buttons">
                                <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                                <a href="hapus.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus menu ini?')"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php
                            endforeach;
                        else:
                    ?>
                        <tr><td colspan="6" class="text-center py-4 text-muted"><i class="fas fa-search fa-2x mb-2 d-block"></i>Menu tidak ditemukan</td></tr>
                    <?php
                        endif;
                    else:
                        // PERULANGAN foreach untuk menampilkan semua data menu
                        if (count($data) > 0):
                            $no = 1;
                            foreach ($data as $item):
                    ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td>
                                <?= htmlspecialchars($item['nama']) ?>
                                <?php if (method_exists($item['object'],'isRekomendasi') && $item['object']->isRekomendasi()): ?>
                                    <span class="badge bg-warning text-dark">⭐ Rekomendasi</span>
                                <?php endif; ?>
                            </td>
                            <td>Rp <?= number_format($item['harga'],0,',','.') ?></td>
                            <td><span class="badge-<?= strtolower(str_replace(' ','',$item['kategori'])) ?>"><?= $kategori_list[$item['kategori']] ?></span></td>
                            <td><?= $item['object']->formatHarga() ?></td>  <!-- POLYMORPHISM -->
                            <td class="action-buttons">
                                <a href="edit.php?id=<?= $item['id'] ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                                <a href="hapus.php?id=<?= $item['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus menu ini?')"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php
                            endforeach;
                        else:
                    ?>
                        <tr><td colspan="6" class="text-center py-4 text-muted"><i class="fas fa-utensils fa-2x mb-2 d-block"></i>Belum ada menu. <a href="tambah.php">Tambah sekarang</a></td></tr>
                    <?php endif; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
