<?php

require_once __DIR__ . '/Person.php';

class Mahasiswa extends Person
{
    // Class Constants
    public const MIN_IPK = 0.00;
    public const MAX_IPK = 4.00;

    // Encapsulation: private properties
    private $jurusan;
    private $ipk;

    // Constructor memanggil parent::__construct
    public function __construct($nim, $nama, $jurusan, $ipk)
    {
        parent::__construct($nim, $nama);
        $this->jurusan = $jurusan;
        $this->setIpk($ipk);
    }

    // Getter & Setter
    public function getJurusan()
    {
        return $this->jurusan;
    }

    public function setJurusan($jurusan)
    {
        if (!empty(trim($jurusan))) {
            $this->jurusan = $jurusan;
        }
    }

    public function getIpk()
    {
        return $this->ipk;
    }

    public function setIpk($ipk)
    {
        if ($ipk >= self::MIN_IPK && $ipk <= self::MAX_IPK) {
            $this->ipk = (float) $ipk;
        } else {
            throw new Exception("IPK harus bernilai antara " . self::MIN_IPK . " hingga " . self::MAX_IPK);
        }
    }

    // Implementasi Abstract Method & Polymorphism
    public function getRole()
    {
        return "Mahasiswa Aktif";
    }

    // Method Overriding
    public function getInfo()
    {
        return "[{$this->getRole()}] NIM: {$this->id} | Nama: {$this->nama} | Jurusan: {$this->jurusan} | IPK: " . number_format($this->ipk, 2);
    }

    // Destructor: otomatis berjalan saat object dihapus dari memori
    public function __destruct()
    {
        echo "[DESTRUCTOR] Objek Mahasiswa '{$this->nama}' ({$this->id}) dibersihkan dari memori." . PHP_EOL;
    }
}
