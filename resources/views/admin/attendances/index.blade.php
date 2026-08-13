@extends('layouts.admin')

@section('title', 'Asistencias - SchoolBio')

@section('content')

<div class="page-header">

    <div>

        <h1 class="page-title">
            Asistencias
        </h1>

        <div class="page-description">
            Consulta la asistencia de forma jerárquica:
            periodo → grupo → alumnos → marcajes.
        </div>

    </div>


    <div class="period-badge">

        <span>
            Periodo consultado
        </span>

        <strong>
            {{ $selectedPeriod->name }}
        </strong>

    </div>

</div>


{{-- FILTROS --}}

<div class="filters-card">

    <form
        method="GET"
        action="{{ route(
            'admin.attendances.index'
        ) }}"
    >

        <div class="filters-grid">

            <div class="filter-field">

                <label>
                    Periodo
                </label>

                <select
                    name="period_id"
                    class="filter-control"
                >

                    @foreach($periods as $period)

                        <option
                            value="{{ $period->id }}"
                            @selected(
                                $selectedPeriod->id ==
                                $period->id
                            )
                        >
                            {{ $period->name }}
                        </option>

                    @endforeach

                </select>

            </div>


            <div class="filter-field">

                <label>
                    Desde
                </label>

                <input
                    type="date"
                    name="date_from"
                    class="filter-control"
                    value="{{
                        request(
                            'date_from',
                            $dateFrom
                                ->format('Y-m-d')
                        )
                    }}"
                >

            </div>


            <div class="filter-field">

                <label>
                    Hasta
                </label>

                <input
                    type="date"
                    name="date_to"
                    class="filter-control"
                    value="{{
                        request(
                            'date_to',
                            $dateTo
                                ->format('Y-m-d')
                        )
                    }}"
                >

            </div>


            <div class="filter-field">

                <label>
                    Grupo
                </label>

                <select
                    name="group_id"
                    class="filter-control"
                >

                    <option value="">
                        Todos los grupos
                    </option>

                    @foreach($groups as $group)

                        <option
                            value="{{ $group->id }}"
                            @selected(
                                $selectedGroup?->id ==
                                $group->id
                            )
                        >
                            {{ $group->name }}
                        </option>

                    @endforeach

                </select>

            </div>


            <div class="filter-field">

                <label>
                    Buscar alumno
                </label>

                <input
                    type="text"
                    name="search"
                    class="filter-control"
                    value="{{ request('search') }}"
                    placeholder="Nombre o matrícula"
                >

            </div>


            <div class="filter-field">

                <label>
                    Alumno
                </label>

                <select
                    name="student_id"
                    class="filter-control"
                >

                    <option value="">
                        Todos los alumnos
                    </option>

                    @foreach($students as $student)

                        <option
                            value="{{ $student->id }}"
                            @selected(
                                request('student_id') ==
                                $student->id
                            )
                        >
                            {{ $student->full_name }}
                            ·
                            {{ $student->enrollment }}
                        </option>

                    @endforeach

                </select>

            </div>


            <div class="filter-field">

                <label>
                    Dispositivo
                </label>

                <select
                    name="device_id"
                    class="filter-control"
                >

                    <option value="">
                        Todos los dispositivos
                    </option>

                    @foreach($devices as $device)

                        <option
                            value="{{ $device->id }}"
                            @selected(
                                request('device_id') ==
                                $device->id
                            )
                        >
                            {{ $device->name }}
                        </option>

                    @endforeach

                </select>

            </div>

        </div>


        <div class="filters-actions">

            <button
                type="submit"
                class="btn btn-primary"
            >
                Aplicar filtros
            </button>


            <a
                href="{{ route(
                    'admin.attendances.index'
                ) }}"
                class="btn btn-secondary"
            >
                Hoy
            </a>

        </div>

    </form>

</div>


{{-- RUTA / JERARQUÍA --}}

<div class="attendance-breadcrumb">

    <a
        href="{{ route(
            'admin.attendances.index',
            array_filter([
                'period_id' =>
                    $selectedPeriod->id,

                'date_from' =>
                    $dateFrom
                        ->format('Y-m-d'),

                'date_to' =>
                    $dateTo
                        ->format('Y-m-d'),

                'device_id' =>
                    request('device_id'),
            ])
        ) }}"
    >
        {{ $selectedPeriod->name }}
    </a>

    @if($selectedGroup)

        <span>→</span>

        <strong>
            {{ $selectedGroup->name }}
        </strong>

    @endif

</div>


