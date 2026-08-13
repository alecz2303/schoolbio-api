@extends('layouts.admin')

@section('title', 'Historial académico - SchoolBio')

@section('content')

<div class="page-header">

    <div>

        <h1 class="page-title">
            Historial académico
        </h1>

        <div class="page-description">
            {{ $student->full_name }}
            ·
            {{ $student->enrollment }}
        </div>

    </div>


    <a
        href="{{ route(
            'admin.students.index'
        ) }}"
        class="btn btn-secondary"
    >
        ← Alumnos
    </a>

</div>


<div class="students-summary">

    <div class="mini-stat">

        <div class="mini-stat-label">
            Estado académico
        </div>

        <div
            style="
                margin-top:8px;
                font-size:16px;
                font-weight:800;
            "
        >
            {{ $student->academic_status_label }}
        </div>

    </div>


    <div class="mini-stat">

        <div class="mini-stat-label">
            Periodos registrados
        </div>

        <div class="mini-stat-value">
            {{ $student->enrollments->count() }}
        </div>

    </div>


    <div class="mini-stat">

        <div class="mini-stat-label">
            Promociones registradas
        </div>

        <div class="mini-stat-value">
            {{ $promotionResults->count() }}
        </div>

    </div>

</div>

@if($attendanceSummary)

    <div
        class="students-summary"
        style="margin-top:22px;"
    >

        <div class="mini-stat">

            <div class="mini-stat-label">
                Días de clase transcurridos
            </div>

            <div class="mini-stat-value">
                {{
                    number_format(
                        $attendanceSummary[
                            'elapsed_class_days'
                        ]
                    )
                }}
            </div>

        </div>


        <div class="mini-stat">

            <div class="mini-stat-label">
                Días asistidos
            </div>

            <div class="mini-stat-value">
                {{
                    number_format(
                        $attendanceSummary[
                            'attended_days'
                        ]
                    )
                }}
            </div>

        </div>


        <div class="mini-stat">

            <div class="mini-stat-label">
                Faltas
            </div>

            <div class="mini-stat-value">
                {{
                    number_format(
                        $attendanceSummary[
                            'absences'
                        ]
                    )
                }}
            </div>

        </div>


        <div class="mini-stat">

            <div class="mini-stat-label">
                Asistencia
            </div>

            <div class="mini-stat-value">
                {{
                    number_format(
                        $attendanceSummary[
                            'attendance_percentage'
                        ],
                        2
                    )
                }}%
            </div>

        </div>


        <div class="mini-stat">

            <div class="mini-stat-label">
                Registros biométricos
            </div>

            <div class="mini-stat-value">
                {{
                    number_format(
                        $attendanceSummary[
                            'biometric_records'
                        ]
                    )
                }}
            </div>

        </div>

    </div>

@endif

