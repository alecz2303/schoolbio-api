<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicCalendarException;
use App\Models\AcademicCalendarSetting;
use App\Models\AcademicPeriod;
use App\Models\School;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AcademicCalendarController extends Controller
{
    public function edit(
        AcademicPeriod $period
    ): View {
        $school = $this->getSchool();

        abort_unless(
            $period->school_id === $school->id,
            404
        );

        $setting =
            AcademicCalendarSetting::firstOrCreate(
                [
                    'school_id' =>
                        $school->id,

                    'academic_period_id' =>
                        $period->id,
                ],
                [
                    'monday' => true,
                    'tuesday' => true,
                    'wednesday' => true,
                    'thursday' => true,
                    'friday' => true,
                    'saturday' => false,
                    'sunday' => false,
                ]
            );

        $exceptions =
            AcademicCalendarException::query()
                ->where(
                    'school_id',
                    $school->id
                )
                ->where(
                    'academic_period_id',
                    $period->id
                )
                ->orderBy('date')
                ->get();

        $exceptionTypes =
            AcademicCalendarException::types();

        return view(
            'admin.calendar.edit',
            compact(
                'school',
                'period',
                'setting',
                'exceptions',
                'exceptionTypes'
            )
        );
    }


    public function updateSetting(
        Request $request,
        AcademicPeriod $period
    ): RedirectResponse {
        $school = $this->getSchool();

        abort_unless(
            $period->school_id === $school->id,
            404
        );

        $validated =
            $request->validate([
                'monday' => [
                    'nullable',
                    'boolean',
                ],

                'tuesday' => [
                    'nullable',
                    'boolean',
                ],

                'wednesday' => [
                    'nullable',
                    'boolean',
                ],

                'thursday' => [
                    'nullable',
                    'boolean',
                ],

                'friday' => [
                    'nullable',
                    'boolean',
                ],

                'saturday' => [
                    'nullable',
                    'boolean',
                ],

                'sunday' => [
                    'nullable',
                    'boolean',
                ],
            ]);

        AcademicCalendarSetting::updateOrCreate(
            [
                'school_id' =>
                    $school->id,

                'academic_period_id' =>
                    $period->id,
            ],
            [
                'monday' =>
                    (bool) (
                        $validated['monday'] ??
                        false
                    ),

                'tuesday' =>
                    (bool) (
                        $validated['tuesday'] ??
                        false
                    ),

                'wednesday' =>
                    (bool) (
                        $validated['wednesday'] ??
                        false
                    ),

                'thursday' =>
                    (bool) (
                        $validated['thursday'] ??
                        false
                    ),

                'friday' =>
                    (bool) (
                        $validated['friday'] ??
                        false
                    ),

                'saturday' =>
                    (bool) (
                        $validated['saturday'] ??
                        false
                    ),

                'sunday' =>
                    (bool) (
                        $validated['sunday'] ??
                        false
                    ),
            ]
        );

        return back()->with(
            'success',
            'Calendario semanal actualizado correctamente.'
        );
    }


    public function storeException(
        Request $request,
        AcademicPeriod $period
    ): RedirectResponse {
        $school = $this->getSchool();

        abort_unless(
            $period->school_id === $school->id,
            404
        );

        $validated =
            $request->validate([
                'date' => [
                    'required',
                    'date',
                    'after_or_equal:' .
                        $period->start_date
                            ->format('Y-m-d'),
                    'before_or_equal:' .
                        $period->end_date
                            ->format('Y-m-d'),
                ],

                'type' => [
                    'required',
                    'in:' .
                        implode(
                            ',',
                            array_keys(
                                AcademicCalendarException::types()
                            )
                        ),
                ],

                'name' => [
                    'required',
                    'string',
                    'max:150',
                ],

                'notes' => [
                    'nullable',
                    'string',
                    'max:1000',
                ],
            ]);

        AcademicCalendarException::updateOrCreate(
            [
                'academic_period_id' =>
                    $period->id,

                'date' =>
                    $validated['date'],
            ],
            [
                'school_id' =>
                    $school->id,

                'type' =>
                    $validated['type'],

                'name' =>
                    trim(
                        $validated['name']
                    ),

                'notes' =>
                    !empty(
                        $validated['notes']
                    )
                        ? trim(
                            $validated['notes']
                        )
                        : null,
            ]
        );

        return back()->with(
            'success',
            'Fecha especial guardada correctamente.'
        );
    }


    public function destroyException(
        AcademicPeriod $period,
        AcademicCalendarException $exception
    ): RedirectResponse {
        $school = $this->getSchool();

        abort_unless(
            $period->school_id === $school->id &&
            $exception->school_id === $school->id &&
            $exception->academic_period_id === $period->id,
            404
        );

        $exception->delete();

        return back()->with(
            'success',
            'Fecha especial eliminada correctamente.'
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