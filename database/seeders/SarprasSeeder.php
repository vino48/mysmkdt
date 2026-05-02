<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\AssetCategory;
use App\Models\AssetLoan;
use App\Models\AssetMaintenance;
use App\Models\Procurement;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class SarprasSeeder extends Seeder
{
    public function run(): void
    {
        // Kategori Aset
        $categories = [
            ['kode' => 'ELK', 'nama_kategori' => 'Elektronik', 'deskripsi' => 'Perangkat elektronik dan komputer'],
            ['kode' => 'MBL', 'nama_kategori' => 'Meubelair', 'deskripsi' => 'Meja, kursi, lemari'],
            ['kode' => 'LAB', 'nama_kategori' => 'Peralatan Lab', 'deskripsi' => 'Alat praktikum laboratorium'],
            ['kode' => 'OLR', 'nama_kategori' => 'Olahraga', 'deskripsi' => 'Peralatan olahraga'],
            ['kode' => 'KTR', 'nama_kategori' => 'Perkantoran', 'deskripsi' => 'Peralatan kantor dan ATK'],
            ['kode' => 'KND', 'nama_kategori' => 'Kendaraan', 'deskripsi' => 'Kendaraan dinas'],
        ];

        foreach ($categories as $cat) {
            AssetCategory::firstOrCreate(['kode' => $cat['kode']], $cat);
        }

        // Aset
        $elk = AssetCategory::where('kode', 'ELK')->first();
        $mbl = AssetCategory::where('kode', 'MBL')->first();
        $lab = AssetCategory::where('kode', 'LAB')->first();

        $assets = [
            ['kode_aset' => 'ELK-001', 'nama_aset' => 'Komputer Desktop', 'category_id' => $elk->id, 'merk' => 'Lenovo', 'tipe' => 'ThinkCentre M70', 'tahun_perolehan' => 2023, 'sumber_dana' => 'BOS', 'harga_perolehan' => 8500000, 'jumlah' => 30, 'satuan' => 'unit', 'lokasi' => 'Lab TKJ 1', 'kondisi' => 'baik'],
            ['kode_aset' => 'ELK-002', 'nama_aset' => 'Proyektor', 'category_id' => $elk->id, 'merk' => 'Epson', 'tipe' => 'EB-X51', 'tahun_perolehan' => 2022, 'sumber_dana' => 'APBN', 'harga_perolehan' => 7200000, 'jumlah' => 15, 'satuan' => 'unit', 'lokasi' => 'Ruang Kelas', 'kondisi' => 'baik'],
            ['kode_aset' => 'ELK-003', 'nama_aset' => 'Printer Laser', 'category_id' => $elk->id, 'merk' => 'HP', 'tipe' => 'LaserJet Pro M404', 'tahun_perolehan' => 2024, 'sumber_dana' => 'BOS', 'harga_perolehan' => 3500000, 'jumlah' => 5, 'satuan' => 'unit', 'lokasi' => 'Ruang TU', 'kondisi' => 'baik'],
            ['kode_aset' => 'ELK-004', 'nama_aset' => 'Router Mikrotik', 'category_id' => $elk->id, 'merk' => 'Mikrotik', 'tipe' => 'RB750Gr3', 'tahun_perolehan' => 2023, 'sumber_dana' => 'BOS', 'harga_perolehan' => 1200000, 'jumlah' => 10, 'satuan' => 'unit', 'lokasi' => 'Lab TKJ 2', 'kondisi' => 'baik'],
            ['kode_aset' => 'ELK-005', 'nama_aset' => 'Laptop Guru', 'category_id' => $elk->id, 'merk' => 'ASUS', 'tipe' => 'VivoBook 14', 'tahun_perolehan' => 2024, 'sumber_dana' => 'Komite', 'harga_perolehan' => 7000000, 'jumlah' => 5, 'satuan' => 'unit', 'lokasi' => 'Ruang Guru', 'kondisi' => 'baik', 'status' => 'dipinjam'],
            ['kode_aset' => 'MBL-001', 'nama_aset' => 'Meja Siswa', 'category_id' => $mbl->id, 'merk' => '-', 'tahun_perolehan' => 2020, 'sumber_dana' => 'APBN', 'harga_perolehan' => 450000, 'jumlah' => 500, 'satuan' => 'unit', 'lokasi' => 'Ruang Kelas', 'kondisi' => 'baik'],
            ['kode_aset' => 'MBL-002', 'nama_aset' => 'Kursi Siswa', 'category_id' => $mbl->id, 'merk' => '-', 'tahun_perolehan' => 2020, 'sumber_dana' => 'APBN', 'harga_perolehan' => 350000, 'jumlah' => 500, 'satuan' => 'unit', 'lokasi' => 'Ruang Kelas', 'kondisi' => 'baik'],
            ['kode_aset' => 'MBL-003', 'nama_aset' => 'Lemari Arsip', 'category_id' => $mbl->id, 'merk' => 'Brother', 'tahun_perolehan' => 2021, 'sumber_dana' => 'BOS', 'harga_perolehan' => 2500000, 'jumlah' => 10, 'satuan' => 'unit', 'lokasi' => 'Ruang TU', 'kondisi' => 'rusak_ringan'],
            ['kode_aset' => 'LAB-001', 'nama_aset' => 'Oscilloscope Digital', 'category_id' => $lab->id, 'merk' => 'Hantek', 'tipe' => 'DSO5102P', 'tahun_perolehan' => 2022, 'sumber_dana' => 'APBN', 'harga_perolehan' => 4500000, 'jumlah' => 5, 'satuan' => 'unit', 'lokasi' => 'Lab Elektronika', 'kondisi' => 'baik'],
            ['kode_aset' => 'LAB-002', 'nama_aset' => 'Multimeter Digital', 'category_id' => $lab->id, 'merk' => 'Sanwa', 'tipe' => 'CD800a', 'tahun_perolehan' => 2023, 'sumber_dana' => 'BOS', 'harga_perolehan' => 850000, 'jumlah' => 20, 'satuan' => 'unit', 'lokasi' => 'Lab Elektronika', 'kondisi' => 'baik'],
        ];

        foreach ($assets as $a) {
            Asset::firstOrCreate(['kode_aset' => $a['kode_aset']], $a);
        }

        // Peminjaman
        $user = User::first();
        $laptop = Asset::where('kode_aset', 'ELK-005')->first();
        if ($laptop) {
            AssetLoan::firstOrCreate(
                ['asset_id' => $laptop->id, 'borrower_id' => $user->id, 'status' => 'dipinjam'],
                [
                    'jumlah' => 1,
                    'tanggal_pinjam' => Carbon::now()->subDays(5),
                    'tanggal_kembali_rencana' => Carbon::now()->addDays(25),
                    'keperluan' => 'Persiapan materi pembelajaran daring',
                ]
            );
        }

        // Maintenance
        $lemari = Asset::where('kode_aset', 'MBL-003')->first();
        if ($lemari) {
            AssetMaintenance::firstOrCreate(
                ['asset_id' => $lemari->id, 'deskripsi_kerusakan' => 'Engsel pintu lemari patah'],
                [
                    'tanggal_lapor' => Carbon::now()->subDays(3),
                    'jenis' => 'perbaikan',
                    'status' => 'pending',
                    'reported_by' => $user->id,
                ]
            );
        }

        // Pengadaan
        Procurement::firstOrCreate(
            ['nama_barang' => 'Switch Managed 24 Port'],
            [
                'nomor_pengajuan' => 'PRC/0001/' . now()->format('m/Y'),
                'jumlah' => 3,
                'satuan' => 'unit',
                'estimasi_harga' => 4500000,
                'sumber_dana' => 'BOS',
                'prioritas' => 'tinggi',
                'status' => 'diajukan',
                'alasan' => 'Kebutuhan upgrade jaringan Lab TKJ untuk mendukung praktikum VLAN dan routing',
                'requested_by' => $user->id,
                'tanggal_pengajuan' => Carbon::now()->subDays(2),
            ]
        );

        Procurement::firstOrCreate(
            ['nama_barang' => 'UPS 1200VA'],
            [
                'nomor_pengajuan' => 'PRC/0002/' . now()->format('m/Y'),
                'jumlah' => 10,
                'satuan' => 'unit',
                'estimasi_harga' => 1500000,
                'sumber_dana' => 'BOS',
                'prioritas' => 'sedang',
                'status' => 'disetujui',
                'alasan' => 'Proteksi komputer lab dari listrik padam',
                'requested_by' => $user->id,
                'approved_by' => $user->id,
                'tanggal_pengajuan' => Carbon::now()->subDays(10),
                'tanggal_approval' => Carbon::now()->subDays(7),
            ]
        );

        $this->command->info('✅ Sarpras data seeded successfully!');
    }
}