@if(
    $attendanceSummary &&
    $attendanceSummary['absence_dates']->count()
)

    <div
        class="card"
        style="margin-top:22px; margin-bottom:22px;"
    >

        <div class="results-bar">

            <div>

                <div class="card-title">
                    Faltas acumuladas
                </div>

                <div class="card-subtitle">
                    Días de clase transcurridos
                    sin registro de asistencia.
                </div>

            </div>

            <div class="results-count">

                <strong>
                    {{
                        number_format(
                            $attendanceSummary[
                                'absence_dates'
                            ]->count()
                        )
                    }}
                </strong>

                faltas

            </div>

        </div>


        <div class="table-wrap">

            <table>

                <thead>

                <tr>
                    <th>Fecha</th>
                    <th>Día</th>
                    <th>Estado</th>
                    <th>Justificación</th>
                    <th>Acciones</th>
                </tr>

                </thead>


                <tbody>

                @foreach(
                    $attendanceSummary[
                        'absence_dates'
                    ]
                    as $absenceDate
                )

                    @php
                        $date =
                            \Carbon\Carbon::parse(
                                $absenceDate
                            );
                    @endphp

                    @php
                        $dateKey =
                            $date->format('Y-m-d');

                        $justification =
                            $attendanceSummary[
                                'justifications'
                            ]->get($dateKey);
                    @endphp

                    <tr>

                        <td>
                            <strong>
                                {{ $date
                                    ->format(
                                        'd/m/Y'
                                    ) }}
                            </strong>
                        </td>


                        <td>
                            {{ ucfirst(
                                $date
                                    ->locale('es')
                                    ->translatedFormat(
                                        'l'
                                    )
                            ) }}
                        </td>


                        <td>

                            @if($justification)

                                <span class="pill pill-green">
                                    Justificada
                                </span>

                            @else

                                <span class="pill pill-orange">
                                    Injustificada
                                </span>

                            @endif

                        </td>


                        <td>

                            @if($justification)

                                <div
                                    style="
                                        display:grid;
                                        gap:3px;
                                        font-size:12px;
                                    "
                                >

                                    <strong>
                                        {{
                                            \App\Models\AbsenceJustification::
                                                types()[
                                                    $justification->type
                                                ]
                                            ??
                                            $justification->type
                                        }}
                                    </strong>

                                    <span
                                        style="
                                            color:var(--muted);
                                        "
                                    >
                                        {{ $justification->reason }}
                                    </span>

                                </div>

                            @else

                                <span
                                    style="
                                        color:var(--muted);
                                        font-size:12px;
                                    "
                                >
                                    —
                                </span>

                            @endif

                        </td>


                        <td>

                            @if(!$justification)

                                <button
                                    type="button"
                                    class="
                                        btn
                                        btn-primary
                                        btn-justify-absence
                                    "
                                    data-date="{{ $dateKey }}"
                                    data-date-label="{{
                                        $date->format('d/m/Y')
                                    }}"
                                >
                                    Justificar
                                </button>

                            @else

                                <div
                                    style="
                                        display:flex;
                                        gap:8px;
                                        flex-wrap:wrap;
                                    "
                                >

                                    <button
                                        type="button"
                                        class="
                                            btn
                                            btn-secondary
                                            btn-view-justification
                                        "
                                        data-type="{{
                                            \App\Models\AbsenceJustification::
                                                types()[
                                                    $justification->type
                                                ]
                                            ??
                                            $justification->type
                                        }}"
                                        data-reason="{{ $justification->reason }}"
                                        data-notes="{{ $justification->notes ?? '' }}"
                                        data-justified-at="{{
                                            $justification->justified_at
                                                ?->format(
                                                    'd/m/Y H:i'
                                                )
                                            ??
                                            ''
                                        }}"
                                    >
                                        Ver detalle
                                    </button>


                                    <form
                                        method="POST"
                                        action="{{ route(
                                            'admin.students.absence-justifications.destroy',
                                            [
                                                $student,
                                                $activePeriod,
                                                $justification,
                                            ]
                                        ) }}"
                                        class="
                                            delete-justification-form
                                        "
                                    >

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn btn-danger"
                                        >
                                            Quitar
                                        </button>

                                    </form>

                                </div>

                            @endif

                        </td>

                    </tr>

                @endforeach

                </tbody>

            </table>

        </div>

    </div>

@endif


@if(
    $student->inactive_reason ||
    $student->inactive_date ||
    $student->graduation_date
)

    <div
        class="filters-card"
        style="margin-bottom:22px;"
    >

        <div class="card-title">
            Situación académica actual
        </div>

        <div
            style="
                margin-top:14px;
                display:grid;
                gap:12px;
            "
        >

            @if($student->inactive_date)

                <div>

                    <strong>
                        Fecha de baja:
                    </strong>

                    {{ $student->inactive_date
                        ->format('d/m/Y') }}

                </div>

            @endif


            @if($student->graduation_date)

                <div>

                    <strong>
                        Fecha de egreso:
                    </strong>

                    {{ $student->graduation_date
                        ->format('d/m/Y') }}

                </div>

            @endif


            @if($student->inactive_reason)

                <div>

                    <strong>
                        Motivo / anotación:
                    </strong>

                    <div
                        style="
                            margin-top:6px;
                            padding:12px;
                            border-radius:10px;
                            background:#f8fafc;
                            color:#334155;
                        "
                    >
                        {{ $student->inactive_reason }}
                    </div>

                </div>

            @endif

        </div>

    </div>

@endif


<div class="card">

    <div class="results-bar">

        <div>

            <div class="card-title">
                Historial por periodo
            </div>

            <div class="card-subtitle">
                Inscripciones y grupos del alumno.
            </div>

        </div>

    </div>


    @if($student->enrollments->count())

        <div class="table-wrap">

            <table>

                <thead>

                <tr>
                    <th>Periodo</th>
                    <th>Grupo</th>
                    <th>Estado</th>
                </tr>

                </thead>

                <tbody>

                @foreach(
                    $student->enrollments
                    as $enrollment
                )

                    <tr>

                        <td>

                            <strong>
                                {{ $enrollment
                                    ->academicPeriod
                                    ?->name
                                    ?? 'Periodo no disponible' }}
                            </strong>

                        </td>


                        <td>

                            @if($enrollment->group)

                                <span class="pill pill-blue">
                                    {{ $enrollment
                                        ->group
                                        ->name }}
                                </span>

                            @else

                                —

                            @endif

                        </td>


                        <td>

                            @switch($enrollment->status)

                                @case('active')

                                    <span class="pill pill-green">
                                        Inscrito
                                    </span>

                                    @break


                                @case('temporary_leave')

                                    <span class="pill pill-orange">
                                        Baja temporal
                                    </span>

                                    @break


                                @case('withdrawn')

                                    <span
                                        class="pill pill-orange"
                                        style="
                                            background:#fee2e2;
                                            color:#b91c1c;
                                        "
                                    >
                                        Baja definitiva
                                    </span>

                                    @break


                                @default

                                    <span class="pill pill-gray">
                                        {{ $enrollment->status }}
                                    </span>

                            @endswitch

                        </td>

                    </tr>

                @endforeach

                </tbody>

            </table>

        </div>

    @else

        <div class="empty">
            No hay inscripciones registradas.
        </div>

    @endif

