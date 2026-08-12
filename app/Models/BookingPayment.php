<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookingPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'transaction_id',
        'amount',
        'payment_method',
        'payment_gateway',
        'gateway_response',
        'status'
    ];

    protected $casts = [
        'gateway_response' => 'array'
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
