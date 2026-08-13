@extends('layouts.admin')

@section('title', 'Promoción masiva - SchoolBio')

@section('content')

<div class="page-header">

    <div>

        <h1 class="page-title">
            Promoción masiva
        </h1>

        <div class="page-description">
            {{ $previousPeriod->name }}
            →
            {{ $period->name }}
        </div>

    </div>

    <a
        href="{{ route(
            'admin.periods.index'
        ) }}"
        class="btn btn-secondary"
    >
        ← Periodos
    </a>

</div>


<div class="students-summary">

    <div class="mini-stat">

        <div class="mini-stat-label">
            Periodo origen
        </div>

        <div
            style="
                margin-top:6px;
                font-size:14px;
                font-weight:800;
            "
        >
            {{ $previousPeriod->name }}
        </div>

    </div>


    <div class="mini-stat">

        <div class="mini-stat-label">
            Periodo destino
        </div>

        <div
            style="
                margin-top:6px;
                font-size:14px;
                font-weight:800;
            "
        >
            {{ $period->name }}
        </div>

    </div>


    <div class="mini-stat">

        <div class="mini-stat-label">
            Ya inscritos en destino
        </div>

        <div class="mini-stat-value">
            {{ number_format($alreadyEnrolled) }}
        </div>

    </div>

</div>

<div
    class="students-summary"
    style="margin-bottom:22px;"
>

    <div class="mini-stat">

        <div class="mini-stat-label">
            Grupos resueltos
        </div>

        <div class="mini-stat-value">
            {{ number_format(
                $historyCompletedGroups
            ) }}
        </div>

    </div>


    <div class="mini-stat">

        <div class="mini-stat-label">
            Grupos parciales
        </div>

        <div class="mini-stat-value">
            {{ number_format(
                $historyPartialGroups
            ) }}
        </div>

    </div>


    <div class="mini-stat">

        <div class="mini-stat-label">
            Grupos pendientes
        </div>

        <div class="mini-stat-value">
            {{ number_format(
                $historyPendingGroups
            ) }}
        </div>

    </div>

</div>

<div
    class="students-summary"
    style="margin-bottom:22px;"
>

    <div class="mini-stat">

        <div class="mini-stat-label">
            Grupos configurados
        </div>

        <div class="mini-stat-value">
            <span id="groups-ready-count">
                0
            </span>

            <span
                style="
                    font-size:14px;
                    color:var(--muted);
                    font-weight:700;
                "
            >
                /
                {{ $sourceGroups->count() }}
            </span>
        </div>

    </div>


    <div class="mini-stat">

        <div class="mini-stat-label">
            Grupos sin configurar
        </div>

        <div
            class="mini-stat-value"
            id="groups-pending-count"
        >
            {{ $sourceGroups->count() }}
        </div>

    </div>


    <div class="mini-stat">

        <div class="mini-stat-label">
            Estado de configuración
        </div>

        <div
            style="
                margin-top:8px;
            "
        >
            <span
                class="pill pill-orange"
                id="promotion-global-status"
            >
                Pendiente
            </span>
        </div>

    </div>

</div>


