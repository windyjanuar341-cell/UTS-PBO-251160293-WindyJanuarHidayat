<?php

require_once __DIR__ . '/services/MahasiswaManager.php';

echo "================================================================================" . PHP_EOL;
echo "       PROJECT UTS PEMROGRAMAN BERORIENTASI OBJEK (CRUD CLI PHP OOP)            " . PHP_EOL;
echo "       Institusi : " . Person::KAMPUS . PHP_EOL;
echo "================================================================================" . PHP_EOL . PHP_EOL;

try {
    // Instansiasi Object Service Manager
    $manager = new MahasiswaManager();

    // 1. CREATE: Menambahkan data mahasiswa baru
    echo "--- TAHAP 1: CREATE (TAMBAH DATA) ---" . PHP_EOL;
    $mhs1 = new Mahasiswa("251160293", "Windy Januar Hidayat", "Sistem Informasi", 3.85);
    $mhs2 = new Mahasiswa("251160294", "Rizky Ramadhan", "Teknik Informatika", 3.60);
    $mhs3 = new Mahasiswa("251160295", "Nadia Putri", "Manajemen Informatika", 3.92);

    $manager->create($mhs1);
    $manager->create($mhs2);
    $manager->create($mhs3);

    // Menghapus variabel referensi lokal agar manajemen memori sepenuhnya dipegang $manager
    unset($mhs1, $mhs2, $mhs3);

    // 2. READ ALL: Menampilkan seluruh data mahasiswa
    echo PHP_EOL . "--- TAHAP 2: READ (TAMPILKAN SEMUA DATA) ---";
    $manager->readAll();

    // 3. READ BY ID: Mencari data mahasiswa berdasarkan NIM
    echo PHP_EOL . "--- TAHAP 3: READ BY NIM (PENCARIAN DATA) ---" . PHP_EOL;
    $cari = $manager->readById("251160293");
    if ($cari !== null) {
        echo "Ditemukan -> " . $cari->getInfo() . PHP_EOL;
    }
    unset($cari);

    // 4. UPDATE: Mengubah data jurusan dan IPK mahasiswa
    echo PHP_EOL . "--- TAHAP 4: UPDATE (UBAH DATA) ---" . PHP_EOL;
    $manager->update("251160294", [
        'jurusan' => 'Sistem Informasi',
        'ipk'     => 3.78
    ]);
    $manager->readAll();

    // 5. DELETE: Menghapus data mahasiswa (otomatis memicu __destruct)
    echo PHP_EOL . "--- TAHAP 5: DELETE (HAPUS DATA) ---" . PHP_EOL;
    $manager->delete("251160295");
    $manager->readAll();

    // Menampilkan statistik dari Static Method
    echo PHP_EOL . "Total operasi CRUD yang dijalankan (Static Method): " . MahasiswaManager::getTotalOperasi() . " kali." . PHP_EOL . PHP_EOL;

} catch (Exception $e) {
    echo "[ERROR VALIDASI] " . $e->getMessage() . PHP_EOL;
}

echo "--- AKHIR PROGRAM (PEMBERSIHAN MEMORI OTOMATIS) ---" . PHP_EOL;