<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Project extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::created(fn (Project $project) => ActivityLog::record("Project created: {$project->name}"));
        static::updated(fn (Project $project) => ActivityLog::record("Project updated: {$project->name}"));
        static::deleted(fn (Project $project) => ActivityLog::record("Project deleted: {$project->name}"));
    }

    protected $fillable = [
        'customer_id',
        'name',
        'status',
        'priority',
        'progress',
        'budget',
        'deadline',
    ];

    protected function casts(): array
    {
        return [
            'budget' => 'decimal:2',
            'deadline' => 'date',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
