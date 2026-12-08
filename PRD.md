# Product Requirements Document (PRD): KaryaWikrama

## 1. Ringkasan Produk
**KaryaWikrama** adalah aplikasi web fullstack berbasis showcase dan pemesanan karya Project Teaching Factory (TEFA) siswa SMK Wikrama dari 7 jurusan. Pengunjung dapat menjelajahi foto dan informasi karya tiap jurusan secara terbuka, lalu melakukan login untuk memesan karya (produk fisik, file digital, maupun layanan jasa) melalui alur pembayaran langsung menggunakan **Midtrans Snap (Sandbox)**.

### Stack Teknologi
- **Backend**: Laravel (PHP)
- **Frontend**: Laravel Blade + Tailwind CSS (dengan adaptasi referensi komponen UI dari **21st.dev** ke Blade + Alpine.js / vanilla JavaScript)
- **Database**: MySQL
- **Payment Gateway**: Midtrans Snap API (Sandbox Mode)

---

## 2. Tujuan & Ruang Lingkup
### Tujuan Utama
1. Mendokumentasikan dan memamerkan hasil karya project TEFA dari 7 jurusan SMK Wikrama dalam satu katalog terpusat.
2. Menyediakan alur pemesanan langsung (tanpa keranjang) yang mendukung produk fisik, karya digital, dan jasa paket harga tetap (dengan opsi detail kebutuhan custom).
3. Mengintegrasikan pembayaran non-tunai berbasis Midtrans Sandbox agar alur transaksi dapat diuji secara end-to-end.

### Batasan Ruang Lingkup (Scope)
- **Tidak termasuk**: Fitur keranjang belanja multi-produk (cart), negosiasi harga dinamis pasca-order (semua produk/jasa memakai harga paket tetap), integrasi ongkos kirim ekspedisi otomatis (API RajaOngkir/kurir), dan pembayaran produksi (live Midtrans).

---

## 3. Peran Pengguna & Hak Akses
Sesuai struktur `ms_User`, sistem menggunakan **2 peran (role)** utama:

| Role | Deskripsi | Hak Akses Utama |
|---|---|---|
| **Guest** *(Belum Login)* | Pengunjung umum | Melihat beranda, filter/cari karya per jurusan, melihat halaman detail karya. Tidak dapat melakukan checkout (diarahkan ke `/login` saat menekan tombol pesan). |
| **Client** (`client`) | Pembeli terdaftar (siswa/umum) | Register dan login akun, semua akses Guest, melakukan checkout langsung (dengan atau tanpa detail custom), membayar via Midtrans Snap, melihat riwayat transaksi, mengecek status pembayaran, mengunduh file digital/hasil custom setelah lunas, serta mengubah profil. |
| **Admin** (`admin`) | Pengelola TEFA sekolah | Login ke dashboard admin, mengelola data 7 jurusan (`ms_DataJurusan`), mengelola katalog karya/produk (`ms_Produk`), mengelola seluruh pesanan (`tr_Order`) dan transaksi (`tr_Transaksi`), serta memperbarui progres dan file hasil custom order (`ms_StatusOrder`). |

---

## 4. Daftar Jurusan & Klasifikasi Karya TEFA
Sistem memuat 7 data jurusan awal pada tabel `ms_DataJurusan` melalui database seeder:
1. **PPLG** (Pengembangan Perangkat Lunak dan Gim)
2. **DKV** (Desain Komunikasi Visual)
3. **TJKT** (Teknik Jaringan Komputer dan Telekomunikasi)
4. **MPLB** (Manajemen Perkantoran dan Layanan Bisnis)
5. **PMN** (Pemasaran)
6. **KLN** (Kuliner)
7. **HTL** (Perhotelan)

