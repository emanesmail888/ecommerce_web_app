<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class ProductGalleryTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private array $created = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->admin = User::admins()->first();
    }

    private function upload(int $productId, int $count): void
    {
        $product = Product::findOrFail($productId);
        $files = [];
        for ($i = 1; $i <= $count; $i++) {
            $files[] = UploadedFile::fake()->image("gallery test {$i}.jpg", 900, 1200);
        }

        $this->actingAs($this->admin)->put("/admin/product/{$productId}", [
            'pro_name' => $product->pro_name, 'pro_code' => $product->pro_code, 'pro_price' => $product->pro_price,
            'pro_info' => $product->pro_info, 'stock' => $product->stock, 'category_id' => $product->category_id,
            'sub_category_id' => $product->sub_category_id, 'images' => $files,
        ])->assertRedirect(route('product.edit', $productId))->assertSessionHasNoErrors();

        $this->created = array_merge($this->created, ProductImage::pluck('image')->all());
    }

    public function test_admin_uploads_gallery_and_it_shows_on_product_page_and_cards(): void
    {
        $this->upload(2, 3);

        $images = Product::find(2)->images;
        $this->assertCount(3, $images);
        $this->assertSame([1, 2, 3], $images->pluck('sort_order')->all());
        foreach ($images as $image) {
            $this->assertStringEndsWith('.webp', $image->image);
            $this->assertFileExists(public_path('images/products/thumbs/'.$image->image));
        }

        // product page: 4 thumbnails (main + 3), arrows and counter
        $this->get('/product_details/2')->assertOk()
            ->assertSee('class="gallery-thumb', false)
            ->assertSee('/ 4', false)
            ->assertSee(rawurlencode($images[0]->image), false);

        // cards (shop + home): second photo on hover
        $this->get('/shop?sort=price_desc')->assertOk()->assertSee('class="img-hover"', false); // product 2 is the most expensive
        $this->upload(24, 1); // product 24 is among the newest, so it is on the home page
        $this->get('/')->assertOk()->assertSee('has-hover', false);

        // admin edit page lists them
        $this->actingAs($this->admin)->get('/admin/product/2/edit')->assertOk()->assertSee('admin-photo', false);
    }

    public function test_make_main_swaps_photos_and_delete_removes_files(): void
    {
        $this->upload(2, 2);
        $first = Product::find(2)->images->first();
        $oldMain = Product::find(2)->image;
        $newMain = $first->image;

        $this->actingAs($this->admin)->patch("/admin/product-images/{$first->id}/main")->assertRedirect(route('product.edit', 2));
        $this->assertSame($newMain, Product::find(2)->image);
        $this->assertSame($oldMain, $first->fresh()->image);

        $second = Product::find(2)->images->last();
        $this->actingAs($this->admin)->delete("/admin/product-images/{$second->id}")->assertRedirect(route('product.edit', 2));
        $this->assertModelMissing($second);
        $this->assertFileDoesNotExist(public_path('images/products/'.$second->image));
    }

    public function test_product_page_without_gallery_has_no_thumbnails(): void
    {
        $this->get('/product_details/3')->assertOk()->assertDontSee('class="gallery-thumb', false);
    }

    public function test_deleting_a_product_deletes_its_gallery_files(): void
    {
        $this->upload(3, 2);
        $files = ProductImage::where('product_id', 3)->pluck('image');

        $this->actingAs($this->admin)->delete('/admin/product/3')->assertRedirect();

        $this->assertDatabaseMissing('product_images', ['product_id' => 3]);
        foreach ($files as $file) {
            $this->assertFileDoesNotExist(public_path('images/products/'.$file));
        }
    }

    public function test_gallery_validation(): void
    {
        $product = Product::find(2);
        $this->actingAs($this->admin)->put('/admin/product/2', [
            'pro_name' => $product->pro_name, 'pro_code' => $product->pro_code, 'pro_price' => $product->pro_price,
            'pro_info' => $product->pro_info, 'stock' => $product->stock, 'category_id' => 1, 'sub_category_id' => 1,
            'images' => [UploadedFile::fake()->create('doc.pdf', 10, 'application/pdf')],
        ])->assertSessionHasErrors('images.0');
    }

    protected function tearDown(): void
    {
        foreach (File::glob(public_path('images/products/{,thumbs/}gallery-test-*.webp'), GLOB_BRACE) as $file) {
            File::delete($file);
        }
        parent::tearDown();
    }
}
