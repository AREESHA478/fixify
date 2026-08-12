<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'provider_id',
        'category_id',
        'title',
        'description',
        'price',
        'price_type',
        'image',
    ];

    /**
     * Relationship: A service belongs to a provider.
     */
    public function provider()
    {
        return $this->belongsTo(ServiceProvider::class, 'provider_id');
    }

    /**
     * Relationship: A service belongs to a category.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
