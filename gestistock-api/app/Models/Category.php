<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\HasTenant;

class Category extends Model
{
    use HasFactory, HasTenant;

    protected $fillable = ['name', 'description', 'tenant_id'];

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}