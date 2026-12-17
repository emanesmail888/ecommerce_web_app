<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Address extends Model
{
    protected $fillable = ['fullName', 'state', 'city', 'country', 'user_id', 'pinCode', 'payment_type'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
