@extends('layouts.admin')

@section('title', 'Reportes - SchoolBio')

@section('content')

<div class="page-header">
    <div>
        <h1 class="page-title">Reportes</h1>
        <div class="page-description">
            Consulta indicadores de asistencia, faltas y comportamiento por periodo, grupo y alumno.
        </div>
    </div>

    <div class="period-badge">
        <span>Periodo consultado</span>
        <strong>{{ $selectedPeriod->name }}</strong>
    </div>
</div>

{{-- =========================================================
     FILTROS
     ========================================================= --}}

<div class="filters-card">
    <form method="GET" action="{{ route('admin.reports.index') }}">
        <div class="reports-filters-grid">
            <div class="filter-field">
                <label>Periodo</label>
                <select name="period_id" class="filter-control">
                    @foreach($periods as $period)
                        <option
                            value="{{ $period->id }}"
                            @selected($selectedPeriod->id == $period->id)
                        >
                            {{ $period->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filter-field">
                <label>Desde</label>
                <input
                    type="date"
                    name="date_from"
                    class="filter-control"
                    value="{{ request('date_from', $dateFrom->format('Y-m-d')) }}"
                >
            </div>

            <div class="filter-field">
                <label>Hasta</label>
                <input
                    type="date"
                    name="date_to"
                    class="filter-control"
                    value="{{ request('date_to', $dateTo->format('Y-m-d')) }}"
                >
            </div>

            <div class="filter-field">
                <label>Grupo</label>
                <select name="group_id" class="filter-control">
                    <option value="">Todos los grupos</option>
                    @foreach($groups as $group)
                        <option
                            value="{{ $group->id }}"
                            @selected($selectedGroup?->id == $group->id)
                        >
                            {{ $group->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filter-field">
                <label>Alumno</label>
                <select name="student_id" class="filter-control">
                    <option value="">Todos los alumnos</option>
                    @foreach($students as $student)
                        <option
                            value="{{ $student->id }}"
                            @selected($selectedStudent?->id == $student->id)
                        >
                            {{ $student->full_name }} · {{ $student->enrollment }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filter-field">
                <label>Buscar</label>
                <input
                    type="text"
                    name="search"
                    class="filter-control"
                    value="{{ request('search') }}"
                    placeholder="Nombre o matrícula"
                >
            </div>

            <div class="filter-field filter-field-small">
                <label>Alumnos por página</label>
                <select name="per_page" class="filter-control">
                    @foreach([10, 25, 50, 100] as $size)
                        <option
                            value="{{ $size }}"
                            @selected((int) request('per_page', 25) === $size)
                        >
                            {{ $size }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="filters-actions">
            <button type="submit" class="btn btn-primary">
                Aplicar filtros
            </button>

            <a
                href="{{ route('admin.reports.index') }}"
                class="btn btn-secondary"
            >
                Limpiar
            </a>

            <a
                href="{{ route(
                    'admin.reports.pdf',
                    array_filter([
                        'period_id' =>
                            $selectedPeriod->id,

                        'date_from' =>
                            $dateFrom->format('Y-m-d'),

                        'date_to' =>
                            $dateTo->format('Y-m-d'),

                        'group_id' =>
                            $selectedGroup?->id,

                        'student_id' =>
                            $selectedStudent?->id,

                        'search' =>
                            request('search'),
                    ])
                ) }}"
                class="btn btn-pdf"
                target="_blank"
            >
                Exportar PDF
            </a>
        </div>
    </form>
</div>

{{-- =========================================================
     RESUMEN EJECUTIVO
     ========================================================= --}}

<div class="reports-summary-grid">
    <div class="report-stat-card">
        <div class="report-stat-label">Alumnos</div>
        <div class="report-stat-value">
            {{ number_format($totals['students']) }}
        </div>
        <div class="report-stat-help">Incluidos en el reporte.</div>
    </div>

    <div class="report-stat-card report-stat-card-blue">
        <div class="report-stat-label">Días esperados</div>
        <div class="report-stat-value">
            {{ number_format($totals['expected_attendance_days']) }}
        </div>
        <div class="report-stat-help">Suma de días lectivos esperados.</div>
    </div>

    <div class="report-stat-card report-stat-card-green">
        <div class="report-stat-label">Días presentes</div>
        <div class="report-stat-value">
            {{ number_format($totals['present_days']) }}
        </div>
        <div class="report-stat-help">Días con al menos un marcaje.</div>
    </div>

    <div class="report-stat-card report-stat-card-yellow">
        <div class="report-stat-label">Justificadas</div>
        <div class="report-stat-value">
            {{ number_format($totals['justified_absences']) }}
        </div>
        <div class="report-stat-help">Ausencias justificadas.</div>
    </div>

    <div class="report-stat-card report-stat-card-red">
        <div class="report-stat-label">Injustificadas</div>
        <div class="report-stat-value">
            {{ number_format($totals['unjustified_absences']) }}
        </div>
        <div class="report-stat-help">Ausencias sin justificación.</div>
    </div>

    <div class="report-stat-card report-stat-card-purple">
        <div class="report-stat-label">Asistencia global</div>
        <div class="report-stat-value">
            {{ number_format($totals['attendance_percentage'], 2) }}%
        </div>
        <div class="report-stat-help">Presentes sobre días esperados.</div>
    </div>
</div>

{{-- =========================================================
     CALENDARIO COMPACTO
     ========================================================= --}}

<div class="card reports-calendar-card">
    <details class="calendar-details">
        <summary>
            <div>
                <div class="card-title">Calendario considerado</div>
                <div class="card-subtitle">
                    {{ number_format($schoolDays->count()) }} días lectivos ·
                    {{ $dateFrom->format('d/m/Y') }} al
                    {{ $dateTo->format('d/m/Y') }}
                </div>
            </div>

            <span class="calendar-toggle-label">
                Ver días
            </span>
        </summary>

        @if($schoolDays->count())
            <div class="school-days-list">
                @foreach($schoolDays as $schoolDay)
                    <div class="school-day-pill">
                        {{ $schoolDay->format('d/m/Y') }}
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty">
                No existen días lectivos en el rango seleccionado.
            </div>
        @endif
    </details>
</div>

{{-- =========================================================
     RESUMEN POR GRUPO
     ========================================================= --}}

<div class="card reports-section-card">
    <div class="results-bar">
        <div>
            <div class="card-title">Resumen por grupo</div>
            <div class="card-subtitle">
                Vista compacta para comparar grupos rápidamente.
            </div>
        </div>

        <div class="results-count">
            <strong>{{ $groupSummaries->count() }}</strong> grupos
        </div>
    </div>

    @if($groupSummaries->count())
        <div class="table-wrap">
            <table class="report-table report-group-table">
                <thead>
                    <tr>
                        <th>Grupo</th>
                        <th>Alumnos</th>
                        <th>Esperados</th>
                        <th>Presentes</th>
                        <th>Justificadas</th>
                        <th>Injustificadas</th>
                        <th>Marcajes</th>
                        <th>Asistencia</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($groupSummaries as $summary)
                        @php
                            $group = $summary['group'];
                            $percentage = $summary['attendance_percentage'];
                        @endphp

                        <tr>
                            <td>
                                <div class="group-name">
                                    {{ $group?->name ?? 'Sin grupo' }}
                                </div>

                                <div class="group-meta">
                                    {{ $group?->grade_name ?? '—' }}
                                    @if($group?->shift_name)
                                        · {{ $group->shift_name }}
                                    @endif
                                </div>
                            </td>

                            <td>{{ number_format($summary['students']) }}</td>
                            <td>{{ number_format($summary['expected_days']) }}</td>

                            <td>
                                <span class="pill pill-green">
                                    {{ number_format($summary['present_days']) }}
                                </span>
                            </td>

                            <td>
                                <span class="pill pill-yellow">
                                    {{ number_format($summary['justified_absences']) }}
                                </span>
                            </td>

                            <td>
                                <span class="pill pill-red">
                                    {{ number_format($summary['unjustified_absences']) }}
                                </span>
                            </td>

                            <td>{{ number_format($summary['biometric_records']) }}</td>

                            <td>
                                <div class="attendance-percent-wrap compact">
                                    <strong>
                                        {{ number_format($percentage, 2) }}%
                                    </strong>

                                    <div class="attendance-progress">
                                        <div
                                            class="attendance-progress-bar"
                                            style="width:{{ min(100, max(0, $percentage)) }}%;"
                                        ></div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="empty">
            No hay información para los filtros seleccionados.
        </div>
    @endif
</div>

{{-- =========================================================
     DETALLE POR ALUMNO
     ========================================================= --}}

<div class="card reports-section-card">
    <div class="results-bar">
        <div>
            <div class="card-title">Detalle por alumno</div>
            <div class="card-subtitle">
                Resultados individuales. La tabla se muestra paginada para facilitar la consulta.
            </div>
        </div>

        <div class="results-count">
            <strong>{{ number_format($studentRowsPaginated->total()) }}</strong>
            alumnos
        </div>
    </div>

    @if($studentRowsPaginated->count())
        <div class="table-wrap">
            <table class="report-table">
                <thead>
                    <tr>
                        <th>Alumno</th>
                        <th>Grupo</th>
                        <th>Esperados</th>
                        <th>Presentes</th>
                        <th>Justificadas</th>
                        <th>Injustificadas</th>
                        <th>Marcajes</th>
                        <th>Asistencia</th>
                        <th>Detalle</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($studentRowsPaginated as $row)
                        @php
                            $student = $row['student'];
                        @endphp

                        <tr>
                            <td>
                                <div class="student-name">
                                    {{ $student->full_name }}
                                </div>
                                <div class="student-enrollment">
                                    {{ $student->enrollment }}
                                </div>
                            </td>

                            <td>{{ $row['group']?->name ?? '—' }}</td>
                            <td>{{ number_format($row['expected_days']) }}</td>

                            <td>
                                <span class="pill pill-green">
                                    {{ number_format($row['present_days']) }}
                                </span>
                            </td>

                            <td>
                                <span class="pill pill-yellow">
                                    {{ number_format($row['justified_absences']) }}
                                </span>
                            </td>

                            <td>
                                <span class="pill pill-red">
                                    {{ number_format($row['unjustified_absences']) }}
                                </span>
                            </td>

                            <td>{{ number_format($row['biometric_records']) }}</td>

                            <td>
                                <div class="attendance-percent-wrap">
                                    <strong>
                                        {{ number_format($row['attendance_percentage'], 2) }}%
                                    </strong>

                                    <div class="attendance-progress">
                                        <div
                                            class="attendance-progress-bar"
                                            style="width:{{
                                                min(
                                                    100,
                                                    max(
                                                        0,
                                                        $row['attendance_percentage']
                                                    )
                                                )
                                            }}%;"
                                        ></div>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <button
                                    type="button"
                                    class="btn btn-secondary btn-report-detail"
                                    data-student="{{ $student->full_name }}"
                                    data-days="{{
                                        base64_encode(
                                            $row['daily_status']
                                                ->map(function ($day) {
                                                    return [
                                                        'date' =>
                                                            $day['date'],

                                                        'status' =>
                                                            $day['status'],

                                                        'records_count' =>
                                                            $day['records_count'],

                                                        'first_attendance' =>
                                                            $day['first_attendance']
                                                                ?->registered_at
                                                                ?->format('H:i:s'),

                                                        'last_attendance' =>
                                                            $day['last_attendance']
                                                                ?->registered_at
                                                                ?->format('H:i:s'),

                                                        'justification' =>
                                                            $day['justification']
                                                                ? [
                                                                    'type' =>
                                                                        $day['justification']
                                                                            ->type,

                                                                    'reason' =>
                                                                        $day['justification']
                                                                            ->reason,
                                                                ]
                                                                : null,
                                                    ];
                                                })
                                                ->values()
                                                ->toJson()
                                        )
                                    }}"
                                >
                                    Ver detalle
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="reports-pagination">
            <div class="pagination-info">
                Mostrando
                <strong>{{ $studentRowsPaginated->firstItem() }}</strong>
                a
                <strong>{{ $studentRowsPaginated->lastItem() }}</strong>
                de
                <strong>{{ number_format($studentRowsPaginated->total()) }}</strong>
                alumnos
            </div>

            <div>
                {{ $studentRowsPaginated->onEachSide(1)->links() }}
            </div>
        </div>
    @else
        <div class="empty">
            No hay alumnos para los filtros seleccionados.
        </div>
    @endif