@if(!$selectedGroup)

    {{-- =========================================================
         NIVEL 1: RESUMEN POR GRUPO
         ========================================================= --}}

    <div class="card">

        <div class="results-bar">

            <div>

                <div class="card-title">
                    Resumen por grupo
                </div>

                <div class="card-subtitle">

                    @if($singleDay)

                        Asistencia del
                        <strong>
                            {{ $dateFrom->format('d/m/Y') }}
                        </strong>.

                    @else

                        Del
                        <strong>
                            {{ $dateFrom->format('d/m/Y') }}
                        </strong>
                        al
                        <strong>
                            {{ $dateTo->format('d/m/Y') }}
                        </strong>.

                    @endif

                </div>

            </div>


            <div class="results-count">

                <strong>
                    {{ $groupSummaries->count() }}
                </strong>

                grupos

            </div>

        </div>


        @if($groupSummaries->count())

            <div class="attendance-groups-grid">

                @foreach(
                    $groupSummaries
                    as $summary
                )

                    @php
                        $group =
                            $summary['group'];
                    @endphp

                    <div class="attendance-group-card">

                        <div
                            class="
                                attendance-group-card-header
                            "
                        >

                            <div>

                                <div
                                    class="
                                        attendance-group-name
                                    "
                                >
                                    {{ $group->name }}
                                </div>

                                <div
                                    class="
                                        attendance-group-meta
                                    "
                                >
                                    {{ $group->grade_name ?? '—' }}
                                    @if($group->shift_name)
                                        · {{ $group->shift_name }}
                                    @endif
                                </div>

                            </div>


                            <div
                                class="
                                    attendance-group-count
                                "
                            >
                                {{
                                    number_format(
                                        $summary[
                                            'students_count'
                                        ]
                                    )
                                }}
                                alumnos
                            </div>

                        </div>


                        <div
                            class="
                                attendance-group-stats
                            "
                        >

                            @if($singleDay)

                                <div
                                    class="
                                        attendance-stat
                                        attendance-stat-success
                                    "
                                >
                                    <span>
                                        Presentes
                                    </span>

                                    <strong>
                                        {{
                                            number_format(
                                                $summary[
                                                    'present_students'
                                                ]
                                            )
                                        }}
                                    </strong>
                                </div>


                                <div
                                    class="
                                        attendance-stat
                                        attendance-stat-danger
                                    "
                                >
                                    <span>
                                        Ausentes
                                    </span>

                                    <strong>
                                        {{
                                            number_format(
                                                $summary[
                                                    'absent_students'
                                                ]
                                            )
                                        }}
                                    </strong>
                                </div>

                            @else

                                <div
                                    class="
                                        attendance-stat
                                        attendance-stat-success
                                    "
                                >
                                    <span>
                                        Alumnos con asistencia
                                    </span>

                                    <strong>
                                        {{
                                            number_format(
                                                $summary[
                                                    'present_students'
                                                ]
                                            )
                                        }}
                                    </strong>
                                </div>


                                <div class="attendance-stat">

                                    <span>
                                        Días-asistencia
                                    </span>

                                    <strong>
                                        {{
                                            number_format(
                                                $summary[
                                                    'daily_attendances'
                                                ]
                                            )
                                        }}
                                    </strong>

                                </div>

                            @endif


                            <div class="attendance-stat">

                                <span>
                                    Marcajes biométricos
                                </span>

                                <strong>
                                    {{
                                        number_format(
                                            $summary[
                                                'raw_records'
                                            ]
                                        )
                                    }}
                                </strong>

                            </div>

                        </div>


                        <div
                            class="
                                attendance-group-actions
                            "
                        >

                            <a
                                href="{{ route(
                                    'admin.attendances.index',
                                    array_filter([
                                        'period_id' =>
                                            $selectedPeriod->id,

                                        'group_id' =>
                                            $group->id,

                                        'date_from' =>
                                            $dateFrom
                                                ->format(
                                                    'Y-m-d'
                                                ),

                                        'date_to' =>
                                            $dateTo
                                                ->format(
                                                    'Y-m-d'
                                                ),

                                        'search' =>
                                            request('search'),

                                        'student_id' =>
                                            request(
                                                'student_id'
                                            ),

                                        'device_id' =>
                                            request(
                                                'device_id'
                                            ),
                                    ])
                                ) }}"
                                class="btn btn-primary"
                            >
                                Ver grupo
                            </a>

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="empty">
                No hay grupos con alumnos
                para los filtros seleccionados.
            </div>

        @endif

    </div>


