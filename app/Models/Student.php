<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Student extends Model
{
    public const STATUS_ACTIVE =
        'active';


    public const STATUS_TEMPORARY_LEAVE =
        'temporary_leave';


    public const STATUS_WITHDRAWN =
        'withdrawn';


    public const STATUS_GRADUATED =
        'graduated';


    public static function academicStatuses(): array
    {
        return [
            self::STATUS_ACTIVE =>
                'Activo',

            self::STATUS_TEMPORARY_LEAVE =>
                'Baja temporal',

            self::STATUS_WITHDRAWN =>
                'Baja definitiva',

            self::STATUS_GRADUATED =>
                'Egresado',
        ];
    }


    public function getAcademicStatusLabelAttribute(): string
    {
        return self::academicStatuses()[
            $this->academic_status
        ] ?? 'Desconocido';
    }


    protected static function booted(): void
    {
        static::saving(function (
            Student $student
        ) {

            /*
             * =====================================================
             * MATRÍCULA
             * =====================================================
             *
             * SchoolBio conserva la matrícula como identificador
             * institucional estable.
             *
             * Ejemplo:
             *
             * 13ais407
             *
             * se almacenará como:
             *
             * 13AIS407
             *
             * También eliminamos espacios accidentales.
             */

            if (
                $student->enrollment !==
                null
            ) {
                $student->enrollment =
                    strtoupper(
                        preg_replace(
                            '/\s+/',
                            '',
                            trim(
                                (string)
                                $student->enrollment
                            )
                        )
                    );
            }


            /*
             * =====================================================
             * NOMBRE COMPLETO
             * =====================================================
             *
             * Si existen los campos separados,
             * construimos full_name automáticamente.
             *
             * Si se trata de un registro histórico que solamente
             * tiene full_name, lo conservamos.
             */

            $nameParts = array_filter(
                [
                    trim(
                        (string)
                        $student->first_name
                    ),

                    trim(
                        (string)
                        $student
                            ->paternal_last_name
                    ),

                    trim(
                        (string)
                        $student
                            ->maternal_last_name
                    ),
                ],
                function (
                    string $value
                ) {
                    return $value !== '';
                }
            );


            if (
                !empty(
                    $nameParts
                )
            ) {
                $student->full_name =
                    implode(
                        ' ',
                        $nameParts
                    );
            }


            /*
             * =====================================================
             * CURP
             * =====================================================
             */

            if (
                $student->curp !==
                null
            ) {
                $student->curp =
                    strtoupper(
                        preg_replace(
                            '/\s+/',
                            '',
                            trim(
                                (string)
                                $student->curp
                            )
                        )
                    );
            }


            /*
             * =====================================================
             * ESTADO ACADÉMICO
             * =====================================================
             */

            $student->active =
                $student->academic_status ===
                self::STATUS_ACTIVE;


            /*
             * Alumno activo:
             *
             * limpiamos datos propios de una baja
             * o egreso previo.
             */
            if (
                $student->academic_status ===
                self::STATUS_ACTIVE
            ) {
                $student->inactive_date =
                    null;

                $student->inactive_reason =
                    null;

                $student->graduation_date =
                    null;
            }


            /*
             * Alumno egresado:
             *
             * graduation_date puede mantenerse,
             * pero inactive_date corresponde a bajas,
             * no a egresos.
             */
            if (
                $student->academic_status ===
                self::STATUS_GRADUATED
            ) {
                $student->inactive_date =
                    null;
            }
        });
    }


    protected $fillable = [

        /*
         * =====================================================
         * ESCUELA
         * =====================================================
         */
        'school_id',


        /*
         * =====================================================
         * IDENTIFICACIÓN ACADÉMICA
         * =====================================================
         */
        'enrollment',


        /*
         * =====================================================
         * NOMBRE
         * =====================================================
         */
        'first_name',
        'paternal_last_name',
        'maternal_last_name',
        'full_name',


        /*
         * =====================================================
         * IDENTIDAD PERSONAL
         * =====================================================
         */
        'curp',
        'birth_date',
        'sex',


        /*
         * =====================================================
         * CONTACTO DEL ALUMNO
         * =====================================================
         */
        'phone',
        'email',


        /*
         * =====================================================
         * DOMICILIO
         * =====================================================
         */
        'address_street',
        'address_number',
        'address_neighborhood',
        'address_city',
        'address_state',
        'postal_code',


        /*
         * =====================================================
         * PADRE
         * =====================================================
         */
        'father_name',
        'father_phone',
        'father_email',


        /*
         * =====================================================
         * MADRE
         * =====================================================
         */
        'mother_name',
        'mother_phone',
        'mother_email',


        /*
         * =====================================================
         * TUTOR / RESPONSABLE
         * =====================================================
         */
        'guardian_name',
        'guardian_relationship',
        'guardian_phone',
        'guardian_email',


        /*
         * =====================================================
         * ESTADO ACADÉMICO
         * =====================================================
         */
        'active',
        'academic_status',
        'graduation_date',
        'inactive_date',
        'inactive_reason',
    ];


    protected function casts(): array
    {
        return [
            'active' =>
                'boolean',

            'birth_date' =>
                'date',

            'graduation_date' =>
                'date',

            'inactive_date' =>
                'date',
        ];
    }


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


    public function attendances(): HasMany
    {
        return $this->hasMany(
            Attendance::class
        );
    }

    public function absenceJustifications(): HasMany
    {
        return $this->hasMany(
            AbsenceJustification::class
        );
    }

    public function biometric(): HasOne
    {
        return $this->hasOne(
            StudentBiometric::class
        );
    }
}