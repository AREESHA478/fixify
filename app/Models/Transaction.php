<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'wallet_id',
        'booking_id',
        'type',
        'category',
        'amount',
        'payment_method',
        'description',
        'status',
        'reference_id',
        'screenshot',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $appends = [
        'category_label',
        'category_icon',
        'category_color',
        'status_badge',
        'amount_signed',
        'amount_color',
        'date_label',
        'time_label',
        'transaction_id',
    ];

    public function wallet()
    {
        return $this->belongsTo(Wallet::class);
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function scopeNewestFirst($query)
    {
        return $query->orderBy('created_at', 'desc');
    }

    public function resolveCategory()
    {
        if ($this->category) {
            return $this->category;
        }

        $desc = strtolower($this->description ?? '');
        $isCredit = $this->type === 'credit';

        if (str_contains($desc, 'withdrawal') || str_contains($desc, 'withdraw')) {
            return 'withdrawal';
        }
        if (str_contains($desc, 'add money') || str_contains($desc, 'add funds') || str_contains($desc, 'funds added') || str_contains($desc, 'top') || str_contains($desc, 'top-up') || str_contains($desc, 'top up')) {
            return 'top_up';
        }
        if ($isCredit && (str_contains($desc, 'payment received') || str_contains($desc, 'cash payment received') || str_contains($desc, 'payment for booking'))) {
            return 'payment_received';
        }
        if (!$isCredit && (str_contains($desc, 'service payment') || str_contains($desc, 'payment for booking') || str_contains($desc, 'booking payment') || str_contains($desc, 'card (wallet)'))) {
            return 'booking_payment';
        }

        return $isCredit ? 'payment_received' : 'booking_payment';
    }

    public function getCategoryLabelAttribute()
    {
        return match ($this->resolveCategory()) {
            'top_up' => 'Wallet Top-Up',
            'booking_payment' => 'Booking Payment',
            'payment_received' => 'Payment Received',
            'withdrawal' => 'Withdrawal',
            default => ucfirst($this->type),
        };
    }

    public function getCategoryIconAttribute()
    {
        return match ($this->resolveCategory()) {
            'top_up' => 'fa-solid fa-plus',
            'booking_payment' => 'fa-solid fa-credit-card',
            'payment_received' => 'fa-solid fa-hand-holding-dollar',
            'withdrawal' => 'fa-solid fa-arrow-up-from-bracket',
            default => $this->type === 'credit' ? 'fa-solid fa-arrow-down' : 'fa-solid fa-arrow-up',
        };
    }

    public function getCategoryColorAttribute()
    {
        return match ($this->resolveCategory()) {
            'top_up' => [
                'bg' => '#dcfce7',
                'text' => '#16a34a',
                'border' => '#bbf7d0',
            ],
            'booking_payment' => [
                'bg' => '#fee2e2',
                'text' => '#dc2626',
                'border' => '#fecaca',
            ],
            'payment_received' => [
                'bg' => '#dbeafe',
                'text' => '#2563eb',
                'border' => '#bfdbfe',
            ],
            'withdrawal' => [
                'bg' => '#fef3c7',
                'text' => '#d97706',
                'border' => '#fde68a',
            ],
            default => [
                'bg' => $this->type === 'credit' ? '#dcfce7' : '#fee2e2',
                'text' => $this->type === 'credit' ? '#16a34a' : '#dc2626',
                'border' => $this->type === 'credit' ? '#bbf7d0' : '#fecaca',
            ],
        };
    }

    public function getStatusBadgeAttribute()
    {
        return match (strtolower($this->status)) {
            'completed' => [
                'bg' => '#dcfce7',
                'text' => '#16a34a',
                'label' => 'Completed',
                'icon' => 'fa-solid fa-circle-check',
            ],
            'pending' => [
                'bg' => '#fef3c7',
                'text' => '#d97706',
                'label' => 'Pending',
                'icon' => 'fa-regular fa-clock',
            ],
            'failed' => [
                'bg' => '#fee2e2',
                'text' => '#dc2626',
                'label' => 'Failed',
                'icon' => 'fa-solid fa-circle-xmark',
            ],
            default => [
                'bg' => '#e0e7ff',
                'text' => '#4338ca',
                'label' => ucfirst($this->status),
                'icon' => 'fa-solid fa-info-circle',
            ],
        };
    }

    public function getAmountSignedAttribute()
    {
        $prefix = $this->type === 'credit' ? '+' : '-';
        return $prefix . 'Rs. ' . number_format((float)$this->amount, 2);
    }

    public function getAmountColorAttribute()
    {
        return $this->type === 'credit' ? '#16a34a' : '#dc2626';
    }

    public function getDateLabelAttribute()
    {
        try {
            if ($this->created_at) {
                $dt = is_string($this->created_at) ? \Carbon\Carbon::parse($this->created_at) : $this->created_at->copy();
                return $dt->setTimezone('Asia/Karachi')->format('M d, Y');
            }
        } catch (\Exception $e) {}
        return '';
    }

    public function getTimeLabelAttribute()
    {
        try {
            if ($this->created_at) {
                $dt = is_string($this->created_at) ? \Carbon\Carbon::parse($this->created_at) : $this->created_at->copy();
                return $dt->setTimezone('Asia/Karachi')->format('h:i A');
            }
        } catch (\Exception $e) {}
        return '';
    }

    public function getTransactionIdAttribute()
    {
        return $this->reference_id ?: ('TXN-' . str_pad($this->id, 8, '0', STR_PAD_LEFT));
    }

    public static function hasRecentDuplicate($walletId, $type, $amount, $bookingId = null, $seconds = 10)
    {
        $query = static::where('wallet_id', $walletId)
            ->where('type', $type)
            ->where('amount', $amount)
            ->where('created_at', '>=', now()->subSeconds($seconds));

        if ($bookingId) {
            $query->where('booking_id', $bookingId);
        }

        return $query->exists();
    }
}