</div>


<div
    class="card"
    style="margin-top:22px;"
>

    <div class="results-bar">

        <div>

            <div class="card-title">
                Historial de promociones
            </div>

            <div class="card-subtitle">
                Movimientos académicos entre periodos.
            </div>

        </div>

    </div>


    @if($promotionResults->count())

        <div class="table-wrap">

            <table>

                <thead>

                <tr>
                    <th>Origen</th>
                    <th>Destino</th>
                    <th>Grupo origen</th>
                    <th>Grupo destino</th>
                    <th>Resultado</th>
                    <th>Fecha</th>
                </tr>

                </thead>

                <tbody>

                @foreach(
                    $promotionResults
                    as $result
                )

                    <tr>

                        <td>
                            {{ $result
                                ->promotionRun
                                ?->sourcePeriod
                                ?->name
                                ?? '—' }}
                        </td>


                        <td>
                            {{ $result
                                ->promotionRun
                                ?->destinationPeriod
                                ?->name
                                ?? '—' }}
                        </td>


                        <td>
                            {{ $result
                                ->sourceGroup
                                ?->name
                                ?? '—' }}
                        </td>


                        <td>
                            {{ $result
                                ->destinationGroup
                                ?->name
                                ?? '—' }}
                        </td>


                        <td>

                            @switch($result->resolution)

                                @case('promoted')
                                    <span class="pill pill-green">
                                        Promovido
                                    </span>
                                    @break

                                @case('kept')
                                    <span class="pill pill-blue">
                                        Mantener
                                    </span>
                                    @break

                                @case('graduated')
                                    <span class="pill pill-green">
                                        Egresado
                                    </span>
                                    @break

                                @case('temporary_leave')
                                    <span class="pill pill-orange">
                                        Baja temporal
                                    </span>
                                    @break

                                @case('withdrawn')
                                    <span
                                        class="pill pill-orange"
                                        style="
                                            background:#fee2e2;
                                            color:#b91c1c;
                                        "
                                    >
                                        Baja definitiva
                                    </span>
                                    @break

                                @case('skipped')
                                    <span class="pill pill-gray">
                                        No procesado
                                    </span>
                                    @break

                                @default
                                    <span class="pill pill-gray">
                                        {{ $result->resolution }}
                                    </span>

                            @endswitch

                            @if($result->is_exception)

                                <div
                                    style="
                                        margin-top:5px;
                                        font-size:11px;
                                        color:var(--muted);
                                    "
                                >
                                    Excepción individual
                                </div>

                            @endif

                        </td>


                        <td>

                            {{ $result->processed_at
                                ?->format(
                                    'd/m/Y H:i'
                                )
                                ?? '—' }}

                        </td>

                    </tr>

                @endforeach

                </tbody>

            </table>

        </div>

    @else

        <div class="empty">
            No hay promociones registradas.
        </div>

    @endif

</div>


@php
    $attendancePeriods =
        $attendances
            ->groupBy(
                fn ($attendance) =>
                    $attendance->academic_period_id ?? 'none'
            )
            ->map(function ($periodAttendances) {

                $dailyAttendances =
                    $periodAttendances
                        ->sortBy('registered_at')
                        ->groupBy(
                            fn ($attendance) =>
                                $attendance->registered_at
                                    ->format('Y-m-d')
                        )
                        ->map(function ($dayAttendances) {

                            $records =
                                $dayAttendances
                                    ->sortBy('registered_at')
                                    ->values();

                            return [
                                'first' =>
                                    $records->first(),

                                'records_count' =>
                                    $records->count(),

                                'records' =>
                                    $records,
                            ];
                        })
                        ->sortKeysDesc();

                return [
                    'period' =>
                        $periodAttendances
                            ->first()
                            ?->academicPeriod,

                    'days_count' =>
                        $dailyAttendances->count(),

                    'records_count' =>
                        $periodAttendances->count(),

                    'daily' =>
                        $dailyAttendances,

                    'last_attendance' =>
                        $periodAttendances
                            ->sortByDesc('registered_at')
                            ->first(),
                ];
            })
            ->sortByDesc(
                fn ($item) =>
                    $item['period']
                        ?->start_date
                        ?->timestamp
                    ?? 0
            )
            ->values();
@endphp


<div
    class="card"
    style="margin-top:22px;"