### Tipe Karya (`ms_Produk.tipe_produk`)
Setiap karya memiliki salah satu dari 3 tipe berikut, dengan harga tetap yang sudah ditentukan di katalog:
1. **`fisik`**: Produk barang jadi (contoh: produk kuliner KLN, merchandise DKV). Memerlukan stok (`stok > 0`) dan input alamat pengiriman serta nomor HP penerima saat checkout.
2. **`digital`**: Produk file/aset online (contoh: template desain, source code siap pakai, modul). Tidak memerlukan alamat pengiriman. Setelah pembayaran berstatus `paid`, tautan/file pada `file_produk` terbuka di halaman detail pesanan Client.
3. **`jasa`**: Layanan berbasis paket harga tetap, khususnya jurusan IT/kreatif (contoh: jasa pembuatan website PPLG, desain grafis DKV, instalasi jaringan TJKT). Saat checkout, Client mengisi detail kebutuhan proyek yang tersimpan sebagai data custom order terpadu dalam transaksi.

---

## 5. Alur Pengguna Utama (User Flows)

### 5.1 Eksplorasi Publik -> Login Gate
1. Pengunjung membuka beranda / halaman galeri karya tanpa harus login.
2. Pengunjung dapat memfilter karya berdasarkan jurusan (`PPLG` sampai `HTL`), tipe karya (`fisik`, `digital`, `jasa`), atau kata kunci pencarian.
3. Pengunjung membuka halaman detail karya untuk melihat foto, deskripsi, jurusan pembuat, tipe karya, ketersediaan/stok, dan harga paket.
4. Pengunjung menekan tombol **"Pesan Sekarang"**.
   - Jika **belum login**: sistem mengarahkan ke `/login` (dengan opsi menuju `/register` untuk membuat akun baru). Setelah login/register berhasil, sistem mengarahkan kembali (*intended redirect*) ke halaman checkout karya tersebut.
   - Jika **sudah login**: sistem langsung membuka halaman checkout karya tersebut.

### 5.2 Checkout Langsung (Terpadu dengan Opsi Custom Order)
Setiap pemesanan langsung (tanpa keranjang) melalui satu jalur terpadu `tr_Order` + `tr_Transaksi`, dengan opsi menyertakan detail custom (`ms_CustomOrder`) bila karya bertipe `jasa` atau pembeli menambahkan permintaan custom:
1. Pada halaman checkout, sistem menampilkan ringkasan karya (nama, jurusan, tipe, harga satuan).
2. Pembeli mengisi form sesuai tipe karya:
   - **Semua tipe**: `qty` (minimal 1; untuk `digital` dan `jasa` dapat dikunci ke 1) dan `catatan_pembeli` (opsional).
   - **Khusus `fisik`**: wajib mengisi `alamat_pengiriman` dan `no_hp_penerima`.
   - **Bagian Custom Order (wajib untuk `jasa`, opsional untuk produk lain yang mengizinkan kustomisasi)**: pembeli mengisi atau mencentang opsi custom dengan field `title`, `tipe_layanan`, `deskripsi_kebutuhan`, `file_referensi` (upload opsional), dan `deadline` (opsional).
3. Pembeli menekan **"Lanjut ke Pembayaran"**.
4. Di dalam database transaction, backend:
   - Memvalidasi stok (jika `fisik`).
   - Membuat record `tr_Order` (`invoice_number` unik, `total_harga`, `order_status = 'pending'`) dan 1 record `tr_OrderDetail`.
   - Jika pembeli mengisi bagian custom: membuat record `ms_CustomOrder` dengan `harga = total_harga` (mengikuti harga paket produk) dan `status = 'menunggu_pembayaran'`.
   - Membuat record `tr_Transaksi` yang menghubungkan `order_id` dan `custom_order_id` (nullable, terisi jika pemesanan memakai custom), dengan `kode_transaksi` unik, `tipe_order` (`regular` atau `with_custom`), `status_pembayaran = 'pending'`, dan `total_bayar`.
   - Meminta `snap_token` ke API **Midtrans Snap (Sandbox)**, lalu menyimpannya ke `tr_Transaksi.snap_token`.
5. Sistem mengarahkan Client ke halaman pembayaran yang menampilkan tombol **"Bayar Sekarang"** untuk memicu popup Midtrans Snap.

