<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class AcademicPeriod extends Model
{
    public const STATUS_UPCOMING =
        'upcoming';

    public const STATUS_ACTIVE =
        'active';

    public const STATUS_FINISHED =
        'finished';


    protected $fillable = [
        'school_id',
        'name',
        'start_date',
        'end_date',
        'active',
        'status',
        'closed_at',
        'closed_by',
    ];


    protected function casts(): array
    {
        return [
            'start_date' =>
                'date',

            'end_date' =>
                'date',

            'active' =>
                'boolean',

            'closed_at' =>
                'datetime',
        ];
    }


    /*
     * =========================================================
     * ESTADOS
     * =========================================================
     */

    public static function statuses(): array
    {
        return [
            self::STATUS_UPCOMING =>
                'Próximo',

            self::STATUS_ACTIVE =>
                'Activo',

            self::STATUS_FINISHED =>
                'Finalizado',
        ];
    }


    public function getStatusLabelAttribute(): string
    {
        return self::statuses()[
            $this->status
        ] ?? 'Desconocido';
    }


    public function isUpcoming(): bool
    {
        return $this->status ===
            self::STATUS_UPCOMING;
    }


    public function isActivePeriod(): bool
    {
        return $this->status ===
            self::STATUS_ACTIVE;
    }


    public function isFinished(): bool
    {
        return $this->status ===
            self::STATUS_FINISHED;
    }


    public function canBeModified(): bool
    {
        return !$this->isFinished();
    }


    /*
     * =========================================================
     * RELACIONES
     * =========================================================
     */

    public function school(): BelongsTo
    {
        return $this->belongsTo(
            School::class
        );
    }


    public function enrollments(): HasMany
    {
        return $this->hasMany(
            Enrollment::class
        );
    }


    public function calendarSetting(): HasOne
    {
        return $this->hasOne(
            AcademicCalendarSetting::class
        );
    }


    public function calendarExceptions(): HasMany
    {
        return $this->hasMany(
            AcademicCalendarException::class
        );
    }


    public function closedBy(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'closed_by'
        );
    }
}