<div class="card">

    <div class="results-bar">

        <div>

            <div class="card-title">
                Configuración por grupo
            </div>

            <div class="card-subtitle">
                Define qué ocurrirá con cada grupo del periodo anterior.
            </div>

        </div>

    </div>

    <form
        method="POST"
        action="{{ route(
            'admin.promotions.execute',
            $period
        ) }}"
        id="promotion-form"
    >
        @csrf


    <div class="table-wrap">

        <table>

            <thead>

            <tr>
                <th>Grupo origen</th>
                <th>Alumnos</th>
                <th>Proceso</th>
                <th>Acción</th>
                <th>Grupo destino</th>
                <th>Excepciones</th>
                <th>Configuración</th>
            </tr>

            </thead>


            <tbody>

            @forelse($sourceGroups as $group)

                @php
                    $history =
                        $promotionHistory[
                            $group->id
                        ] ?? [
                            'status' => 'pending',
                            'total' => $group->promotion_students_count,
                            'resolved' => 0,
                            'pending' => $group->promotion_students_count,
                            'promoted' => 0,
                            'kept' => 0,
                            'graduated' => 0,
                            'temporary_leave' => 0,
                            'withdrawn' => 0,
                            'skipped' => 0,
                        ];

                    $groupResolved =
                        $history['status'] === 'completed';
                @endphp

                <tr
                    class="promotion-row"
                    data-source-group="{{ $group->id }}"
                >

                    <td>

                        <div class="group-cell">

                            <div class="group-icon">
                                {{ strtoupper(
                                    substr(
                                        $group->name,
                                        0,
                                        2
                                    )
                                ) }}
                            </div>

                            <div>

                                <div class="group-name">
                                    {{ $group->name }}
                                </div>

                                <div class="group-meta">
                                    {{ $group->grade_name ?? '—' }}
                                    ·
                                    {{ $group->shift_name ?? '—' }}
                                </div>

                                @if($history['resolved'] > 0)

                                    <div
                                        style="
                                            margin-top:7px;
                                            display:flex;
                                            gap:5px;
                                            flex-wrap:wrap;
                                        "
                                    >

                                        @if($history['promoted'] > 0)

                                            <span
                                                class="pill pill-blue"
                                                style="font-size:10px;"
                                            >
                                                {{ $history['promoted'] }}
                                                promovidos
                                            </span>

                                        @endif


                                        @if($history['kept'] > 0)

                                            <span
                                                class="pill pill-gray"
                                                style="font-size:10px;"
                                            >
                                                {{ $history['kept'] }}
                                                permanecen
                                            </span>

                                        @endif


                                        @if($history['graduated'] > 0)

                                            <span
                                                class="pill pill-green"
                                                style="font-size:10px;"
                                            >
                                                {{ $history['graduated'] }}
                                                egresados
                                            </span>

                                        @endif


                                        @if(
                                            $history['temporary_leave'] > 0
                                        )

                                            <span
                                                class="pill pill-orange"
                                                style="font-size:10px;"
                                            >
                                                {{ $history['temporary_leave'] }}
                                                baja temporal
                                            </span>

                                        @endif


                                        @if($history['withdrawn'] > 0)

                                            <span
                                                class="pill pill-orange"
                                                style="font-size:10px;"
                                            >
                                                {{ $history['withdrawn'] }}
                                                baja definitiva
                                            </span>

                                        @endif


                                        @if($history['skipped'] > 0)

                                            <span
                                                class="pill pill-gray"
                                                style="font-size:10px;"
                                            >
                                                {{ $history['skipped'] }}
                                                no procesados
                                            </span>

                                        @endif

                                    </div>

                                @endif

                            </div>

                        </div>

                    </td>


                    <td>

                        <span class="pill pill-blue">
                            {{ $group->promotion_students_count }}
                        </span>

                    </td>


                    <td>

                        @if(
                            $history['status'] ===
                            'completed'
                        )

                            <div>

                                <span class="pill pill-green">
                                    ✓ Resuelto
                                </span>

                                <div
                                    style="
                                        margin-top:6px;
                                        font-size:11px;
                                        color:var(--muted);
                                        white-space:nowrap;
                                    "
                                >
                                    {{ $history['resolved'] }}
                                    /
                                    {{ $history['total'] }}
                                    resueltos
                                </div>

                            </div>


                        @elseif(
                            $history['status'] ===
                            'partial'
                        )

                            <div>

                                <span class="pill pill-orange">
                                    ◐ Parcial
                                </span>

                                <div
                                    style="
                                        margin-top:6px;
                                        font-size:11px;
                                        color:var(--muted);
                                        white-space:nowrap;
                                    "
                                >
                                    {{ $history['resolved'] }}
                                    /
                                    {{ $history['total'] }}
                                    resueltos

                                    <br>

                                    {{ $history['pending'] }}
                                    pendientes
                                </div>

                            </div>


                        @else

                            <div>

                                <span class="pill pill-gray">
                                    Pendiente
                                </span>

                                <div
                                    style="
                                        margin-top:6px;
                                        font-size:11px;
                                        color:var(--muted);
                                        white-space:nowrap;
                                    "
                                >
                                    {{ $history['pending'] }}
                                    por resolver
                                </div>

                            </div>

                        @endif

                    </td>


                    <td>

                        <select
                            name="rules[{{ $group->id }}][action]"
                            class="filter-control promotion-action"
                            data-group-id="{{ $group->id }}"
                            @disabled($groupResolved)
                        >

                            <option value="">
                                Seleccionar acción...
                            </option>

                            <option value="promote">
                                Promover a otro grupo
                            </option>

                            <option value="keep">
                                Mantener en el mismo grupo
                            </option>

                            <option value="graduate">
                                Egresar
                            </option>

                            <option value="skip">
                                No procesar
                            </option>

                        </select>

                    </td>


                    <td>

                        <select
                            name="rules[{{ $group->id }}][destination_group_id]"
                            class="filter-control promotion-destination"
                            data-group-id="{{ $group->id }}"
                            @disabled($groupResolved)
                        >

                            <option value="">
                                Seleccionar grupo...
                            </option>

                            @foreach(
                                $destinationGroups
                                as $destination
                            )

                                <option
                                    value="{{ $destination->id }}"
                                >
                                    {{ $destination->name }}
                                </option>

                            @endforeach

                        </select>

                    </td>

                    <td>

                        <button
                            type="button"
                            class="btn btn-secondary toggle-exceptions"
                            data-group-id="{{ $group->id }}"
                            @disabled($groupResolved)
                        >
                            {{ $groupResolved ? 'Resuelto' : 'Excepciones' }}
                        </button>

                    </td>

                    <td>

                        <span
                            class="
                                pill
                                {{ $groupResolved ? 'pill-gray' : 'pill-orange' }}
                                promotion-status
                            "
                            data-group-id="{{ $group->id }}"
                            data-resolved="{{ $groupResolved ? '1' : '0' }}"
                        >
                            {{ $groupResolved ? 'Bloqueado' : 'Sin configurar' }}
                        </span>

                    </td>

                </tr>

                <tr
                    class="exceptions-row"
                    id="exceptions-{{ $group->id }}"
                    style="display:none;"
                >

                    <td colspan="7">

                        <div
                            style="
                                padding:18px;
                                background:#f8fafc;
                                border-radius:12px;
                            "
                        >

                            <div
                                style="
                                    display:flex;
                                    align-items:center;
                                    justify-content:space-between;
                                    gap:12px;
                                    margin-bottom:14px;
                                    flex-wrap:wrap;
                                "
                            >

                                <div>

                                    <strong>
                                        Excepciones · {{ $group->name }}
                                    </strong>

                                    <div
                                        style="
                                            margin-top:4px;
                                            font-size:12px;
                                            color:var(--muted);
                                        "
                                    >
                                        Sobrescribe la regla general solo para alumnos específicos.
                                    </div>

                                </div>


                                <input
                                    type="text"
                                    class="filter-control exception-search"
                                    data-group-id="{{ $group->id }}"
                                    placeholder="Buscar alumno..."
                                    style="
                                        max-width:260px;
                                    "
                                >

                            </div>


                            <div
                                class="table-wrap"
                                style="background:white;"
                            >

                                <table>

                                    <thead>

                                    <tr>
                                        <th>Alumno</th>
                                        <th>Acción especial</th>
                                        <th>Grupo destino</th>
                                    </tr>

                                    </thead>

                                    <tbody>

                                    @foreach(
                                        $group->enrollments
                                        as $sourceEnrollment
                                    )

                                        @if($sourceEnrollment->student)

                                            @php
                                                $exceptionStudent =
                                                    $sourceEnrollment->student;
                                            @endphp

                                            <tr
                                                class="exception-student-row"
                                                data-group-id="{{ $group->id }}"
                                                data-student-name="{{ strtolower($exceptionStudent->full_name) }}"
                                            >

                                                <td>

                                                    <div class="student-main">

                                                        <strong>
                                                            {{ $exceptionStudent->full_name }}
                                                        </strong>

                                                        <span>
                                                            {{ $exceptionStudent->enrollment }}
                                                        </span>

                                                    </div>

                                                </td>


                                                <td>

                                                    <select
                                                        name="exceptions[{{ $exceptionStudent->id }}][action]"
                                                        class="filter-control exception-action"
                                                        data-student-id="{{ $exceptionStudent->id }}"
                                                        @disabled($groupResolved)
                                                    >

                                                        <option value="">
                                                            Usar regla del grupo
                                                        </option>

                                                        <option value="promote">
                                                            Promover a otro grupo
                                                        </option>

                                                        <option value="keep">
                                                            Mantener en el mismo grupo
                                                        </option>

                                                        <option value="graduate">
                                                            Egresar
                                                        </option>

                                                        <option value="temporary_leave">
                                                            Baja temporal
                                                        </option>

                                                        <option value="withdrawn">
                                                            Baja definitiva
                                                        </option>

                                                        <option value="skip">
                                                            No procesar
                                                        </option>

                                                    </select>

                                                </td>


                                                <td>

                                                    <select
                                                        name="exceptions[{{ $exceptionStudent->id }}][destination_group_id]"
                                                        class="filter-control exception-destination"
                                                        data-student-id="{{ $exceptionStudent->id }}"
                                                        disabled
                                                        @disabled($groupResolved)
                                                    >

                                                        <option value="">
                                                            Grupo destino...
                                                        </option>

                                                        @foreach(
                                                            $destinationGroups
                                                            as $destination
                                                        )

                                                            <option
                                                                value="{{ $destination->id }}"
                                                            >
                                                                {{ $destination->name }}
                                                            </option>

                                                        @endforeach

                                                    </select>

                                                </td>

                                            </tr>

                                        @endif

                                    @endforeach

                                    </tbody>

                                </table>

                            </div>

                        </div>

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="7" class="empty">
                        No hay grupos con alumnos
                        en el periodo anterior.
                    </td>
                </tr>

            @endforelse

            </tbody>

        </table>
        
    </div>

