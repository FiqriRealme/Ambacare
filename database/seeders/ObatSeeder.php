<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Obat;

class ObatSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['kode' => 'OBT-001', 'nama' => 'Paracetamol', 'kategori' => 'Analgetik', 'stok' => 100, 'tgl_kadaluarsa' => '2026-01-01'],
            ['kode' => 'OBT-002', 'nama' => 'Amoxicillin', 'kategori' => 'Antibiotik', 'stok' => 50, 'tgl_kadaluarsa' => '2025-12-15'],
            ['kode' => 'OBT-003', 'nama' => 'Cough Syrup', 'kategori' => 'Obat Batuk', 'stok' => 30, 'tgl_kadaluarsa' => '2025-11-20'],
            ['kode' => 'OBT-004', 'nama' => 'Antasida', 'kategori' => 'Obat Lambung', 'stok' => 80, 'tgl_kadaluarsa' => '2026-02-10'],
            ['kode' => 'OBT-005', 'nama' => 'Cetirizine', 'kategori' => 'Antihistamin', 'stok' => 45, 'tgl_kadaluarsa' => '2025-10-05'],
            ['kode' => 'OBT-006', 'nama' => 'Dexamethasone', 'kategori' => 'Kortikosteroid', 'stok' => 20, 'tgl_kadaluarsa' => '2025-09-30'],
            ['kode' => 'OBT-007', 'nama' => 'Ibuprofen', 'kategori' => 'Analgetik', 'stok' => 60, 'tgl_kadaluarsa' => '2026-03-15'],
            ['kode' => 'OBT-008', 'nama' => 'Metformin', 'kategori' => 'Antidiabetik', 'stok' => 90, 'tgl_kadaluarsa' => '2026-05-22'],
            ['kode' => 'OBT-009', 'nama' => 'Amlodipine', 'kategori' => 'Antihipertensi', 'stok' => 75, 'tgl_kadaluarsa' => '2026-04-12'],
            ['kode' => 'OBT-010', 'nama' => 'Simvastatin', 'kategori' => 'Kolesterol', 'stok' => 40, 'tgl_kadaluarsa' => '2025-08-18'],
            ['kode' => 'OBT-011', 'nama' => 'Omeprazole', 'kategori' => 'Obat Lambung', 'stok' => 55, 'tgl_kadaluarsa' => '2026-01-25'],
            ['kode' => 'OBT-012', 'nama' => 'Salbutamol', 'kategori' => 'Asma', 'stok' => 15, 'tgl_kadaluarsa' => '2025-07-10'],
            ['kode' => 'OBT-013', 'nama' => 'Vitamin C 500mg', 'kategori' => 'Suplemen', 'stok' => 200, 'tgl_kadaluarsa' => '2027-01-01'],
            ['kode' => 'OBT-014', 'nama' => 'Asam Mefenamat', 'kategori' => 'Analgetik', 'stok' => 85, 'tgl_kadaluarsa' => '2026-06-30'],
            ['kode' => 'OBT-015', 'nama' => 'Ranitidine', 'kategori' => 'Obat Lambung', 'stok' => 35, 'tgl_kadaluarsa' => '2025-12-01'],
            ['kode' => 'OBT-016', 'nama' => 'Loperamide', 'kategori' => 'Antidiare', 'stok' => 50, 'tgl_kadaluarsa' => '2026-02-28'],
            ['kode' => 'OBT-017', 'nama' => 'Ciprofloxacin', 'kategori' => 'Antibiotik', 'stok' => 25, 'tgl_kadaluarsa' => '2025-11-11'],
            ['kode' => 'OBT-018', 'nama' => 'Lorazepam', 'kategori' => 'Psikotropika', 'stok' => 10, 'tgl_kadaluarsa' => '2025-10-20'],
            ['kode' => 'OBT-019', 'nama' => 'Oralit', 'kategori' => 'Suplemen', 'stok' => 120, 'tgl_kadaluarsa' => '2027-05-15'],
            ['kode' => 'OBT-020', 'nama' => 'Betadine', 'kategori' => 'Antiseptik', 'stok' => 40, 'tgl_kadaluarsa' => '2027-08-01'],
            ['kode' => 'OBT-021', 'nama' => 'Alprazolam', 'kategori' => 'Psikotropika', 'stok' => 5, 'tgl_kadaluarsa' => '2025-06-15'],
            ['kode' => 'OBT-022', 'nama' => 'Bisoprolol', 'kategori' => 'Antihipertensi', 'stok' => 30, 'tgl_kadaluarsa' => '2026-09-10'],
            ['kode' => 'OBT-023', 'nama' => 'Glibenclamide', 'kategori' => 'Antidiabetik', 'stok' => 65, 'tgl_kadaluarsa' => '2026-07-20'],
            ['kode' => 'OBT-024', 'nama' => 'Hydrocortisone Cream', 'kategori' => 'Obat Luar', 'stok' => 20, 'tgl_kadaluarsa' => '2025-12-31'],
            ['kode' => 'OBT-025', 'nama' => 'Neurobion', 'kategori' => 'Vitamin', 'stok' => 100, 'tgl_kadaluarsa' => '2027-03-10'],
            ['kode' => 'OBT-026', 'nama' => 'Spironolactone', 'kategori' => 'Antihipertensi', 'stok' => 25, 'tgl_kadaluarsa' => '2026-04-05'],
            ['kode' => 'OBT-027', 'nama' => 'Zinc Tablet', 'kategori' => 'Suplemen', 'stok' => 90, 'tgl_kadaluarsa' => '2027-02-14'],
            ['kode' => 'OBT-028', 'nama' => 'Gentamicin', 'kategori' => 'Antibiotik', 'stok' => 15, 'tgl_kadaluarsa' => '2025-11-30'],
            ['kode' => 'OBT-029', 'nama' => 'Diazepam', 'kategori' => 'Psikotropika', 'stok' => 8, 'tgl_kadaluarsa' => '2025-09-12'],
            ['kode' => 'OBT-030', 'nama' => 'Captopril', 'kategori' => 'Antihipertensi', 'stok' => 110, 'tgl_kadaluarsa' => '2026-12-25'],
        ];

        foreach ($data as $item) {
            // Gunakan nama kolom yang sesuai dengan migration kamu (kode_obat, nama_obat, dll)
            Obat::create([
                'kode_obat' => $item['kode'],
                'nama_obat' => $item['nama'],
                'kategori'  => $item['kategori'],
                'stok'      => $item['stok'],
                'tgl_kadaluarsa' => $item['tgl_kadaluarsa'],
            ]);
        }
    }
}