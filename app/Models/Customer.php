<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::created(fn (Customer $customer) => ActivityLog::record("Customer added: {$customer->name}"));
        static::updated(fn (Customer $customer) => ActivityLog::record("Customer updated: {$customer->name}"));
        static::deleted(fn (Customer $customer) => ActivityLog::record("Customer archived: {$customer->name}"));
    }

    protected $fillable = [
        'name',
        'company',
        'email',
        'phone',
        'status',
    ];

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }
}
