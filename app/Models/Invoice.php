<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Invoice extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::saving(function (Invoice $invoice): void {
            if ($invoice->status === 'paid' && blank($invoice->paid_at)) {
                $invoice->paid_at = now();
            } elseif ($invoice->status !== 'paid') {
                $invoice->paid_at = null;
            }
        });

        static::created(fn (Invoice $invoice) => ActivityLog::record("Invoice {$invoice->number} created."));
        static::updated(fn (Invoice $invoice) => ActivityLog::record("Invoice {$invoice->number} updated."));
        static::deleted(fn (Invoice $invoice) => ActivityLog::record("Invoice {$invoice->number} deleted."));
    }

    protected $fillable = [
        'customer_id',
        'number',
        'amount',
        'status',
        'due_at',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'due_at' => 'date',
            'paid_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
