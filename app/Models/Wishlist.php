<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Wishlist extends Model
{
    protected $fillable = ['user_id', 'pro_id'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'pro_id');
    }
}