### 5.3 Pembayaran Midtrans Snap (Sandbox) & Sinkronisasi Status
1. Client memilih metode pembayaran pada popup Midtrans Snap Sandbox (QRIS, Virtual Account, e-wallet, dll.) dan menyelesaikan simulasi pembayaran.
2. Pembaruan status dilakukan melalui dua mekanisme:
   - **Otomatis (Webhook / Notification URL)**: Endpoint `POST /midtrans/notification` menerima callback dari Midtrans, memverifikasi `signature_key` (`SHA512(order_id + status_code + gross_amount + server_key)`), lalu memperbarui status transaksi.
   - **Manual Fallback (Untuk Demo Lokal / Localhost)**: Tombol **"Cek Status Pembayaran"** pada halaman detail pesanan Client dan Admin yang memanggil Midtrans Transaction Status API (`GET /v2/{order_id}/status`) secara langsung, sehingga pengujian di `localhost` tetap berjalan mulus tanpa tunneling.
3. Aturan perubahan status saat pembayaran sukses (`settlement` / `capture` non-challenge):
   - `tr_Transaksi.status_pembayaran` -> `paid`, mengisi `payment_type`, `tanggal_bayar`, dan `midtrans_response`.
   - `tr_Order.order_status` -> `diproses` (atau `selesai` otomatis jika produk `digital`).
   - Jika produk `fisik`: mengurangi `ms_Produk.stok` sesuai `qty` secara atomik.
   - Jika ada `ms_CustomOrder`: `ms_CustomOrder.status` -> `diproses`.
4. Jika pembayaran kedaluwarsa (`expire`), dibatalkan (`cancel`), atau gagal (`deny`):
   - `tr_Transaksi.status_pembayaran` -> `expired` / `failed`.
   - `tr_Order.order_status` -> `dibatalkan`, dan `ms_CustomOrder.status` (jika ada) -> `dibatalkan`.

### 5.4 Pemenuhan Pesanan (Fulfillment) & Progres Custom Order
- **Produk Fisik**: Admin memperbarui `tr_Order.order_status` (`diproses` -> `dikirim` -> `selesai`) dan dapat mencatat info resi/pengiriman di catatan status.
- **Produk Digital**: Setelah `paid`, Client langsung melihat tombol **"Unduh Karya"** pada halaman detail pesanan untuk mengakses `ms_Produk.file_produk`.
- **Pesanan dengan Custom / Jasa**: Admin memposting pembaruan progres ke `ms_StatusOrder` (`title`, `status`, `catatan`, serta lampiran file/link `hasil` bila sudah selesai). Client memantau riwayat progres dan mengunduh hasil akhir langsung dari halaman detail pesanannya.

---

## 6. Desain Database (MySQL - Finalisasi ERD)

Skema berikut mengadaptasi ERD awal dengan penyesuaian untuk Midtrans Snap, file digital, pengiriman fisik, penggabungan role Admin, dan penyatuan alur custom order ke dalam `tr_Transaksi`.

### Diagram Relasi Ringkas
```mermaid
erDiagram
    ms_DataJurusan ||--o{ ms_User : "memiliki"
    ms_DataJurusan ||--o{ ms_Produk : "memiliki"
    ms_DataJurusan ||--o{ ms_CustomOrder : "ditujukan_ke"
    ms_User ||--o{ ms_Produk : "membuat"
    ms_User ||--o{ tr_Order : "memesan"
    ms_User ||--o{ ms_CustomOrder : "memesan"
    ms_User ||--o{ ms_StatusOrder : "memperbarui"
    tr_Order ||--|{ tr_OrderDetail : "berisi"
    ms_Produk ||--o{ tr_OrderDetail : "dipesan_di"
    tr_Order ||--o| tr_Transaksi : "dibayar_melalui"
    ms_CustomOrder ||--o| tr_Transaksi : "opsional_terhubung_ke"
    ms_CustomOrder ||--o{ ms_StatusOrder : "dilacak_oleh"
```

### Spesifikasi Tabel

