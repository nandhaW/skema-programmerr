<?php
/**
 * File: MenuService.php
 * Package: Services
 * 
 * Class ini mengimplementasikan MenuInterface
 * dan mewarisi logika koneksi dari Database (via getInstance)
 */

namespace Services;

use Config\Database;
use Interfaces\MenuInterface;
use Models\Menu;
use Models\MenuSpesial;
use Helpers\Validator;

class MenuService implements MenuInterface
{
    // Property private untuk menyimpan koneksi
    private $conn;

    /**
     * Constructor - menginisialisasi koneksi database
     */
    public function __construct()
    {
        $db = Database::getInstance();
        $this->conn = $db->getConnection();
    }

    /**
     * Implementasi method tambah dari MenuInterface
     * Menyimpan data menu baru ke database
     */
    public function tambah($nama, $harga, $kategori)
    {
        // Validasi data menggunakan Validator
        $validNama  = Validator::validasiNama($nama);
        $validHarga = Validator::validasiHarga($harga);

        if (!$validNama[0] || !$validHarga[0]) {
            return false;
        }

        // Sanitasi input sebelum disimpan
        $nama = Validator::sanitasi($nama);

        // Prepared statement untuk keamanan (mencegah SQL injection)
        $query = "INSERT INTO menu (nama_makanan, harga, kategori) VALUES (?, ?, ?)";
        $stmt  = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "sis", $nama, $harga, $kategori);

        return mysqli_stmt_execute($stmt);
    }

    /**
     * Implementasi method tampil dari MenuInterface
     * Mengambil semua data menu dengan polymorphism
     */
    public function tampil()
    {
        $query = "SELECT * FROM menu ORDER BY
                  CASE kategori
                      WHEN 'Makanan Utama' THEN 1
                      WHEN 'Minuman'       THEN 2
                      WHEN 'Snack'         THEN 3
                      WHEN 'Dessert'       THEN 4
                  END, nama_makanan ASC";

        $result = mysqli_query($this->conn, $query);

        // PENGGUNAAN ARRAY untuk menampung hasil query
        $menus = [];

        while ($row = mysqli_fetch_assoc($result)) {
            // POLYMORPHISM: buat object berbeda tergantung harga
            if ($row['harga'] > 20000) {
                // Menu mahal → pakai MenuSpesial
                $menu = new MenuSpesial(
                    $row['id'],
                    $row['nama_makanan'],
                    $row['harga'],
                    $row['kategori']
                );
                $menu->setRekomendasi(true);
                $menu->setDiskon(10); // Diskon 10% untuk menu harga > 20rb
            } else {
                // Menu biasa → pakai Menu
                $menu = new Menu(
                    $row['id'],
                    $row['nama_makanan'],
                    $row['harga'],
                    $row['kategori']
                );
            }

            // Simpan ke array dengan object-nya sekalian
            $menus[] = [
                'id'       => $row['id'],
                'nama'     => $row['nama_makanan'],
                'harga'    => $row['harga'],
                'kategori' => $row['kategori'],
                'object'   => $menu
            ];
        }

        return $menus;
    }

    /**
     * Implementasi method update dari MenuInterface
     */
    public function update($id, $nama, $harga)
    {
        if (!Validator::validasiId($id)) {
            return false;
        }

        $validNama  = Validator::validasiNama($nama);
        $validHarga = Validator::validasiHarga($harga);

        if (!$validNama[0] || !$validHarga[0]) {
            return false;
        }

        $nama = Validator::sanitasi($nama);

        $query = "UPDATE menu SET nama_makanan=?, harga=? WHERE id=?";
        $stmt  = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "sii", $nama, $harga, $id);

        return mysqli_stmt_execute($stmt);
    }

    /**
     * Implementasi method hapus dari MenuInterface
     */
    public function hapus($id)
    {
        if (!Validator::validasiId($id)) {
            return false;
        }

        $query = "DELETE FROM menu WHERE id=?";
        $stmt  = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $id);

        return mysqli_stmt_execute($stmt);
    }

    /**
     * Implementasi method cari dari MenuInterface
     */
    public function cari($keyword)
    {
        $keyword = Validator::sanitasi($keyword);
        $keyword = "%{$keyword}%";

        $query = "SELECT * FROM menu WHERE nama_makanan LIKE ? ORDER BY nama_makanan ASC";
        $stmt  = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "s", $keyword);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        $menus = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $menus[] = $row;
        }

        return $menus;
    }

    /**
     * Method tambahan: ambil satu data berdasarkan ID
     */
    public function getById($id)
    {
        if (!Validator::validasiId($id)) {
            return null;
        }

        $query = "SELECT * FROM menu WHERE id=?";
        $stmt  = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        return mysqli_fetch_assoc($result);
    }

    /**
     * Method tambahan: statistik jumlah menu per kategori
     */
    public function getStatistik()
    {
        $query  = "SELECT kategori, COUNT(*) as jumlah FROM menu GROUP BY kategori";
        $result = mysqli_query($this->conn, $query);

        $statistik = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $statistik[$row['kategori']] = $row['jumlah'];
        }

        return $statistik;
    }
}
?>
