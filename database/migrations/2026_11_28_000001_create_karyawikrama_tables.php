<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ms_Produk', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('ms_User')->cascadeOnDelete();
            $table->foreignId('jurusan_id')->constrained('ms_DataJurusan')->cascadeOnDelete();
            $table->string('nama_produk', 150);
            $table->text('deskripsi');
            $table->enum('tipe_produk', ['fisik', 'digital', 'jasa'])->default('fisik');
            $table->decimal('harga', 12, 2);
            $table->integer('stok')->default(0);
            $table->string('gambar', 255)->nullable();
            $table->string('file_produk', 255)->nullable();
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });

        Schema::create('tr_Order', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('ms_User')->cascadeOnDelete();
            $table->string('invoice_number', 50)->unique();
            $table->decimal('total_harga', 12, 2);
            $table->enum('order_status', ['pending', 'diproses', 'dikirim', 'selesai', 'dibatalkan'])->default('pending');
            $table->text('alamat_pengiriman')->nullable();
            $table->string('no_hp_penerima', 20)->nullable();
            $table->text('catatan_pembeli')->nullable();
            $table->dateTime('tanggal_order');
            $table->timestamps();
        });

        Schema::create('tr_OrderDetail', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('tr_Order')->cascadeOnDelete();
            $table->foreignId('produk_id')->constrained('ms_Produk')->restrictOnDelete();
            $table->integer('qty');
            $table->decimal('harga_satuan', 12, 2);
            $table->decimal('subtotal', 12, 2);
            $table->timestamps();
        });

        Schema::create('ms_CustomOrder', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('ms_User')->cascadeOnDelete();
            $table->foreignId('jurusan_id')->constrained('ms_DataJurusan')->cascadeOnDelete();
            $table->string('title', 150);
            $table->string('tipe_layanan', 100);
            $table->text('deskripsi_kebutuhan');
            $table->string('file_referensi', 255)->nullable();
            $table->decimal('harga', 12, 2);
            $table->dateTime('tanggal_pesanan');
            $table->date('deadline')->nullable();
            $table->enum('status', ['menunggu_pembayaran', 'diproses', 'revisi', 'selesai', 'dibatalkan'])->default('menunggu_pembayaran');
            $table->timestamps();
        });

        Schema::create('ms_StatusOrder', function (Blueprint $table) {
            $table->id();
            $table->foreignId('custom_order_id')->constrained('ms_CustomOrder')->cascadeOnDelete();
            $table->foreignId('updated_by')->constrained('ms_User')->cascadeOnDelete();
            $table->string('title', 150);
            $table->string('hasil', 255)->nullable();
            $table->enum('status', ['diproses', 'revisi', 'selesai'])->default('diproses');
            $table->text('catatan')->nullable();
            $table->dateTime('tanggal_update');
            $table->timestamps();
        });

        Schema::create('tr_Transaksi', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi', 50)->unique();
            $table->enum('tipe_order', ['regular', 'with_custom'])->default('regular');
            $table->foreignId('order_id')->constrained('tr_Order')->cascadeOnDelete();
            $table->foreignId('custom_order_id')->nullable()->constrained('ms_CustomOrder')->nullOnDelete();
            $table->enum('tipe_pembayaran', ['midtrans_snap'])->default('midtrans_snap');
            $table->string('payment_type', 50)->nullable();
            $table->enum('status_pembayaran', ['pending', 'paid', 'failed', 'expired'])->default('pending');
            $table->decimal('total_bayar', 12, 2);
            $table->string('snap_token', 255)->nullable();
            $table->string('bukti_pembayaran', 255)->nullable();
            $table->json('midtrans_response')->nullable();
            $table->dateTime('tanggal_bayar')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tr_Transaksi');
        Schema::dropIfExists('ms_StatusOrder');
        Schema::dropIfExists('ms_CustomOrder');
        Schema::dropIfExists('tr_OrderDetail');
        Schema::dropIfExists('tr_Order');
        Schema::dropIfExists('ms_Produk');
    }
};
