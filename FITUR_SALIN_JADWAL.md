# 📋 Fitur Salin Jadwal dari Semester Lain

## 🎯 Tujuan
Fitur ini memudahkan sekolah yang menggunakan jadwal sama sepanjang tahun untuk menyalin jadwal dari semester ganjil ke semester genap (atau sebaliknya) tanpa perlu membuat ulang dari awal.

## 🚀 Cara Penggunaan

### Langkah 1: Buka Schedule Builder
1. Login sebagai **Waka Kurikulum** atau **Super Admin**
2. Buka menu **Akademik** → **Pembuat Jadwal**
3. Pilih **Tahun Akademik** dan **Semester** tujuan (misalnya: 2024/2025 - Semester 2)

### Langkah 2: Klik Tombol "Salin dari Semester Lain"
1. Klik tombol hijau **"Salin dari Semester Lain"** di pojok kanan atas
2. Modal akan muncul dengan opsi penyalinan

### Langkah 3: Pilih Semester Sumber
1. Pilih semester sumber dari dropdown (misalnya: 2024/2025 - Semester 1)
2. Pastikan semester sumber sudah memiliki jadwal lengkap

### Langkah 4: Salin Alokasi (Langkah Pertama)
1. Klik tombol **"Salin Alokasi"** (ungu)
2. Sistem akan menyalin semua alokasi jam mengajar dari semester sumber
3. Alokasi yang sudah ada di semester tujuan akan dilewati (tidak ditimpa)
4. Status alokasi hasil copy: **approved** (langsung disetujui)

### Langkah 5: Salin Jadwal (Langkah Kedua)
1. Setelah alokasi berhasil disalin, klik tombol **"Salin Jadwal"** (hijau)
2. Pilih opsi:
   - ✅ **Salin Semua Kelas**: Menyalin jadwal untuk semua kelas
   - ⬜ **Tidak dicentang**: Hanya menyalin jadwal kelas yang sedang dipilih
3. Sistem akan menyalin jadwal dengan mapping alokasi yang sesuai
4. Jadwal yang sudah ada di slot yang sama akan dilewati

## ⚙️ Cara Kerja Teknis

### Copy Allocations
```php
POST /akademik/schedule-builder/copy-allocations
{
    "from_academic_year_id": 1,  // Semester sumber
    "to_academic_year_id": 2     // Semester tujuan
}
```

**Proses:**
1. Ambil semua alokasi dengan status `approved` atau `active` dari semester sumber
2. Cek apakah alokasi dengan kombinasi yang sama sudah ada di semester tujuan:
   - `teacher_id` + `subject_id` + `class_room_id`
3. Jika belum ada, buat alokasi baru dengan:
   - Status: `approved` (langsung disetujui)
   - `approved_by`: user yang melakukan copy
   - `approved_at`: waktu copy
   - `notes`: "Disalin dari [Semester Sumber]"
4. Jika sudah ada, lewati (skip)

**Response:**
```json
{
    "success": true,
    "message": "15 alokasi berhasil disalin, 3 dilewati (sudah ada)",
    "copied": 15,
    "skipped": 3
}
```

### Copy Schedules
```php
POST /akademik/schedule-builder/copy-schedules
{
    "from_academic_year_id": 1,
    "to_academic_year_id": 2,
    "class_room_ids": [1, 2, 3]  // Optional: filter kelas tertentu
}
```

**Proses:**
1. Ambil semua jadwal dari semester sumber
2. Filter berdasarkan `class_room_ids` jika disediakan
3. Untuk setiap jadwal:
   - Cari alokasi yang sesuai di semester tujuan berdasarkan:
     - `teacher_id` + `subject_id` + `class_room_id`
   - Jika alokasi tidak ditemukan, skip dan catat error
   - Cek apakah slot sudah terisi di semester tujuan:
     - `class_room_id` + `time_slot_id` + `day`
   - Jika slot kosong, buat jadwal baru dengan:
     - `workload_allocation_id`: ID alokasi baru di semester tujuan
     - `time_slot_id`, `day`, `ruang_kelas`: sama dengan sumber
     - `status`: `draft`
4. Return summary: berapa jadwal berhasil disalin, berapa dilewati, dan error apa saja