#### 1. `ms_DataJurusan`
| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `id` | `bigint` (PK, AI) | ID jurusan |
| `kode_jurusan` | `varchar(10)` (Unique) | `PPLG`, `DKV`, `TJKT`, `MPLB`, `PMN`, `KLN`, `HTL` |
| `nama_jurusan` | `varchar(100)` | Nama lengkap kompetensi keahlian |
| `deskripsi` | `text` (Nullable) | Profil singkat unit TEFA jurusan |
| `logo` | `varchar(255)` (Nullable) | Path gambar logo jurusan |
| `created_at`, `updated_at` | `timestamp` (Nullable) | Timestamp standar Laravel |

#### 2. `ms_User`
| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `id` | `bigint` (PK, AI) | ID pengguna |
| `jurusan_id` | `bigint` (FK -> `ms_DataJurusan.id`, Nullable) | Opsional (misal jika admin terkait jurusan tertentu) |
| `nis_nip` | `varchar(30)` (Nullable) | Opsional untuk identitas warga sekolah |
| `nama` | `varchar(100)` | Nama lengkap |
| `email` | `varchar(100)` (Unique) | Email untuk login |
| `password` | `varchar(255)` | Password ter-hash (bcrypt) |
| `no_hp` | `varchar(20)` | Nomor telepon / WhatsApp |
| `role` | `enum('admin','client')` | Role pengguna (default: `client`) |
| `foto_profil` | `varchar(255)` (Nullable) | Path foto profil |
| `created_at`, `updated_at` | `timestamp` (Nullable) | Timestamp standar Laravel |

#### 3. `ms_Produk`
| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `id` | `bigint` (PK, AI) | ID karya/produk |
| `user_id` | `bigint` (FK -> `ms_User.id`) | Admin pembuat/pengunggah karya |
| `jurusan_id` | `bigint` (FK -> `ms_DataJurusan.id`) | Jurusan pemilik karya |
| `nama_produk` | `varchar(150)` | Judul karya atau paket layanan |
| `deskripsi` | `text` | Penjelasan lengkap karya dan spesifikasi |
| `tipe_produk` | `enum('fisik','digital','jasa')` | Jenis karya untuk penyesuaian alur checkout |
| `harga` | `decimal(12,2)` | Harga paket tetap (IDR) |
| `stok` | `int` | Jumlah stok (untuk `fisik`; nilai default/besar untuk `digital`/`jasa`) |
| `gambar` | `varchar(255)` (Nullable) | Path foto utama karya |
| `file_produk` | `varchar(255)` (Nullable) | Path/tautan file unduhan khusus `tipe_produk = 'digital'` |
| `status` | `enum('aktif','nonaktif')` | Kontrol visibilitas karya di katalog publik |
| `created_at`, `updated_at` | `timestamp` (Nullable) | Timestamp standar Laravel |

#### 4. `tr_Order`
| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `id` | `bigint` (PK, AI) | ID pesanan |
| `client_id` | `bigint` (FK -> `ms_User.id`) | Pembeli |
| `invoice_number` | `varchar(50)` (Unique) | Nomor invoice (contoh: `INV-KW-20261128-0001`) |
| `total_harga` | `decimal(12,2)` | Total nominal pesanan |
| `order_status` | `enum('pending','diproses','dikirim','selesai','dibatalkan')` | Status pemenuhan pesanan |
| `alamat_pengiriman` | `text` (Nullable) | Wajib diisi jika produk bertipe `fisik` |
| `no_hp_penerima` | `varchar(20)` (Nullable) | Nomor kontak penerima pengiriman |
| `catatan_pembeli` | `text` (Nullable) | Catatan tambahan dari pembeli |
| `tanggal_order` | `datetime` | Waktu pembuatan pesanan |
| `created_at`, `updated_at` | `timestamp` (Nullable) | Timestamp standar Laravel |

#### 5. `tr_OrderDetail`
| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `id` | `bigint` (PK, AI) | ID detail item |
| `order_id` | `bigint` (FK -> `tr_Order.id`) | Referensi ke `tr_Order` |
| `produk_id` | `bigint` (FK -> `ms_Produk.id`) | Karya yang dipesan |
| `qty` | `int` | Jumlah unit yang dipesan |
| `harga_satuan` | `decimal(12,2)` | Snapshot harga karya saat order dibuat |
| `subtotal` | `decimal(12,2)` | `qty * harga_satuan` |
| `created_at`, `updated_at` | `timestamp` (Nullable) | Timestamp standar Laravel |

