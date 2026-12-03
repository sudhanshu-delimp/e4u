<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'payment_history_id',
        'item_id',
        'item_type',
        'amount',
        'adjustment_amount',
        'net_amount'

    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    protected static function booted()
    {
        static::creating(function ($paymentItem) {

            $paymentHistory = PaymentHistory::find($paymentItem->payment_history_id);

            if ($paymentHistory && $paymentHistory->service === 'Profile Upgrade') {

                $paymentItem->adjustment_amount = $paymentItem->amount - $paymentHistory->amount;

                $paymentItem->net_amount = $paymentItem->amount - $paymentItem->adjustment_amount;

            } else {

                $paymentItem->adjustment_amount = 0.00;
                $paymentItem->net_amount = $paymentItem->amount;

            }
        });
    }

    public function payment()
    {
        return $this->belongsTo(PaymentHistory::class, 'payment_history_id');
    }

    public function item()
    {
        return $this->morphTo();
    }
}
