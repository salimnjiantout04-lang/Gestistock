<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\HasTenant;

class TransferItem extends Model
{
    use HasFactory, HasTenant;

    protected $fillable = [
        'transfer_id',
        'product_id',
        'quantity',
        'tenant_id',
    ];

    public function transfer()
    {
        return $this->belongsTo(Transfer::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
