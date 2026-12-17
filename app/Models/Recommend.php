<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** "Recently viewed" – one row per user + product with a view counter. */
class Recommend extends Model
{
    protected $fillable = ['product_id', 'user_id', 'views'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
