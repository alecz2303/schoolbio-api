<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentBiometric extends Model
{
    protected $fillable = [
        'school_id',
        'student_id',
        'template_encrypted',
        'template_hash',
        'format',
        'version',
        'uploaded_by_device_id',
    ];

    protected $hidden = [
        'template_encrypted',
    ];

    protected function casts(): array
    {
        return [
            'version' => 'integer',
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

    public function uploadedByDevice(): BelongsTo
    {
        return $this->belongsTo(
            Device::class,
            'uploaded_by_device_id'
        );
    }
}