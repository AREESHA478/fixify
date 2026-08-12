<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceProvider extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'phone',
        'bio',
        'city',
        'area',
        'service_category',
        'experience',
        'price_range',
        'status',
        'is_online',
        'avg_rating',
        'availability', // Add availability to fillable
        'bank_details',
        'easypaisa',
        'jazzcash',
        'profile_picture',
        'latitude',
        'longitude',
        'complete_address',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'availability' => 'array', // Cast availability to array
        'is_online' => 'boolean',
        'bank_details' => 'array', // Cast bank details to array
        'service_category' => 'array', // Cast service_category to array for multiple categories support
    ];

    /**
     * Get the categories as an array (helper accessor for backward compatibility).
     */
    public function getCategoriesAttribute()
    {
        $cat = $this->service_category;
        if (is_array($cat)) return $cat;
        if (is_string($cat) && $cat !== '') return [$cat];
        return [];
    }

    /**
     * Relationship: A service provider belongs to a user.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship: A service provider can have multiple services.
     */
    public function services()
    {
        return $this->hasMany(Service::class, 'provider_id');
    }

    /**
     * Relationship: A service provider can have multiple service areas.
     */
    public function serviceAreas()
    {
        return $this->hasMany(ServiceArea::class);
    }

    /**
     * Relationship: A service provider has many reviews.
     */
    public function reviews()
    {
        return $this->hasMany(Review::class, 'provider_id');
    }

    /**
     * Relationship: A service provider has many bookings.
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class, 'provider_id', 'user_id');
    }

    /**
     * Relationship: A service provider has many service requests
     */
    public function serviceRequests()
    {
        return $this->hasMany(ServiceRequest::class);
    }
}
