<?php

namespace App\Models;

use Database\Factories\OrderfilesFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['order_id', 'file_name', 'file_path', 'file_type', 'file_size', 'type'])]
class Orderfiles extends Model
{
    /** @use HasFactory<OrderfilesFactory> */
    use HasFactory;

    protected $table = 'orderfiles';

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