</form>

</div>


<div
    class="filters-card"
    id="promotion-preview-card"
    style="margin-top:22px;"
>

    <div class="card-title">
        Vista previa
    </div>

    <div
        class="card-subtitle"
        style="margin-top:5px;"
    >
        Todavía no se realizará ningún cambio.
    </div>


    <div
        style="
            display:grid;
            grid-template-columns:
                repeat(3, minmax(0,1fr));
            gap:12px;
            margin-top:20px;
        "
    >

        <div class="mini-stat">
            <div class="mini-stat-label">
                Promover
            </div>
            <div
                class="mini-stat-value"
                id="preview-promote"
            >
                0
            </div>
        </div>

        <div class="mini-stat">
            <div class="mini-stat-label">
                Mantener
            </div>
            <div
                class="mini-stat-value"
                id="preview-keep"
            >
                0
            </div>
        </div>

        <div class="mini-stat">
            <div class="mini-stat-label">
                Egresar
            </div>
            <div
                class="mini-stat-value"
                id="preview-graduate"
            >
                0
            </div>
        </div>

        <div class="mini-stat">

            <div class="mini-stat-label">
                Baja temporal
            </div>

            <div
                class="mini-stat-value"
                id="preview-temporary-leave"
            >
                0
            </div>

        </div>


        <div class="mini-stat">

            <div class="mini-stat-label">
                Baja definitiva
            </div>

            <div
                class="mini-stat-value"
                id="preview-withdrawn"
            >
                0
            </div>

        </div>

        <div class="mini-stat">
            <div class="mini-stat-label">
                No procesar
            </div>
            <div
                class="mini-stat-value"
                id="preview-skip"
            >
                0
            </div>
        </div>

    </div>


    <div
        id="promotion-completed-message"
        style="
            display:none;
            margin-top:20px;
            padding:20px;
            border:1px solid #bbf7d0;
            background:#f0fdf4;
            border-radius:14px;
        "
    >
        <div
            style="
                font-size:16px;
                font-weight:800;
                color:#166534;
            "
        >
            ✓ Promoción completada
        </div>

        <div
            style="
                margin-top:6px;
                font-size:13px;
                color:#475569;
                line-height:1.6;
            "
        >
            Todos los alumnos del periodo origen
            ya tienen una resolución registrada.
            No hay alumnos pendientes por procesar.
        </div>
    </div>

    <div
        class="filters-actions"
        id="promotion-actions"
        style="margin-top:20px;"
    >

        <button
            type="button"
            class="btn btn-primary"
            id="btn-preview-promotion"
        >
            Revisar promoción
        </button>

        <button
            type="button"
            class="btn btn-primary"
            id="btn-execute-promotion"
        >
            Ejecutar promoción
        </button>

    </div>

