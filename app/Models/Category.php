<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model; // ✅ Make sure this line exists
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'image_url',
    ];

    // Relationship: one category has many products
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
