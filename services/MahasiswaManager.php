<?php

require_once __DIR__ . '/../interfaces/CrudInterface.php';
require_once __DIR__ . '/../models/Mahasiswa.php';

class MahasiswaManager implements CrudInterface
{
    // Encapsulation: penyimpanan data bersifat private
    private $daftarMahasiswa = [];

    // Static Property untuk mencatat jumlah aktivitas CRUD
    private static $totalOperasi = 0;

    // Static Method
    public static function getTotalOperasi()
    {
        return self::$totalOperasi;
    }

    // CREATE
    public function create($mahasiswa)
    {
        if (!$mahasiswa instanceof Mahasiswa) {
            echo "[GAGAL] Data harus berupa objek dari class Mahasiswa." . PHP_EOL;
            return false;
        }

        $nim = $mahasiswa->getId();
        if (isset($this->daftarMahasiswa[$nim])) {
            echo "[GAGAL] Mahasiswa dengan NIM {$nim} sudah terdaftar." . PHP_EOL;
            return false;
        }

        $this->daftarMahasiswa[$nim] = $mahasiswa;
        self::$totalOperasi++;
        echo "[CREATE] Berhasil menambahkan: {$mahasiswa->getNama()} (NIM: {$nim})" . PHP_EOL;
        return true;
    }

    // READ ALL
    public function readAll()
    {
        self::$totalOperasi++;
        echo PHP_EOL . "=== DAFTAR MAHASISWA (" . Person::KAMPUS . ") ===" . PHP_EOL;
        if (empty($this->daftarMahasiswa)) {
            echo "Belum ada data mahasiswa." . PHP_EOL;
            return [];
        }

        $no = 1;
        foreach ($this->daftarMahasiswa as $mhs) {
            echo $no++ . ". " . $mhs->getInfo() . PHP_EOL;
        }
        echo "--------------------------------------------------------------------------------" . PHP_EOL;
        return $this->daftarMahasiswa;
    }

    // READ BY ID (NIM)
    public function readById($nim)
    {
        self::$totalOperasi++;
        if (isset($this->daftarMahasiswa[$nim])) {
            return $this->daftarMahasiswa[$nim];
        }
        return null;
    }

    // UPDATE
    public function update($nim, $dataBaru)
    {
        if (!isset($this->daftarMahasiswa[$nim])) {
            echo "[GAGAL] Data dengan NIM {$nim} tidak ditemukan." . PHP_EOL;
            return false;
        }

        $mhs = $this->daftarMahasiswa[$nim];

        if (isset($dataBaru['nama'])) {
            $mhs->setNama($dataBaru['nama']);
        }
        if (isset($dataBaru['jurusan'])) {
            $mhs->setJurusan($dataBaru['jurusan']);
        }
        if (isset($dataBaru['ipk'])) {
            $mhs->setIpk($dataBaru['ipk']);
        }

        self::$totalOperasi++;
        echo "[UPDATE] Berhasil memperbarui data NIM {$nim}." . PHP_EOL;
        return true;
    }

    // DELETE
    public function delete($nim)
    {
        if (!isset($this->daftarMahasiswa[$nim])) {
            echo "[GAGAL] Data dengan NIM {$nim} tidak ditemukan." . PHP_EOL;
            return false;
        }

        $nama = $this->daftarMahasiswa[$nim]->getNama();
        unset($this->daftarMahasiswa[$nim]); // Memicu __destruct() pada objek Mahasiswa
        self::$totalOperasi++;
        echo "[DELETE] Data mahasiswa '{$nama}' (NIM: {$nim}) telah dihapus." . PHP_EOL;
        return true;
    }
}
