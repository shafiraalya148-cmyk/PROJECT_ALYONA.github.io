<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'author',
        'price',
        'stock',
        'discount',
        'image',
        'description'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
