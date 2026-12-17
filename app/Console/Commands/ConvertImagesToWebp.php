<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Models\User;
use App\Services\CatalogCache;
use App\Services\ImageService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Throwable;

/**
 * php artisan images:webp            convert product images + avatars, update the DB
 * php artisan images:webp --delete   also delete the original jpg/png files
 */
class ConvertImagesToWebp extends Command
{
    protected $signature = 'images:webp {--delete : Delete the original files after converting}';

    protected $description = 'Convert existing product images and avatars to optimized WebP (+ thumbnails)';

    public function handle(ImageService $images): int
    {
        if (! $images->supportsWebp()) {
            $this->error('Your PHP GD extension has no WebP support. Enable "extension=gd" in php.ini.');

            return self::FAILURE;
        }

        $this->convert($images, Product::query()->whereNotNull('image'), 'image', 'products');
        $this->convert($images, User::query()->where('avatar', '!=', 'default.png'), 'avatar', 'uploads/avatars');

        app(CatalogCache::class)->flush();
        $this->info('Done.');

        return self::SUCCESS;
    }

    private function convert(ImageService $images, $query, string $column, string $dir): void
    {
        $rows = $query->get(['id', $column]);
        $this->line("Converting {$rows->count()} file(s) in images/{$dir} ...");
        $bar = $this->output->createProgressBar($rows->count());

        foreach ($rows as $row) {
            $original = $row->{$column};

            try {
                $new = $images->convertExisting($dir, $original);
            } catch (Throwable $e) {
                $this->newLine();
                $this->warn("  skipped {$original}: {$e->getMessage()}");
                $new = null;
            }

            if ($new) {
                // Update without firing model events (avoids flushing the cache for every row).
                $row->newQuery()->whereKey($row->id)->update([$column => $new]);

                if ($this->option('delete') && $new !== $original) {
                    File::delete(public_path("images/{$dir}/{$original}"));
                }
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
    }
}
