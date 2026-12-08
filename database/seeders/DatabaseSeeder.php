<?php

namespace Database\Seeders;

use App\Models\DataJurusan;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $jurusanList = [
            [
                'kode_jurusan' => 'PPLG',
                'nama_jurusan' => 'Pengembangan Perangkat Lunak dan Gim',
                'deskripsi' => 'Unit TEFA pengembangan aplikasi web, sistem informasi, dan perangkat lunak berbasis proyek.',
                'logo' => 'images/hero/pplg.jpg',
            ],
            [
                'kode_jurusan' => 'DKV',
                'nama_jurusan' => 'Desain Komunikasi Visual',
                'deskripsi' => 'Unit TEFA desain grafis, identitas merek, fotografi, ilustrasi, dan media visual cetak maupun digital.',
                'logo' => 'images/hero/dkv.jpg',
            ],
            [
                'kode_jurusan' => 'TJKT',
                'nama_jurusan' => 'Teknik Jaringan Komputer dan Telekomunikasi',
                'deskripsi' => 'Unit TEFA infrastruktur jaringan, konfigurasi server, dan solusi perangkat keras komputer.',
                'logo' => 'images/hero/tjkt.jpg',
            ],
            [
                'kode_jurusan' => 'MPLB',
                'nama_jurusan' => 'Manajemen Perkantoran dan Layanan Bisnis',
                'deskripsi' => 'Unit TEFA layanan administrasi perkantoran, pengarsipan digital, dan dukungan operasional bisnis.',
                'logo' => 'images/hero/mplb.jpg',
            ],
            [
                'kode_jurusan' => 'PMN',
                'nama_jurusan' => 'Pemasaran',
                'deskripsi' => 'Unit TEFA strategi pemasaran digital, pengelolaan katalog niaga, dan distribusi produk siswa.',
                'logo' => 'images/hero/pmn.jpg',
            ],
            [
                'kode_jurusan' => 'KLN',
                'nama_jurusan' => 'Kuliner',
                'deskripsi' => 'Unit TEFA produksi olahan pangan, pastry, bakery, dan layanan hidangan siap pesan.',
                'logo' => 'images/hero/kln.jpg',
            ],
            [
                'kode_jurusan' => 'HTL',
                'nama_jurusan' => 'Perhotelan',
                'deskripsi' => 'Unit TEFA layanan keramahtamahan, tata graha, dan produk pendukung industri perhotelan.',
                'logo' => 'images/hero/htl.jpg',
            ],
        ];

        foreach ($jurusanList as $item) {
            DataJurusan::updateOrCreate(
                ['kode_jurusan' => $item['kode_jurusan']],
                [
                    'nama_jurusan' => $item['nama_jurusan'],
                    'deskripsi' => $item['deskripsi'],
                    'logo' => $item['logo'],
                ]
            );
        }

        $admin = User::updateOrCreate(
            ['email' => 'admin@karyawikrama.sch.id'],
            [
                'nama' => 'Admin TEFA KaryaWikrama',
                'password' => Hash::make('password123'),
                'no_hp' => '081200000000',
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'client@karyawikrama.sch.id'],
            [
                'nama' => 'Pembeli Uji Midtrans',
                'password' => Hash::make('password123'),
                'no_hp' => '081234567890',
                'role' => 'client',
            ]
        );

        $jurusanByKode = DataJurusan::pluck('id', 'kode_jurusan');

        $produkList = [
            // PPLG
            [
                'kode_jurusan' => 'PPLG',
                'nama_produk' => 'Produk Game Bahasa Indonesia (Lentera Bahasa)',
                'deskripsi' => 'Gim edukasi interaktif Bahasa Indonesia berbasis minigames Kurikulum Merdeka (Teks LHO, negosiasi, dan latihan kaidah bahasa) karya siswa TEFA PPLG.',
                'tipe_produk' => 'digital',
                'harga' => 100000,
                'stok' => 99,
                'gambar' => 'produk_gambar/pplg-game-bahasa-indonesia.jpg',
            ],

            // DKV
            [
                'kode_jurusan' => 'DKV',
                'nama_produk' => 'Jasa Fotografi Produk & Dokumentasi',
                'deskripsi' => 'Sesi pemotretan produk katalog UMKM, potret, maupun dokumentasi kegiatan lengkap dengan olah warna dasar.',
                'tipe_produk' => 'jasa',
                'harga' => 250000,
                'stok' => 10,
                'gambar' => 'produk_gambar/dkv-jasa-fotografi.jpg',
            ],
            [
                'kode_jurusan' => 'DKV',
                'nama_produk' => 'Jasa 3D Design',
                'deskripsi' => 'Layanan pemodelan dan rendering desain 3D ruangan, tata interior, maupun visualisasi objek untuk kebutuhan presentasi dan pameran oleh tim TEFA DKV.',
                'tipe_produk' => 'jasa',
                'harga' => 300000,
                'stok' => 8,
                'gambar' => 'produk_gambar/dkv-3d-design.jpg',
            ],
            [
                'kode_jurusan' => 'DKV',
                'nama_produk' => 'Jasa Pembuatan Poster',
                'deskripsi' => 'Layanan desain poster promosi acara, bazar, kampanye produk UMKM, dan publikasi media cetak maupun digital oleh tim TEFA DKV.',
                'tipe_produk' => 'jasa',
                'harga' => 100000,
                'stok' => 15,
                'gambar' => 'produk_gambar/dkv-pembuatan-poster.jpg',
            ],

            // TJKT
            [
                'kode_jurusan' => 'TJKT',
                'nama_produk' => 'Jasa Jaringan & Keamanan Siber',
                'deskripsi' => 'Pemasangan jaringan LAN, penataan kabel terstruktur, konfigurasi router/Wi-Fi, segmentasi jaringan, serta penerapan firewall dan keamanan siber dasar oleh tim TEFA TJKT.',
                'tipe_produk' => 'jasa',
                'harga' => 300000,
                'stok' => 10,
                'gambar' => 'produk_gambar/tjkt-jaringan-keamanan-siber.jpg',
            ],

            // PMN
            [
                'kode_jurusan' => 'PMN',
                'nama_produk' => 'Jasa Promosi Live Streaming',
                'deskripsi' => 'Layanan host penjualan interaktif secara live streaming untuk mempromosikan dan mendemonstrasikan produk UMKM di media sosial atau marketplace oleh tim TEFA PMN.',
                'tipe_produk' => 'jasa',
                'harga' => 200000,
                'stok' => 10,
                'gambar' => 'produk_gambar/pmn-live-streaming.jpg',
            ],

            // KLN
            [
                'kode_jurusan' => 'KLN',
                'nama_produk' => 'Jasa Pembuatan Makanan & Katering',
                'deskripsi' => 'Layanan pengolahan makanan, penyajian hidangan, dan paket katering sesuai pesanan acara sekolah maupun mitra eksternal oleh tim TEFA Kuliner (KLN).',
                'tipe_produk' => 'jasa',
                'harga' => 250000,
                'stok' => 10,
                'gambar' => 'produk_gambar/kln-pembuatan-makanan.jpg',
            ],

            // HTL
            [
                'kode_jurusan' => 'HTL',
                'nama_produk' => 'Jasa Housekeeping & Tata Graha',
                'deskripsi' => 'Layanan penataan tempat tidur, kebersihan ruangan, dan kesiapan fasilitas akomodasi berstandar perhotelan oleh tim TEFA Perhotelan (HTL).',
                'tipe_produk' => 'jasa',
                'harga' => 200000,
                'stok' => 10,
                'gambar' => 'produk_gambar/htl-housekeeping.jpg',
            ],
            [
                'kode_jurusan' => 'HTL',
                'nama_produk' => 'Jasa Layanan Resepsionis & Front Office Acara',
                'deskripsi' => 'Tenaga resepsionis terlatih untuk penyambutan tamu, meja registrasi, dan pelayanan informasi acara resmi oleh tim TEFA HTL.',
                'tipe_produk' => 'jasa',
                'harga' => 200000,
                'stok' => 10,
                'gambar' => 'produk_gambar/htl-resepsionis.jpg',
            ],
        ];

        foreach ($produkList as $item) {
            $jurusanId = $jurusanByKode[$item['kode_jurusan']] ?? null;
            if (! $jurusanId) {
                continue;
            }

            Produk::updateOrCreate(
                [
                    'jurusan_id' => $jurusanId,
                    'nama_produk' => $item['nama_produk'],
                ],
                [
                    'user_id' => $admin->id,
                    'deskripsi' => $item['deskripsi'],
                    'tipe_produk' => $item['tipe_produk'],
                    'harga' => $item['harga'],
                    'stok' => $item['stok'],
                    'gambar' => $item['gambar'] ?? null,
                    'file_produk' => null,
                    'status' => 'aktif',
                ]
            );
        }
    }
}
