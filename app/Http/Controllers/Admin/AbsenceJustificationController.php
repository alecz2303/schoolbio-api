<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AbsenceJustification;
use App\Models\AcademicPeriod;
use App\Models\School;
use App\Models\Student;
use App\Services\AttendanceSummaryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AbsenceJustificationController extends Controller
{
    public function store(
        Request $request,
        Student $student,
        AcademicPeriod $period,
        AttendanceSummaryService $attendanceSummaryService
    ): RedirectResponse {
        $school = $this->getSchool();

        abort_unless(
            $student->school_id === $school->id &&
            $period->school_id === $school->id,
            404
        );

        $validated =
            $request->validate([
                'absence_date' => [
                    'required',
                    'date',
                ],

                'type' => [
                    'required',
                    'in:' .
                        implode(
                            ',',
                            array_keys(
                                AbsenceJustification::types()
                            )
                        ),
                ],

                'reason' => [
                    'required',
                    'string',
                    'max:255',
                ],

                'notes' => [
                    'nullable',
                    'string',
                    'max:1000',
                ],
            ]);


        /*
         * Seguridad:
         * la fecha debe ser realmente
         * una falta calculada.
         */
        $summary =
            $attendanceSummaryService
                ->summarize(
                    $student,
                    $period
                );

        $absenceDates =
            $summary[
                'absence_dates'
            ] ?? collect();


        if (
            !$absenceDates->contains(
                $validated['absence_date']
            )
        ) {
            return back()->with(
                'warning',
                'La fecha seleccionada no corresponde a una falta válida.'
            );
        }


        AbsenceJustification::updateOrCreate(
            [
                'student_id' =>
                    $student->id,

                'academic_period_id' =>
                    $period->id,

                'absence_date' =>
                    $validated['absence_date'],
            ],
            [
                'school_id' =>
                    $school->id,

                'type' =>
                    $validated['type'],

                'reason' =>
                    trim(
                        $validated['reason']
                    ),

                'notes' =>
                    !empty(
                        $validated['notes']
                    )
                        ? trim(
                            $validated['notes']
                        )
                        : null,

                'justified_at' =>
                    now(),
            ]
        );


        return back()->with(
            'success',
            'Falta justificada correctamente.'
        );
    }


    public function destroy(
        Student $student,
        AcademicPeriod $period,
        AbsenceJustification $justification
    ): RedirectResponse {
        $school = $this->getSchool();

        abort_unless(
            $student->school_id === $school->id &&
            $period->school_id === $school->id &&
            $justification->school_id === $school->id &&
            $justification->student_id === $student->id &&
            $justification->academic_period_id === $period->id,
            404
        );

        $justification->delete();

        return back()->with(
            'success',
            'Justificación eliminada correctamente.'
        );
    }


    private function getSchool(): School
    {
        return School::query()
            ->where('active', true)
            ->orderBy('id')
            ->firstOrFail();
    }
}