@else

    {{-- =========================================================
         NIVEL 2: DETALLE DEL GRUPO
         ========================================================= --}}

    <div class="students-summary">

        <div class="mini-stat">

            <div class="mini-stat-label">
                Alumnos
            </div>

            <div class="mini-stat-value">
                {{
                    number_format(
                        $groupAttendanceSummary[
                            'students_count'
                        ]
                    )
                }}
            </div>

        </div>


        @if($singleDay)

            <div class="mini-stat">

                <div class="mini-stat-label">
                    Presentes
                </div>

                <div class="mini-stat-value">
                    {{
                        number_format(
                            $groupAttendanceSummary[
                                'present_students'
                            ]
                        )
                    }}
                </div>

            </div>


            <div class="mini-stat">

                <div class="mini-stat-label">
                    Ausentes
                </div>

                <div class="mini-stat-value">
                    {{
                        number_format(
                            $groupAttendanceSummary[
                                'absent_students'
                            ]
                        )
                    }}
                </div>

            </div>

        @else

            <div class="mini-stat">

                <div class="mini-stat-label">
                    Alumnos con asistencia
                </div>

                <div class="mini-stat-value">
                    {{
                        number_format(
                            $groupAttendanceSummary[
                                'present_students'
                            ]
                        )
                    }}
                </div>

            </div>


            <div class="mini-stat">

                <div class="mini-stat-label">
                    Días-asistencia
                </div>

                <div class="mini-stat-value">
                    {{
                        number_format(
                            $groupAttendanceSummary[
                                'daily_attendances'
                            ]
                        )
                    }}
                </div>

            </div>

        @endif


        <div class="mini-stat">

            <div class="mini-stat-label">
                Marcajes biométricos
            </div>

            <div class="mini-stat-value">
                {{
                    number_format(
                        $groupAttendanceSummary[
                            'raw_records'
                        ]
                    )
                }}
            </div>

        </div>

    </div>


    <div
        class="card"
        style="margin-top:22px;"
    >

        <div class="results-bar">

            <div>

                <div class="card-title">
                    {{ $selectedGroup->name }}
                </div>

                <div class="card-subtitle">

                    @if($singleDay)

                        Estado de asistencia del
                        {{ $dateFrom->format('d/m/Y') }}.

                    @else

                        Resumen del
                        {{ $dateFrom->format('d/m/Y') }}
                        al
                        {{ $dateTo->format('d/m/Y') }}.

                    @endif

                </div>

            </div>


            <a
                href="{{ route(
                    'admin.attendances.index',
                    array_filter([
                        'period_id' =>
                            $selectedPeriod->id,

                        'date_from' =>
                            $dateFrom
                                ->format('Y-m-d'),

                        'date_to' =>
                            $dateTo
                                ->format('Y-m-d'),

                        'device_id' =>
                            request('device_id'),
                    ])
                ) }}"
                class="btn btn-secondary"
            >
                ← Grupos
            </a>

        </div>


        @if($groupStudents->count())

            <div class="table-wrap">

                <table>

                    <thead>

                    @if($singleDay)

                        <tr>
                            <th>Alumno</th>
                            <th>Estado</th>
                            <th>Primera asistencia</th>
                            <th>Dispositivo</th>
                            <th>Marcajes</th>
                            <th>Acciones</th>
                        </tr>

                    @else

                        <tr>
                            <th>Alumno</th>
                            <th>Días asistidos</th>
                            <th>Marcajes biométricos</th>
                            <th>Última asistencia</th>
                            <th>Acciones</th>
                        </tr>

                    @endif

                    </thead>


                    <tbody>

                    @foreach(
                        $groupStudents
                        as $student
                    )

                        <tr>

                            <td>

                                <div class="student-name">
                                    {{ $student->full_name }}
                                </div>

                                <div
                                    class="
                                        student-enrollment
                                    "
                                >
                                    {{ $student->enrollment }}
                                </div>

                            </td>


                            @if($singleDay)

                                <td>

                                    @if($student->is_present)

                                        <span
                                            class="
                                                pill
                                                pill-green
                                            "
                                        >
                                            Presente
                                        </span>

                                    @else

                                        <span
                                            class="
                                                pill
                                                pill-orange
                                            "
                                            style="
                                                background:#fee2e2;
                                                color:#b91c1c;
                                            "
                                        >
                                            Ausente
                                        </span>

                                    @endif

                                </td>


                                <td>

                                    @if(
                                        $student
                                            ->first_attendance
                                    )

                                        <strong>
                                            {{
                                                $student
                                                    ->first_attendance
                                                    ->registered_at
                                                    ->format(
                                                        'H:i:s'
                                                    )
                                            }}
                                        </strong>

                                    @else

                                        —

                                    @endif

                                </td>


                                <td>
                                    {{
                                        $student
                                            ->first_attendance
                                            ?->device
                                            ?->name
                                        ??
                                        '—'
                                    }}
                                </td>


                                <td>
                                    {{
                                        number_format(
                                            $student
                                                ->attendance_records_count
                                        )
                                    }}
                                </td>

                            @else

                                <td>

                                    <span class="pill pill-green">
                                        {{
                                            number_format(
                                                $student
                                                    ->attendance_days_count
                                            )
                                        }}
                                    </span>

                                </td>


                                <td>
                                    {{
                                        number_format(
                                            $student
                                                ->attendance_records_count
                                        )
                                    }}
                                </td>


                                <td>

                                    @if(
                                        $student
                                            ->last_attendance
                                    )

                                        {{
                                            $student
                                                ->last_attendance
                                                ->registered_at
                                                ->format(
                                                    'd/m/Y H:i:s'
                                                )
                                        }}

                                    @else

                                        —

                                    @endif

                                </td>

                            @endif


                            <td>

                                @if(
                                    $student
                                        ->attendance_records_count
                                    > 0
                                )

                                    <button
                                        type="button"
                                        class="
                                            btn
                                            btn-secondary
                                            btn-student-markings
                                        "
                                        data-student="{{
                                            $student
                                                ->full_name
                                        }}"
                                        data-records="{{
                                            base64_encode(
                                                $student
                                                    ->attendance_daily_records
                                                    ->map(
                                                        function (
                                                            $dayData,
                                                            $date
                                                        ) {

                                                            return [
                                                                'date' =>
                                                                    $date,

                                                                'first' =>
                                                                    $dayData[
                                                                        'first'
                                                                    ]
                                                                        ->registered_at
                                                                        ->format(
                                                                            'H:i:s'
                                                                        ),

                                                                'count' =>
                                                                    $dayData[
                                                                        'count'
                                                                    ],

                                                                'records' =>
                                                                    $dayData[
                                                                        'records'
                                                                    ]
                                                                        ->map(
                                                                            fn (
                                                                                $record
                                                                            ) => [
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
                                                                                    $record
                                                                                        ->type,
                                                                            ]
                                                                        )
                                                                        ->values(),
                                                            ];
                                                        }
                                                    )
                                                    ->values()
                                                    ->toJson()
                                            )
                                        }}"
                                    >
                                        Ver marcajes
                                    </button>

                                @else

                                    <span
                                        style="
                                            color:var(--muted);
                                            font-size:12px;
                                        "
                                    >
                                        Sin registros
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @endforeach

                    </tbody>

                </table>

            </div>


            @if($groupStudents->hasPages())

                <div class="pagination-wrap">

                    {{ $groupStudents->links() }}

                </div>

            @endif

        @else

            <div class="empty">
                No hay alumnos para los
                filtros seleccionados.
            </div>

        @endif

    </div>

