<?php
/**
 * File: MenuSpesial.php
 * Package: Models
 * 
 * Class MenuSpesial mewarisi class Menu (INHERITANCE)
 * dan meng-override method formatHarga (POLYMORPHISM)
 */

namespace Models;

class MenuSpesial extends Menu
{
    // Properties tambahan khusus MenuSpesial
    private $diskon      = 0;
    private $rekomendasi = false;

    /**
     * Setter untuk diskon
     * @param int $diskon - persentase diskon
     */
    public function setDiskon($diskon)
    {
        $this->diskon = $diskon;
    }

    /**
     * Setter untuk status rekomendasi
     * @param bool $status
     */
    public function setRekomendasi($status)
    {
        $this->rekomendasi = $status;
    }

    /**
     * Getter untuk status rekomendasi
     * @return bool
     */
    public function isRekomendasi()
    {
        return $this->rekomendasi;
    }

    /**
     * OVERRIDING (POLYMORPHISM)
     * Method formatHarga di-override dengan tampilan berbeda dari parent
     * @return string
     */
    public function formatHarga()
    {
        // Panggil method parent untuk mendapatkan format harga asli
        $hargaAsli = parent::formatHarga();

        if ($this->diskon > 0) {
            // Hitung harga setelah diskon
            $hargaDiskon = $this->harga - ($this->harga * $this->diskon / 100);
            return "Rp " . number_format($hargaDiskon, 0, ',', '.') .
                   " <span class='badge bg-danger'>Diskon {$this->diskon}%</span>";
        }

        return $hargaAsli . ($this->rekomendasi
            ? " <span class='badge bg-warning text-dark'>⭐ Rekomendasi</span>"
            : "");
    }
}
?>
