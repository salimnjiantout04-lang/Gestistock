<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\HasTenant;

class StockMovement extends Model
{
    use HasFactory, HasTenant;

    protected $fillable = [
        'product_id',
        'warehouse_id',
        'location_id',
        'user_id',
        'type',
        'quantity',
        'reason',
        'note',
        'quantity_before',
        'quantity_after',
        'tenant_id',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}