#### 6. `ms_CustomOrder`
Menyimpan spesifikasi kebutuhan custom (opsional per pemesanan, atau wajib bila `tipe_produk = 'jasa'`) yang tetap dibayar dalam satu transaksi bersama `tr_Order`.
| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `id` | `bigint` (PK, AI) | ID detail custom |
| `client_id` | `bigint` (FK -> `ms_User.id`) | Pembeli |
| `jurusan_id` | `bigint` (FK -> `ms_DataJurusan.id`) | Jurusan pelaksana |
| `title` | `varchar(150)` | Judul proyek/permintaan custom |
| `tipe_layanan` | `varchar(100)` | Sub-kategori layanan (misal: `Web Company Profile`, `Desain Poster`) |
| `deskripsi_kebutuhan` | `text` | Brief kebutuhan dari pembeli |
| `file_referensi` | `varchar(255)` (Nullable) | Lampiran file brief/referensi dari pembeli |
| `harga` | `decimal(12,2)` | Mengikuti harga paket tetap dari produk yang dipilih |
| `tanggal_pesanan` | `datetime` | Waktu pengajuan |
| `deadline` | `date` (Nullable) | Target tanggal selesai yang diinginkan pembeli |
| `status` | `enum('menunggu_pembayaran','diproses','revisi','selesai','dibatalkan')` | Status pengerjaan custom |
| `created_at`, `updated_at` | `timestamp` (Nullable) | Timestamp standar Laravel |

#### 7. `ms_StatusOrder`
Mencatat linimasa (*timeline*) progres pengerjaan untuk `ms_CustomOrder`.
| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `id` | `bigint` (PK, AI) | ID log status |
| `custom_order_id` | `bigint` (FK -> `ms_CustomOrder.id`) | Referensi ke `ms_CustomOrder` |
| `updated_by` | `bigint` (FK -> `ms_User.id`) | Admin yang memperbarui progres |
| `title` | `varchar(150)` | Judul pembaruan progres (misal: `Desain Wireframe Selesai`) |
| `hasil` | `varchar(255)` (Nullable) | File atau tautan hasil deliverable |
| `status` | `enum('diproses','revisi','selesai')` | Status tahapan |
| `catatan` | `text` (Nullable) | Keterangan progres untuk pembeli |
| `tanggal_update` | `datetime` | Waktu update |
| `created_at`, `updated_at` | `timestamp` (Nullable) | Timestamp standar Laravel |

#### 8. `tr_Transaksi`
Titik pusat pembayaran Midtrans untuk setiap pemesanan (baik pesanan reguler maupun pesanan yang disertai custom order).
| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `id` | `bigint` (PK, AI) | ID transaksi |
| `kode_transaksi` | `varchar(50)` (Unique) | Dikirim sebagai `order_id` ke Midtrans API |
| `tipe_order` | `enum('regular','with_custom')` | Penanda apakah transaksi memiliki `custom_order_id` |
| `order_id` | `bigint` (FK -> `tr_Order.id`) | Referensi wajib ke `tr_Order` |
| `custom_order_id` | `bigint` (FK -> `ms_CustomOrder.id`, Nullable) | Terisi jika pemesanan menyertakan detail custom |
| `tipe_pembayaran` | `enum('midtrans_snap')` | Jalur pembayaran |
| `payment_type` | `varchar(50)` (Nullable) | Kanal spesifik dari Midtrans (`qris`, `bank_transfer`, `gopay`, dll.) |
| `status_pembayaran` | `enum('pending','paid','failed','expired')` | Status transaksi |
| `total_bayar` | `decimal(12,2)` | Nominal tagihan yang dikirim ke Midtrans |
| `snap_token` | `varchar(255)` (Nullable) | Token Snap dari Midtrans untuk membuka popup pembayaran |
| `bukti_pembayaran` | `varchar(255)` (Nullable) | Opsional/nullable untuk kompatibilitas atau arsip struk |
| `midtrans_response` | `json` (Nullable) | Payload response/webhook terakhir dari Midtrans |
| `tanggal_bayar` | `datetime` (Nullable) | Waktu pembayaran terkonfirmasi lunas |
| `created_at`, `updated_at` | `timestamp` (Nullable) | Timestamp standar Laravel |

