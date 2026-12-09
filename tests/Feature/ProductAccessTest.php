<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Desa;
use App\Models\Kecamatan;
use App\Models\Product;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductAccessTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;
    private Umkm $umkm;
    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $kecamatan = Kecamatan::forceCreate(['nama_kecamatan' => 'K']);
        $desa = Desa::forceCreate(['nama_desa' => 'D', 'kecamatan_id' => $kecamatan->id]);
        $category = Category::forceCreate(['name' => 'C']);

        $this->owner = User::factory()->create();
        $this->umkm = Umkm::forceCreate([
            'user_id' => $this->owner->id, 'nama' => 'Toko', 'deskripsi' => 'x', 'kategori' => 'x',
            'link_whatsapp' => 'x', 'link_marketplace' => 'x', 'alamat' => 'x',
            'kecamatan' => $kecamatan->id, 'desa' => $desa->id, 'link_google_maps' => 'x', 'disetujui' => true,
        ]);
        $this->product = Product::forceCreate([
            'name' => 'Keripik', 'description' => 'x', 'price' => 1000,
            'umkm_id' => $this->umkm->id, 'category_id' => $category->id,
        ]);
    }

    private function productPayload(): array
    {
        return ['name' => 'Diubah', 'description' => 'x', 'price' => 2000, 'category_id' => $this->product->category_id];
    }

    public function test_guest_cannot_update_or_delete_product(): void
    {
        $this->put(route('products.update', $this->product), $this->productPayload())->assertRedirect(route('login'));
        $this->delete(route('products.destroy', $this->product))->assertRedirect(route('login'));
        $this->assertDatabaseHas('products', ['id' => $this->product->id, 'name' => 'Keripik']);
    }

    public function test_other_user_cannot_update_or_delete_product(): void
    {
        $other = User::factory()->create();

        $this->actingAs($other)->put(route('products.update', $this->product), $this->productPayload())->assertForbidden();
        $this->actingAs($other)->delete(route('products.destroy', $this->product))->assertForbidden();
        $this->assertDatabaseHas('products', ['id' => $this->product->id, 'name' => 'Keripik']);
    }

    public function test_other_user_cannot_update_umkm(): void
    {
        $other = User::factory()->create();

        $this->actingAs($other)->put(route('umkms.update', $this->umkm), [])->assertForbidden();
    }

    public function test_owner_and_admin_can_update_and_delete_product(): void
    {
        $this->actingAs($this->owner)->put(route('products.update', $this->product), $this->productPayload())->assertRedirect();
        $this->assertDatabaseHas('products', ['id' => $this->product->id, 'name' => 'Diubah']);

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->delete(route('products.destroy', $this->product))->assertRedirect();
        $this->assertDatabaseMissing('products', ['id' => $this->product->id]);
    }

    public function test_only_approved_umkm_can_upload_product(): void
    {
        $payload = $this->productPayload();

        $this->actingAs(User::factory()->create())->get(route('products.upload'))->assertForbidden();
        $this->actingAs(User::factory()->create())->post(route('products.store'), $payload)->assertForbidden();

        $this->umkm->update(['disetujui' => false]);
        $this->actingAs($this->owner)->post(route('products.store'), $payload)->assertForbidden();
        $this->assertSame(1, Product::count());

        $this->umkm->update(['disetujui' => true]);
        // fresh(): request nyata selalu memuat user baru, bukan relasi yang tersimpan dari request sebelumnya
        $this->actingAs($this->owner->fresh())->post(route('products.store'), $payload)->assertSessionHas('success');
        $this->assertSame(2, Product::count());
    }

    public function test_user_can_register_only_one_umkm(): void
    {
        $user = User::factory()->create();
        $payload = [
            'nama' => 'Baru', 'deskripsi' => 'x', 'kategori' => 'x', 'alamat' => 'x',
            'link_whatsapp' => 'x', 'link_marketplace' => 'x', 'link_google_maps' => 'x',
            'kecamatan' => $this->umkm->kecamatan, 'desa' => $this->umkm->desa,
        ];

        $this->actingAs($user)->post(route('umkms.store'), $payload)->assertSessionHas('success');
        $this->actingAs($user)->post(route('umkms.store'), $payload)->assertSessionHas('error');
        $this->assertSame(1, Umkm::where('user_id', $user->id)->count());
    }

    public function test_admin_pages_reject_normal_user(): void
    {
        $this->get(route('admin.umkm-aktif.index'))->assertRedirect(route('login'));
        $this->actingAs($this->owner)->get(route('admin.umkm-aktif.index'))->assertRedirect('/dashboard');
    }
}
