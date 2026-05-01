<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id', 'name', 'description',
        'price', 'stock', 'image', 'status',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function imageUrl(): string
    {
        return $this->image
            ? asset('storage/' . $this->image)
            : asset('images/no-image.png');
    }

    public function stockStatus(): string
    {
        if ($this->stock === 0)  return 'out';
        if ($this->stock <= 10) return 'low';
        return 'in';
    }
}
