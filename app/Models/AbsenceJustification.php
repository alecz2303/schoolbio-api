<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AbsenceJustification extends Model
{
    public const TYPE_MEDICAL =
        'medical';


    public const TYPE_FAMILY =
        'family';


    public const TYPE_INSTITUTIONAL =
        'institutional';


    public const TYPE_PERSONAL =
        'personal';


    public const TYPE_OTHER =
        'other';


    protected $fillable = [
        'school_id',
        'student_id',
        'academic_period_id',
        'absence_date',
        'type',
        'reason',
        'notes',
        'justified_at',
    ];


    protected function casts(): array
    {
        return [
            'absence_date' =>
                'date',

            'justified_at' =>
                'datetime',
        ];
    }


    public static function types(): array
    {
        return [
            self::TYPE_MEDICAL =>
                'Médica',

            self::TYPE_FAMILY =>
                'Familiar',

            self::TYPE_INSTITUTIONAL =>
                'Institucional',

            self::TYPE_PERSONAL =>
                'Personal',

            self::TYPE_OTHER =>
                'Otro',
        ];
    }


    public function school(): BelongsTo
    {
        return $this->belongsTo(
            School::class
        );
    }


    public function student(): BelongsTo
    {
        return $this->belongsTo(
            Student::class
        );
    }


    public function academicPeriod(): BelongsTo
    {
        return $this->belongsTo(
            AcademicPeriod::class
        );
    }
}