</div>


<script>
document.addEventListener(
    'DOMContentLoaded',
    function () {

        const rows =
            document.querySelectorAll(
                '.promotion-row'
            );

        const readyCountElement =
            document.getElementById(
                'groups-ready-count'
            );

        const pendingCountElement =
            document.getElementById(
                'groups-pending-count'
            );

        const globalStatusElement =
            document.getElementById(
                'promotion-global-status'
            );

        rows.forEach(function (row) {

            const action =
                row.querySelector(
                    '.promotion-action'
                );


            const destination =
                row.querySelector(
                    '.promotion-destination'
                );

            function updateDestination() {

                if (
                    action.value === 'promote'
                ) {
                    destination.disabled =
                        false;
                } else {
                    destination.disabled =
                        true;

                    destination.value =
                        '';
                }

            }

            action.addEventListener(
                'change',
                function () {

                    updateDestination();

                    updateGroupStatuses();

                }
            );

            destination.addEventListener(
                'change',
                updateGroupStatuses
            );

            updateDestination();

        });

        function updateGroupStatuses() {

            let readyCount = 0;
            let pendingCount = 0;
            let resolvedCount = 0;

            rows.forEach(function (row) {

                const groupId =
                    row.dataset.sourceGroup;

                const action =
                    row.querySelector(
                        '.promotion-action'
                    );

                const destination =
                    row.querySelector(
                        '.promotion-destination'
                    );

                const status =
                    row.querySelector(
                        '.promotion-status'
                    );

                if (!status) {
                    return;
                }

                const resolved =
                    status.dataset.resolved === '1';


                /*
                * El grupo ya fue resuelto
                * históricamente.
                */
                if (resolved) {

                    resolvedCount++;

                    status.textContent =
                        'Bloqueado';

                    status.classList.remove(
                        'pill-orange',
                        'pill-green'
                    );

                    status.classList.add(
                        'pill-gray'
                    );

                    return;
                }


                /*
                * A partir de aquí solamente
                * evaluamos grupos que todavía
                * necesitan procesamiento.
                */
                let ready = false;


                if (
                    !action ||
                    !action.value
                ) {

                    ready = false;

                } else if (
                    action.value === 'promote'
                ) {

                    ready =
                        destination &&
                        destination.value !== '';

                } else {

                    ready = true;
                }


                /*
                * Validamos también las
                * excepciones individuales.
                */
                if (ready) {

                    const exceptionRows =
                        document.querySelectorAll(
                            '.exception-student-row' +
                            '[data-group-id="' +
                            groupId +
                            '"]'
                        );

                    exceptionRows.forEach(
                        function (exceptionRow) {

                            const exceptionAction =
                                exceptionRow.querySelector(
                                    '.exception-action'
                                );

                            if (
                                !exceptionAction ||
                                !exceptionAction.value
                            ) {
                                return;
                            }

                            if (
                                exceptionAction.value ===
                                'promote'
                            ) {

                                const exceptionDestination =
                                    exceptionRow.querySelector(
                                        '.exception-destination'
                                    );

                                if (
                                    !exceptionDestination ||
                                    !exceptionDestination.value
                                ) {
                                    ready = false;
                                }
                            }

                        }
                    );
                }


                if (ready) {

                    readyCount++;

                    status.textContent =
                        'Lista';

                    status.classList.remove(
                        'pill-orange',
                        'pill-gray'
                    );

                    status.classList.add(
                        'pill-green'
                    );

                } else {

                    pendingCount++;

                    status.textContent =
                        'Sin configurar';

                    status.classList.remove(
                        'pill-green',
                        'pill-gray'
                    );

                    status.classList.add(
                        'pill-orange'
                    );
                }

            });


            /*
            * Grupos que todavía requieren
            * configuración.
            */
            const configurableCount =
                rows.length - resolvedCount;


            /*
            * Resumen de configuración.
            */
            if (readyCountElement) {

                readyCountElement.textContent =
                    readyCount;

                const parent =
                    readyCountElement.parentElement;

                const totalElement =
                    parent?.querySelector(
                        'span:last-child'
                    );

                if (totalElement) {
                    totalElement.textContent =
                        ' / ' + configurableCount;
                }
            }


            if (pendingCountElement) {
                pendingCountElement.textContent =
                    pendingCount;
            }


            const allResolved =
                rows.length > 0 &&
                resolvedCount === rows.length;


            /*
            * Estado global.
            */
            if (globalStatusElement) {

                if (allResolved) {

                    globalStatusElement.textContent =
                        'Promoción completada';

                    globalStatusElement
                        .classList
                        .remove(
                            'pill-orange',
                            'pill-green'
                        );

                    globalStatusElement
                        .classList
                        .add(
                            'pill-gray'
                        );

                } else if (
                    pendingCount === 0 &&
                    readyCount > 0
                ) {

                    globalStatusElement.textContent =
                        'Listo para ejecutar';

                    globalStatusElement
                        .classList
                        .remove(
                            'pill-orange',
                            'pill-gray'
                        );

                    globalStatusElement
                        .classList
                        .add(
                            'pill-green'
                        );

                } else {

                    globalStatusElement.textContent =
                        'Configuración incompleta';

                    globalStatusElement
                        .classList
                        .remove(
                            'pill-green',
                            'pill-gray'
                        );

                    globalStatusElement
                        .classList
                        .add(
                            'pill-orange'
                        );
                }
            }


            /*
            * Cuando todo está resuelto
            * mostramos claramente que
            * ya no existe nada por procesar.
            */
            const previewButton =
                document.getElementById(
                    'btn-preview-promotion'
                );

            const executeButton =
                document.getElementById(
                    'btn-execute-promotion'
                );

            const actionsContainer =
                document.getElementById(
                    'promotion-actions'
                );

            const completedMessage =
                document.getElementById(
                    'promotion-completed-message'
                );


            if (allResolved) {

                /*
                * Ya terminó completamente
                * la promoción.
                */
                if (actionsContainer) {
                    actionsContainer.style.display =
                        'none';
                }

                if (completedMessage) {
                    completedMessage.style.display =
                        'block';
                }

            } else {

                /*
                * Todavía existen alumnos
                * o grupos por procesar.
                */
                if (actionsContainer) {
                    actionsContainer.style.display =
                        '';
                }

                if (completedMessage) {
                    completedMessage.style.display =
                        'none';
                }

                if (previewButton) {
                    previewButton.disabled =
                        false;
                }

                if (executeButton) {
                    executeButton.disabled =
                        false;
                }
            }

        }


        function calculatePreview() {

            let promote = 0;
            let keep = 0;
            let graduate = 0;
            let skip = 0;
            let temporaryLeave = 0;
            let withdrawn = 0;

            let invalid = false;

            const errors = [];

            rows.forEach(function (row) {

                const groupId =
                    row.dataset.sourceGroup;

                const status =
                    row.querySelector(
                        '.promotion-status'
                    );

                const resolved =
                    status?.dataset.resolved === '1';

                /*
                * Un grupo históricamente resuelto
                * ya no participa en una nueva
                * configuración ni en la validación.
                */
                if (resolved) {
                    return;
                }

                const count =
                    parseInt(
                        row.querySelector(
                            '.pill-blue'
                        ).textContent
                    ) || 0;

                const action =
                    row.querySelector(
                        '.promotion-action'
                    ).value;

                const destination =
                    row.querySelector(
                        '.promotion-destination'
                    );

                const groupName =
                    row.querySelector(
                        '.group-name'
                    )?.textContent?.trim()
                    || 'Grupo';


                /*
                * El grupo todavía no tiene
                * una decisión definida.
                */
                if (!action) {

                    invalid = true;

                    errors.push(
                        groupName +
                        ' no tiene una acción definida.'
                    );

                    return;
                }


                /*
                * Regla general.
                */
                if (action === 'promote') {

                    promote += count;

                    if (
                        !destination ||
                        !destination.value
                    ) {

                        invalid = true;

                        errors.push(
                            groupName +
                            ' está marcado para promover, ' +
                            'pero no tiene grupo destino.'
                        );
                    }
                }

                if (action === 'keep') {
                    keep += count;
                }

                if (action === 'graduate') {
                    graduate += count;
                }

                if (action === 'skip') {
                    skip += count;
                }


                /*
                * Excepciones individuales.
                */
                const groupExceptions =
                    document.querySelectorAll(
                        '.exception-student-row' +
                        '[data-group-id="' +
                        groupId +
                        '"]'
                    );

                groupExceptions.forEach(
                    function (exceptionRow) {

                        const exceptionSelect =
                            exceptionRow.querySelector(
                                '.exception-action'
                            );

                        if (!exceptionSelect) {
                            return;
                        }

                        const exceptionAction =
                            exceptionSelect.value;

                        /*
                        * Vacío significa:
                        * usar la regla general.
                        */
                        if (!exceptionAction) {
                            return;
                        }


                        /*
                        * Restamos al alumno de
                        * la regla general.
                        */
                        if (action === 'promote') {
                            promote--;
                        }

                        if (action === 'keep') {
                            keep--;
                        }

                        if (action === 'graduate') {
                            graduate--;
                        }

                        if (action === 'skip') {
                            skip--;
                        }


                        /*
                        * Y lo agregamos a la
                        * acción excepcional.
                        */
                        if (
                            exceptionAction ===
                            'promote'
                        ) {

                            promote++;

                            const exceptionDestination =
                                exceptionRow.querySelector(
                                    '.exception-destination'
                                );

                            if (
                                !exceptionDestination ||
                                !exceptionDestination.value
                            ) {

                                invalid = true;

                                const studentName =
                                    exceptionRow
                                        .querySelector(
                                            '.student-main strong'
                                        )
                                        ?.textContent
                                        ?.trim()
                                    || 'Un alumno';

                                errors.push(
                                    studentName +
                                    ' está marcado para promover, ' +
                                    'pero no tiene grupo destino.'
                                );
                            }
                        }

                        if (
                            exceptionAction ===
                            'keep'
                        ) {
                            keep++;
                        }

                        if (
                            exceptionAction ===
                            'graduate'
                        ) {
                            graduate++;
                        }

                        if (
                            exceptionAction ===
                            'skip'
                        ) {
                            skip++;
                        }

                        if (
                            exceptionAction ===
                            'temporary_leave'
                        ) {
                            temporaryLeave++;
                        }

                        if (
                            exceptionAction ===
                            'withdrawn'
                        ) {
                            withdrawn++;
                        }

                    }
                );

            });


            return {
                promote,
                keep,
                graduate,
                temporaryLeave,
                withdrawn,
                skip,
                invalid,
                errors
            };
        }

        function escapeHtml(value) {

            const div =
                document.createElement('div');

            div.textContent =
                value ?? '';

            return div.innerHTML;
        }


        const previewButton =
            document.getElementById(
                'btn-preview-promotion'
            );

        if (previewButton) {

            previewButton.addEventListener(
                'click',
                function () {

                    const preview =
                        calculatePreview();

                    document
                        .getElementById(
                            'preview-promote'
                        )
                        .textContent =
                            preview.promote;

                    document
                        .getElementById(
                            'preview-keep'
                        )
                        .textContent =
                            preview.keep;

                    document
                        .getElementById(
                            'preview-graduate'
                        )
                        .textContent =
                            preview.graduate;

                    document
                        .getElementById(
                            'preview-temporary-leave'
                        )
                        .textContent =
                            preview.temporaryLeave;

                    document
                        .getElementById(
                            'preview-withdrawn'
                        )
                        .textContent =
                            preview.withdrawn;

                    document
                        .getElementById(
                            'preview-skip'
                        )
                        .textContent =
                            preview.skip;


                    if (preview.invalid) {

                        const errorList =
                            preview.errors
                                .map(
                                    error =>
                                        '<li style="margin-bottom:8px;">' +
                                        escapeHtml(error) +
                                        '</li>'
                                )
                                .join('');


                        Swal.fire({

                            icon:
                                'warning',

                            title:
                                'La promoción todavía no está lista',

                            html:
                                `
                                <div
                                    style="
                                        text-align:left;
                                        color:#475569;
                                        font-size:14px;
                                        line-height:1.6;
                                    "
                                >

                                    <p style="margin-top:0;">
                                        Revisa los siguientes puntos:
                                    </p>

                                    <ul
                                        style="
                                            margin-bottom:0;
                                            padding-left:20px;
                                        "
                                    >
                                        ${errorList}
                                    </ul>

                                </div>
                                `,

                            confirmButtonText:
                                'Revisar',

                            confirmButtonColor:
                                '#2563eb',

                            customClass: {
                                popup:
                                    'schoolbio-confirm'
                            }

                        });

                        return;
                    }


                    Swal.fire({

                        title:
                            'Vista previa de promoción',

                        html:
                            `
                            <div style="
                                text-align:left;
                                line-height:1.8;
                                color:#475569;
                            ">
                                <strong>Promover:</strong>
                                ${preview.promote}<br>

                                <strong>Mantener:</strong>
                                ${preview.keep}<br>

                                <strong>Egresar:</strong>
                                ${preview.graduate}<br>

                                <strong>Baja temporal:</strong>
                                ${preview.temporaryLeave}<br>

                                <strong>Baja definitiva:</strong>
                                ${preview.withdrawn}<br>

                                <strong>No procesar:</strong>
                                ${preview.skip}
                                <br><br>
                                Todavía no se realizará
                                ningún cambio.
                            </div>
                            `,

                        icon:
                            'info',

                        confirmButtonText:
                            'Entendido',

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


        const exceptionButtons =
            document.querySelectorAll(
                '.toggle-exceptions'
            );

        exceptionButtons.forEach(function (button) {

            button.addEventListener(
                'click',
                function () {

                    const groupId =
                        button.dataset.groupId;

                    const row =
                        document.getElementById(
                            'exceptions-' + groupId
                        );

                    if (!row) {
                        return;
                    }

                    const isHidden =
                        row.style.display === 'none';

                    row.style.display =
                        isHidden
                            ? 'table-row'
                            : 'none';

                    button.textContent =
                        isHidden
                            ? 'Cerrar excepciones'
                            : 'Excepciones';

                }
            );

        });


        const exceptionActions =
            document.querySelectorAll(
                '.exception-action'
            );

        exceptionActions.forEach(function (select) {

            const studentId =
                select.dataset.studentId;

            const destination =
                document.querySelector(
                    '.exception-destination' +
                    '[data-student-id="' +
                    studentId +
                    '"]'
                );

            function updateExceptionDestination() {

                if (!destination) {
                    return;
                }

                if (
                    select.value === 'promote'
                ) {
                    destination.disabled =
                        false;
                } else {
                    destination.disabled =
                        true;

                    destination.value =
                        '';
                }

            }

            select.addEventListener(
                'change',
                function () {

                    updateExceptionDestination();

                    updateGroupStatuses();

                }
            );

            if (destination) {

                destination.addEventListener(
                    'change',
                    updateGroupStatuses
                );

            }

            updateExceptionDestination();

        });


        const exceptionSearches =
            document.querySelectorAll(
                '.exception-search'
            );

        exceptionSearches.forEach(function (input) {

            input.addEventListener(
                'input',
                function () {

                    const groupId =
                        input.dataset.groupId;

                    const term =
                        input.value
                            .trim()
                            .toLowerCase();

                    const studentRows =
                        document.querySelectorAll(
                            '.exception-student-row' +
                            '[data-group-id="' +
                            groupId +
                            '"]'
                        );

                    studentRows.forEach(
                        function (row) {

                            const name =
                                row.dataset
                                    .studentName || '';

                            row.style.display =
                                name.includes(term)
                                    ? ''
                                    : 'none';

                        }
                    );

                }
            );

        });

        const executeButton =
            document.getElementById(
                'btn-execute-promotion'
            );

        if (executeButton) {

            executeButton.addEventListener(
                'click',
                function () {

                    const preview =
                        calculatePreview();

                    if (preview.invalid) {

                        const errorList =
                            preview.errors
                                .map(
                                    error =>
                                        '<li style="margin-bottom:8px;">' +
                                        escapeHtml(error) +
                                        '</li>'
                                )
                                .join('');


                        Swal.fire({

                            icon:
                                'warning',

                            title:
                                'La promoción todavía no está lista',

                            html:
                                `
                                <div
                                    style="
                                        text-align:left;
                                        color:#475569;
                                        font-size:14px;
                                        line-height:1.6;
                                    "
                                >

                                    <p style="margin-top:0;">
                                        Revisa los siguientes puntos:
                                    </p>

                                    <ul
                                        style="
                                            margin-bottom:0;
                                            padding-left:20px;
                                        "
                                    >
                                        ${errorList}
                                    </ul>

                                </div>
                                `,

                            confirmButtonText:
                                'Revisar',

                            confirmButtonColor:
                                '#2563eb',

                            customClass: {
                                popup:
                                    'schoolbio-confirm'
                            }

                        });

                        return;
                    }


                    Swal.fire({

                        title:
                            '¿Ejecutar promoción masiva?',

                        html:
                            `
                            <div style="
                                text-align:left;
                                color:#475569;
                                line-height:1.8;
                            ">
                                <strong>Promover:</strong>
                                ${preview.promote}<br>

                                <strong>Mantener:</strong>
                                ${preview.keep}<br>

                                <strong>Egresar:</strong>
                                ${preview.graduate}<br>

                                <strong>Baja temporal:</strong>
                                ${preview.temporaryLeave}<br>

                                <strong>Baja definitiva:</strong>
                                ${preview.withdrawn}<br>

                                <strong>No procesar:</strong>
                                ${preview.skip}

                                <br><br>

                                Esta acción modificará
                                las inscripciones del nuevo
                                periodo y el estado académico
                                de los alumnos egresados.
                            </div>
                            `,

                        icon:
                            'warning',

                        showCancelButton:
                            true,

                        confirmButtonText:
                            'Sí, ejecutar promoción',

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
                                result.isConfirmed
                            ) {
                                document
                                    .getElementById(
                                        'promotion-form'
                                    )
                                    .submit();
                            }

                        }
                    );

                }
            );

        }


        updateGroupStatuses();

    }
);
</script>

@endsection