# Keputusan Implementasi - EjaBaca

Tanggal: 2025-11-20

Ringkasan keputusan awal yang disepakati bersama:

- Email: sistem akan mengirim email otomatis setiap kali siswa melakukan aktivitas di Kiosk dengan email yang diinput. Aktivitas yang mengirim email: `Baca Buku`, `Pinjam Buku`, `Moving Class`.
  - Email berisi ringkasan data diri siswa, detail buku (jika ada), tanggal pinjam, tanggal kembali (jika pinjam), dan kode peminjaman bila relevan.
  - Karena email dikirim, tidak diperlukan fitur screenshot atau print pada Kiosk tahap pertama.

- Settings / Konfigurasi: untuk nilai yang berubah-ubah (mis. `FINE_PER_DAY`, `MAX_LOAN_DAYS`, `MAX_LOANS_PER_STUDENT`), kita akan membuat tabel `settings` di database dan juga menyediakan `config/library.php` sebagai fallback.
  - Tabel `settings` memungkinkan admin mengubah nilai tanpa deploy.
  - Config `config/library.php` menyediakan default via env vars.

- Scope MVP disarankan:
  1. Kiosk: browse buku, isi data, simpan `guest_book`, proses peminjaman (cek stok, buat `loan`, update stok), kirim email, tampilkan receipt di layar (no print).
  2. Admin: login, lihat daftar peminjaman aktif, proses pengembalian (hitung denda), ubah setting dasar.

- Arsitektur: gunakan MVC dengan pola clean architecture yang rapi — controllers tipis, layanan domain (Services) untuk logika seperti `LoanService`, `EmailService`, dan repository layer bila perlu.

Catatan teknis awal:
- Telah ditambahkan migration `create_settings_table`, model `App\Models\Setting`, seeder `SettingSeeder`, dan `config/library.php`.
- `DatabaseSeeder` telah diperbarui untuk memanggil `SettingSeeder`.

Langkah berikut yang saya kerjakan selanjutnya (sesuai TODO): implementasi migration/model/seeder (selesai), lalu saya akan mulai menyiapkan environment development jika Anda setuju, atau langsung lanjut membuat controller dasar dan service untuk peminjaman.