---

## 7. Kebutuhan Fungsional per Halaman

### 7.1 Halaman Publik (Guest & Login)
1. **Beranda & Galeri Karya (`/`)**:
   - Hero pengenalan KaryaWikrama dan daftar pilihan 7 jurusan TEFA.
   - Grid karya siswa dengan filter per jurusan, filter per tipe (`fisik`, `digital`, `jasa`), dan pencarian berdasarkan nama/deskripsi.
   - Menampilkan badge jurusan, harga paket (format Rupiah), dan tipe karya.
2. **Detail Karya (`/karya/{id}`)**:
   - Foto karya ukuran besar, deskripsi lengkap, info jurusan, stok (jika `fisik`), dan tombol **"Pesan Sekarang"**.
3. **Autentikasi (`/login`, `/register`)**:
   - Form login (email + password) dan form register Client (`nama`, `email`, `no_hp`, `password`, konfirmasi password).

### 7.2 Halaman Client (Wajib Login, Role: `client`)
1. **Halaman Checkout Langsung (`/checkout/{produk_id}`)**:
   - Form dinamis sesuai `tipe_produk` dan opsi custom order.
2. **Halaman Pembayaran & Detail Pesanan (`/pesanan/{invoice_number}`)**:
   - Ringkasan pesanan, status order, status pembayaran, tombol **"Bayar Sekarang"** (jika `pending`), dan tombol **"Cek Status Pembayaran"** untuk sinkronisasi manual ke Midtrans.
   - Akses tombol **"Unduh Karya"** (jika `digital` dan `paid`).
   - Linimasa progres & file `hasil` dari `ms_StatusOrder` (jika pesanan menyertakan custom order).
3. **Riwayat Pesanan Saya (`/pesanan`)**:
   - Daftar seluruh pesanan milik user beserta filter status pembayaran/pesanan.
4. **Profil Saya (`/profil`)**:
   - Edit `nama`, `no_hp`, `foto_profil`, dan ganti password.

### 7.3 Halaman Admin (Wajib Login, Role: `admin`)
1. **Dashboard Admin (`/admin`)**:
   - Ringkasan metrik nyata dari database: jumlah karya aktif, total pesanan masuk, pesanan perlu diproses, dan total pendapatan dari transaksi `paid`.
2. **Manajemen Jurusan (`/admin/jurusan`)**:
   - Lihat daftar 7 jurusan, edit deskripsi dan logo jurusan.
3. **Manajemen Karya / Produk (`/admin/produk`)**:
   - CRUD karya lengkap: upload foto (`gambar`), pilih jurusan, tentukan `tipe_produk`, harga, stok, upload `file_produk` (untuk tipe `digital`), dan toggle status `aktif`/`nonaktif`.
4. **Manajemen Pesanan & Transaksi (`/admin/pesanan`)**:
   - Tabel pesanan terpadu beserta status Midtrans (`pending`, `paid`, `failed`, `expired`), detail alamat (jika fisik), atau detail brief + `file_referensi` (jika ada custom).
   - Aksi ubah `order_status` (`diproses` -> `dikirim` -> `selesai`).
   - Form tambah update progres di `ms_StatusOrder` (judul, catatan, status, upload file/link `hasil`) untuk pesanan dengan custom.
   - Tombol cek sinkronisasi status Midtrans per transaksi.

---

## 8. Kebutuhan Non-Fungsional & Standar UI/UX

