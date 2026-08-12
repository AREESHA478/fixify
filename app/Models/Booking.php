<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'service_id',
        'provider_id',
        'booking_date',
        'booking_time',
        'address',
        'area',
        'city',
        'latitude',
        'longitude',
        'status',
        'message',
        'image',
        'total_price',
        'offered_price',
        'payment_method',
        'payment_status',
        'payment_screenshot',
        'estimator_details',
        'completed_at',
    ];

    protected $casts = [
        'completed_at' => 'datetime',
        'estimator_details' => 'array',
    ];

    /**
     * Relationship: A booking belongs to a customer (User).
     */
    public function customer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relationship: A booking belongs to a service provider (User).
     */
    public function provider()
    {
        return $this->belongsTo(User::class, 'provider_id');
    }

    /**
     * Relationship: A booking belongs to a service.
     */
    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Relationship: A booking has many messages.
     */
    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    /**
     * Relationship: A booking has many status logs.
     */
    public function statusLogs()
    {
        return $this->hasMany(BookingStatusLog::class);
    }

    /**
     * Relationship: A booking has many booking payments.
     */
    public function bookingPayments()
    {
        return $this->hasMany(BookingPayment::class);
    }

    /**
     * Relationship: A booking has many manual payments.
     */
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Relationship: Get all wallet transactions for this booking (via both user & provider wallets)
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Relationship: A booking has one review.
     */
    public function review()
    {
        return $this->hasOne(Review::class);
    }
}
