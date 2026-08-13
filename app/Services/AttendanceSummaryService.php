<?php

namespace App\Services;

use App\Models\AcademicCalendarException;
use App\Models\AcademicCalendarSetting;
use App\Models\AcademicPeriod;
use App\Models\Attendance;
use App\Models\Enrollment;
use App\Models\Student;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use App\Models\AbsenceJustification;

class AttendanceSummaryService
{
    public function summarize(
        Student $student,
        AcademicPeriod $period
    ): array {
        $enrollment =
            Enrollment::query()
                ->where(
                    'student_id',
                    $student->id
                )
                ->where(
                    'academic_period_id',
                    $period->id
                )
                ->first();

        if (!$enrollment) {
            return $this->emptySummary();
        }


        $setting =
            AcademicCalendarSetting::query()
                ->where(
                    'school_id',
                    $student->school_id
                )
                ->where(
                    'academic_period_id',
                    $period->id
                )
                ->first();


        $exceptions =
            AcademicCalendarException::query()
                ->where(
                    'school_id',
                    $student->school_id
                )
                ->where(
                    'academic_period_id',
                    $period->id
                )
                ->get()
                ->keyBy(
                    fn ($item) =>
                        $item->date
                            ->format('Y-m-d')
                );


        $periodStart =
            $period->start_date
                ->copy()
                ->startOfDay();

        $periodEnd =
            $period->end_date
                ->copy()
                ->startOfDay();


        $enrollmentStart =
            $enrollment->enrolled_at
                ? $enrollment->enrolled_at
                    ->copy()
                    ->startOfDay()
                : $periodStart->copy();


        $evaluationStart =
            $enrollmentStart->greaterThan(
                $periodStart
            )
                ? $enrollmentStart
                : $periodStart;


        $today =
            today();


        $evaluationEnd =
            $today->lessThan(
                $periodEnd
            )
                ? $today
                : $periodEnd;


        if (
            $evaluationStart->greaterThan(
                $evaluationEnd
            )
        ) {
            return $this->emptySummary();
        }


        $scheduledClassDays =
            $this->buildClassDays(
                $periodStart,
                $periodEnd,
                $setting,
                $exceptions
            );


        $elapsedClassDays =
            $this->buildClassDays(
                $evaluationStart,
                $evaluationEnd,
                $setting,
                $exceptions
            );

        


        $attendances =
            Attendance::query()
                ->where(
                    'school_id',
                    $student->school_id
                )
                ->where(
                    'student_id',
                    $student->id
                )
                ->where(
                    'academic_period_id',
                    $period->id
                )
                ->orderBy(
                    'registered_at'
                )
                ->get();


        $attendanceDates =
            $attendances
                ->map(
                    fn ($attendance) =>
                        $attendance
                            ->registered_at
                            ->format('Y-m-d')
                )
                ->unique();


        $attendedClassDays =
            $elapsedClassDays
                ->filter(
                    fn ($date) =>
                        $attendanceDates
                            ->contains(
                                $date
                            )
                );

        $elapsedCount =
            $elapsedClassDays->count();


        $attendedCount =
            $attendedClassDays->count();


        $absences =
            max(
                0,
                $elapsedCount -
                $attendedCount
            );

        $absenceDates =
            $elapsedClassDays
                ->reject(
                    fn ($date) =>
                        $attendanceDates
                            ->contains(
                                $date
                            )
                )
                ->values();

        $justifications =
            AbsenceJustification::query()
                ->where(
                    'school_id',
                    $student->school_id
                )
                ->where(
                    'student_id',
                    $student->id
                )
                ->where(
                    'academic_period_id',
                    $period->id
                )
                ->whereIn(
                    'absence_date',
                    $absenceDates
                )
                ->get()
                ->keyBy(
                    fn ($item) =>
                        $item->absence_date
                            ->format('Y-m-d')
                );

        $justifiedAbsenceDates =
            $absenceDates
                ->filter(
                    fn ($date) =>
                        $justifications
                            ->has($date)
                )
                ->values();


        $unjustifiedAbsenceDates =
            $absenceDates
                ->reject(
                    fn ($date) =>
                        $justifications
                            ->has($date)
                )
                ->values();

        $justifiedAbsences =
            $justifiedAbsenceDates->count();

        $unjustifiedAbsences =
            $unjustifiedAbsenceDates->count();

        $academicCompliancePercentage =
            $elapsedCount > 0
                ? round(
                    (
                        (
                            $attendedCount +
                            $justifiedAbsences
                        )
                        /
                        $elapsedCount
                    ) * 100,
                    2
                )
                : 0;

        $attendancePercentage =
            $elapsedCount > 0
                ? round(
                    (
                        $attendedCount /
                        $elapsedCount
                    ) * 100,
                    2
                )
                : 0;


        return [
            'scheduled_class_days' =>
                $scheduledClassDays->count(),

            'elapsed_class_days' =>
                $elapsedCount,

            'attended_days' =>
                $attendedCount,

            'absence_dates' =>
                $absenceDates,

            'absences' =>
                $absences,

            'attendance_percentage' =>
                $attendancePercentage,

            'biometric_records' =>
                $attendances->count(),

            'last_attendance' =>
                $attendances
                    ->sortByDesc(
                        'registered_at'
                    )
                    ->first(),

            'evaluation_start' =>
                $evaluationStart,

            'evaluation_end' =>
                $evaluationEnd,
            
            'justified_absences' =>
                $justifiedAbsences,

            'unjustified_absences' =>
                $unjustifiedAbsences,

            'justified_absence_dates' =>
                $justifiedAbsenceDates,

            'unjustified_absence_dates' =>
                $unjustifiedAbsenceDates,

            'justifications' =>
                $justifications,

            'academic_compliance_percentage' =>
                $academicCompliancePercentage,
        ];
    }


