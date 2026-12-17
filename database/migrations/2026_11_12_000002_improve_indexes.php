<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Indexes tuned for the queries the app actually runs:
 *  - shop / category / sub-category listings filtered by price
 *  - new-arrival listing, product search
 *  - a user's orders, wishlist, reviews and "recently viewed" rows
 *
 * It also removes duplicate wishlist / recommendation rows so those
 * tables can carry UNIQUE keys (one row per user + product).
 */
return new class extends Migration
{
    private function isMysql(): bool
    {
        return in_array(DB::getDriverName(), ['mysql', 'mariadb'], true);
    }

    private function addIndexIfMissing(string $table, array|string $columns, string $name, string $type = 'index'): void
    {
        if (Schema::hasIndex($table, $name)) {
            return;
        }

        Schema::table($table, fn (Blueprint $t) => $t->{$type}($columns, $name));
    }

    private function hasForeignKey(string $table, string $column): bool
    {
        foreach (Schema::getForeignKeys($table) as $fk) {
            if ($fk['columns'] === [$column]) {
                return true;
            }
        }

        return false;
    }

    /** Keep the newest row of each (user, product) pair and return how many rows each pair had. */
    private function dedupe(string $table, string $productColumn): array
    {
        $groups = DB::table($table)
            ->selectRaw("user_id, {$productColumn} as product_id, MAX(id) as keep_id, COUNT(*) as total")
            ->groupBy('user_id', $productColumn)
            ->get();

        $keep = $groups->pluck('keep_id')->all();

        if ($keep !== []) {
            DB::table($table)->whereNotIn('id', $keep)->delete();
        }

        return $groups->all();
    }

    public function up(): void
    {
        // ---- products -------------------------------------------------------
        if (! $this->hasForeignKey('products', 'sub_category_id')) {
            Schema::table('products', function (Blueprint $table) {
                $table->foreign('sub_category_id')->references('id')->on('sub_categories')->cascadeOnDelete();
            });
        }

        $this->addIndexIfMissing('products', ['category_id', 'pro_price'], 'products_category_price_index');
        $this->addIndexIfMissing('products', ['sub_category_id', 'spl_price'], 'products_sub_category_spl_price_index');
        $this->addIndexIfMissing('products', ['new_arrival', 'created_at'], 'products_new_arrival_created_index');
        $this->addIndexIfMissing('products', 'pro_price', 'products_pro_price_index');
        $this->addIndexIfMissing('products', 'pro_code', 'products_pro_code_index');

        if ($this->isMysql()) {
            $this->addIndexIfMissing(
                'products',
                ['pro_name', 'pro_info', 'pro_name_ar', 'pro_info_ar'],
                'products_search_fulltext',
                'fullText'
            );
        } else {
            $this->addIndexIfMissing('products', 'pro_name', 'products_pro_name_index');
        }

        // ---- product properties (size -> colors lookup) --------------------
        $this->addIndexIfMissing('product_properties', ['product_id', 'size'], 'product_properties_product_size_index');

        // ---- orders ---------------------------------------------------------
        $this->addIndexIfMissing('orders', ['user_id', 'created_at'], 'orders_user_created_index');
        $this->addIndexIfMissing('orders', ['status', 'created_at'], 'orders_status_created_index');

        // ---- reviews --------------------------------------------------------
        $this->addIndexIfMissing('product_reviews', ['product_id', 'created_at'], 'product_reviews_product_created_index');

        // ---- wishlists: one row per user + product -------------------------
        $this->dedupe('wishlists', 'pro_id');
        $this->addIndexIfMissing('wishlists', ['user_id', 'pro_id'], 'wishlists_user_product_unique', 'unique');

        // ---- recommends: collapse repeated views into a counter ------------
        if (! Schema::hasColumn('recommends', 'views')) {
            Schema::table('recommends', function (Blueprint $table) {
                $table->unsignedInteger('views')->default(1)->after('product_id');
            });
        }

        foreach ($this->dedupe('recommends', 'product_id') as $group) {
            DB::table('recommends')->where('id', $group->keep_id)->update(['views' => $group->total]);
        }

        $this->addIndexIfMissing('recommends', ['user_id', 'product_id'], 'recommends_user_product_unique', 'unique');
        $this->addIndexIfMissing('recommends', ['user_id', 'updated_at'], 'recommends_user_updated_index');

        // ---- misc -----------------------------------------------------------
        $this->addIndexIfMissing('users', 'admin', 'users_admin_index');
        $this->addIndexIfMissing('contacts', 'created_at', 'contacts_created_index');
    }

    public function down(): void
    {
        // The sub-category FK is added by up() (see the products migration note).
        if ($this->hasForeignKey('products', 'sub_category_id')) {
            Schema::table('products', fn (Blueprint $t) => $t->dropForeign(['sub_category_id']));
        }

        // MySQL silently re-uses a composite index for a foreign key. Give every FK
        // column its own index again before the composite ones are dropped.
        foreach ([
            'products' => 'category_id', 'orders' => 'user_id', 'product_properties' => 'product_id',
            'product_reviews' => 'product_id', 'wishlists' => 'user_id', 'recommends' => 'user_id',
        ] as $table => $column) {
            if (! Schema::hasIndex($table, [$column])) {
                Schema::table($table, fn (Blueprint $t) => $t->index($column, "{$table}_{$column}_foreign"));
            }
        }

        $drop = [
            'products' => [
                'products_category_price_index', 'products_sub_category_spl_price_index',
                'products_new_arrival_created_index', 'products_pro_price_index', 'products_pro_code_index',
                'products_search_fulltext', 'products_pro_name_index',
            ],
            'product_properties' => ['product_properties_product_size_index'],
            'orders' => ['orders_user_created_index', 'orders_status_created_index'],
            'product_reviews' => ['product_reviews_product_created_index'],
            'recommends' => ['recommends_user_updated_index'],
            'users' => ['users_admin_index'],
            'contacts' => ['contacts_created_index'],
        ];

        foreach ($drop as $table => $indexes) {
            foreach ($indexes as $index) {
                if (Schema::hasIndex($table, $index)) {
                    Schema::table($table, fn (Blueprint $t) => $t->dropIndex($index));
                }
            }
        }

        // The user_id foreign keys keep their own *_user_id_foreign index, so the unique keys can go.
        foreach (['wishlists' => 'wishlists_user_product_unique', 'recommends' => 'recommends_user_product_unique'] as $table => $index) {
            if (Schema::hasIndex($table, $index)) {
                Schema::table($table, fn (Blueprint $t) => $t->dropUnique($index));
            }
        }
        if (Schema::hasColumn('recommends', 'views')) {
            Schema::table('recommends', fn (Blueprint $t) => $t->dropColumn('views'));
        }
    }
};