**Response:**
```json
{
    "success": true,
    "message": "120 jadwal berhasil disalin, 5 dilewati",
    "copied": 120,
    "skipped": 5,
    "errors": [
        "Alokasi tidak ditemukan untuk Matematika - X TKJ 1"
    ]
}
```

## 📊 Skenario Penggunaan

### Skenario 1: Sekolah dengan Jadwal Tetap Sepanjang Tahun
**Situasi:** SMK yang menggunakan jadwal sama untuk semester 1 dan 2

**Workflow:**
1. Buat jadwal lengkap di Semester 1 (Ganjil)
2. Aktifkan Semester 2 (Genap) saat pergantian semester
3. Gunakan fitur "Salin dari Semester Lain"
4. Salin alokasi → Salin jadwal
5. Review dan sesuaikan jika ada perubahan kecil
6. Publish jadwal

**Keuntungan:**
- ⏱️ Hemat waktu setup (dari 2-3 hari menjadi 10 menit)
- ✅ Konsistensi jadwal terjaga
- 🔄 Mudah melakukan penyesuaian minor

### Skenario 2: Sekolah dengan Perubahan Kecil Antar Semester
**Situasi:** Jadwal sebagian besar sama, tapi ada beberapa guru/kelas yang berubah

**Workflow:**
1. Salin alokasi dan jadwal dari semester sebelumnya
2. Edit alokasi yang berubah (guru pengganti, kelas baru, dll)
3. Hapus jadwal lama yang tidak sesuai
4. Buat jadwal baru untuk alokasi yang diubah
5. Publish jadwal

### Skenario 3: Copy Jadwal untuk Kelas Tertentu
**Situasi:** Hanya beberapa kelas yang jadwalnya sama

**Workflow:**
1. Salin alokasi untuk semua kelas (langkah 1)
2. Pilih kelas yang ingin disalin
3. Uncheck "Salin Semua Kelas"
4. Salin jadwal untuk kelas tersebut
5. Ulangi untuk kelas lain yang diperlukan

## ⚠️ Hal yang Perlu Diperhatikan

### 1. Urutan Penyalinan
**PENTING:** Salin alokasi terlebih dahulu, baru salin jadwal!

**Alasan:**
- Jadwal memerlukan `workload_allocation_id` yang valid
- Jika alokasi belum ada di semester tujuan, jadwal tidak bisa dibuat
- Sistem akan skip jadwal yang alokasi-nya tidak ditemukan

### 2. Alokasi yang Sudah Ada
- Sistem **tidak akan menimpa** alokasi yang sudah ada
- Kombinasi `teacher_id` + `subject_id` + `class_room_id` harus unik per semester
- Jika sudah ada, alokasi akan di-skip

### 3. Jadwal yang Sudah Ada
- Sistem **tidak akan menimpa** jadwal yang sudah ada di slot yang sama
- Kombinasi `class_room_id` + `time_slot_id` + `day` harus unik per semester
- Jika slot sudah terisi, jadwal akan di-skip

### 4. Status Alokasi
- Alokasi hasil copy: **approved** (langsung disetujui)
- Jadwal hasil copy: **draft** (perlu review sebelum publish)

### 5. Mapping Alokasi
- Sistem mencari alokasi di semester tujuan berdasarkan:
  - Guru yang sama (`teacher_id`)
  - Mata pelajaran yang sama (`subject_id`)
  - Kelas yang sama (`class_room_id`)
- Jika ada perubahan guru/mapel/kelas, alokasi tidak akan ditemukan
- Solusi: Edit alokasi secara manual setelah copy

## 🔧 Troubleshooting

### Error: "Tidak ada alokasi yang bisa disalin"
**Penyebab:** Semester sumber tidak memiliki alokasi dengan status `approved` atau `active`

**Solusi:**
1. Cek semester sumber
2. Pastikan ada alokasi dengan status `approved` atau `active`
3. Jika masih draft, approve terlebih dahulu

### Error: "Alokasi tidak ditemukan untuk [Mapel] - [Kelas]"
**Penyebab:** Alokasi di semester tujuan tidak ditemukan (guru/mapel/kelas berubah)