</div>

<style>
.reports-filters-grid {
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(170px, 1fr));
    gap:14px;
}

.filter-field-small {
    max-width:220px;
}

.reports-summary-grid {
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(170px, 1fr));
    gap:14px;
    margin:22px 0;
}

.report-stat-card {
    background:#ffffff;
    border:1px solid var(--border);
    border-radius:14px;
    padding:16px;
    box-shadow:0 8px 24px rgba(15, 23, 42, .04);
}

.report-stat-label {
    font-size:11px;
    font-weight:800;
    color:#64748b;
    text-transform:uppercase;
    letter-spacing:.04em;
}

.report-stat-value {
    margin-top:8px;
    font-size:28px;
    line-height:1;
    font-weight:900;
    color:#0f172a;
}

.report-stat-help {
    margin-top:8px;
    font-size:12px;
    color:#94a3b8;
}

.report-stat-card-blue { background:#eff6ff; }
.report-stat-card-green { background:#ecfdf5; }
.report-stat-card-yellow { background:#fffbeb; }
.report-stat-card-red { background:#fef2f2; }
.report-stat-card-purple { background:#f5f3ff; }

.reports-calendar-card,
.reports-section-card {
    margin-top:22px;
}

.calendar-details summary {
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:16px;
    padding:18px;
    cursor:pointer;
    list-style:none;
}

.calendar-details summary::-webkit-details-marker {
    display:none;
}

.calendar-toggle-label {
    flex:0 0 auto;
    color:#2563eb;
    font-size:12px;
    font-weight:800;
}

.calendar-details[open] .calendar-toggle-label {
    font-size:0;
}

.calendar-details[open] .calendar-toggle-label::after {
    content:'Ocultar días';
    font-size:12px;
}

.school-days-list {
    display:flex;
    gap:8px;
    flex-wrap:wrap;
    padding:0 18px 18px;
    border-top:1px solid #f1f5f9;
    padding-top:16px;
}

.school-day-pill {
    padding:6px 9px;
    border-radius:999px;
    background:#f1f5f9;
    color:#475569;
    font-size:11px;
    font-weight:700;
}

.report-table {
    width:100%;
}

.report-table th {
    white-space:nowrap;
}

.report-table td {
    vertical-align:middle;
}

.group-name,
.student-name {
    font-weight:800;
    color:#0f172a;
}

.group-meta,
.student-enrollment {
    margin-top:3px;
    font-size:11px;
    color:#94a3b8;
}

.pill-yellow {
    background:#fef3c7;
    color:#92400e;
}

.pill-red {
    background:#fee2e2;
    color:#b91c1c;
}

.attendance-percent-wrap {
    min-width:105px;
}

.attendance-percent-wrap.compact {
    min-width:95px;
}

.attendance-progress {
    height:6px;
    border-radius:999px;
    background:#e2e8f0;
    overflow:hidden;
    margin-top:5px;
}

.attendance-progress-bar {
    height:100%;
    background:#2563eb;
    border-radius:999px;
}

.reports-pagination {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:18px;
    padding:16px 18px;
    border-top:1px solid var(--border);
    flex-wrap:wrap;
}

.pagination-info {
    color:#64748b;
    font-size:12px;
}

@media (max-width:900px) {
    .reports-summary-grid {
        grid-template-columns:repeat(2, minmax(0, 1fr));
    }

    .reports-pagination {
        align-items:flex-start;
        flex-direction:column;
    }
}

@media (max-width:560px) {
    .reports-summary-grid {
        grid-template-columns:1fr;
    }
}
</style>

<script>
document.addEventListener(
    'DOMContentLoaded',
    function () {
        const detailButtons =
            document.querySelectorAll(
                '.btn-report-detail'
            );

        detailButtons.forEach(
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
                                                button.dataset.days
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
                                            let statusLabel =
                                                'Falta injustificada';

                                            let statusColor =
                                                '#b91c1c';

                                            let statusBackground =
                                                '#fef2f2';

                                            if (
                                                day.status ===
                                                'present'
                                            ) {
                                                statusLabel =
                                                    'Presente';

                                                statusColor =
                                                    '#047857';

                                                statusBackground =
                                                    '#ecfdf5';
                                            }

                                            if (
                                                day.status ===
                                                'justified'
                                            ) {
                                                statusLabel =
                                                    'Falta justificada';

                                                statusColor =
                                                    '#92400e';

                                                statusBackground =
                                                    '#fffbeb';
                                            }

                                            let details = '';

                                            if (
                                                day.status ===
                                                'present'
                                            ) {
                                                details =
                                                    `
                                                    <div style="
                                                        margin-top:8px;
                                                        color:#64748b;
                                                        font-size:12px;
                                                    ">
                                                        Primera:
                                                        ${escapeHtml(
                                                            day.first_attendance
                                                            ?? '—'
                                                        )}
                                                        · Última:
                                                        ${escapeHtml(
                                                            day.last_attendance
                                                            ?? '—'
                                                        )}
                                                        · ${day.records_count}
                                                        ${day.records_count === 1
                                                            ? 'marcaje'
                                                            : 'marcajes'}
                                                    </div>
                                                    `;
                                            }

                                            if (
                                                day.status ===
                                                'justified' &&
                                                day.justification
                                            ) {
                                                details =
                                                    `
                                                    <div style="
                                                        margin-top:8px;
                                                        color:#64748b;
                                                        font-size:12px;
                                                    ">
                                                        ${escapeHtml(
                                                            day
                                                                .justification
                                                                .reason
                                                            ?? 'Justificación registrada'
                                                        )}
                                                    </div>
                                                    `;
                                            }

                                            return `
                                                <div style="
                                                    padding:12px 0;
                                                    border-bottom:1px solid #e2e8f0;
                                                ">
                                                    <div style="
                                                        display:flex;
                                                        justify-content:space-between;
                                                        gap:12px;
                                                        align-items:center;
                                                    ">
                                                        <strong>
                                                            ${formatDate(day.date)}
                                                        </strong>

                                                        <span style="
                                                            padding:6px 9px;
                                                            border-radius:999px;
                                                            background:${statusBackground};
                                                            color:${statusColor};
                                                            font-size:11px;
                                                            font-weight:800;
                                                        ">
                                                            ${statusLabel}
                                                        </span>
                                                    </div>

                                                    ${details}
                                                </div>
                                            `;
                                        }
                                    )
                                    .join('')
                                : `
                                    <div style="
                                        padding:20px;
                                        color:#64748b;
                                    ">
                                        No hay información.
                                    </div>
                                `;

                        Swal.fire({
                            title:
                                'Detalle de asistencia',

                            html:
                                `
                                <div style="
                                    text-align:left;
                                    color:#64748b;
                                    font-size:13px;
                                    margin-bottom:12px;
                                ">
                                    ${escapeHtml(
                                        button.dataset.student
                                    )}
                                </div>

                                <div style="
                                    max-height:520px;
                                    overflow:auto;
                                    text-align:left;
                                ">
                                    ${content}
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

        function formatDate(value) {
            if (!value) {
                return '—';
            }

            const parts =
                value.split('-');

            if (parts.length !== 3) {
                return escapeHtml(value);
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
                document.createElement('div');

            div.textContent =
                value ?? '';

            return div.innerHTML;
        }
    }
);
</script>

@endsection