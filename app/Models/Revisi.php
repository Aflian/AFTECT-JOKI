<?php

namespace App\Models;

use Database\Factories\RevisiFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['order_id', 'user_id', 'notes', 'revision_number', 'status'])]
class Revisi extends Model
{
    /** @use HasFactory<RevisiFactory> */
    use HasFactory;

    protected $table = 'revisi';

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
