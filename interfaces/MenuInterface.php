<?php
/**
 * File: MenuInterface.php
 * Package: Interfaces
 * 
 * Interface untuk mendefinisikan kontrak operasi CRUD menu
 */

namespace Interfaces;

interface MenuInterface
{
    /**
     * Menambah menu baru
     * @param string $nama
     * @param int    $harga
     * @param string $kategori
     * @return bool
     */
    public function tambah($nama, $harga, $kategori);

    /**
     * Menampilkan semua menu
     * @return array
     */
    public function tampil();

    /**
     * Mengupdate data menu
     * @param int    $id
     * @param string $nama
     * @param int    $harga
     * @return bool
     */
    public function update($id, $nama, $harga);

    /**
     * Menghapus menu berdasarkan ID
     * @param int $id
     * @return bool
     */
    public function hapus($id);

    /**
     * Mencari menu berdasarkan keyword
     * @param string $keyword
     * @return array
     */
    public function cari($keyword);
}
?>
