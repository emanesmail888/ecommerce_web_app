<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class AdminCatalogTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->admin = User::admins()->first();
    }

    public function test_product_image_is_converted_to_webp_with_thumbnail(): void
    {
        $this->actingAs($this->admin)->post('/admin/product', [
            'pro_name' => 'Linen shirt', 'pro_name_ar' => 'قميص كتان', 'pro_code' => 'LIN-1',
            'pro_price' => 900, 'pro_info' => 'Soft linen', 'stock' => 5,
            'category_id' => 2, 'sub_category_id' => 5,
            'image' => UploadedFile::fake()->image('Linen Shirt.jpg', 1600, 2000),
        ])->assertRedirect();

        $product = Product::where('pro_code', 'LIN-1')->firstOrFail();
        $this->assertStringEndsWith('.webp', $product->image);

        $full = public_path('images/products/'.$product->image);
        $thumb = public_path('images/products/thumbs/'.$product->image);
        $this->assertFileExists($full);
        $this->assertFileExists($thumb);
        $this->assertSame(1200, getimagesize($full)[0]);
        $this->assertSame(400, getimagesize($thumb)[0]);
        $this->assertSame('image/webp', getimagesize($full)['mime']);

        $this->actingAs($this->admin)->delete("/admin/product/{$product->id}")->assertRedirect();
        $this->assertFileDoesNotExist($full);
        $this->assertFileDoesNotExist($thumb);
    }

    public function test_sale_price_can_be_set_via_ajax(): void
    {
        $this->actingAs($this->admin)->patchJson('/admin/product/3/sale', ['spl_price' => 999])->assertOk();
        $this->assertSame(999, Product::find(3)->spl_price);
    }

    public function test_categories_and_sub_categories_crud(): void
    {
        $this->actingAs($this->admin)->post('/admin/category', ['name' => 'Shoes', 'name_ar' => 'أحذية'])->assertRedirect();
        $this->assertDatabaseHas('categories', ['name' => 'Shoes', 'name_ar' => 'أحذية']);

        $this->actingAs($this->admin)->post('/admin/category', ['name' => 'Sneakers', 'category_id' => 2])->assertRedirect();
        $this->assertDatabaseHas('sub_categories', ['name' => 'Sneakers', 'category_id' => 2]);

        $this->actingAs($this->admin)->put('/admin/category/2?type=sub', ['name' => 'Jackets', 'name_ar' => 'جواكت', 'category_id' => 2])->assertRedirect();
        $this->assertDatabaseHas('sub_categories', ['id' => 2, 'name' => 'Jackets']);
    }

    public function test_variants_crud(): void
    {
        $this->actingAs($this->admin)->post('/admin/sumbitProperty/3', ['product_id' => 3, 'size' => 'M', 'color' => 'pink', 'product_price' => 1700])
            ->assertRedirect(route('product.edit', 3));
        $this->assertDatabaseHas('product_properties', ['product_id' => 3, 'size' => 'M', 'color' => 'pink']);
    }

    protected function tearDown(): void
    {
        foreach (File::glob(public_path('images/products/{,thumbs/}linen-shirt-*.webp'), GLOB_BRACE) as $file) {
            File::delete($file);
        }
        parent::tearDown();
    }
}
