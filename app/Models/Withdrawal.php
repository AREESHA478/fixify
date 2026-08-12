<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Withdrawal extends Model
{
    use HasFactory;

    protected $fillable = [
        'wallet_id',
        'amount',
        'method',
        'details',
        'status',
        'note',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'details' => 'json',
    ];

    public function wallet()
    {
        return $this->belongsTo(Wallet::class);
    }
}
