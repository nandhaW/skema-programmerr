<?php
/**
 * File: hapus.php
 * 
 * Proses menghapus data menu berdasarkan ID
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

// PERCABANGAN: cek apakah ID valid sebelum menghapus
if (isset($_GET['id']) && Validator::validasiId($_GET['id'])) {
    $id = $_GET['id'];
    $service->hapus($id);
    header("Location: index.php?status=hapus");
} else {
    header("Location: index.php?status=error");
}
exit();
?>
