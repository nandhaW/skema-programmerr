<?php
/**
 * File: Validator.php
 * Package: Helpers
 * 
 * Class untuk validasi dan sanitasi input pengguna
 */

namespace Helpers;

class Validator
{
    /**
     * Validasi nama makanan
     * @param  string $nama
     * @return array  [bool $valid, string $pesan]
     */
    public static function validasiNama($nama)
    {
        // Percabangan if..else untuk pengecekan bertahap
        if (empty($nama)) {
            return [false, "Nama makanan tidak boleh kosong"];
        }

        if (strlen($nama) < 3) {
            return [false, "Nama makanan minimal 3 karakter"];
        }

        if (strlen($nama) > 100) {
            return [false, "Nama makanan maksimal 100 karakter"];
        }

        return [true, ""];
    }

    /**
     * Validasi harga
     * @param  mixed $harga
     * @return array [bool $valid, string $pesan]
     */
    public static function validasiHarga($harga)
    {
        if (!is_numeric($harga)) {
            return [false, "Harga harus berupa angka"];
        }

        if ($harga <= 0) {
            return [false, "Harga harus lebih dari 0"];
        }

        if ($harga > 10000000) {
            return [false, "Harga terlalu besar (maks 10 juta)"];
        }

        return [true, ""];
    }

    /**
     * Validasi ID
     * @param  mixed $id
     * @return bool
     */
    public static function validasiId($id)
    {
        return is_numeric($id) && $id > 0;
    }

    /**
     * Sanitasi input untuk mencegah XSS
     * @param  string $data
     * @return string
     */
    public static function sanitasi($data)
    {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }
}
?>
