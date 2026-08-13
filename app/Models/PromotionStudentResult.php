<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PromotionStudentResult extends Model
{
    public const RESOLUTION_PENDING =
        'pending';

    public const RESOLUTION_PROMOTED =
        'promoted';

    public const RESOLUTION_KEPT =
        'kept';

    public const RESOLUTION_GRADUATED =
        'graduated';

    public const RESOLUTION_TEMPORARY_LEAVE =
        'temporary_leave';

    public const RESOLUTION_WITHDRAWN =
        'withdrawn';

    public const RESOLUTION_SKIPPED =
        'skipped';

    protected $fillable = [
        'promotion_run_id',
        'promotion_group_result_id',
        'student_id',
        'source_group_id',
        'destination_group_id',
        'resolution',
        'is_exception',
        'reason',
        'processed_at',
    ];

    protected function casts(): array
    {
        return [
            'is_exception' => 'boolean',
            'processed_at' => 'datetime',
        ];
    }

    public function promotionRun(): BelongsTo
    {
        return $this->belongsTo(
            PromotionRun::class
        );
    }

    public function groupResult(): BelongsTo
    {
        return $this->belongsTo(
            PromotionGroupResult::class,
            'promotion_group_result_id'
        );
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(
            Student::class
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
}