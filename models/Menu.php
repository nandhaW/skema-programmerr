<?php
/**
 * File: Menu.php
 * Package: Models
 * 
 * Class dasar untuk menu makanan (BASE CLASS)
 * Memiliki properties dengan hak akses dan method dasar
 */

namespace Models;

class Menu
{
    // Properties protected agar bisa diakses oleh class turunan
    protected $id;
    protected $nama;
    protected $harga;
    protected $kategori;

    /**
     * Constructor untuk menginisialisasi properti menu
     */
    public function __construct($id = null, $nama = null, $harga = null, $kategori = null)
    {
        $this->id       = $id;
        $this->nama     = $nama;
        $this->harga    = $harga;
        $this->kategori = $kategori;
    }

    // =====================================================
    // GETTER METHODS
    // =====================================================

    public function getId()       { return $this->id; }
    public function getNama()     { return $this->nama; }
    public function getHarga()    { return $this->harga; }
    public function getKategori() { return $this->kategori; }

    /**
     * Method untuk format harga ke Rupiah
     * Method ini akan di-override oleh class turunan (POLYMORPHISM)
     * @return string
     */
    public function formatHarga()
    {
        return "Rp " . number_format($this->harga, 0, ',', '.');
    }

    /**
     * Magic method __call untuk simulasi OVERLOADING
     * Menangani pemanggilan method yang tidak ada
     */
    public function __call($name, $arguments)
    {
        // Overloading method terapkanDiskon
        if ($name == 'terapkanDiskon') {
            if (count($arguments) == 1) {
                // Diskon dalam persen
                $diskon = $arguments[0];
                $this->harga = $this->harga - ($this->harga * $diskon / 100);
                return $this->harga;
            } elseif (count($arguments) == 2) {
                // Diskon nominal tetap
                $diskon = $arguments[0];
                $this->harga = $this->harga - $diskon;
                return $this->harga;
            }
        }
        return null;
    }
}
?>
