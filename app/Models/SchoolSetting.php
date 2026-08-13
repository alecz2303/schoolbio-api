<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SchoolSetting extends Model
{
    protected $fillable = [
        'school_id',
        'timezone',
        'entry_time',
        'late_tolerance_minutes',
        'minimum_attendance_percentage',
        'device_offline_minutes',
        'daily_attendance_rule',
        'keep_all_biometric_records',
    ];


    protected function casts(): array
    {
        return [
            'late_tolerance_minutes' =>
                'integer',

            'minimum_attendance_percentage' =>
                'decimal:2',

            'device_offline_minutes' =>
                'integer',

            'keep_all_biometric_records' =>
                'boolean',
        ];
    }


    public function school(): BelongsTo
    {
        return $this->belongsTo(
            School::class
        );
    }
}