    private function buildClassDays(
        Carbon $start,
        Carbon $end,
        ?AcademicCalendarSetting $setting,
        $exceptions
    ) {
        $days =
            collect();


        $period =
            CarbonPeriod::create(
                $start,
                $end
            );


        foreach ($period as $date) {

            $dateString =
                $date->format(
                    'Y-m-d'
                );


            $exception =
                $exceptions->get(
                    $dateString
                );


            /*
             * Día extraordinario de clases:
             * cuenta aunque normalmente
             * no sea día de clase.
             */
            if (
                $exception &&
                $exception->type ===
                    AcademicCalendarException::
                        TYPE_SCHOOL_DAY
            ) {
                $days->push(
                    $dateString
                );

                continue;
            }


            /*
             * Días que explícitamente
             * no deben contar como clase.
             */
            if (
                $exception &&
                in_array(
                    $exception->type,
                    [
                        AcademicCalendarException::
                            TYPE_HOLIDAY,

                        AcademicCalendarException::
                            TYPE_VACATION,

                        AcademicCalendarException::
                            TYPE_SUSPENSION,
                    ],
                    true
                )
            ) {
                continue;
            }


            /*
             * Si existe un evento escolar,
             * por ahora lo tratamos como
             * día normal de clase.
             */
            if (
                $this->isNormalClassDay(
                    $date,
                    $setting
                )
            ) {
                $days->push(
                    $dateString
                );
            }
        }


        return $days;
    }


    private function isNormalClassDay(
        Carbon $date,
        ?AcademicCalendarSetting $setting
    ): bool {
        /*
         * Si por alguna razón todavía
         * no existe configuración,
         * usamos lunes a viernes
         * como respaldo seguro.
         */
        if (!$setting) {
            return $date->isWeekday();
        }


        return match (
            $date->dayOfWeekIso
        ) {
            1 => $setting->monday,
            2 => $setting->tuesday,
            3 => $setting->wednesday,
            4 => $setting->thursday,
            5 => $setting->friday,
            6 => $setting->saturday,
            7 => $setting->sunday,
            default => false,
        };
    }


    private function emptySummary(): array
    {
        return [
            'scheduled_class_days' => 0,
            'elapsed_class_days' => 0,
            'attended_days' => 0,
            'absences' => 0,
            'attendance_percentage' => 0,
            'biometric_records' => 0,
            'last_attendance' => null,
            'evaluation_start' => null,
            'evaluation_end' => null,
            'absence_dates' => collect(),
            'justified_absences' => 0,
            'unjustified_absences' => 0,

            'justified_absence_dates' =>
                collect(),

            'unjustified_absence_dates' =>
                collect(),

            'justifications' =>
                collect(),

            'academic_compliance_percentage' =>
                0,
        ];
    }
}