<?php
/**
 * File: Database.php
 * Package: Config
 * 
 * Class untuk koneksi database dengan pattern Singleton
 */

namespace Config;

class Database
{
    // Properties private untuk menyimpan konfigurasi database
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $db   = "db_menu_makanan";

    // Singleton instance
    private static $instance = null;
    private $connection;

    /**
     * Constructor private (Singleton pattern)
     * Tidak bisa dipanggil langsung dari luar class
     */
    private function __construct()
    {
        $this->connection = mysqli_connect(
            $this->host,
            $this->user,
            $this->pass,
            $this->db
        );

        if (!$this->connection) {
            die("Koneksi database gagal: " . mysqli_connect_error());
        }

        mysqli_set_charset($this->connection, "utf8mb4");
    }

    /**
     * Mendapatkan satu-satunya instance database (Singleton)
     * @return Database
     */
    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    /**
     * Mendapatkan koneksi database
     * @return mysqli
     */
    public function getConnection()
    {
        return $this->connection;
    }
}
?>