### Keamanan & Integritas Data
- **Otorisasi ketat**: Middleware `auth` dan pembatasan role (`admin` vs `client`), serta policy kepemilikan sehingga Client hanya bisa melihat pesanan dan mengunduh file milik transaksinya sendiri yang sudah `paid`.
- **Validasi Webhook Midtrans**: Endpoint callback mengecualikan CSRF Laravel (`VerifyCsrfToken`) khusus route webhook Midtrans, namun wajib memvalidasi `signature_key` menggunakan `MIDTRANS_SERVER_KEY` dari `.env`.
- **Atomicity**: Checkout dan pembaruan stok saat `paid` dijalankan di dalam `DB::transaction` dengan `lockForUpdate()` pada baris produk fisik untuk mencegah stok minus.
- **Validasi Upload File**: Pembatasan ekstensi dan ukuran file (gambar: `jpg/png/webp` maks 2MB; file digital/referensi/hasil: `pdf/zip/rar/jpg/png` sesuai kebutuhan).

### Standar Frontend (Blade + Tailwind CSS + 21st.dev)
- **Adaptasi Komponen 21st.dev**: Komponen visual referensi dari 21st.dev (umumnya ditulis dengan React/JSX) wajib dikonversi ke markup **Blade + Tailwind CSS** dan interaktivitas **Alpine.js / vanilla JS** tanpa memaksakan bundler React.
- **Kepatuhan UI Quality & Antislop**:
  - **Arah Desain & Aset**: Menentukan palet warna, tipografi, dan dial desain sebelum implementasi UI; menggunakan placeholder jujur (`[LOGO]`) apabila logo resmi sekolah/jurusan belum tersedia.
  - **Kejujuran Konten**: Tidak menampilkan statistik fiktif atau testimoni buatan; seluruh hitungan pada dashboard dan halaman publik bersumber langsung dari database.
  - **UI States Lengkap**: Setiap halaman daftar karya, checkout, riwayat pesanan, dan tabel admin menyediakan tampilan *Empty State*, *Loading State* (saat submit form/memuat Snap), dan *Error State* (validasi form atau kegagalan koneksi Midtrans).
  - **Aksesibilitas & Responsivitas**: Layout bebas overflow horizontal di layar mobile, target sentuh tombol minimal 44px, kontras teks memenuhi standar WCAG AA, dukungan navigasi keyboard (`Tab`, `Enter`, `Escape` pada modal), serta fokus yang terlihat jelas.
  - **Navigasi & Kontrol Aktif**: Seluruh tautan navbar dan tombol memiliki fungsi nyata menuju halaman atau aksi yang sudah tersedia.

---

## 9. Rencana Tahapan Pengembangan (Milestones)

1. **Milestone 1: Inisialisasi Proyek & Database**
   - Install proyek Laravel, konfigurasi Tailwind CSS, koneksi MySQL, serta buat seluruh migrasi tabel sesuai spesifikasi Section 6.
   - Buat Seeder untuk 7 jurusan (`PPLG`, `DKV`, `TJKT`, `MPLB`, `PMN`, `KLN`, `HTL`) dan 1 akun `admin` default.
2. **Milestone 2: Autentikasi & Manajemen Master Data (Admin)**
   - Implementasi Login, Register, Logout, profil user, serta middleware role `admin` dan `client`.
   - Implementasi CRUD Jurusan dan CRUD Produk/Karya (`ms_Produk`) termasuk upload gambar dan `file_produk` digital.
3. **Milestone 3: Katalog Publik & Alur Checkout Terpadu**
   - Adaptasi layout & komponen UI dari 21st.dev ke Blade + Tailwind CSS untuk halaman beranda, filter jurusan, detail karya, dan form checkout dinamis (reguler maupun dengan custom order).
4. **Milestone 4: Integrasi Midtrans Snap Sandbox**
   - Pembuatan `snap_token`, integrasi Midtrans Snap JS di halaman pembayaran, endpoint webhook `/midtrans/notification` dengan validasi `signature_key`, serta tombol "Cek Status Pembayaran".
5. **Milestone 5: Pemenuhan Pesanan, Progres Custom & Verifikasi Akhir**
   - Fitur unduh file digital bagi Client setelah `paid`, input progres & upload hasil di `ms_StatusOrder` oleh Admin, serta pengujian end-to-end seluruh skenario (fisik, digital, jasa/custom, mobile responsiveness, dan status pembayaran Sandbox).
