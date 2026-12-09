<?php

namespace Tests\Feature;

use App\Models\DataJurusan;
use App\Models\Order;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MidtransPaymentTest extends TestCase
{
    use RefreshDatabase;

    private function seedSampleData(string $tipeProduk = 'fisik'): array
    {
        $jurusan = DataJurusan::create([
            'kode_jurusan' => 'PPLG',
            'nama_jurusan' => 'Pengembangan Perangkat Lunak dan Gim',
        ]);

        $admin = User::create([
            'nama' => 'Admin TEFA',
            'email' => 'admin@test.local',
            'password' => 'password123',
            'no_hp' => '081111111111',
            'role' => 'admin',
        ]);

        $client = User::create([
            'nama' => 'Pembeli Uji',
            'email' => 'client@test.local',
            'password' => 'password123',
            'no_hp' => '082222222222',
            'role' => 'client',
        ]);

        $produk = Produk::create([
            'user_id' => $admin->id,
            'jurusan_id' => $jurusan->id,
            'nama_produk' => $tipeProduk === 'jasa' ? 'Pembuatan Web Company Profile' : 'Merchandise TEFA',
            'deskripsi' => 'Produk uji coba integrasi Midtrans.',
            'tipe_produk' => $tipeProduk,
            'harga' => 150000,
            'stok' => 10,
            'status' => 'aktif',
        ]);

        return [$admin, $client, $produk];
    }

    public function test_guest_is_redirected_to_login_when_accessing_checkout(): void
    {
        [, , $produk] = $this->seedSampleData();

        $response = $this->get(route('checkout.show', $produk->id));

        $response->assertRedirect(route('login'));
        $this->assertSame(route('checkout.show', $produk->id), session('url.intended'));
    }

    public function test_regular_checkout_creates_order_and_requests_midtrans_snap_token(): void
    {
        [, $client, $produk] = $this->seedSampleData('fisik');

        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'snap-token-regular-123',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-token-regular-123',
            ], 201),
        ]);

        $response = $this->actingAs($client)->post(route('checkout.store', $produk->id), [
            'qty' => 2,
            'no_hp_penerima' => '081234567890',
            'alamat_pengiriman' => 'Jl. Raya Wangun No. 21, Bogor',
            'catatan_pembeli' => 'Kirim sore hari',
        ]);

        $order = Order::first();
        $this->assertNotNull($order);
        $response->assertRedirect(route('pesanan.show', $order->invoice_number));

        $transaksi = Transaksi::first();
        $this->assertNotNull($transaksi);
        $this->assertSame('regular', $transaksi->tipe_order);
        $this->assertNull($transaksi->custom_order_id);
        $this->assertSame('snap-token-regular-123', $transaksi->snap_token);
        $this->assertSame(300000.0, (float) $transaksi->total_bayar);
    }

    public function test_jasa_checkout_unifies_custom_order_inside_transaksi(): void
    {
        [, $client, $produk] = $this->seedSampleData('jasa');

        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'snap-token-custom-456',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-token-custom-456',
            ], 201),
        ]);

        $this->actingAs($client)->post(route('checkout.store', $produk->id), [
            'qty' => 1,
            'pakai_custom' => '1',
            'title' => 'Website Profil Sekolah',
            'tipe_layanan' => 'Laravel Landing Page',
            'deskripsi_kebutuhan' => 'Butuh halaman profil sekolah dan galeri jurusan.',
        ])->assertRedirect();

        $transaksi = Transaksi::first();
        $this->assertNotNull($transaksi);
        $this->assertSame('with_custom', $transaksi->tipe_order);
        $this->assertNotNull($transaksi->custom_order_id);
        $this->assertSame('snap-token-custom-456', $transaksi->snap_token);
    }

    public function test_midtrans_webhook_validates_signature_and_updates_stock_idempotently(): void
    {
        [, $client, $produk] = $this->seedSampleData('fisik');
        config(['midtrans.server_key' => 'SB-Mid-server-test-key']);

        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'snap-token-789',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-token-789',
            ], 201),
        ]);

        $this->actingAs($client)->post(route('checkout.store', $produk->id), [
            'qty' => 3,
            'no_hp_penerima' => '081234567890',
            'alamat_pengiriman' => 'Bogor',
        ]);

        $transaksi = Transaksi::firstOrFail();

        $this->postJson(route('midtrans.notification'), [
            'order_id' => $transaksi->kode_transaksi,
            'status_code' => '200',
            'gross_amount' => '450000.00',
            'signature_key' => 'invalid-signature',
            'transaction_status' => 'settlement',
        ])->assertStatus(403);

        $validSignature = hash(
            'sha512',
            $transaksi->kode_transaksi . '200' . '450000.00' . 'SB-Mid-server-test-key'
        );

        $payload = [
            'order_id' => $transaksi->kode_transaksi,
            'status_code' => '200',
            'gross_amount' => '450000.00',
            'signature_key' => $validSignature,
            'transaction_status' => 'settlement',
            'payment_type' => 'qris',
        ];

        $this->postJson(route('midtrans.notification'), $payload)->assertOk();
        $this->postJson(route('midtrans.notification'), $payload)->assertOk();

        $transaksi->refresh();
        $produk->refresh();

        $this->assertSame('paid', $transaksi->status_pembayaran);
        $this->assertSame('qris', $transaksi->payment_type);
        $this->assertSame('diproses', $transaksi->order->order_status);
        $this->assertSame(7, $produk->stok);
    }

    public function test_manual_check_status_endpoint_syncs_from_midtrans_api(): void
    {
        [, $client, $produk] = $this->seedSampleData('fisik');

        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'snap-token-manual',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-token-manual',
            ], 201),
            'https://api.sandbox.midtrans.com/v2/*/status' => Http::response([
                'transaction_status' => 'settlement',
                'fraud_status' => 'accept',
                'payment_type' => 'bank_transfer',
            ], 200),
        ]);

        $this->actingAs($client)->post(route('checkout.store', $produk->id), [
            'qty' => 1,
            'no_hp_penerima' => '081234567890',
            'alamat_pengiriman' => 'Bogor',
        ]);

        $order = Order::firstOrFail();

        $this->actingAs($client)
            ->post(route('pesanan.check-status', $order->invoice_number))
            ->assertRedirect();

        $this->assertSame('paid', $order->transaksi->fresh()->status_pembayaran);
    }
}
