@extends('layouts.admin')

@section(
    'title',
    'Inscripciones - SchoolBio'
)

@section('content')

<div class="page-header">

    <div>

        <h1 class="page-title">
            Inscripciones
        </h1>

        <div class="page-description">
            {{ $period->name }}
        </div>

    </div>


    <div
        style="
            display:flex;
            gap:10px;
            align-items:center;
            flex-wrap:wrap;
        "
    >

        @if($previousPeriod)

            <form
                method="POST"
                action="{{ route(
                    'admin.enrollments.copy-previous',
                    $period
                ) }}"
                class="copy-enrollments-form"
                data-period-name="{{ $previousPeriod->name }}"
            >

                @csrf

                <button
                    type="submit"
                    class="btn btn-secondary"
                >
                    Copiar periodo anterior
                </button>

            </form>

        @endif


        <a
            href="{{ route(
                'admin.periods.index'
            ) }}"
            class="btn btn-secondary"
        >
            ← Periodos
        </a>

    </div>

</div>


<div class="students-summary">

    <div class="mini-stat">

        <div class="mini-stat-label">
            Alumnos disponibles
        </div>

        <div class="mini-stat-value">
            {{ number_format(
                $availableStudents
            ) }}
        </div>

    </div>


    <div class="mini-stat">

        <div class="mini-stat-label">
            Inscritos en periodo
        </div>

        <div class="mini-stat-value">
            {{ number_format(
                $enrolledCount
            ) }}
        </div>

    </div>


    <div class="mini-stat">

        <div class="mini-stat-label">
            Periodo
        </div>

        <div
            style="
                margin-top:7px;
                font-size:15px;
                font-weight:800;
            "
        >
            {{ $period->active
                ? 'Activo'
                : 'Inactivo' }}
        </div>

    </div>

</div>


<div class="filters-card">

    <form
        method="GET"
        action="{{ route(
            'admin.enrollments.index',
            $period
        ) }}"
    >

        <div class="filters-grid">

            <div class="filter-field">

                <label>
                    Buscar alumno
                </label>

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    class="filter-control"
                    placeholder="Nombre o matrícula"
                >

            </div>

            <div class="filter-field">

                <label>
                    Grupo anterior
                </label>

                <select
                    name="previous_group_id"
                    class="filter-control"
                    @disabled(!$previousPeriod)
                >

                    <option value="">
                        Todos
                    </option>

                    <option
                        value="none"
                        @selected(
                            request('previous_group_id')
                                === 'none'
                        )
                    >
                        Sin grupo anterior
                    </option>

                    @foreach($groups as $group)

                        <option
                            value="{{ $group->id }}"
                            @selected(
                                request('previous_group_id')
                                    == $group->id
                            )
                        >
                            {{ $group->name }}

                            @if($group->shift_name)
                                · {{ $group->shift_name }}
                            @endif

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="filter-field">

                <label>
                    Grupo actual
                </label>

                <select
                    name="group_id"
                    class="filter-control"
                >

                    <option value="">
                        Todos
                    </option>

                    <option
                        value="none"
                        @selected(
                            request('group_id') === 'none'
                        )
                    >
                        Sin grupo / No inscritos
                    </option>

                    @foreach($groups as $group)

                        <option
                            value="{{ $group->id }}"
                            @selected(
                                request('group_id') == $group->id
                            )
                        >
                            {{ $group->name }}

                            @if($group->shift_name)
                                · {{ $group->shift_name }}
                            @endif

                        </option>

                    @endforeach

                </select>

            </div>


            <div class="filter-field">

                <label>
                    Inscripción
                </label>

                <select
                    name="status"
                    class="filter-control"
                >

                    <option value="">
                        Todos
                    </option>

                    <option
                        value="enrolled"
                        @selected(
                            request('status')
                                === 'enrolled'
                        )
                    >
                        Inscritos
                    </option>

                    <option
                        value="temporary_leave"
                        @selected(
                            request('status') ===
                            'temporary_leave'
                        )
                    >
                        Baja temporal
                    </option>

                    <option
                        value="withdrawn"
                        @selected(
                            request('status') ===
                            'withdrawn'
                        )
                    >
                        Baja definitiva
                    </option>

                    <option
                        value="not_enrolled"
                        @selected(
                            request('status')
                                === 'not_enrolled'
                        )
                    >
                        No inscritos
                    </option>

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
                    'admin.enrollments.index',
                    $period
                ) }}"
                class="btn btn-secondary"
            >
                Limpiar
            </a>

        </div>

    </form>

</div>


