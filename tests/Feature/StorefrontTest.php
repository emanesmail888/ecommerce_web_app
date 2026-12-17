<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use App\Models\Wishlist;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public static function pages(): array
    {
        return [['/'], ['/shop'], ['/items/1'], ['/products/1'], ['/newArrival'], ['/search?query=dress'], ['/product_details/2'], ['/cart'], ['/contact'], ['/login'], ['/register']];
    }

    /** @dataProvider pages */
    public function test_public_pages_render_in_english_and_arabic(string $url): void
    {
        $this->get($url)->assertOk()->assertSee('dir="ltr"', false);
        $this->withSession(['locale' => 'ar'])->get($url)->assertOk()->assertSee('dir="rtl"', false)->assertSee('bootstrap.rtl.min.css', false);
    }

    public function test_arabic_shows_arabic_product_names(): void
    {
        $this->withSession(['locale' => 'en'])->get('/product_details/2')->assertSee('Black dress for celebration');
        $this->withSession(['locale' => 'ar'])->get('/product_details/2')->assertSee('فستان أسود للسهرات');
    }

    public function test_language_switch_stores_choice(): void
    {
        $this->from('/shop')->get('/lang/ar')->assertRedirect('/shop')->assertSessionHas('locale', 'ar');
        $this->get('/lang/fr')->assertNotFound();
    }

    public function test_ajax_listing_returns_only_the_grid(): void
    {
        $this->get('/shop?min=100&max=500&sort=price_asc', ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()
            ->assertDontSee('<html', false)
            ->assertSee('product-card', false);
    }

    public function test_select_size_returns_json(): void
    {
        $this->getJson('/selectSize?product=1&size=XXL')->assertOk()->assertJsonCount(2)->assertJsonFragment(['color' => 'red']);
    }

    public function test_add_to_cart_uses_server_side_price(): void
    {
        $this->postJson('/cart/2', ['qty' => 1, 'size' => 'L', 'color' => 'green', 'newPrice' => 1])
            ->assertOk()->assertJson(['ok' => true, 'count' => 1]);

        $this->get('/cart')->assertSee(money(4500)); // variant price, not the posted "newPrice"
    }

    public function test_cannot_add_more_than_stock(): void
    {
        $this->postJson('/cart/6', ['qty' => 10])->assertStatus(422);
    }

    public function test_removing_from_wishlist_only_affects_current_user(): void
    {
        [$a, $b] = User::factory()->count(2)->create();
        Wishlist::create(['user_id' => $a->id, 'pro_id' => 1]);
        Wishlist::create(['user_id' => $b->id, 'pro_id' => 1]);

        $this->actingAs($a)->delete('/wishlist/1')->assertRedirect();

        $this->assertDatabaseMissing('wishlists', ['user_id' => $a->id, 'pro_id' => 1]);
        $this->assertDatabaseHas('wishlists', ['user_id' => $b->id, 'pro_id' => 1]);
    }

    public function test_viewing_a_product_twice_keeps_one_recommend_row(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/product_details/3');
        $this->actingAs($user)->get('/product_details/3');

        $this->assertDatabaseHas('recommends', ['user_id' => $user->id, 'product_id' => 3, 'views' => 2]);
        $this->assertDatabaseCount('recommends', 1);
    }

    public function test_catalog_cache_is_flushed_when_a_product_changes(): void
    {
        $this->get('/product_details/3')->assertSee('Dusty Rose slight dress');
        Product::find(3)->update(['pro_name' => 'Renamed dress']);
        $this->get('/product_details/3')->assertSee('Renamed dress');
    }

    public function test_signed_in_pages_render(): void
    {
        $user = User::where('email', 'customer@example.com')->first();
        foreach (['/profile', '/orders', '/address', '/password', '/profile/avatar', '/wishlist', '/chat'] as $url) {
            $this->actingAs($user)->get($url)->assertOk();
            $this->actingAs($user)->withSession(['locale' => 'ar'])->get($url)->assertOk();
        }
    }
}
