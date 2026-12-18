<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\HasTenant;

class Warehouse extends Model
{
    use HasFactory, HasTenant;

    protected $fillable = [
        'name',
        'code',
        'address',
        'manager_name',
        'phone',
        'active',
        'tenant_id',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];
}