>

    <div class="results-bar">

        <div>

            <div class="card-title">
                Historial de asistencias
            </div>

            <div class="card-subtitle">
                Resumen por periodo.
                Cada día cuenta una sola vez como asistencia.
            </div>

        </div>

        <div class="results-count">

            <strong>
                {{
                    number_format(
                        $attendancePeriods
                            ->sum('days_count')
                    )
                }}
            </strong>

            días asistidos

        </div>

    </div>


    @if($attendancePeriods->count())

        <div class="table-wrap">

            <table>

                <thead>

                <tr>
                    <th>Periodo</th>
                    <th>Días asistidos</th>
                    <th>Registros biométricos</th>
                    <th>Última asistencia</th>
                    <th>Acciones</th>
                </tr>

                </thead>


                <tbody>

                @foreach(
                    $attendancePeriods
                    as $index => $attendancePeriod
                )

                    @php
                        $periodModel =
                            $attendancePeriod['period'];

                        $lastAttendance =
                            $attendancePeriod[
                                'last_attendance'
                            ];

                        $modalId =
                            'attendance-period-modal-' .
                            $index;
                    @endphp

                    <tr>

                        <td>

                            <strong>
                                {{
                                    $periodModel?->name
                                    ??
                                    'Periodo no disponible'
                                }}
                            </strong>

                        </td>


                        <td>

                            <span class="pill pill-green">
                                {{
                                    number_format(
                                        $attendancePeriod[
                                            'days_count'
                                        ]
                                    )
                                }}
                            </span>

                        </td>


                        <td>

                            <span class="pill pill-blue">
                                {{
                                    number_format(
                                        $attendancePeriod[
                                            'records_count'
                                        ]
                                    )
                                }}
                            </span>

                        </td>


                        <td>

                            @if($lastAttendance)

                                <strong>
                                    {{
                                        $lastAttendance
                                            ->registered_at
                                            ->format(
                                                'd/m/Y H:i:s'
                                            )
                                    }}
                                </strong>

                            @else

                                —

                            @endif

                        </td>


                        <td>

                            <button
                                type="button"
                                class="
                                    btn
                                    btn-secondary
                                    btn-open-attendance-modal
                                "
                                data-modal-id="{{ $modalId }}"
                            >
                                Ver detalle
                            </button>

                        </td>

                    </tr>

                @endforeach

                </tbody>

            </table>

        </div>

    @else

        <div class="empty">
            Este alumno todavía no tiene
            registros de asistencia.
        </div>

    @endif

</div>


@foreach(
    $attendancePeriods
    as $index => $attendancePeriod
)

    @php
        $periodModel =
            $attendancePeriod['period'];

        $modalId =
            'attendance-period-modal-' .
            $index;
    @endphp

    <div
        id="{{ $modalId }}"
        class="attendance-modal"
        aria-hidden="true"
    >

        <div class="attendance-modal-backdrop"></div>

        <div class="attendance-modal-dialog">

            <div class="attendance-modal-header">

                <div>

                    <div class="card-title">
                        Detalle de asistencias
                    </div>

                    <div class="card-subtitle">
                        {{
                            $periodModel?->name
                            ??
                            'Periodo no disponible'
                        }}
                    </div>

                </div>


                <button
                    type="button"
                    class="
                        btn
                        btn-secondary
                        btn-close-attendance-modal
                    "
                    data-modal-id="{{ $modalId }}"
                >
                    Cerrar
                </button>

            </div>


            <div class="attendance-modal-summary">

                <div class="mini-stat">

                    <div class="mini-stat-label">
                        Días asistidos
                    </div>

                    <div class="mini-stat-value">
                        {{
                            number_format(
                                $attendancePeriod[
                                    'days_count'
                                ]
                            )
                        }}
                    </div>

                </div>


                <div class="mini-stat">

                    <div class="mini-stat-label">
                        Registros biométricos
                    </div>

                    <div class="mini-stat-value">
                        {{
                            number_format(
                                $attendancePeriod[
                                    'records_count'
                                ]
                            )
                        }}
                    </div>

                </div>

            </div>


            <div class="table-wrap">

                <table>

                    <thead>

                    <tr>
                        <th>Fecha</th>
                        <th>Primera asistencia</th>
                        <th>Grupo</th>
                        <th>Dispositivo</th>
                        <th>Tipo</th>
                        <th>Registros del día</th>
                    </tr>

                    </thead>


                    <tbody>

                    @foreach(
                        $attendancePeriod['daily']
                        as $dateKey => $dayData
                    )

                        @php
                            $firstAttendance =
                                $dayData['first'];
                        @endphp

                        <tr>

                            <td>
                                <strong>
                                    {{
                                        \Carbon\Carbon::parse(
                                            $dateKey
                                        )->format('d/m/Y')
                                    }}
                                </strong>
                            </td>


                            <td>
                                <strong>
                                    {{
                                        $firstAttendance
                                            ->registered_at
                                            ->format('H:i:s')
                                    }}
                                </strong>
                            </td>


                            <td>
                                {{
                                    $firstAttendance
                                        ->admin_group_name
                                    ??
                                    '—'
                                }}
                            </td>


                            <td>
                                {{
                                    $firstAttendance
                                        ->device
                                        ?->name
                                    ??
                                    '—'
                                }}
                            </td>


                            <td>

                                <span class="pill pill-green">
                                    {{
                                        $firstAttendance
                                            ->type
                                    }}
                                </span>

                            </td>


                            <td>

                                @if(
                                    $dayData[
                                        'records_count'
                                    ] > 1
                                )

                                    <button
                                        type="button"
                                        class="
                                            btn
                                            btn-secondary
                                            btn-view-day-records
                                        "
                                        data-date="{{
                                            \Carbon\Carbon::parse(
                                                $dateKey
                                            )->format('d/m/Y')
                                        }}"
                                        data-period="{{
                                            $periodModel?->name
                                            ??
                                            'Periodo no disponible'
                                        }}"
                                        data-records="{{
                                            base64_encode(
                                                $dayData[
                                                    'records'
                                                ]
                                                    ->map(
                                                        fn ($record) => [
                                                            'time' =>
                                                                $record
                                                                    ->registered_at
                                                                    ->format(
                                                                        'H:i:s'
                                                                    ),

                                                            'device' =>
                                                                $record
                                                                    ->device
                                                                    ?->name
                                                                ??
                                                                '—',

                                                            'type' =>
                                                                $record->type,

                                                            'group' =>
                                                                $record
                                                                    ->admin_group_name
                                                                ??
                                                                '—',
                                                        ]
                                                    )
                                                    ->values()
                                                    ->toJson()
                                            )
                                        }}"
                                    >
                                        {{
                                            $dayData[
                                                'records_count'
                                            ]
                                        }}
                                        registros
                                    </button>

                                @else

                                    <span
                                        style="
                                            color:var(--muted);
                                            font-size:12px;
                                        "
                                    >
                                        1 registro
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