@endif


<style>
.attendance-breadcrumb {
    display:flex;
    align-items:center;
    gap:8px;
    flex-wrap:wrap;
    margin:18px 0;
    font-size:13px;
    color:var(--muted);
}

.attendance-breadcrumb a {
    color:#2563eb;
    font-weight:700;
    text-decoration:none;
}

.attendance-breadcrumb strong {
    color:#0f172a;
}

.attendance-groups-grid {
    display:grid;
    grid-template-columns:
        repeat(
            auto-fit,
            minmax(300px, 1fr)
        );
    gap:16px;
    padding:18px;
}

.attendance-group-card {
    border:1px solid var(--border);
    border-radius:16px;
    background:#ffffff;
    padding:18px;
    box-shadow:
        0 8px 24px rgba(15, 23, 42, .04);
}

.attendance-group-card-header {
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    gap:14px;
}

.attendance-group-name {
    font-size:20px;
    font-weight:900;
    color:#0f172a;
}

.attendance-group-meta {
    margin-top:4px;
    font-size:12px;
    color:var(--muted);
}

.attendance-group-count {
    padding:7px 10px;
    border-radius:999px;
    background:#f1f5f9;
    color:#475569;
    font-size:12px;
    font-weight:800;
    white-space:nowrap;
}

.attendance-group-stats {
    display:grid;
    grid-template-columns:
        repeat(
            3,
            minmax(0, 1fr)
        );
    gap:10px;
    margin-top:18px;
}

.attendance-stat {
    padding:12px;
    border-radius:12px;
    background:#f8fafc;
}

