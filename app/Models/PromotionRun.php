<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PromotionRun extends Model
{
    public const STATUS_PROCESSING =
        'processing';

    public const STATUS_PARTIAL =
        'partial';

    public const STATUS_COMPLETED =
        'completed';

    protected $fillable = [
        'school_id',
        'source_period_id',
        'destination_period_id',
        'status',
        'total_students',
        'resolved_students',
        'pending_students',
        'executed_at',
    ];

    protected function casts(): array
    {
        return [
            'executed_at' => 'datetime',
        ];
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(
            School::class
        );
    }

    public function sourcePeriod(): BelongsTo
    {
        return $this->belongsTo(
            AcademicPeriod::class,
            'source_period_id'
        );
    }

    public function destinationPeriod(): BelongsTo
    {
        return $this->belongsTo(
            AcademicPeriod::class,
            'destination_period_id'
        );
    }

    public function groups(): HasMany
    {
        return $this->hasMany(
            PromotionGroupResult::class
        );
    }

    public function students(): HasMany
    {
        return $this->hasMany(
            PromotionStudentResult::class
        );
    }
}