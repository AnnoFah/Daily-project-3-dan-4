# 🎓 ALUMNICORE - UMM Alumni Tracking System

Sistem informasi berbasis web yang dirancang untuk melacak dan memvalidasi data alumni Universitas Muhammadiyah Malang secara real-time melalui integrasi API PDDikti dan fitur Tracer Study mandiri.

---

## 🌐 Link Deployment
Kamu bisa mengakses hasil publikasi proyek ini pada link di bawah ini:
> **[KLIK DI SINI UNTUK AKSES WEB](https://alumni-umm.your-deployment-link.com)** *(Catatan: Ganti link ini dengan URL Vercel/Railway/Heroku tempat kamu mempublish web)*

---

## 🧪 Dokumentasi Pengujian (Testing)

Pengujian dilakukan untuk memastikan seluruh fitur utama berjalan sesuai dengan spesifikasi kebutuhan sistem.

| ID | Fitur | Skenario Pengujian | Hasil yang Diharapkan | Status |
|:---|:---|:---|:---|:---:|
| **T01** | Pencarian NIM (Awalan) | Memasukkan angka "2023" pada kolom pencarian. | Sistem menampilkan seluruh alumni angkatan 2023. | ✅ Pass |
| **T02** | Pencarian NIM (Akhiran) | Memasukkan angka akhiran NIM (misal: "299"). | Sistem menampilkan data alumni dengan nomor urut 299. | ✅ Pass |
| **T03** | Validasi PDDikti | Membuka halaman detail salah satu alumni. | Data alumni berhasil ditarik dari API PDDikti (Status: Terverifikasi). | ✅ Pass |
| **T04** | Portal Admin (Auth) | Mencoba mengakses `/admin/alumni` tanpa login. | Sistem otomatis menolak dan mengarahkan ke halaman `/login`. | ✅ Pass |
| **T05** | Input Tracer Study | Mengisi 8 data (Sosmed, Karir, dll) pada form Admin. | Data tersimpan di database dan muncul di profil publik alumni. | ✅ Pass |
| **T06** | Pagination | Menavigasi ke halaman 2 pada daftar alumni. | Sistem memuat 10 data berikutnya dengan mulus (Ajax/Standard). | ✅ Pass |
| **T07** | Responsive UI | Membuka web melalui perangkat smartphone. | Tampilan layout (Sidebar & Tabel) menyesuaikan ukuran layar. | ✅ Pass |

---

## 🚀 Fitur Utama

1. **Smart Search:** Pencarian cerdas menggunakan operator `LIKE` untuk filter angkatan dan nomor urut mahasiswa.
2. **PDDikti Integration:** Sinkronisasi data akademik langsung dari database kementerian.
3. **Admin Dashboard:** Portal manajemen khusus untuk Admin mengelola 8 poin data karir (Tracer Study).
4. **Professional UI:** Desain modern menggunakan Tailwind CSS dengan font Plus Jakarta Sans.

---

## 🛠️ Tech Stack

* **Framework:** Laravel 10/11
* **Frontend:** Tailwind CSS & Blade Templating
* **Auth System:** Laravel Breeze
* **API:** PDDikti Wrapper API
* **Database:** MySQL