**Solusi:**
1. Buat alokasi manual untuk kombinasi yang tidak ditemukan
2. Atau edit alokasi yang sudah ada agar sesuai
3. Setelah alokasi tersedia, copy jadwal lagi

### Jadwal Tidak Muncul Setelah Copy
**Penyebab:** Slot sudah terisi atau alokasi tidak ditemukan

**Solusi:**
1. Cek response message untuk detail error
2. Cek apakah alokasi sudah ada di semester tujuan
3. Cek apakah slot sudah terisi di semester tujuan
4. Hapus jadwal yang bentrok jika perlu

### Beberapa Jadwal Ter-skip
**Penyebab:** Normal behavior - slot sudah terisi atau alokasi tidak ditemukan

**Solusi:**
1. Review pesan error untuk detail
2. Buat jadwal manual untuk yang ter-skip
3. Atau hapus jadwal yang bentrok dan copy ulang

## 📈 Best Practices

### 1. Persiapan Sebelum Copy
- ✅ Pastikan semester sumber sudah lengkap dan final
- ✅ Backup database sebelum copy (opsional tapi direkomendasikan)
- ✅ Review alokasi di semester sumber
- ✅ Identifikasi perubahan yang akan dilakukan di semester tujuan

### 2. Proses Copy
- ✅ Salin alokasi terlebih dahulu
- ✅ Tunggu hingga proses selesai
- ✅ Review hasil copy alokasi
- ✅ Baru salin jadwal
- ✅ Review hasil copy jadwal

### 3. Setelah Copy
- ✅ Review semua jadwal yang berhasil disalin
- ✅ Cek konflik jadwal (guru mengajar di 2 kelas bersamaan)
- ✅ Sesuaikan jadwal jika ada perubahan
- ✅ Test jadwal dengan beberapa kelas
- ✅ Publish jadwal setelah yakin benar

### 4. Dokumentasi
- ✅ Catat perubahan yang dilakukan setelah copy
- ✅ Simpan log hasil copy (copied, skipped, errors)
- ✅ Dokumentasikan alasan perubahan dari semester sebelumnya

## 🎓 Tips & Trik

### Tip 1: Copy Bertahap
Jika sekolah besar dengan banyak kelas, copy bertahap per tingkat:
1. Copy alokasi semua kelas
2. Copy jadwal kelas X saja
3. Review dan sesuaikan
4. Copy jadwal kelas XI
5. Review dan sesuaikan
6. Copy jadwal kelas XII
7. Final review

### Tip 2: Template Semester
Gunakan semester 1 sebagai "template" untuk semester berikutnya:
- Buat jadwal ideal di semester 1
- Semester 2 dan seterusnya tinggal copy
- Hanya sesuaikan perubahan minor

### Tip 3: Backup Sebelum Copy
Meskipun sistem tidak menimpa data yang sudah ada, backup tetap direkomendasikan:
```bash
php artisan backup:run
```

### Tip 4: Dry Run
Sebelum copy ke semester aktif, test dulu di semester non-aktif:
1. Buat semester test
2. Copy ke semester test
3. Review hasilnya
4. Jika OK, baru copy ke semester aktif

## 🔐 Keamanan & Permissions

### Role yang Bisa Menggunakan Fitur Ini
- ✅ **Super Admin**: Full access
- ✅ **Waka Kurikulum**: Full access
- ❌ **Guru Mapel**: Tidak bisa akses

### Audit Trail
Setiap copy akan tercatat:
- `created_by`: User yang melakukan copy
- `approved_by`: User yang melakukan copy (untuk alokasi)
- `approved_at`: Waktu copy (untuk alokasi)
- `notes`: "Disalin dari [Semester Sumber]"

## 📞 Support

Jika mengalami masalah:
1. Cek dokumentasi ini terlebih dahulu
2. Cek log error di `storage/logs/laravel.log`
3. Hubungi admin sistem
4. Laporkan bug dengan detail:
   - Semester sumber dan tujuan
   - Langkah yang dilakukan
   - Error message yang muncul
   - Screenshot jika memungkinkan

---

**Dibuat:** 5 Mei 2026  
**Versi:** 1.0  
**Status:** ✅ Production Ready
