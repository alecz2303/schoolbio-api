<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicPeriod;
use App\Models\School;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AcademicPeriodController extends Controller
{
    public function index(
        Request $request
    ): View {
        $school =
            $this->getSchool();


        /*
         * =========================================================
         * PERIODO ACTIVO
         * =========================================================
         */

        $activePeriod =
            AcademicPeriod::query()
                ->where(
                    'school_id',
                    $school->id
                )
                ->where(
                    'status',
                    AcademicPeriod::
                        STATUS_ACTIVE
                )
                ->withCount([
                    'enrollments as active_enrollments_count' =>
                        function (
                            $enrollmentQuery
                        ) {
                            $enrollmentQuery
                                ->where(
                                    'status',
                                    'active'
                                );
                        },
                ])
                ->first();


        if ($activePeriod) {
            $this->decoratePeriod(
                $activePeriod
            );
        }


        /*
         * =========================================================
         * PRÓXIMOS PERIODOS
         * =========================================================
         *
         * El más cercano aparece primero.
         *
         * Usamos un paginador independiente para que, aunque una
         * escuela prepare muchos ciclos por adelantado, esta sección
         * nunca se vuelva inmanejable.
         */

        $upcomingPeriods =
            AcademicPeriod::query()
                ->where(
                    'school_id',
                    $school->id
                )
                ->where(
                    'status',
                    AcademicPeriod::
                        STATUS_UPCOMING
                )
                ->withCount([
                    'enrollments as active_enrollments_count' =>
                        function (
                            $enrollmentQuery
                        ) {
                            $enrollmentQuery
                                ->where(
                                    'status',
                                    'active'
                                );
                        },
                ])
                ->orderBy(
                    'start_date'
                )
                ->paginate(
                    6,
                    ['*'],
                    'upcoming_page'
                )
                ->withQueryString();


        $upcomingPeriods
            ->getCollection()
            ->each(
                function (
                    AcademicPeriod $period
                ) {
                    $this->decoratePeriod(
                        $period
                    );
                }
            );


        /*
         * =========================================================
         * HISTORIAL ACADÉMICO
         * =========================================================
         *
         * El historial tiene sus propios filtros y su propia
         * paginación. Los periodos cerrados más recientes aparecen
         * primero.
         */

        $historyQuery =
            AcademicPeriod::query()
                ->where(
                    'school_id',
                    $school->id
                )
                ->where(
                    'status',
                    AcademicPeriod::
                        STATUS_FINISHED
                )
                ->withCount([
                    'enrollments as active_enrollments_count' =>
                        function (
                            $enrollmentQuery
                        ) {
                            $enrollmentQuery
                                ->where(
                                    'status',
                                    'active'
                                );
                        },
                ]);


        if (
            $request->filled(
                'history_search'
            )
        ) {
            $search =
                trim(
                    $request->history_search
                );


            $historyQuery
                ->where(
                    'name',
                    'like',
                    "%{$search}%"
                );
        }


        if (
            $request->filled(
                'history_year'
            )
        ) {
            $year =
                (int)
                $request->history_year;


            $historyQuery
                ->whereYear(
                    'end_date',
                    $year
                );
        }


        $historyPeriods =
            $historyQuery
                ->orderByDesc(
                    'end_date'
                )
                ->orderByDesc(
                    'start_date'
                )
                ->paginate(
                    12,
                    ['*'],
                    'history_page'
                )
                ->withQueryString();


        $historyPeriods
            ->getCollection()
            ->each(
                function (
                    AcademicPeriod $period
                ) {
                    $this->decoratePeriod(
                        $period
                    );
                }
            );


        /*
         * Años disponibles para el filtro del historial.
         */
        $historyYears =
            AcademicPeriod::query()
                ->where(
                    'school_id',
                    $school->id
                )
                ->where(
                    'status',
                    AcademicPeriod::
                        STATUS_FINISHED
                )
                ->orderByDesc(
                    'end_date'
                )
                ->pluck(
                    'end_date'
                )
                ->map(
                    function ($date) {
                        return Carbon::parse(
                            $date
                        )->year;
                    }
                )
                ->unique()
                ->values();


        /*
         * =========================================================
         * CONTADORES
         * =========================================================
         */

        $totalPeriods =
            AcademicPeriod::query()
                ->where(
                    'school_id',
                    $school->id
                )
                ->count();


        $activePeriods =
            $activePeriod
                ? 1
                : 0;


        $upcomingPeriodsCount =
            AcademicPeriod::query()
                ->where(
                    'school_id',
                    $school->id
                )
                ->where(
                    'status',
                    AcademicPeriod::
                        STATUS_UPCOMING
                )
                ->count();


        $finishedPeriods =
            AcademicPeriod::query()
                ->where(
                    'school_id',
                    $school->id
                )
                ->where(
                    'status',
                    AcademicPeriod::
                        STATUS_FINISHED
                )
                ->count();


        return view(
            'admin.periods.index',
            compact(
                'school',
                'activePeriod',
                'upcomingPeriods',
                'historyPeriods',
                'historyYears',
                'totalPeriods',
                'activePeriods',
                'upcomingPeriodsCount',
                'finishedPeriods'
            )
        );
    }


    public function create(): View
    {
        $school =
            $this->getSchool();


        $activePeriod =
            AcademicPeriod::query()
                ->where(
                    'school_id',
                    $school->id
                )
                ->where(
                    'status',
                    AcademicPeriod::
                        STATUS_ACTIVE
                )
                ->first();


        return view(
            'admin.periods.create',
            compact(
                'school',
                'activePeriod'
            )
        );
    }


    public function store(
        Request $request
    ): RedirectResponse {
        $school =
            $this->getSchool();


        $validated =
            $request->validate([
                'name' => [
                    'required',
                    'string',
                    'max:120',
                ],

                'start_date' => [
                    'required',
                    'date',
                ],

                'end_date' => [
                    'required',
                    'date',
                    'after_or_equal:start_date',
                ],

                'active' => [
                    'required',
                    'boolean',
                ],
            ]);


        $name =
            trim(
                $validated[
                    'name'
                ]
            );


        $duplicate =
            AcademicPeriod::query()
                ->where(
                    'school_id',
                    $school->id
                )
                ->where(
                    'name',
                    $name
                )
                ->exists();


        if ($duplicate) {

            return back()
                ->withErrors([
                    'name' =>
                        'Ya existe un periodo con este nombre.',
                ])
                ->withInput();
        }


        $isActive =
            (bool)
            $validated[
                'active'
            ];


        if ($isActive) {

            $otherActive =
                AcademicPeriod::query()
                    ->where(
                        'school_id',
                        $school->id
                    )
                    ->where(
                        'status',
                        AcademicPeriod::
                            STATUS_ACTIVE
                    )
                    ->exists();


            if ($otherActive) {

                return back()
                    ->withErrors([
                        'active' =>
                            'Ya existe un periodo activo. Finalízalo antes de activar otro.',
                    ])
                    ->withInput();
            }
        }


        AcademicPeriod::query()
            ->create([
                'school_id' =>
                    $school->id,

                'name' =>
                    $name,

                'start_date' =>
                    $validated[
                        'start_date'
                    ],

                'end_date' =>
                    $validated[
                        'end_date'
                    ],

                'active' =>
                    $isActive,

                'status' =>
                    $isActive
                        ? AcademicPeriod::
                            STATUS_ACTIVE
                        : AcademicPeriod::
                            STATUS_UPCOMING,
            ]);


        return redirect()
            ->route(
                'admin.periods.index'
            )
            ->with(
                'success',
                'Periodo académico registrado correctamente.'
            );
    }


    public function edit(
        AcademicPeriod $period
    ): View {
        $school =
            $this->getSchool();


        abort_unless(
            $period->school_id ===
                $school->id,
            404
        );


        if (
            $period->isFinished()
        ) {

            abort(
                403,
                'Los periodos finalizados no pueden modificarse.'
            );
        }


        $activePeriod =
            AcademicPeriod::query()
                ->where(
                    'school_id',
                    $school->id
                )
                ->where(
                    'status',
                    AcademicPeriod::
                        STATUS_ACTIVE
                )
                ->first();


        return view(
            'admin.periods.edit',
            compact(
                'school',
                'period',
                'activePeriod'
            )
        );
    }


    public function update(
        Request $request,
        AcademicPeriod $period
    ): RedirectResponse {
        $school =
            $this->getSchool();


        abort_unless(
            $period->school_id ===
                $school->id,
            404
        );


        if (
            $period->isFinished()
        ) {

            return redirect()
                ->route(
                    'admin.periods.index'
                )
                ->with(
                    'warning',
                    'El periodo está finalizado y ya no puede modificarse.'
                );
        }


        $validated =
            $request->validate([
                'name' => [
                    'required',
                    'string',
                    'max:120',
                ],

                'start_date' => [
                    'required',
                    'date',
                ],

                'end_date' => [
                    'required',
                    'date',
                    'after_or_equal:start_date',
                ],

                'active' => [
                    'required',
                    'boolean',
                ],
            ]);


        $name =
            trim(
                $validated[
                    'name'
                ]
            );


        $duplicate =
            AcademicPeriod::query()
                ->where(
                    'school_id',
                    $school->id
                )
                ->where(
                    'name',
                    $name
                )
                ->where(
                    'id',
                    '!=',
                    $period->id
                )
                ->exists();


        if ($duplicate) {

            return back()
                ->withErrors([
                    'name' =>
                        'Ya existe otro periodo con este nombre.',
                ])
                ->withInput();
        }


        $requestedActive =
            (bool)
            $validated[
                'active'
            ];


        if (
            $period->isActivePeriod() &&
            !$requestedActive
        ) {

            return back()
                ->withErrors([
                    'active' =>
                        'Un periodo activo no puede desactivarse desde esta pantalla. Utiliza Finalizar periodo.',
                ])
                ->withInput();
        }


        if (
            !$period->isActivePeriod() &&
            $requestedActive
        ) {

            $otherActive =
                AcademicPeriod::query()
                    ->where(
                        'school_id',
                        $school->id
                    )
                    ->where(
                        'id',
                        '!=',
                        $period->id
                    )
                    ->where(
                        'status',
                        AcademicPeriod::
                            STATUS_ACTIVE
                    )
                    ->exists();


            if ($otherActive) {

                return back()
                    ->withErrors([
                        'active' =>
                            'Ya existe un periodo activo. Finalízalo antes de activar otro.',
                    ])
                    ->withInput();
            }
        }


        $period->update([
            'name' =>
                $name,

            'start_date' =>
                $validated[
                    'start_date'
                ],

            'end_date' =>
                $validated[
                    'end_date'
                ],

            'active' =>
                $requestedActive,

            'status' =>
                $requestedActive
                    ? AcademicPeriod::
                        STATUS_ACTIVE
                    : AcademicPeriod::
                        STATUS_UPCOMING,
        ]);


        return redirect()
            ->route(
                'admin.periods.index'
            )
            ->with(
                'success',
                'Periodo académico actualizado correctamente.'
            );
    }


    public function activate(
        AcademicPeriod $period
    ): RedirectResponse {
        $school =
            $this->getSchool();


        abort_unless(
            $period->school_id ===
                $school->id,
            404
        );


        if (
            $period->isFinished()
        ) {

            return redirect()
                ->route(
                    'admin.periods.index'
                )
                ->with(
                    'warning',
                    'Un periodo finalizado no puede volver a activarse.'
                );
        }


        if (
            $period->isActivePeriod()
        ) {

            return redirect()
                ->route(
                    'admin.periods.index'
                )
                ->with(
                    'success',
                    'Este periodo ya está activo.'
                );
        }


        $otherActive =
            AcademicPeriod::query()
                ->where(
                    'school_id',
                    $school->id
                )
                ->where(
                    'id',
                    '!=',
                    $period->id
                )
                ->where(
                    'status',
                    AcademicPeriod::
                        STATUS_ACTIVE
                )
                ->first();


        if ($otherActive) {

            return redirect()
                ->route(
                    'admin.periods.index'
                )
                ->with(
                    'warning',
                    'Primero debes finalizar el periodo activo: ' .
                    $otherActive->name .
                    '.'
                );
        }


        $period->update([
            'active' =>
                true,

            'status' =>
                AcademicPeriod::
                    STATUS_ACTIVE,

            'closed_at' =>
                null,

            'closed_by' =>
                null,
        ]);


        return redirect()
            ->route(
                'admin.periods.index'
            )
            ->with(
                'success',
                'Periodo académico activado correctamente.'
            );
    }


    public function finish(
        AcademicPeriod $period
    ): RedirectResponse {
        $school =
            $this->getSchool();


        abort_unless(
            $period->school_id ===
                $school->id,
            404
        );


        if (
            $period->isFinished()
        ) {

            return redirect()
                ->route(
                    'admin.periods.index'
                )
                ->with(
                    'success',
                    'El periodo ya se encuentra finalizado.'
                );
        }


        if (
            !$period->isActivePeriod()
        ) {

            return redirect()
                ->route(
                    'admin.periods.index'
                )
                ->with(
                    'warning',
                    'Solo el periodo activo puede finalizarse.'
                );
        }


        DB::transaction(
            function () use (
                $period
            ) {

                $period->update([
                    'active' =>
                        false,

                    'status' =>
                        AcademicPeriod::
                            STATUS_FINISHED,

                    'closed_at' =>
                        now(),

                    'closed_by' =>
                        auth()->id(),
                ]);
            }
        );


        return redirect()
            ->route(
                'admin.periods.index'
            )
            ->with(
                'success',
                'Periodo académico finalizado correctamente.'
            );
    }


    /*
     * =============================================================
     * PRESENTACIÓN
     * =============================================================
     *
     * Estos datos no se almacenan. Se calculan únicamente para la
     * interfaz administrativa.
     */

    private function decoratePeriod(
        AcademicPeriod $period
    ): void {
        $period->admin_status =
            $period->status;


        $period->admin_duration_days =
            (int)
            $period
                ->start_date
                ->diffInDays(
                    $period->end_date
                )
            + 1;


        $start =
            $period
                ->start_date
                ->copy();


        $end =
            $period
                ->end_date
                ->copy();


        $months =
            (int)
            floor(
                $start->diffInMonths(
                    $end
                )
            );


        $afterMonths =
            $start
                ->copy()
                ->addMonths(
                    $months
                );


        $days =
            (int)
            $afterMonths
                ->diffInDays(
                    $end
                );


        $period->admin_duration_text =
            $months .
            ' ' .
            (
                $months === 1
                    ? 'mes'
                    : 'meses'
            );


        if ($days > 0) {

            $period
                ->admin_duration_text .=
                ' y ' .
                $days .
                ' ' .
                (
                    $days === 1
                        ? 'día'
                        : 'días'
                );
        }
    }


    private function getSchool(): School
    {
        return School::query()
            ->where(
                'active',
                true
            )
            ->orderBy('id')
            ->firstOrFail();
    }
}