.attendance-stat span {
    display:block;
    font-size:10px;
    font-weight:800;
    text-transform:uppercase;
    letter-spacing:.04em;
    color:#64748b;
}

.attendance-stat strong {
    display:block;
    margin-top:6px;
    font-size:20px;
    color:#0f172a;
}

.attendance-stat-success {
    background:#ecfdf5;
}

.attendance-stat-success strong {
    color:#047857;
}

.attendance-stat-danger {
    background:#fef2f2;
}

.attendance-stat-danger strong {
    color:#b91c1c;
}

.attendance-group-actions {
    display:flex;
    justify-content:flex-end;
    margin-top:18px;
}

@media (max-width:800px) {

    .attendance-group-stats {
        grid-template-columns:1fr;
    }
}
</style>


<script>
document.addEventListener(
    'DOMContentLoaded',
    function () {

        const markingButtons =
            document.querySelectorAll(
                '.btn-student-markings'
            );


        markingButtons.forEach(
            function (button) {

                button.addEventListener(
                    'click',
                    function () {

                        let days = [];

                        try {

                            days =
                                JSON.parse(
                                    decodeURIComponent(
                                        escape(
                                            atob(
                                                button
                                                    .dataset
                                                    .records
                                            )
                                        )
                                    )
                                );

                        } catch (error) {

                            days = [];
                        }


                        const content =
                            days.length
                                ? days
                                    .map(
                                        function (day) {

                                            const records =
                                                day.records
                                                    .map(
                                                        function (
                                                            record
                                                        ) {

                                                            return `
                                                                <div
                                                                    style="
                                                                        display:grid;
                                                                        grid-template-columns:
                                                                            90px
                                                                            minmax(140px, 1fr)
                                                                            100px;
                                                                        gap:10px;
                                                                        padding:7px 0;
                                                                        border-top:
                                                                            1px solid
                                                                            #e2e8f0;
                                                                        font-size:12px;
                                                                    "
                                                                >
                                                                    <strong>
                                                                        ${escapeHtml(
                                                                            record.time
                                                                        )}
                                                                    </strong>

                                                                    <span>
                                                                        ${escapeHtml(
                                                                            record.device
                                                                        )}
                                                                    </span>

                                                                    <span>
                                                                        ${escapeHtml(
                                                                            record.type
                                                                        )}
                                                                    </span>
                                                                </div>
                                                            `;
                                                        }
                                                    )
                                                    .join('');


                                            return `
                                                <div
                                                    style="
                                                        padding:12px 0;
                                                        border-bottom:
                                                            1px solid
                                                            #cbd5e1;
                                                    "
                                                >

                                                    <div
                                                        style="
                                                            display:flex;
                                                            justify-content:
                                                                space-between;
                                                            align-items:center;
                                                            gap:12px;
                                                            margin-bottom:8px;
                                                        "
                                                    >

                                                        <strong
                                                            style="
                                                                color:#0f172a;
                                                            "
                                                        >
                                                            ${formatDate(
                                                                day.date
                                                            )}
                                                        </strong>

                                                        <span
                                                            style="
                                                                color:#64748b;
                                                                font-size:12px;
                                                            "
                                                        >
                                                            Primera:
                                                            ${escapeHtml(
                                                                day.first
                                                            )}
                                                            ·
                                                            ${day.count}
                                                            ${day.count === 1
                                                                ? 'registro'
                                                                : 'registros'}
                                                        </span>

                                                    </div>

                                                    ${records}

                                                </div>
                                            `;
                                        }
                                    )
                                    .join('')
                                : `
                                    <div
                                        style="
                                            padding:20px;
                                            color:#64748b;
                                        "
                                    >
                                        No hay marcajes.
                                    </div>
                                `;


                        Swal.fire({

                            title:
                                'Marcajes biométricos',

                            html:
                                `
                                <div
                                    style="
                                        text-align:left;
                                        color:#64748b;
                                        font-size:13px;
                                        margin-bottom:12px;
                                    "
                                >
                                    ${escapeHtml(
                                        button
                                            .dataset
                                            .student
                                    )}
                                </div>

                                <div
                                    style="
                                        max-height:520px;
                                        overflow:auto;
                                        text-align:left;
                                    "
                                >
                                    ${content}
                                </div>
                                `,

                            width:
                                780,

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


        function formatDate(value) {

            if (!value) {
                return '—';
            }

            const parts =
                value.split('-');

            if (
                parts.length !== 3
            ) {
                return escapeHtml(
                    value
                );
            }

            return (
                parts[2] +
                '/' +
                parts[1] +
                '/' +
                parts[0]
            );
        }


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