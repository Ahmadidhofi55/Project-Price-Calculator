<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    use HasUuids;

    protected $fillable = [
        'project_id',
        'payment_method_id',
        'amount',
        'payment_type',
        'transaction_date',
        'proof_image',
        'notes',
        'status',
    ];

    protected $casts = [
        'transaction_date' => 'date',
        'amount' => 'decimal:2',
    ];

    protected static function booted()
    {
        static::creating(function ($transaction) {
            $now = Carbon::now();
            $prefix = 'INV/' . $now->format('Ym') . '/';

            $lastTransaction = self::where('invoice_number', 'like', $prefix . '%')
                ->orderBy('created_at', 'desc')
                ->first();

            if ($lastTransaction) {
                $lastNumber = intval(str_replace($prefix, '', $lastTransaction->invoice_number));
                $newNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
            } else {
                $newNumber = '001';
            }

            $transaction->invoice_number = $prefix . $newNumber;
        });
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class);
    }
}