<div class="card">

    <div class="results-bar">

        <div>

            <div class="card-title">
                Alumnos del periodo
            </div>

            <div class="card-subtitle">
                Asigna o modifica el grupo
                de cada alumno.
            </div>

        </div>

        <div class="results-count">

            <strong>
                {{ number_format(
                    $students->total()
                ) }}
            </strong>

            alumnos

        </div>

    </div>

    <div
        class="filters-card"
        style="
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:18px;
            flex-wrap:wrap;
        "
    >

        <div
            style="
                display:flex;
                align-items:center;
                gap:8px;
                flex-wrap:wrap;
            "
        >

            <button
                type="button"
                class="btn btn-secondary"
                id="select-all-students"
            >
                Seleccionar todos
            </button>

            <button
                type="button"
                class="btn btn-secondary"
                id="select-enrolled-students"
            >
                Solo inscritos
            </button>

            <button
                type="button"
                class="btn btn-secondary"
                id="select-not-enrolled-students"
            >
                Solo no inscritos
            </button>

            <button
                type="button"
                class="btn btn-secondary"
                id="clear-student-selection"
            >
                Limpiar selección
            </button>

        </div>


        <div
            style="
                display:flex;
                align-items:center;
                gap:10px;
                flex-wrap:wrap;
            "
        >

            <div
                style="
                    font-size:12px;
                    color:var(--muted);
                "
            >
                Seleccionados:
                <strong
                    id="selected-students-count"
                    style="color:var(--text);"
                >
                    0
                </strong>
            </div>


            <select
                id="bulk-group-id"
                class="filter-control"
                style="
                    width:auto;
                    min-width:190px;
                "
            >

                <option value="">
                    Asignar a grupo...
                </option>

                @foreach($groups as $group)

                    <option value="{{ $group->id }}">
                        {{ $group->name }}

                        @if($group->shift_name)
                            · {{ $group->shift_name }}
                        @endif
                    </option>

                @endforeach

            </select>


            <button
                type="button"
                class="btn btn-primary"
                id="apply-bulk-group"
            >
                Aplicar a seleccionados
            </button>

        </div>

    </div>

    <div class="table-wrap">

        <table>

            <thead>

                <tr>

                    <th style="width:45px;">

                        <input
                            type="checkbox"
                            id="master-student-checkbox"
                            title="Seleccionar todos"
                        >

                    </th>

                    <th>Alumno</th>
                    <th>Grupo anterior</th>
                    <th>Grupo actual</th>
                    <th>Estado</th>
                    <th>Gestión</th>

                </tr>

            </thead>


            <tbody>


            @forelse($students as $student)

                @php
                    $enrollment =
                        $student->period_enrollment;

                    $periodRecord =
                        $student->period_record;

                    $previousEnrollment =
                        $student->previous_enrollment;

                    $periodStatus =
                        $periodRecord?->status;
                @endphp

                <tr>

                    <td>

                        <input
                            type="checkbox"
                            class="student-bulk-checkbox"
                            value="{{ $student->id }}"
                            data-student-name="{{ $student->full_name }}"
                            data-enrolled="{{ $enrollment ? '1' : '0' }}"
                            data-period-status="{{ $periodStatus ?? 'none' }}"
                            @disabled(
                                in_array(
                                    $periodStatus,
                                    [
                                        'temporary_leave',
                                        'withdrawn',
                                    ],
                                    true
                                )
                            )
                            title="{{
                                $periodStatus === 'temporary_leave'
                                    ? 'Reinscribe al alumno desde Gestión.'
                                    : (
                                        $periodStatus === 'withdrawn'
                                            ? 'La baja definitiva no puede modificarse desde la asignación masiva.'
                                            : 'Seleccionar alumno'
                                    )
                            }}"
                        >

                    </td>


                    <td>

                        <div class="student-cell">

                            <div class="student-avatar">
                                {{ strtoupper(
                                    substr(
                                        $student->full_name,
                                        0,
                                        1
                                    )
                                ) }}
                            </div>

                            <div class="student-main">

                                <strong>
                                    {{ $student->full_name }}
                                </strong>

                                <span>
                                    {{ $student->enrollment }}
                                </span>

                            </div>

                        </div>

                    </td>


                    <td>

                        @if(
                            $previousEnrollment &&
                            $previousEnrollment->group
                        )

                            <span class="pill pill-gray">
                                {{ $previousEnrollment
                                    ->group
                                    ->name }}
                            </span>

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

                        @if(
                            $periodRecord &&
                            $periodRecord->group
                        )

                            <span
                                class="
                                    pill
                                    {{
                                        $periodStatus === 'active'
                                            ? 'pill-blue'
                                            : 'pill-gray'
                                    }}
                                "
                            >
                                {{ $periodRecord
                                    ->group
                                    ->name }}
                            </span>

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

                        @if($periodStatus === 'active')

                            <span class="pill pill-green">
                                Inscrito
                            </span>

                        @elseif(
                            $periodStatus ===
                            'temporary_leave'
                        )

                            <span class="pill pill-orange">
                                Baja temporal
                            </span>

                        @elseif(
                            $periodStatus ===
                            'withdrawn'
                        )

                            <span
                                class="pill pill-orange"
                                style="
                                    background:#fee2e2;
                                    color:#b91c1c;
                                "
                            >
                                Baja definitiva
                            </span>

                        @else

                            <span class="pill pill-gray">
                                No inscrito
                            </span>

                        @endif

                    </td>


                    <td>

                        @if(
                            $periodStatus ===
                            'active'
                        )

                            <div
                                style="
                                    display:flex;
                                    gap:8px;
                                    align-items:center;
                                    flex-wrap:wrap;
                                "
                            >

                                <button
                                    type="button"
                                    class="btn btn-secondary btn-change-group"
                                    data-student-id="{{ $student->id }}"
                                    data-student-name="{{ $student->full_name }}"
                                    data-current-group-id="{{ $enrollment->group_id }}"
                                    data-url="{{ route(
                                        'admin.enrollments.change-group',
                                        [
                                            $period,
                                            $student,
                                        ]
                                    ) }}"
                                >
                                    Cambiar grupo
                                </button>


                                <button
                                    type="button"
                                    class="btn btn-secondary btn-temporary-leave"
                                    data-student-id="{{ $student->id }}"
                                    data-student-name="{{ $student->full_name }}"
                                    data-url="{{ route(
                                        'admin.enrollments.withdraw',
                                        [
                                            $period,
                                            $student,
                                        ]
                                    ) }}"
                                >
                                    Baja temporal
                                </button>


                                <button
                                    type="button"
                                    class="btn btn-danger btn-withdraw"
                                    data-student-id="{{ $student->id }}"
                                    data-student-name="{{ $student->full_name }}"
                                    data-url="{{ route(
                                        'admin.enrollments.withdraw',
                                        [
                                            $period,
                                            $student,
                                        ]
                                    ) }}"
                                >
                                    Baja definitiva
                                </button>

                            </div>


                        @elseif(
                            $periodStatus ===
                            'temporary_leave'
                        )

                            <div
                                style="
                                    display:flex;
                                    gap:8px;
                                    align-items:center;
                                    flex-wrap:wrap;
                                "
                            >

                                <select
                                    class="filter-control enrollment-new-group"
                                    data-student-id="{{ $student->id }}"
                                    style="
                                        min-width:170px;
                                    "
                                >

                                    <option value="">
                                        Seleccionar grupo...
                                    </option>

                                    @foreach($groups as $group)

                                        <option
                                            value="{{ $group->id }}"
                                            @selected(
                                                $periodRecord?->group_id
                                                    == $group->id
                                            )
                                        >
                                            {{ $group->name }}

                                            @if($group->shift_name)
                                                · {{ $group->shift_name }}
                                            @endif
                                        </option>

                                    @endforeach

                                </select>


                                <button
                                    type="button"
                                    class="btn btn-primary btn-enroll-student"
                                    data-student-id="{{ $student->id }}"
                                    data-student-name="{{ $student->full_name }}"
                                    data-url="{{ route(
                                        'admin.enrollments.enroll-active-period',
                                        $student
                                    ) }}"
                                >
                                    Reinscribir
                                </button>

                            </div>


                        @elseif(
                            $periodStatus ===
                            'withdrawn'
                        )

                            <div
                                style="
                                    max-width:230px;
                                    font-size:12px;
                                    line-height:1.55;
                                    color:var(--muted);
                                "
                            >

                                <strong
                                    style="
                                        color:#b91c1c;
                                    "
                                >
                                    Baja definitiva registrada
                                </strong>

                                @if($student->inactive_reason)

                                    <div
                                        style="
                                            margin-top:4px;
                                        "
                                    >
                                        {{ $student->inactive_reason }}
                                    </div>

                                @endif

                            </div>


                        @else

                            <div
                                style="
                                    display:flex;
                                    gap:8px;
                                    align-items:center;
                                    flex-wrap:wrap;
                                "
                            >

                                <select
                                    class="filter-control enrollment-new-group"
                                    data-student-id="{{ $student->id }}"
                                    style="
                                        min-width:170px;
                                    "
                                >

                                    <option value="">
                                        Seleccionar grupo...
                                    </option>

                                    @foreach($groups as $group)

                                        <option value="{{ $group->id }}">
                                            {{ $group->name }}

                                            @if($group->shift_name)
                                                · {{ $group->shift_name }}
                                            @endif
                                        </option>

                                    @endforeach

                                </select>


                                <button
                                    type="button"
                                    class="btn btn-primary btn-enroll-student"
                                    data-student-id="{{ $student->id }}"
                                    data-student-name="{{ $student->full_name }}"
                                    data-url="{{ route(
                                        'admin.enrollments.enroll-active-period',
                                        $student
                                    ) }}"
                                >
                                    Inscribir
                                </button>

                            </div>

                        @endif

                    </td>

                </tr>

            @empty

                <tr>

                    <td
                        colspan="6"
                        class="empty"
                    >
                        No se encontraron alumnos.
                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

    @if($students->hasPages())

        <div
            class="pagination-wrap"
            style="
                display:flex;
                align-items:center;
                justify-content:space-between;
                gap:16px;
                flex-wrap:wrap;
                padding:20px 24px;
                border-top:1px solid #e2e8f0;
            "
        >

            {{-- Información de resultados --}}
            <div
                style="
                    font-size:13px;
                    color:#64748b;
                "
            >
                Mostrando

                <strong style="color:#0f172a;">
                    {{ $students->firstItem() }}
                </strong>

                a

                <strong style="color:#0f172a;">
                    {{ $students->lastItem() }}
                </strong>

                de

                <strong style="color:#0f172a;">
                    {{ $students->total() }}
                </strong>

                alumnos
            </div>


            {{-- Navegación --}}
            <div
                style="
                    display:flex;
                    align-items:center;
                    gap:6px;
                    flex-wrap:wrap;
                "
            >

                {{-- Anterior --}}
                @if($students->onFirstPage())

                    <span
                        style="
                            min-width:38px;
                            height:38px;
                            padding:0 12px;
                            display:inline-flex;
                            align-items:center;
                            justify-content:center;
                            border:1px solid #e2e8f0;
                            border-radius:10px;
                            background:#f8fafc;
                            color:#cbd5e1;
                            font-size:14px;
                            cursor:not-allowed;
                        "
                    >
                        ←
                    </span>

                @else

                    <a
                        href="{{ $students->previousPageUrl() }}"
                        style="
                            min-width:38px;
                            height:38px;
                            padding:0 12px;
                            display:inline-flex;
                            align-items:center;
                            justify-content:center;
                            border:1px solid #dbe3ef;
                            border-radius:10px;
                            background:#ffffff;
                            color:#0f172a;
                            font-size:14px;
                            font-weight:700;
                            text-decoration:none;
                        "
                        title="Página anterior"
                    >
                        ←
                    </a>

                @endif


                {{-- Números de página --}}
                @php
                    $currentPage =
                        $students->currentPage();

                    $lastPage =
                        $students->lastPage();

                    $startPage =
                        max(
                            1,
                            $currentPage - 2
                        );

                    $endPage =
                        min(
                            $lastPage,
                            $currentPage + 2
                        );

                    if (
                        $currentPage <= 3
                    ) {
                        $endPage =
                            min(
                                5,
                                $lastPage
                            );
                    }

                    if (
                        $currentPage >=
                        $lastPage - 2
                    ) {
                        $startPage =
                            max(
                                1,
                                $lastPage - 4
                            );
                    }
                @endphp


                @if($startPage > 1)

                    <a
                        href="{{ $students->url(1) }}"
                        style="
                            min-width:38px;
                            height:38px;
                            display:inline-flex;
                            align-items:center;
                            justify-content:center;
                            border:1px solid #dbe3ef;
                            border-radius:10px;
                            background:#ffffff;
                            color:#0f172a;
                            font-size:13px;
                            font-weight:700;
                            text-decoration:none;
                        "
                    >
                        1
                    </a>

                    @if($startPage > 2)

                        <span
                            style="
                                padding:0 4px;
                                color:#94a3b8;
                            "
                        >
                            …
                        </span>

                    @endif

                @endif


                @for(
                    $page = $startPage;
                    $page <= $endPage;
                    $page++
                )

                    @if(
                        $page ===
                        $currentPage
                    )

                        <span
                            style="
                                min-width:38px;
                                height:38px;
                                display:inline-flex;
                                align-items:center;
                                justify-content:center;
                                border:1px solid #2563eb;
                                border-radius:10px;
                                background:#2563eb;
                                color:#ffffff;
                                font-size:13px;
                                font-weight:800;
                                box-shadow:
                                    0 5px 12px
                                    rgba(
                                        37,
                                        99,
                                        235,
                                        .18
                                    );
                            "
                        >
                            {{ $page }}
                        </span>

                    @else

                        <a
                            href="{{ $students->url($page) }}"
                            style="
                                min-width:38px;
                                height:38px;
                                display:inline-flex;
                                align-items:center;
                                justify-content:center;
                                border:1px solid #dbe3ef;
                                border-radius:10px;
                                background:#ffffff;
                                color:#0f172a;
                                font-size:13px;
                                font-weight:700;
                                text-decoration:none;
                            "
                        >
                            {{ $page }}
                        </a>

                    @endif

                @endfor


                @if($endPage < $lastPage)

                    @if(
                        $endPage <
                        $lastPage - 1
                    )

                        <span
                            style="
                                padding:0 4px;
                                color:#94a3b8;
                            "
                        >
                            …
                        </span>

                    @endif

                    <a
                        href="{{
                            $students->url(
                                $lastPage
                            )
                        }}"
                        style="
                            min-width:38px;
                            height:38px;
                            display:inline-flex;
                            align-items:center;
                            justify-content:center;
                            border:1px solid #dbe3ef;
                            border-radius:10px;
                            background:#ffffff;
                            color:#0f172a;
                            font-size:13px;
                            font-weight:700;
                            text-decoration:none;
                        "
                    >
                        {{ $lastPage }}
                    </a>

                @endif


                {{-- Siguiente --}}
                @if($students->hasMorePages())

                    <a
                        href="{{ $students->nextPageUrl() }}"
                        style="
                            min-width:38px;
                            height:38px;
                            padding:0 12px;
                            display:inline-flex;
                            align-items:center;
                            justify-content:center;
                            border:1px solid #dbe3ef;
                            border-radius:10px;
                            background:#ffffff;
                            color:#0f172a;
                            font-size:14px;
                            font-weight:700;
                            text-decoration:none;
                        "
                        title="Página siguiente"
                    >
                        →
                    </a>

                @else

                    <span
                        style="
                            min-width:38px;
                            height:38px;
                            padding:0 12px;
                            display:inline-flex;
                            align-items:center;
                            justify-content:center;
                            border:1px solid #e2e8f0;
                            border-radius:10px;
                            background:#f8fafc;
                            color:#cbd5e1;
                            font-size:14px;
                            cursor:not-allowed;
                        "
                    >
                        →
                    </span>

                @endif

            </div>

        </div>

    @endif

