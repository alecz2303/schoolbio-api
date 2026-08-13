<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PromotionGroupResult extends Model
{
    public const STATUS_PENDING =
        'pending';

    public const STATUS_PARTIAL =
        'partial';

    public const STATUS_COMPLETED =
        'completed';

    protected $fillable = [
        'promotion_run_id',
        'source_group_id',
        'destination_group_id',
        'action',
        'status',
        'total_students',
        'resolved_students',
        'pending_students',
    ];

    public function promotionRun(): BelongsTo
    {
        return $this->belongsTo(
            PromotionRun::class
        );
    }

    public function sourceGroup(): BelongsTo
    {
        return $this->belongsTo(
            Group::class,
            'source_group_id'
        );
    }

    public function destinationGroup(): BelongsTo
    {
        return $this->belongsTo(
            Group::class,
            'destination_group_id'
        );
    }

    public function students(): HasMany
    {
        return $this->hasMany(
            PromotionStudentResult::class
        );
    }
}