@endforeach


<style>
.attendance-modal {
    display:none;
    position:fixed;
    inset:0;
    z-index:9999;
}

.attendance-modal.is-open {
    display:block;
}

.attendance-modal-backdrop {
    position:absolute;
    inset:0;
    background:rgba(15, 23, 42, .56);
}

.attendance-modal-dialog {
    position:relative;
    z-index:1;
    width:min(1180px, calc(100% - 32px));
    max-height:calc(100vh - 48px);
    margin:24px auto;
    overflow:auto;
    background:#ffffff;
    border-radius:18px;
    border:1px solid var(--border);
    box-shadow:
        0 24px 70px rgba(15, 23, 42, .22);
}

.attendance-modal-header {
    position:sticky;
    top:0;
    z-index:2;
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:16px;
    padding:20px 22px;
    background:#ffffff;
    border-bottom:1px solid var(--border);
}

.attendance-modal-summary {
    display:grid;
    grid-template-columns:
        repeat(
            2,
            minmax(0, 1fr)
        );
    gap:14px;
    padding:18px 22px 0;
}

body.attendance-modal-open {
    overflow:hidden;
}

@media (max-width:700px) {

    .attendance-modal-dialog {
        width:calc(100% - 16px);
        margin:8px auto;
        max-height:calc(100vh - 16px);
    }

    .attendance-modal-header {
        flex-direction:column;
        align-items:flex-start;
    }

    .attendance-modal-summary {
        grid-template-columns:1fr;
    }
}
</style>


<form
    method="POST"
    action="{{ route(
        'admin.students.absence-justifications.store',
        [
            $student,
            $activePeriod,
        ]
    ) }}"
    id="justify-absence-form"
    style="display:none;"
>

    @csrf

    <input
        type="hidden"
        name="absence_date"
        id="justify-absence-date"
    >

    <input
        type="hidden"
        name="type"
        id="justify-absence-type"
    >

    <input
        type="hidden"
        name="reason"
        id="justify-absence-reason"
    >

    <input
        type="hidden"
        name="notes"
        id="justify-absence-notes"
    >

</form>

