<?php

namespace Tests\Feature;

use App\Models\DataJurusan;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminEtalaseCrudTest extends TestCase
{
    use RefreshDatabase;

    private function seedAccountsAndJurusan(): array
    {
        $jurusan = DataJurusan::create([
            'kode_jurusan' => 'DKV',
            'nama_jurusan' => 'Desain Komunikasi Visual',
        ]);

        $admin = User::create([
            'nama' => 'Admin TEFA',
            'email' => 'admin@test.local',
            'password' => 'password123',
            'no_hp' => '081111111111',
            'role' => 'admin',
        ]);

        $client = User::create([
            'nama' => 'Client Biasa',
            'email' => 'client@test.local',
            'password' => 'password123',
            'no_hp' => '082222222222',
            'role' => 'client',
        ]);

        return [$jurusan, $admin, $client];
    }

    public function test_guest_and_client_cannot_access_admin_etalase_crud(): void
    {
        [$jurusan, $admin, $client] = $this->seedAccountsAndJurusan();

        $produk = Produk::create([
            'user_id' => $admin->id,
            'jurusan_id' => $jurusan->id,
            'nama_produk' => 'Poster DKV',
            'deskripsi' => 'Desain poster acara.',
            'tipe_produk' => 'jasa',
            'harga' => 100000,
            'stok' => 5,
            'status' => 'aktif',
        ]);

        $this->get(route('admin.etalase.index'))->assertRedirect(route('login'));
        $this->post(route('admin.etalase.store'), [])->assertRedirect(route('login'));

        $this->actingAs($client)->get(route('admin.etalase.index'))->assertStatus(403);
        $this->actingAs($client)->get(route('admin.etalase.create'))->assertStatus(403);
        $this->actingAs($client)->post(route('admin.etalase.store'), [])->assertStatus(403);
        $this->actingAs($client)->get(route('admin.etalase.edit', $produk->id))->assertStatus(403);
        $this->actingAs($client)->put(route('admin.etalase.update', $produk->id), [])->assertStatus(403);
        $this->actingAs($client)->delete(route('admin.etalase.destroy', $produk->id))->assertStatus(403);
    }

    public function test_admin_can_create_update_and_delete_etalase_product(): void
    {
        Storage::fake('public');
        [$jurusan, $admin] = $this->seedAccountsAndJurusan();

        $this->actingAs($admin)->get(route('admin.etalase.index'))->assertOk();

        $this->actingAs($admin)->post(route('admin.etalase.store'), [
            'jurusan_id' => $jurusan->id,
            'nama_produk' => 'Jasa Desain Kemasan',
            'deskripsi' => 'Layanan desain kemasan UMKM.',
            'tipe_produk' => 'jasa',
            'harga' => 150000,
            'stok' => 10,
            'gambar' => UploadedFile::fake()->image('kemasan.jpg', 600, 400),
        ])->assertRedirect(route('admin.etalase.index'));

        $produk = Produk::firstOrFail();
        $this->assertNotNull($produk->gambar);
        $this->assertSame('aktif', $produk->status);
        Storage::disk('public')->assertExists($produk->gambar);

        $oldImage = $produk->gambar;

        $this->actingAs($admin)->put(route('admin.etalase.update', $produk->id), [
            'jurusan_id' => $jurusan->id,
            'nama_produk' => 'Jasa Desain Kemasan Pro',
            'deskripsi' => 'Layanan desain kemasan lengkap.',
            'tipe_produk' => 'jasa',
            'harga' => 200000,
            'stok' => 12,
            'hapus_gambar' => '1',
        ])->assertRedirect(route('admin.etalase.index'));

        $produk->refresh();
        $this->assertSame('Jasa Desain Kemasan Pro', $produk->nama_produk);
        $this->assertSame('aktif', $produk->status);
        $this->assertNull($produk->gambar);
        Storage::disk('public')->assertMissing($oldImage);

        $this->actingAs($admin)->delete(route('admin.etalase.destroy', $produk->id))
            ->assertRedirect(route('admin.etalase.index'));

        $this->assertDatabaseMissing('ms_Produk', ['id' => $produk->id]);
    }

    public function test_admin_cannot_delete_product_that_already_has_orders(): void
    {
        [$jurusan, $admin, $client] = $this->seedAccountsAndJurusan();

        $produk = Produk::create([
            'user_id' => $admin->id,
            'jurusan_id' => $jurusan->id,
            'nama_produk' => 'Video Promosi',
            'deskripsi' => 'Produksi video.',
            'tipe_produk' => 'jasa',
            'harga' => 300000,
            'stok' => 5,
            'status' => 'aktif',
        ]);

        $order = Order::create([
            'client_id' => $client->id,
            'invoice_number' => 'INV-TEST-001',
            'total_harga' => 300000,
            'order_status' => 'pending',
            'tanggal_order' => now(),
        ]);

        OrderDetail::create([
            'order_id' => $order->id,
            'produk_id' => $produk->id,
            'qty' => 1,
            'harga_satuan' => 300000,
            'subtotal' => 300000,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.etalase.destroy', $produk->id))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('ms_Produk', ['id' => $produk->id]);
    }
}
