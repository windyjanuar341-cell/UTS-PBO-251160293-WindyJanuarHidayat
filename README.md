# UTS Pemrograman Berorientasi Objek (PBO) - CRUD PHP CLI

## Identitas Mahasiswa
* **Nama** : Windy Januar Hidayat
* **NIM** : 251160293
* **Kelas** : KS2025-1
* **Dosen Pengampu** : Ahfi Fauka Pranata
* **Institusi** : STMIK Mardira Indonesia

## Penerapan Konsep OOP dalam Proyek
1. **Class & Object**: Implementasi pada `Person`, `Mahasiswa`, dan `MahasiswaManager`.
2. **Constructor & Destructor**: Inisialisasi objek via `__construct()` dan pembersihan memori otomatis saat data dihapus (`delete`) via `__destruct()`.
3. **Encapsulation & Getter/Setter**: Penggunaan access modifier `public`, `protected`, dan `private` dengan validasi nilai IPK (`0.00 - 4.00`).
4. **Class Constant (`const`)**: Deklarasi konstanta `KAMPUS`, `MIN_IPK`, dan `MAX_IPK`.
5. **Static Property & Method**: Pencatatan otomatis jumlah transaksi CRUD via `MahasiswaManager::getTotalOperasi()`.
6. **Inheritance (`extends`)**: Class `Mahasiswa` mewarisi properti dan method dari class `Person`.
7. **Abstract Class (`abstract`)**: `Person` mendefinisikan kerangka dasar dan abstract method `getRole()` serta `getInfo()`.
8. **Interface (`implements`)**: `CrudInterface` mewajibkan implementasi kontrak method `create`, `readAll`, `readById`, `update`, dan `delete`.
9. **Polymorphism & Method Overriding**: Penimpaan method `getInfo()` dan `getRole()` pada class `Mahasiswa`.

## Cara Menjalankan Program (Terminal / CMD)
```bash
php index.php
```