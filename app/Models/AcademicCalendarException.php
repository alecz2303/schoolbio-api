<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AcademicCalendarException extends Model
{
    public const TYPE_HOLIDAY =
        'holiday';

    public const TYPE_VACATION =
        'vacation';

    public const TYPE_SUSPENSION =
        'suspension';

    public const TYPE_SCHOOL_DAY =
        'school_day';

    public const TYPE_EVENT =
        'event';

    protected $fillable = [
        'school_id',
        'academic_period_id',
        'date',
        'type',
        'name',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    public static function types(): array
    {
        return [
            self::TYPE_HOLIDAY =>
                'Día festivo',

            self::TYPE_VACATION =>
                'Vacaciones',

            self::TYPE_SUSPENSION =>
                'Suspensión de clases',

            self::TYPE_SCHOOL_DAY =>
                'Día extraordinario de clases',

            self::TYPE_EVENT =>
                'Evento escolar',
        ];
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(
            School::class
        );
    }

    public function academicPeriod(): BelongsTo
    {
        return $this->belongsTo(
            AcademicPeriod::class
        );
    }
}