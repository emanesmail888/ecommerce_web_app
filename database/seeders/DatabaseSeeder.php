<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductProperty;
use App\Models\SubCategory;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Demo catalog (same data as the original database dump) with Arabic names.
 *   php artisan migrate:fresh --seed
 * Admin login: admin@example.com / password
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::factory()->create(['name' => 'Admin', 'email' => 'admin@example.com']);
        $admin->forceFill(['admin' => 1])->save();
        User::factory()->create(['name' => 'Customer', 'email' => 'customer@example.com']);

        $categories = [
            1 => ['Womens', 'نساء'], 2 => ['Mens', 'رجال'], 3 => ['Kids', 'أطفال'],
            4 => ['Sports Clothes', 'ملابس رياضية'], 5 => ['Swim Clothes', 'ملابس سباحة'],
        ];
        foreach ($categories as $id => [$en, $ar]) {
            Category::forceCreate(['id' => $id, 'name' => $en, 'name_ar' => $ar]);
        }

        $subs = [
            1 => ['Dresses', 'فساتين', 1], 2 => ['jackets', 'جواكت', 2], 3 => ['Chemises Women', 'قمصان نسائية', 1],
            4 => ['UnderWear', 'ملابس داخلية', 1], 5 => ['Chemises Mens', 'قمصان رجالي', 2], 6 => ['Tshirts', 'تيشيرتات', 2],
            7 => ['Dresses Kids', 'فساتين أطفال', 3], 8 => ['Tshirts Women', 'تيشيرتات نسائية', 1],
        ];
        foreach ($subs as $id => [$en, $ar, $cat]) {
            SubCategory::forceCreate(['id' => $id, 'name' => $en, 'name_ar' => $ar, 'category_id' => $cat]);
        }

        // Same column order as the products table (copy rows straight from phpMyAdmin):
        // id, pro_name, pro_name_ar, pro_code, pro_price, image, pro_info, pro_info_ar,
        // stock, category_id, sub_category_id, spl_price, new_arrival, created_at, updated_at
        $columns = [
            'id', 'pro_name', 'pro_name_ar', 'pro_code', 'pro_price', 'image', 'pro_info', 'pro_info_ar',
            'stock', 'category_id', 'sub_category_id', 'spl_price', 'new_arrival', 'created_at', 'updated_at',
        ];

        $products = [
            [1, 'Green, pink and light blue dress', 'فستان أخضر ووردي وأزرق فاتح', '123', 2000, 'lilac-dress-dq-22-4245-a-byjflc.webp', 'Green, pink and light blue dress', 'فستان أخضر ووردي وأزرق فاتح', 4, 1, 1, 1800, 1, '2026-11-12 02:10:16', '2026-12-11 01:37:05'],
            [2, 'Black dress for celebration', 'فستان أسود للسهرات', '456', 5000, 'black dress.jpg', 'Elegant black dress', null, 4, 1, 1, 4800, 1, '2026-11-12 02:10:16', '2026-11-12 02:10:16'],
            [3, 'Dusty Rose slight dress', 'فستان وردي غامق خفيف', '24567', 1800, 'ma108-dusty-rose-xhxqll.webp', 'Dusty Rose slight dress', 'فستان وردي غامق خفيف', 5, 1, 1, 1750, 1, '2026-11-12 02:10:16', '2026-12-11 01:31:36'],
            [4, 'Long dark blue dress', 'فستان كحلي طويل', '45678', 2000, 'ck2401-navy-front-hsasqp.webp', 'Long dark blue dress', 'فستان كحلي طويل', 5, 1, 1, 1900, 1, '2026-11-12 02:10:16', '2026-12-11 01:30:06'],
            [5, 'Red T-shirt for girls', 'تيشيرت أحمر للبنات', '134456', 100, 'tshirt red for girls.jpg', 'Red t-shirt for girls', null, 10, 1, 8, null, 0, '2026-11-12 02:10:16', '2026-11-12 02:10:16'],
            [6, 'Mid Night Dark Blue dress', 'فستان أزرق داكن منتصف الليل', '123476', 1500, '9192-midnight-ab-1o9dhh.webp', 'Mid Night Dark Blue dress', 'فستان أزرق داكن منتصف الليل', 3, 1, 1, 1400, 1, '2026-11-12 02:10:16', '2026-12-11 01:39:44'],
            [7, 'Chemise for woman', 'قميص نسائي', '87658', 200, 'chemise for woman.jpg', 'Chemise for woman', null, 7, 1, 3, null, 0, '2026-11-12 02:10:17', '2026-11-12 02:10:17'],
            [8, 'Black chemise for woman', 'قميص نسائي أسود', '67890', 300, '57337398-gflfez.webp', 'Chemise for woman', null, 6, 1, 3, 270, 1, '2026-11-12 02:10:17', '2026-12-11 01:27:07'],
            [9, 'White striped chemise', 'قميص أبيض مقلم', '678900', 200, 'chemis woman.jpg', 'White striped chemise for woman', null, 6, 1, 3, null, 0, '2026-11-12 02:10:17', '2026-11-12 02:10:17'],
            [10, 'Red and black T-shirt', 'تيشيرت أحمر وأسود', '588989', 160, 'tshirt red and black.jpg', 'Red and black t-shirt', null, 6, 2, 6, 140, 0, '2026-11-12 02:10:17', '2026-11-12 02:10:17'],
            [11, 'T-shirt for men', 'تيشيرت رجالي', '678905', 160, 'tshirt for men.jpg', 'T-shirt', null, 6, 2, 6, null, 0, '2026-11-12 02:10:17', '2026-11-12 02:10:17'],
            [12, 'Blue dress', 'فستان أزرق', '567789', 2200, '68229-sapphire-ab-dav1lj.webp', 'Blue dress', 'فستان أزرق', 16, 1, 1, 2100, 1, '2026-11-12 02:10:17', '2026-12-11 01:32:20'],
            [13, 'Blue T-shirt for girls', 'تيشيرت أزرق للبنات', '46789', 130, 'blue_women tshirt.jpg', 'Blue t-shirt for girls', null, 6, 1, 8, 110, 0, '2026-11-12 02:10:17', '2026-11-12 02:10:17'],
            [14, 'Red-black dress', 'فستان أحمر وأسود', '5678', 3600, 'dress-red-black.jpg', 'Red and black dress', null, 4, 1, 1, 3400, 0, '2026-11-12 02:10:17', '2026-11-12 02:10:17'],
            [15, 'Black shoulder dress', 'فستان أسود بكتف', '45679', 1800, 'black  shoulder dress.jpg', 'Black shoulder dress', null, 15, 1, 1, 1750, 0, '2026-11-12 02:10:17', '2026-11-12 02:10:17'],
            [16, 'Dress with dark gray', 'فستان باللون الرمادي الداكن', '34567', 2000, 'j883-midnight-grey-front-05ifvr.webp', 'Dress with dark gray', 'فستان باللون الرمادي الداكن', 5, 1, 1, 1900, 1, '2026-11-12 02:10:17', '2026-12-11 01:42:11'],
            [17, 'Dark green dress', 'فستان أخضر غامق', '45338', 1900, '4444huntergreen-4-vwfpar.webp', 'Dark green dress', 'فستان أخضر غامق', 10, 1, 1, 1800, 1, '2026-11-12 02:10:17', '2026-12-11 02:17:17'],
            [23, 'Nina Red Sparkle Christmas Dress', 'فستان نينا الأحمر اللامع', '4678876', 2500, 'A Little Lacey.jpg', 'A gorgeous girls red Christmas dress with sparkle tulle, puffed sleeves and a V-back.', null, 300, 3, 7, 2300, 1, '2026-11-12 02:10:17', '2026-11-12 02:10:17'],
            [24, 'All-Over Print Shirt Dress', 'فستان قميص مطبوع', '3456778', 500, 'kids girl.jpg', 'Shirt dress with all-over print, collared neck, volume sleeves and pockets. Soft cotton.', null, 100, 3, 7, 490, 1, '2026-11-12 02:10:17', '2026-11-12 02:10:17'],
        ];

        foreach ($products as $row) {
            Product::forceCreate(array_combine($columns, $row));
        }

        // Sizes / colors – same column order as the product_properties table:
        // id, product_id, size, color, product_price, created_at, updated_at
        $propertyColumns = ['id', 'product_id', 'size', 'color', 'product_price', 'created_at', 'updated_at'];

        $properties = [
            [1, 1, 'XL', 'blue', 1700, '2026-11-12 02:10:17', '2026-11-12 02:10:17'],
            [2, 1, 'XXL', 'red', 1700, '2026-11-12 02:10:17', '2026-11-12 02:10:17'],
            [3, 1, 'XXL', 'black', 1900, '2026-11-12 02:10:17', '2026-11-12 02:10:17'],
            [4, 2, 'L', 'green', 4500, '2026-11-12 02:10:17', '2026-11-12 02:10:17'],
            [5, 2, 'XL', 'black', 4800, '2026-11-12 02:10:17', '2026-11-12 02:10:17'],
            [6, 6, 'L', 'red', 1400, '2026-11-12 02:10:17', '2026-11-12 02:10:17'],
            [7, 6, 'L', 'black', 1400, '2026-11-12 02:10:17', '2026-11-12 02:10:17'],
            [8, 6, 'XL', 'orange', 1400, '2026-11-12 02:10:17', '2026-11-12 02:10:17'],
            [9, 12, 'XL', 'olive', 2100, '2026-11-12 02:10:17', '2026-11-12 02:10:17'],
            [10, 12, 'XXL', 'green', 2200, '2026-11-12 02:10:17', '2026-11-12 02:10:17'],
            [11, 1, 'S', 'pink', 1800, '2026-12-11 01:35:44', '2026-12-11 01:35:44'],
            [12, 1, 'XS', 'white', 1800, '2026-12-11 01:35:59', '2026-12-11 01:35:59'],
            [13, 6, 'XL', 'blue', 1400, '2026-12-11 01:39:04', '2026-12-11 01:39:04'],
            [14, 6, 'L', 'brown', 1400, '2026-12-11 01:39:23', '2026-12-11 01:39:23'],
            [15, 16, 'L,Xl,XXl', 'grey', 1900, '2026-12-11 01:44:02', '2026-12-11 01:44:02'],
            [16, 6, 'XL', 'cyan', 1400, '2026-12-11 02:06:55', '2026-12-11 02:06:55'],
            [18, 6, 'XL', 'silver', 1400, '2026-12-11 02:16:05', '2026-12-11 02:16:05'],
            [19, 17, 'XL', 'brown', 1800, '2026-12-11 02:16:59', '2026-12-11 02:16:59'],
            [20, 12, 'XL', 'blue', 2100, '2026-12-11 03:42:24', '2026-12-11 03:42:24'],
            [21, 12, 'XL', 'grey', 2100, '2026-12-11 03:42:47', '2026-12-11 03:42:47'],
            [22, 12, 'L', 'rose', 2100, '2026-12-11 03:43:13', '2026-12-11 03:44:38'],
            [23, 12, 'XL', 'green', 2100, '2026-12-11 04:01:57', '2026-12-11 04:01:57'],
        ];

        foreach ($properties as $row) {
            ProductProperty::forceCreate(array_combine($propertyColumns, $row));
        }
    }
}