</div>


<form
    method="POST"
    action="{{ route(
        'admin.enrollments.bulk-save',
        $period
    ) }}"
    id="bulk-enrollment-form"
    style="display:none;"
>

    @csrf
    @method('PUT')

    <input
        type="hidden"
        name="group_id"
        id="bulk-form-group-id"
    >

    <div id="bulk-student-fields"></div>

</form>


<form
    method="POST"
    action=""
    id="enroll-student-form"
    style="display:none;"
>

    @csrf

    <input
        type="hidden"
        name="group_id"
        id="enroll-student-group-id"
    >

</form>


<form
    method="POST"
    action=""
    id="change-group-form"
    style="display:none;"
>

    @csrf
    @method('PUT')

    <input
        type="hidden"
        name="group_id"
        id="change-group-id"
    >

</form>


<form
    method="POST"
    action=""
    id="withdraw-student-form"
    style="display:none;"
>

    @csrf
    @method('PUT')

    <input
        type="hidden"
        name="withdrawal_type"
        id="withdrawal-type"
    >

    <input
        type="hidden"
        name="reason"
        id="withdrawal-reason"
    >

</form>


<script>
document.addEventListener(
    'DOMContentLoaded',
    function () {

        const studentCheckboxes =
            Array.from(
                document.querySelectorAll(
                    '.student-bulk-checkbox'
                )
            );

        const masterCheckbox =
            document.getElementById(
                'master-student-checkbox'
            );

        const selectedCount =
            document.getElementById(
                'selected-students-count'
            );

        const bulkGroupSelect =
            document.getElementById(
                'bulk-group-id'
            );

        const groups =
            @json(
                $groups->map(
                    fn ($group) => [
                        'id' => $group->id,
                        'name' => $group->name .
                            ($group->shift_name
                                ? ' · ' . $group->shift_name
                                : ''),
                    ]
                )->values()
            );


        function escapeHtml(value) {

            const div =
                document.createElement(
                    'div'
                );

            div.textContent =
                value ?? '';

            return div.innerHTML;
        }


        function updateSelectedCount() {

            const selectable =
                studentCheckboxes.filter(
                    checkbox =>
                        !checkbox.disabled
                );

            const count =
                selectable.filter(
                    checkbox =>
                        checkbox.checked
                ).length;

            if (selectedCount) {
                selectedCount.textContent =
                    count;
            }

            if (masterCheckbox) {

                masterCheckbox.checked =
                    count > 0 &&
                    count ===
                    selectable.length;

                masterCheckbox.indeterminate =
                    count > 0 &&
                    count <
                    selectable.length;
            }
        }


        function clearSelection() {

            studentCheckboxes.forEach(
                function (checkbox) {
                    checkbox.checked =
                        false;
                }
            );

            updateSelectedCount();
        }


        function selectByCondition(
            condition
        ) {

            studentCheckboxes.forEach(
                function (checkbox) {

                    if (checkbox.disabled) {
                        checkbox.checked =
                            false;

                        return;
                    }

                    checkbox.checked =
                        condition(checkbox);
                }
            );

            updateSelectedCount();
        }


        studentCheckboxes.forEach(
            function (checkbox) {

                checkbox.addEventListener(
                    'change',
                    updateSelectedCount
                );
            }
        );


        if (masterCheckbox) {

            masterCheckbox.addEventListener(
                'change',
                function () {

                    const checked =
                        masterCheckbox.checked;

                    studentCheckboxes.forEach(
                        function (checkbox) {

                            if (checkbox.disabled) {
                                checkbox.checked =
                                    false;

                                return;
                            }

                            checkbox.checked =
                                checked;
                        }
                    );

                    updateSelectedCount();
                }
            );
        }


        const selectAllButton =
            document.getElementById(
                'select-all-students'
            );

        if (selectAllButton) {

            selectAllButton.addEventListener(
                'click',
                function () {

                    selectByCondition(
                        checkbox =>
                            !checkbox.disabled
                    );
                }
            );
        }


        const selectEnrolledButton =
            document.getElementById(
                'select-enrolled-students'
            );

        if (selectEnrolledButton) {

            selectEnrolledButton.addEventListener(
                'click',
                function () {

                    selectByCondition(
                        checkbox =>
                            checkbox.dataset
                                .enrolled === '1'
                    );
                }
            );
        }


        const selectNotEnrolledButton =
            document.getElementById(
                'select-not-enrolled-students'
            );

        if (selectNotEnrolledButton) {

            selectNotEnrolledButton.addEventListener(
                'click',
                function () {

                    selectByCondition(
                        checkbox =>
                            checkbox.dataset
                                .periodStatus === 'none'
                    );
                }
            );
        }


        const clearSelectionButton =
            document.getElementById(
                'clear-student-selection'
            );

        if (clearSelectionButton) {

            clearSelectionButton.addEventListener(
                'click',
                clearSelection
            );
        }


        const bulkApplyButton =
            document.getElementById(
                'apply-bulk-group'
            );

        if (bulkApplyButton) {

            bulkApplyButton.addEventListener(
                'click',
                function () {

                    const selected =
                        studentCheckboxes.filter(
                            checkbox =>
                                checkbox.checked
                        );

                    const groupId =
                        bulkGroupSelect
                            ? bulkGroupSelect.value
                            : '';

                    if (
                        selected.length === 0
                    ) {

                        Swal.fire({
                            icon:
                                'warning',

                            title:
                                'No hay alumnos seleccionados',

                            text:
                                'Selecciona al menos un alumno para continuar.',

                            customClass: {
                                popup:
                                    'schoolbio-confirm'
                            }
                        });

                        return;
                    }


                    if (!groupId) {

                        Swal.fire({
                            icon:
                                'warning',

                            title:
                                'Selecciona un grupo',

                            text:
                                'Debes elegir el grupo que deseas asignar.',

                            customClass: {
                                popup:
                                    'schoolbio-confirm'
                            }
                        });

                        return;
                    }


                    const groupName =
                        bulkGroupSelect
                            .options[
                                bulkGroupSelect.selectedIndex
                            ]
                            .text
                            .trim();


                    Swal.fire({

                        title:
                            '¿Asignar grupo?',

                        html:
                            `
                            <div style="
                                color:#64748b;
                                font-size:14px;
                                line-height:1.7;
                            ">

                                Se modificarán
                                <strong style="
                                    color:#0f172a;
                                ">
                                    ${selected.length}
                                </strong>
                                alumnos.

                                <br><br>

                                Grupo destino:

                                <strong style="
                                    color:#2563eb;
                                ">
                                    ${escapeHtml(groupName)}
                                </strong>

                                <br><br>

                                Los alumnos sin inscripción
                                serán inscritos automáticamente.

                                Los que ya estén inscritos
                                cambiarán al grupo seleccionado.

                            </div>
                            `,

                        icon:
                            'question',

                        showCancelButton:
                            true,

                        confirmButtonText:
                            'Sí, aplicar',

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

                    }).then(
                        function (result) {

                            if (
                                !result.isConfirmed
                            ) {
                                return;
                            }

                            const fields =
                                document.getElementById(
                                    'bulk-student-fields'
                                );

                            fields.innerHTML =
                                '';

                            selected.forEach(
                                function (checkbox) {

                                    const input =
                                        document.createElement(
                                            'input'
                                        );

                                    input.type =
                                        'hidden';

                                    input.name =
                                        'student_ids[]';

                                    input.value =
                                        checkbox.value;

                                    fields.appendChild(
                                        input
                                    );
                                }
                            );

                            document
                                .getElementById(
                                    'bulk-form-group-id'
                                )
                                .value =
                                    groupId;

                            document
                                .getElementById(
                                    'bulk-enrollment-form'
                                )
                                .submit();
                        }
                    );
                }
            );
        }


        const enrollButtons =
            document.querySelectorAll(
                '.btn-enroll-student'
            );

        enrollButtons.forEach(
            function (button) {

                button.addEventListener(
                    'click',
                    function () {

                        const studentId =
                            button.dataset.studentId;

                        const studentName =
                            button.dataset.studentName;

                        const url =
                            button.dataset.url;

                        const groupSelect =
                            document.querySelector(
                                '.enrollment-new-group' +
                                '[data-student-id="' +
                                studentId +
                                '"]'
                            );

                        if (
                            !groupSelect ||
                            !groupSelect.value
                        ) {

                            Swal.fire({
                                icon:
                                    'warning',

                                title:
                                    'Selecciona un grupo',

                                text:
                                    'Debes seleccionar el grupo antes de inscribir al alumno.',

                                confirmButtonColor:
                                    '#2563eb',

                                customClass: {
                                    popup:
                                        'schoolbio-confirm'
                                }
                            });

                            return;
                        }


                        const groupName =
                            groupSelect
                                .options[
                                    groupSelect.selectedIndex
                                ]
                                .text
                                .trim();


                        Swal.fire({

                            title:
                                '¿Inscribir alumno?',

                            html:
                                `
                                <div style="
                                    text-align:left;
                                    color:#475569;
                                    line-height:1.7;
                                ">
                                    Alumno:
                                    <strong>
                                        ${escapeHtml(studentName)}
                                    </strong>

                                    <br>

                                    Grupo:
                                    <strong>
                                        ${escapeHtml(groupName)}
                                    </strong>
                                </div>
                                `,

                            icon:
                                'question',

                            showCancelButton:
                                true,

                            confirmButtonText:
                                'Sí, inscribir',

                            cancelButtonText:
                                'Cancelar',

                            reverseButtons:
                                true,

                            confirmButtonColor:
                                '#2563eb',

                            cancelButtonColor:
                                '#64748b',

                            customClass: {
                                popup:
                                    'schoolbio-confirm'
                            }

                        }).then(
                            function (result) {

                                if (
                                    !result.isConfirmed
                                ) {
                                    return;
                                }

                                const form =
                                    document.getElementById(
                                        'enroll-student-form'
                                    );

                                form.action =
                                    url;

                                document
                                    .getElementById(
                                        'enroll-student-group-id'
                                    )
                                    .value =
                                        groupSelect.value;

                                form.submit();
                            }
                        );
                    }
                );
            }
        );


        const changeGroupButtons =
            document.querySelectorAll(
                '.btn-change-group'
            );

        changeGroupButtons.forEach(
            function (button) {

                button.addEventListener(
                    'click',
                    async function () {

                        const studentName =
                            button.dataset.studentName;

                        const currentGroupId =
                            button.dataset.currentGroupId;

                        const url =
                            button.dataset.url;

                        const inputOptions = {};

                        groups.forEach(
                            function (group) {
                                inputOptions[
                                    String(group.id)
                                ] =
                                    group.name;
                            }
                        );

                        const result =
                            await Swal.fire({

                                title:
                                    'Cambiar grupo',

                                html:
                                    'Alumno: <strong>' +
                                    escapeHtml(studentName) +
                                    '</strong>',

                                input:
                                    'select',

                                inputOptions:
                                    inputOptions,

                                inputValue:
                                    String(
                                        currentGroupId || ''
                                    ),

                                inputPlaceholder:
                                    'Seleccionar grupo...',

                                showCancelButton:
                                    true,

                                confirmButtonText:
                                    'Guardar cambio',

                                cancelButtonText:
                                    'Cancelar',

                                reverseButtons:
                                    true,

                                confirmButtonColor:
                                    '#2563eb',

                                cancelButtonColor:
                                    '#64748b',

                                inputValidator:
                                    function (value) {

                                        if (!value) {
                                            return 'Selecciona un grupo.';
                                        }

                                        if (
                                            String(value) ===
                                            String(currentGroupId)
                                        ) {
                                            return 'Selecciona un grupo diferente al actual.';
                                        }

                                        return null;
                                    },

                                customClass: {
                                    popup:
                                        'schoolbio-confirm'
                                }
                            });


                        if (
                            !result.isConfirmed
                        ) {
                            return;
                        }


                        const form =
                            document.getElementById(
                                'change-group-form'
                            );

                        form.action =
                            url;

                        document
                            .getElementById(
                                'change-group-id'
                            )
                            .value =
                                result.value;

                        form.submit();
                    }
                );
            }
        );


        function configureWithdrawalButton(
            selector,
            type
        ) {

            const buttons =
                document.querySelectorAll(
                    selector
                );

            buttons.forEach(
                function (button) {

                    button.addEventListener(
                        'click',
                        async function () {

                            const studentName =
                                button.dataset.studentName;

                            const url =
                                button.dataset.url;

                            const isTemporary =
                                type === 'temporary';

                            const title =
                                isTemporary
                                    ? '¿Registrar baja temporal?'
                                    : '¿Registrar baja definitiva?';

                            const confirmation =
                                isTemporary
                                    ? 'Sí, registrar baja temporal'
                                    : 'Sí, registrar baja definitiva';

                            const warning =
                                isTemporary
                                    ? 'El alumno dejará de tener una inscripción activa en este periodo. Podrá reinscribirse posteriormente.'
                                    : 'El alumno dejará de tener una inscripción activa en este periodo. Su historial no será eliminado.';

                            const result =
                                await Swal.fire({

                                    title:
                                        title,

                                    html:
                                        `
                                        <div style="
                                            text-align:left;
                                            color:#475569;
                                            line-height:1.7;
                                        ">
                                            Alumno:
                                            <strong>
                                                ${escapeHtml(studentName)}
                                            </strong>

                                            <br><br>

                                            ${escapeHtml(warning)}
                                        </div>
                                        `,

                                    icon:
                                        'warning',

                                    input:
                                        'textarea',

                                    inputLabel:
                                        'Motivo (opcional)',

                                    inputPlaceholder:
                                        'Escribe el motivo de la baja...',

                                    inputAttributes: {
                                        maxlength:
                                            '255'
                                    },

                                    showCancelButton:
                                        true,

                                    confirmButtonText:
                                        confirmation,

                                    cancelButtonText:
                                        'Cancelar',

                                    reverseButtons:
                                        true,

                                    focusCancel:
                                        true,

                                    confirmButtonColor:
                                        isTemporary
                                            ? '#f59e0b'
                                            : '#dc2626',

                                    cancelButtonColor:
                                        '#64748b',

                                    customClass: {
                                        popup:
                                            'schoolbio-confirm'
                                    }
                                });


                            if (
                                !result.isConfirmed
                            ) {
                                return;
                            }


                            const form =
                                document.getElementById(
                                    'withdraw-student-form'
                                );

                            form.action =
                                url;

                            document
                                .getElementById(
                                    'withdrawal-type'
                                )
                                .value =
                                    type;

                            document
                                .getElementById(
                                    'withdrawal-reason'
                                )
                                .value =
                                    result.value || '';

                            form.submit();
                        }
                    );
                }
            );
        }


        configureWithdrawalButton(
            '.btn-temporary-leave',
            'temporary'
        );

        configureWithdrawalButton(
            '.btn-withdraw',
            'definitive'
        );


        const copyForm =
            document.querySelector(
                '.copy-enrollments-form'
            );

        if (copyForm) {

            copyForm.addEventListener(
                'submit',
                function (event) {

                    event.preventDefault();

                    const previous =
                        copyForm.dataset
                            .periodName;

                    Swal.fire({

                        title:
                            '¿Copiar inscripciones?',

                        html:
                            'Se copiarán los alumnos ' +
                            'activos inscritos en <strong>' +
                            escapeHtml(previous) +
                            '</strong>.<br><br>' +
                            'Los alumnos que ya estén ' +
                            'inscritos en este periodo ' +
                            'no serán modificados.',

                        icon:
                            'question',

                        showCancelButton:
                            true,

                        confirmButtonText:
                            'Sí, copiar',

                        cancelButtonText:
                            'Cancelar',

                        reverseButtons:
                            true,

                        confirmButtonColor:
                            '#2563eb',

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
                                copyForm.submit();
                            }
                        }
                    );
                }
            );
        }


        updateSelectedCount();
    }
);
</script>

@endsection