<script>
document.addEventListener(
    'DOMContentLoaded',
    function () {

        /*
         * =========================================================
         * JUSTIFICAR FALTA
         * =========================================================
         */

        const justifyButtons =
            document.querySelectorAll(
                '.btn-justify-absence'
            );

        justifyButtons.forEach(
            function (button) {

                button.addEventListener(
                    'click',
                    async function () {

                        const date =
                            button.dataset.date;

                        const dateLabel =
                            button.dataset.dateLabel;


                        const typeResult =
                            await Swal.fire({

                                title:
                                    'Justificar falta',

                                html:
                                    `
                                    <div
                                        style="
                                            text-align:left;
                                            color:#475569;
                                            margin-bottom:12px;
                                            line-height:1.6;
                                        "
                                    >
                                        Fecha:
                                        <strong>
                                            ${escapeHtml(dateLabel)}
                                        </strong>
                                    </div>
                                    `,

                                input:
                                    'select',

                                inputOptions: {
                                    medical:
                                        'Médica',

                                    family:
                                        'Familiar',

                                    institutional:
                                        'Institucional',

                                    personal:
                                        'Personal',

                                    other:
                                        'Otro'
                                },

                                inputPlaceholder:
                                    'Selecciona el tipo...',

                                showCancelButton:
                                    true,

                                confirmButtonText:
                                    'Continuar',

                                cancelButtonText:
                                    'Cancelar',

                                reverseButtons:
                                    true,

                                focusCancel:
                                    true,

                                confirmButtonColor:
                                    '#2563eb',

                                cancelButtonColor:
                                    '#64748b',

                                inputValidator:
                                    function (value) {

                                        if (!value) {
                                            return 'Selecciona el tipo de justificación.';
                                        }

                                        return null;
                                    },

                                customClass: {
                                    popup:
                                        'schoolbio-confirm'
                                }

                            });


                        if (
                            !typeResult.isConfirmed
                        ) {
                            return;
                        }


                        /*
                         * Paso 2:
                         * motivo obligatorio.
                         */
                        const reasonResult =
                            await Swal.fire({

                                title:
                                    'Motivo de la justificación',

                                html:
                                    `
                                    <div
                                        style="
                                            color:#64748b;
                                            font-size:14px;
                                            margin-bottom:12px;
                                        "
                                    >
                                        Falta del
                                        <strong>
                                            ${escapeHtml(dateLabel)}
                                        </strong>
                                    </div>
                                    `,

                                input:
                                    'text',

                                inputPlaceholder:
                                    'Ej. Consulta médica',

                                inputAttributes: {
                                    maxlength:
                                        '255',
                                    autocomplete:
                                        'off'
                                },

                                showCancelButton:
                                    true,

                                confirmButtonText:
                                    'Continuar',

                                cancelButtonText:
                                    'Cancelar',

                                reverseButtons:
                                    true,

                                focusCancel:
                                    true,

                                confirmButtonColor:
                                    '#2563eb',

                                cancelButtonColor:
                                    '#64748b',

                                inputValidator:
                                    function (value) {

                                        if (
                                            !value ||
                                            !value.trim()
                                        ) {
                                            return 'Escribe el motivo de la justificación.';
                                        }

                                        return null;
                                    },

                                customClass: {
                                    popup:
                                        'schoolbio-confirm'
                                }

                            });


                        if (
                            !reasonResult.isConfirmed
                        ) {
                            return;
                        }


                        /*
                         * Paso 3:
                         * observaciones opcionales.
                         */
                        const notesResult =
                            await Swal.fire({

                                title:
                                    'Observaciones',

                                html:
                                    `
                                    <div
                                        style="
                                            color:#64748b;
                                            font-size:14px;
                                            margin-bottom:12px;
                                        "
                                    >
                                        Puedes agregar información
                                        complementaria.
                                    </div>
                                    `,

                                input:
                                    'textarea',

                                inputPlaceholder:
                                    'Información adicional (opcional)',

                                inputAttributes: {
                                    maxlength:
                                        '1000'
                                },

                                showCancelButton:
                                    true,

                                confirmButtonText:
                                    'Guardar justificación',

                                cancelButtonText:
                                    'Cancelar',

                                reverseButtons:
                                    true,

                                focusCancel:
                                    true,

                                confirmButtonColor:
                                    '#2563eb',

                                cancelButtonColor:
                                    '#64748b',

                                customClass: {
                                    popup:
                                        'schoolbio-confirm'
                                }

                            });


                        if (
                            !notesResult.isConfirmed
                        ) {
                            return;
                        }


                        /*
                         * Mandamos los datos al
                         * formulario oculto.
                         */
                        const dateInput =
                            document.getElementById(
                                'justify-absence-date'
                            );

                        const typeInput =
                            document.getElementById(
                                'justify-absence-type'
                            );

                        const reasonInput =
                            document.getElementById(
                                'justify-absence-reason'
                            );

                        const notesInput =
                            document.getElementById(
                                'justify-absence-notes'
                            );

                        const form =
                            document.getElementById(
                                'justify-absence-form'
                            );


                        if (
                            !dateInput ||
                            !typeInput ||
                            !reasonInput ||
                            !notesInput ||
                            !form
                        ) {

                            Swal.fire({
                                icon:
                                    'error',

                                title:
                                    'No fue posible guardar',

                                text:
                                    'No se encontró el formulario de justificación.',

                                confirmButtonColor:
                                    '#2563eb',

                                customClass: {
                                    popup:
                                        'schoolbio-confirm'
                                }
                            });

                            return;
                        }


                        dateInput.value =
                            date;

                        typeInput.value =
                            typeResult.value;

                        reasonInput.value =
                            reasonResult.value.trim();

                        notesInput.value =
                            notesResult.value
                                ? notesResult.value.trim()
                                : '';


                        form.submit();
                    }
                );
            }
        );


        /*
         * =========================================================
         * VER DETALLE DE JUSTIFICACIÓN
         * =========================================================
         */

        const viewJustificationButtons =
            document.querySelectorAll(
                '.btn-view-justification'
            );

        viewJustificationButtons.forEach(
            function (button) {

                button.addEventListener(
                    'click',
                    function () {

                        const type =
                            button.dataset.type ||
                            '—';

                        const reason =
                            button.dataset.reason ||
                            '—';

                        const notes =
                            button.dataset.notes ||
                            '—';

                        const justifiedAt =
                            button.dataset.justifiedAt ||
                            '—';


                        Swal.fire({

                            title:
                                'Justificación de falta',

                            html:
                                `
                                <div
                                    style="
                                        text-align:left;
                                        line-height:1.75;
                                        color:#475569;
                                        font-size:14px;
                                    "
                                >

                                    <div>
                                        <strong>
                                            Tipo:
                                        </strong>

                                        ${escapeHtml(type)}
                                    </div>


                                    <div
                                        style="
                                            margin-top:6px;
                                        "
                                    >
                                        <strong>
                                            Motivo:
                                        </strong>

                                        ${escapeHtml(reason)}
                                    </div>


                                    <div
                                        style="
                                            margin-top:6px;
                                        "
                                    >
                                        <strong>
                                            Observaciones:
                                        </strong>

                                        <div
                                            style="
                                                margin-top:5px;
                                                padding:10px 12px;
                                                border-radius:10px;
                                                background:#f8fafc;
                                                color:#0f172a;
                                            "
                                        >
                                            ${escapeHtml(notes)}
                                        </div>
                                    </div>


                                    <div
                                        style="
                                            margin-top:10px;
                                        "
                                    >
                                        <strong>
                                            Registrada:
                                        </strong>

                                        ${escapeHtml(justifiedAt)}
                                    </div>

                                </div>
                                `,

                            icon:
                                'info',

                            confirmButtonText:
                                'Cerrar',

                            confirmButtonColor:
                                '#2563eb',

                            customClass: {
                                popup:
                                    'schoolbio-confirm'
                            }

                        });
                    }
                );
            }
        );


        /*
         * =========================================================
         * QUITAR JUSTIFICACIÓN
         * =========================================================
         */

        const deleteJustificationForms =
            document.querySelectorAll(
                '.delete-justification-form'
            );

        deleteJustificationForms.forEach(
            function (form) {

                form.addEventListener(
                    'submit',
                    function (event) {

                        event.preventDefault();


                        Swal.fire({

                            title:
                                '¿Quitar justificación?',

                            html:
                                `
                                <div
                                    style="
                                        color:#64748b;
                                        font-size:14px;
                                        line-height:1.6;
                                    "
                                >
                                    La fecha volverá a
                                    considerarse una
                                    <strong
                                        style="
                                            color:#dc2626;
                                        "
                                    >
                                        falta injustificada
                                    </strong>.
                                </div>
                                `,

                            icon:
                                'warning',

                            showCancelButton:
                                true,

                            confirmButtonText:
                                'Sí, quitar',

                            cancelButtonText:
                                'Cancelar',

                            reverseButtons:
                                true,

                            focusCancel:
                                true,

                            confirmButtonColor:
                                '#dc2626',

                            cancelButtonColor:
                                '#64748b',

                            customClass: {
                                popup:
                                    'schoolbio-confirm'
                            }

                        }).then(
                            function (result) {

                                if (
                                    result.isConfirmed
                                ) {
                                    form.submit();
                                }
                            }
                        );
                    }
                );
            }
        );



        /*
         * =========================================================
         * MODALES DE ASISTENCIA
         * =========================================================
         */

        const attendanceOpenButtons =
            document.querySelectorAll(
                '.btn-open-attendance-modal'
            );

        const attendanceCloseButtons =
            document.querySelectorAll(
                '.btn-close-attendance-modal'
            );


        function openAttendanceModal(
            modalId
        ) {

            const modal =
                document.getElementById(
                    modalId
                );

            if (!modal) {
                return;
            }

            modal.classList.add(
                'is-open'
            );

            modal.setAttribute(
                'aria-hidden',
                'false'
            );

            document.body.classList.add(
                'attendance-modal-open'
            );
        }


        function closeAttendanceModal(
            modalId
        ) {

            const modal =
                document.getElementById(
                    modalId
                );

            if (!modal) {
                return;
            }

            modal.classList.remove(
                'is-open'
            );

            modal.setAttribute(
                'aria-hidden',
                'true'
            );

            if (
                !document.querySelector(
                    '.attendance-modal.is-open'
                )
            ) {
                document.body.classList.remove(
                    'attendance-modal-open'
                );
            }
        }


        attendanceOpenButtons.forEach(
            function (button) {

                button.addEventListener(
                    'click',
                    function () {

                        openAttendanceModal(
                            button.dataset.modalId
                        );
                    }
                );
            }
        );


        attendanceCloseButtons.forEach(
            function (button) {

                button.addEventListener(
                    'click',
                    function () {

                        closeAttendanceModal(
                            button.dataset.modalId
                        );
                    }
                );
            }
        );


        document
            .querySelectorAll(
                '.attendance-modal-backdrop'
            )
            .forEach(
                function (backdrop) {

                    backdrop.addEventListener(
                        'click',
                        function () {

                            const modal =
                                backdrop.closest(
                                    '.attendance-modal'
                                );

                            if (modal) {
                                closeAttendanceModal(
                                    modal.id
                                );
                            }
                        }
                    );
                }
            );


        document.addEventListener(
            'keydown',
            function (event) {

                if (
                    event.key !==
                    'Escape'
                ) {
                    return;
                }

                const modal =
                    document.querySelector(
                        '.attendance-modal.is-open'
                    );

                if (modal) {
                    closeAttendanceModal(
                        modal.id
                    );
                }
            }
        );


        /*
         * =========================================================
         * TODOS LOS MARCAJES DEL DÍA
         * =========================================================
         */

        const dayRecordButtons =
            document.querySelectorAll(
                '.btn-view-day-records'
            );

        dayRecordButtons.forEach(
            function (button) {

                button.addEventListener(
                    'click',
                    function () {

                        let records = [];

                        try {

                            records =
                                JSON.parse(
                                    decodeURIComponent(
                                        escape(
                                            atob(
                                                button.dataset.records
                                            )
                                        )
                                    )
                                );

                        } catch (error) {

                            records = [];
                        }


                        const rows =
                            records.length
                                ? records
                                    .map(
                                        function (record) {

                                            return `
                                                <tr>
                                                    <td style="padding:9px;">
                                                        <strong>
                                                            ${escapeHtml(
                                                                record.time
                                                            )}
                                                        </strong>
                                                    </td>

                                                    <td style="padding:9px;">
                                                        ${escapeHtml(
                                                            record.device
                                                        )}
                                                    </td>

                                                    <td style="padding:9px;">
                                                        ${escapeHtml(
                                                            record.group
                                                        )}
                                                    </td>

                                                    <td style="padding:9px;">
                                                        ${escapeHtml(
                                                            record.type
                                                        )}
                                                    </td>
                                                </tr>
                                            `;
                                        }
                                    )
                                    .join('')
                                : `
                                    <tr>
                                        <td
                                            colspan="4"
                                            style="
                                                padding:18px;
                                                text-align:center;
                                                color:#64748b;
                                            "
                                        >
                                            No fue posible leer
                                            los registros.
                                        </td>
                                    </tr>
                                `;


                        Swal.fire({

                            title:
                                'Registros del día',

                            html:
                                `
                                <div
                                    style="
                                        text-align:left;
                                        margin-bottom:12px;
                                        color:#64748b;
                                        font-size:13px;
                                    "
                                >
                                    ${escapeHtml(
                                        button.dataset.date
                                    )}
                                    ·
                                    ${escapeHtml(
                                        button.dataset.period
                                    )}
                                </div>

                                <div
                                    style="
                                        overflow:auto;
                                        max-height:420px;
                                    "
                                >
                                    <table
                                        style="
                                            width:100%;
                                            border-collapse:collapse;
                                            font-size:13px;
                                        "
                                    >
                                        <thead>
                                            <tr>
                                                <th style="text-align:left;padding:9px;border-bottom:1px solid #e2e8f0;">
                                                    Hora
                                                </th>

                                                <th style="text-align:left;padding:9px;border-bottom:1px solid #e2e8f0;">
                                                    Dispositivo
                                                </th>

                                                <th style="text-align:left;padding:9px;border-bottom:1px solid #e2e8f0;">
                                                    Grupo
                                                </th>

                                                <th style="text-align:left;padding:9px;border-bottom:1px solid #e2e8f0;">
                                                    Tipo
                                                </th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            ${rows}
                                        </tbody>
                                    </table>
                                </div>
                                `,

                            width:
                                760,

                            confirmButtonText:
                                'Cerrar',

                            confirmButtonColor:
                                '#2563eb',

                            customClass: {
                                popup:
                                    'schoolbio-confirm'
                            }

                        });
                    }
                );
            }
        );


        /*
         * =========================================================
         * UTILIDAD PARA ESCAPAR TEXTO
         * =========================================================
         */

        function escapeHtml(value) {

            const div =
                document.createElement(
                    'div'
                );

            div.textContent =
                value ?? '';

            return div.innerHTML;
        }

    }
);
</script>

@endsection