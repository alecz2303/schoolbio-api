@extends('layouts.admin')

@section('title', 'Expediente del alumno - SchoolBio')

@section('content')

@php

    $statusColors = [
        \App\Models\Student::STATUS_ACTIVE => [
            'background' => '#dcfce7',
            'color' => '#166534',
            'border' => '#bbf7d0',
        ],

        \App\Models\Student::STATUS_TEMPORARY_LEAVE => [
            'background' => '#fef3c7',
            'color' => '#92400e',
            'border' => '#fde68a',
        ],

        \App\Models\Student::STATUS_WITHDRAWN => [
            'background' => '#fee2e2',
            'color' => '#991b1b',
            'border' => '#fecaca',
        ],

        \App\Models\Student::STATUS_GRADUATED => [
            'background' => '#dbeafe',
            'color' => '#1e40af',
            'border' => '#bfdbfe',
        ],
    ];


    $currentStatusStyle =
        $statusColors[
            $student->academic_status
        ] ?? [
            'background' => '#f1f5f9',
            'color' => '#475569',
            'border' => '#e2e8f0',
        ];


    $initials =
        collect(
            preg_split(
                '/\s+/',
                trim($student->full_name)
            )
        )
            ->filter()
            ->take(2)
            ->map(
                fn ($part) =>
                    mb_strtoupper(
                        mb_substr(
                            $part,
                            0,
                            1
                        )
                    )
            )
            ->implode('');


    $currentGroup =
        $currentEnrollment?->group;


    $currentPeriod =
        $currentEnrollment?->academicPeriod
            ?? $activePeriod;


    $attendancePercentage =
        $attendanceSummary['percentage']
            ?? $attendanceSummary['attendance_percentage']
            ?? null;


    $presentDays =
        $attendanceSummary['present_days']
            ?? $attendanceSummary['attended_days']
            ?? $activePeriodAttendanceDays;


    $absenceDays =
        $attendanceSummary['absence_days']
            ?? $attendanceSummary['absent_days']
            ?? null;


    $justifiedDays =
        $attendanceSummary['justified_absences']
            ?? $attendanceSummary['justified_days']
            ?? $activePeriodJustifications;


    $hasAddress =
        collect([
            $student->address_street,
            $student->address_number,
            $student->address_neighborhood,
            $student->address_city,
            $student->address_state,
            $student->postal_code,
        ])->filter()->isNotEmpty();

@endphp


<div class="student-record-page">

    {{-- =========================================================
         ENCABEZADO
         ========================================================= --}}

    <div class="record-header">

        <div class="record-header-main">

            <a
                href="{{ route('admin.students.index') }}"
                class="record-back"
                title="Regresar"
            >
                ←
            </a>


            <div class="record-avatar">
                {{ $initials ?: 'A' }}
            </div>


            <div class="record-identity">

                <div class="record-eyebrow">
                    Expediente del alumno
                </div>

                <h1>
                    {{ $student->full_name }}
                </h1>

                <div class="record-meta">

                    <span class="record-enrollment">
                        {{ $student->enrollment }}
                    </span>


                    <span
                        class="record-status"
                        style="
                            background:
                                {{ $currentStatusStyle['background'] }};
                            color:
                                {{ $currentStatusStyle['color'] }};
                            border-color:
                                {{ $currentStatusStyle['border'] }};
                        "
                    >
                        {{ $student->academic_status_label }}
                    </span>


                    @if($currentGroup)

                        <span class="record-group">
                            Grupo {{ $currentGroup->name }}
                        </span>

                    @endif

                </div>

            </div>

        </div>


        <div class="record-header-actions">

            <a
                href="{{ route(
                    'admin.students.edit',
                    $student
                ) }}"
                class="record-btn record-btn-primary"
            >
                Editar alumno
            </a>


            <a
                href="{{ route(
                    'admin.students.history',
                    $student
                ) }}"
                class="record-btn record-btn-secondary"
            >
                Historial académico
            </a>

        </div>

    </div>


    {{-- =========================================================
         ALERTAS DE ESTADO
         ========================================================= --}}

    @if(
        $student->academic_status ===
        \App\Models\Student::STATUS_TEMPORARY_LEAVE
    )

        <div class="record-alert record-alert-warning">

            <strong>
                Alumno en baja temporal
            </strong>

            <span>
                @if($student->inactive_date)

                    Desde el
                    {{ $student->inactive_date->format('d/m/Y') }}.

                @endif

                @if($student->inactive_reason)

                    {{ $student->inactive_reason }}

                @endif
            </span>

        </div>

    @elseif(
        $student->academic_status ===
        \App\Models\Student::STATUS_WITHDRAWN
    )

        <div class="record-alert record-alert-danger">

            <strong>
                Alumno con baja definitiva
            </strong>

            <span>
                @if($student->inactive_date)

                    Fecha:
                    {{ $student->inactive_date->format('d/m/Y') }}.

                @endif

                @if($student->inactive_reason)

                    {{ $student->inactive_reason }}

                @endif
            </span>

        </div>

    @elseif(
        $student->academic_status ===
        \App\Models\Student::STATUS_GRADUATED
    )

        <div class="record-alert record-alert-info">

            <strong>
                Alumno egresado
            </strong>

            <span>
                @if($student->graduation_date)

                    Fecha de egreso:
                    {{ $student->graduation_date->format('d/m/Y') }}

                @endif
            </span>

        </div>

    @endif


    {{-- =========================================================
         RESUMEN PRINCIPAL
         ========================================================= --}}

    <div class="record-summary-grid">

        <div class="summary-card">

            <div class="summary-label">
                Periodo actual
            </div>

            <div class="summary-value">
                {{ $currentPeriod?->name ?? 'Sin periodo activo' }}
            </div>

        </div>


        <div class="summary-card">

            <div class="summary-label">
                Grupo actual
            </div>

            <div class="summary-value">
                {{ $currentGroup?->name ?? 'Sin grupo' }}
            </div>

            @if($currentGroup?->shift_name)

                <div class="summary-extra">
                    {{ $currentGroup->shift_name }}
                </div>

            @endif

        </div>


        <div class="summary-card">

            <div class="summary-label">
                Asistencia
            </div>

            <div class="summary-value">

                @if($attendancePercentage !== null)

                    {{ number_format(
                        (float) $attendancePercentage,
                        1
                    ) }}%

                @else

                    {{ $presentDays }}

                @endif

            </div>

            <div class="summary-extra">
                {{ $presentDays }}
                días con asistencia
            </div>

        </div>


        <div class="summary-card">

            <div class="summary-label">
                Justificaciones
            </div>

            <div class="summary-value">
                {{ $activePeriodJustifications }}
            </div>

            <div class="summary-extra">
                Periodo actual
            </div>

        </div>

    </div>


    {{-- =========================================================
         FILA PRINCIPAL
         ========================================================= --}}

    <div class="record-main-grid">


        {{-- DATOS PERSONALES --}}

        <section class="record-card">

            <div class="record-card-header">

                <div>

                    <span class="record-card-kicker">
                        Identificación
                    </span>

                    <h2>
                        Datos personales
                    </h2>

                </div>

            </div>


            <div class="record-card-body">

                <div class="info-grid">

                    <div class="info-item">

                        <span>
                            Nombre(s)
                        </span>

                        <strong>
                            {{ $student->first_name ?: '—' }}
                        </strong>

                    </div>


                    <div class="info-item">

                        <span>
                            Apellido paterno
                        </span>

                        <strong>
                            {{ $student->paternal_last_name ?: '—' }}
                        </strong>

                    </div>


                    <div class="info-item">

                        <span>
                            Apellido materno
                        </span>

                        <strong>
                            {{ $student->maternal_last_name ?: '—' }}
                        </strong>

                    </div>


                    <div class="info-item">

                        <span>
                            Matrícula
                        </span>

                        <strong class="mono">
                            {{ $student->enrollment }}
                        </strong>

                    </div>


                    <div class="info-item">

                        <span>
                            CURP
                        </span>

                        <strong class="mono">
                            {{ $student->curp ?: '—' }}
                        </strong>

                    </div>


                    <div class="info-item">

                        <span>
                            Fecha de nacimiento
                        </span>

                        <strong>
                            {{ $student->birth_date
                                ? $student->birth_date->format('d/m/Y')
                                : '—' }}
                        </strong>

                    </div>


                    <div class="info-item">

                        <span>
                            Sexo
                        </span>

                        <strong>

                            @switch($student->sex)

                                @case('male')
                                    Hombre
                                    @break

                                @case('female')
                                    Mujer
                                    @break

                                @case('other')
                                    Otro
                                    @break

                                @case('unspecified')
                                    Prefiere no especificar
                                    @break

                                @default
                                    —

                            @endswitch

                        </strong>

                    </div>


                    <div class="info-item">

                        <span>
                            Estado académico
                        </span>

                        <strong>
                            {{ $student->academic_status_label }}
                        </strong>

                    </div>

                </div>

            </div>

        </section>


        {{-- SITUACIÓN ACADÉMICA --}}

        <section class="record-card">

            <div class="record-card-header">

                <div>

                    <span class="record-card-kicker">
                        Escolar
                    </span>

                    <h2>
                        Situación académica
                    </h2>

                </div>

            </div>


            <div class="record-card-body">

                @if($activePeriod)

                    <div class="academic-highlight">

                        <div>

                            <span>
                                Periodo activo
                            </span>

                            <strong>
                                {{ $activePeriod->name }}
                            </strong>

                        </div>

                        <div class="academic-badge">
                            ACTUAL
                        </div>

                    </div>


                    @if($currentEnrollment)

                        <div class="info-grid academic-info-grid">

                            <div class="info-item">

                                <span>
                                    Grupo
                                </span>

                                <strong>
                                    {{ $currentGroup?->name ?? '—' }}
                                </strong>

                            </div>


                            <div class="info-item">

                                <span>
                                    Grado
                                </span>

                                <strong>
                                    {{ $currentGroup?->grade_name ?? '—' }}
                                </strong>

                            </div>


                            <div class="info-item">

                                <span>
                                    Turno
                                </span>

                                <strong>
                                    {{ $currentGroup?->shift_name ?? '—' }}
                                </strong>

                            </div>


                            <div class="info-item">

                                <span>
                                    Programa
                                </span>

                                <strong>
                                    {{ $currentGroup?->program_name ?? '—' }}
                                </strong>

                            </div>


                            <div class="info-item">

                                <span>
                                    Fecha de inscripción
                                </span>

                                <strong>
                                    {{ $currentEnrollment->enrolled_at
                                        ? $currentEnrollment
                                            ->enrolled_at
                                            ->format('d/m/Y')
                                        : '—' }}
                                </strong>

                            </div>


                            <div class="info-item">

                                <span>
                                    Estado de inscripción
                                </span>

                                <strong>
                                    {{ ucfirst(
                                        $currentEnrollment->status
                                    ) }}
                                </strong>

                            </div>

                        </div>

                    @else

                        <div class="record-empty">

                            <strong>
                                Sin inscripción en el periodo actual
                            </strong>

                            <span>
                                Este alumno existe en SchoolBio,
                                pero no está inscrito en
                                {{ $activePeriod->name }}.
                            </span>

                        </div>

                    @endif

                @else

                    <div class="record-empty">

                        <strong>
                            Sin periodo activo
                        </strong>

                        <span>
                            No es posible determinar la situación
                            académica actual.
                        </span>

                    </div>

                @endif

            </div>

        </section>

    </div>


    {{-- =========================================================
         CONTACTO + DOMICILIO
         ========================================================= --}}

    <div class="record-main-grid">

        <section class="record-card">

            <div class="record-card-header">

                <div>

                    <span class="record-card-kicker">
                        Comunicación
                    </span>

                    <h2>
                        Contacto del alumno
                    </h2>

                </div>

            </div>


            <div class="record-card-body">

                <div class="contact-list">

                    <div class="contact-row">

                        <span>
                            Teléfono
                        </span>

                        @if($student->phone)

                            <a
                                href="tel:{{ $student->phone }}"
                            >
                                {{ $student->phone }}
                            </a>

                        @else

                            <strong>—</strong>

                        @endif

                    </div>


                    <div class="contact-row">

                        <span>
                            Correo electrónico
                        </span>

                        @if($student->email)

                            <a
                                href="mailto:{{ $student->email }}"
                            >
                                {{ $student->email }}
                            </a>

                        @else

                            <strong>—</strong>

                        @endif

                    </div>

                </div>

            </div>

        </section>


        <section class="record-card">

            <div class="record-card-header">

                <div>

                    <span class="record-card-kicker">
                        Ubicación
                    </span>

                    <h2>
                        Domicilio
                    </h2>

                </div>

            </div>


            <div class="record-card-body">

                @if($hasAddress)

                    <div class="address-block">

                        <strong class="address-main">

                            {{ trim(
                                ($student->address_street ?? '') .
                                ' ' .
                                ($student->address_number ?? '')
                            ) }}

                        </strong>


                        @if($student->address_neighborhood)

                            <div>
                                {{ $student->address_neighborhood }}
                            </div>

                        @endif


                        @if(
                            $student->address_city ||
                            $student->address_state
                        )

                            <div>
                                {{
                                    collect([
                                        $student->address_city,
                                        $student->address_state,
                                    ])
                                    ->filter()
                                    ->implode(', ')
                                }}
                            </div>

                        @endif


                        @if($student->postal_code)

                            <div>
                                C.P.
                                {{ $student->postal_code }}
                            </div>

                        @endif

                    </div>

                @else

                    <div class="record-empty compact">
                        Sin domicilio registrado.
                    </div>

                @endif

            </div>

        </section>

    </div>


    {{-- =========================================================
         PADRE / MADRE / TUTOR
         ========================================================= --}}

    <section class="record-card">

        <div class="record-card-header">

            <div>

                <span class="record-card-kicker">
                    Familia
                </span>

                <h2>
                    Padres y tutor
                </h2>

            </div>

        </div>


        <div class="record-card-body">

            @if($familyContacts->isNotEmpty())

                <div class="family-grid">

                    @foreach(
                        $familyContacts
                        as $contact
                    )

                        <div class="family-person-card">

                            <div class="family-person-top">

                                <div
                                    class="
                                        family-person-icon
                                        family-person-icon-{{
                                            $contact['type']
                                        }}
                                    "
                                >
                                    {{
                                        mb_strtoupper(
                                            mb_substr(
                                                $contact['label'],
                                                0,
                                                1
                                            )
                                        )
                                    }}
                                </div>


                                <div>

                                    <span>
                                        {{ $contact['label'] }}
                                    </span>

                                    <strong>
                                        {{ $contact['name']
                                            ?: 'Sin nombre registrado' }}
                                    </strong>

                                    @if(
                                        $contact['type'] ===
                                            'guardian' &&
                                        $contact['relationship']
                                    )

                                        <small>
                                            {{ $contact['relationship'] }}
                                        </small>

                                    @endif

                                </div>

                            </div>


                            <div class="family-details">

                                <div>

                                    <span>
                                        Teléfono
                                    </span>

                                    @if($contact['phone'])

                                        <a
                                            href="tel:{{
                                                $contact['phone']
                                            }}"
                                        >
                                            {{ $contact['phone'] }}
                                        </a>

                                    @else

                                        <strong>—</strong>

                                    @endif

                                </div>


                                <div>

                                    <span>
                                        Correo
                                    </span>

                                    @if($contact['email'])

                                        <a
                                            href="mailto:{{
                                                $contact['email']
                                            }}"
                                        >
                                            {{ $contact['email'] }}
                                        </a>

                                    @else

                                        <strong>—</strong>

                                    @endif

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

            @else

                <div class="record-empty">

                    <strong>
                        Sin contactos familiares registrados
                    </strong>

                    <span>
                        No se encontraron datos de padre,
                        madre o tutor.
                    </span>

                </div>

            @endif

        </div>

    </section>


    {{-- =========================================================
         RESUMEN DE ASISTENCIA
         ========================================================= --}}

    <section class="record-card">

        <div class="record-card-header">

            <div>

                <span class="record-card-kicker">
                    Biometría
                </span>

                <h2>
                    Resumen de asistencia
                </h2>

            </div>


            <a
                href="{{ route(
                    'admin.students.history',
                    $student
                ) }}"
                class="record-card-link"
            >
                Ver historial completo →
            </a>

        </div>


        <div class="record-card-body">

            <div class="attendance-kpis">

                <div class="attendance-kpi">

                    <span>
                        Días con asistencia
                    </span>

                    <strong>
                        {{ $activePeriodAttendanceDays }}
                    </strong>

                </div>


                <div class="attendance-kpi">

                    <span>
                        Faltas
                    </span>

                    <strong>
                        {{ $absenceDays !== null
                            ? $absenceDays
                            : '—' }}
                    </strong>

                </div>


                <div class="attendance-kpi">

                    <span>
                        Justificadas
                    </span>

                    <strong>
                        {{ $justifiedDays }}
                    </strong>

                </div>


                <div class="attendance-kpi">

                    <span>
                        Porcentaje
                    </span>

                    <strong>

                        @if($attendancePercentage !== null)

                            {{ number_format(
                                (float) $attendancePercentage,
                                1
                            ) }}%

                        @else

                            —

                        @endif

                    </strong>

                </div>

            </div>


            <div class="last-attendance">

                <div>

                    <span>
                        Último registro biométrico
                    </span>

                    <strong>

                        @if($lastAttendance)

                            {{ $lastAttendance
                                ->registered_at
                                ->format('d/m/Y · H:i') }}

                        @else

                            Sin registros

                        @endif

                    </strong>

                </div>


                @if($lastAttendance?->device)

                    <div>

                        <span>
                            Dispositivo
                        </span>

                        <strong>
                            {{ $lastAttendance->device->name }}
                        </strong>

                    </div>

                @endif

            </div>


            @if($attendanceDays->isNotEmpty())

                <div class="table-scroll">

                    <table class="record-table">

                        <thead>

                            <tr>
                                <th>Fecha</th>
                                <th>Hora</th>
                                <th>Periodo</th>
                                <th>Dispositivo</th>
                            </tr>

                        </thead>


                        <tbody>

                            @foreach(
                                $attendanceDays->take(8)
                                as $attendance
                            )

                                <tr>

                                    <td>
                                        {{ $attendance
                                            ->registered_at
                                            ->format('d/m/Y') }}
                                    </td>

                                    <td>
                                        {{ $attendance
                                            ->registered_at
                                            ->format('H:i') }}
                                    </td>

                                    <td>
                                        {{ $attendance
                                            ->academicPeriod
                                            ?->name
                                            ?? '—' }}
                                    </td>

                                    <td>
                                        {{ $attendance
                                            ->device
                                            ?->name
                                            ?? '—' }}
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="record-empty compact">
                    No existen asistencias registradas.
                </div>

            @endif

        </div>

    </section>


    {{-- =========================================================
         JUSTIFICACIONES
         ========================================================= --}}

    <section class="record-card">

        <div class="record-card-header">

            <div>

                <span class="record-card-kicker">
                    Ausencias
                </span>

                <h2>
                    Justificaciones
                </h2>

            </div>


            <span class="record-count">
                {{ $totalJustifications }}
            </span>

        </div>


        <div class="record-card-body">

            @if($justifications->isNotEmpty())

                <div class="justification-grid">

                    @foreach(
                        $justifications->take(8)
                        as $justification
                    )

                        <div class="justification-card">

                            <div class="justification-date">

                                <strong>
                                    {{ $justification
                                        ->absence_date
                                        ->format('d/m/Y') }}
                                </strong>

                            </div>


                            <div>

                                <span class="justification-type">

                                    {{
                                        \App\Models\AbsenceJustification::types()[
                                            $justification->type
                                        ] ?? 'Justificación'
                                    }}

                                </span>


                                <strong class="justification-reason">

                                    {{ $justification->reason
                                        ?: 'Sin motivo especificado' }}

                                </strong>


                                @if($justification->notes)

                                    <p>
                                        {{ $justification->notes }}
                                    </p>

                                @endif


                                @if(
                                    $justification->academicPeriod
                                )

                                    <small>
                                        {{ $justification
                                            ->academicPeriod
                                            ->name }}
                                    </small>

                                @endif

                            </div>

                        </div>

                    @endforeach

                </div>

            @else

                <div class="record-empty compact">
                    No existen faltas justificadas.
                </div>

            @endif

        </div>

    </section>


    {{-- =========================================================
         HISTORIAL ACADÉMICO
         ========================================================= --}}

    <section class="record-card">

        <div class="record-card-header">

            <div>

                <span class="record-card-kicker">
                    Trayectoria
                </span>

                <h2>
                    Historial académico
                </h2>

            </div>

        </div>


        <div class="record-card-body">

            @if($student->enrollments->isNotEmpty())

                <div class="history-list">

                    @foreach(
                        $student->enrollments
                        as $enrollment
                    )

                        @php

                            $period =
                                $enrollment
                                    ->academicPeriod;

                            $group =
                                $enrollment
                                    ->group;

                            $isCurrent =
                                $activePeriod &&
                                $period &&
                                $period->id ===
                                    $activePeriod->id;

                        @endphp


                        <div
                            class="
                                history-item
                                {{ $isCurrent
                                    ? 'is-current'
                                    : '' }}
                            "
                        >

                            <div class="history-period">

                                <strong>
                                    {{ $period?->name
                                        ?? 'Periodo no disponible' }}
                                </strong>

                                <span>
                                    {{ $isCurrent
                                        ? 'Periodo actual'
                                        : ucfirst(
                                            $enrollment->status
                                        ) }}
                                </span>

                            </div>


                            <div class="history-data">

                                <div>

                                    <span>
                                        Grupo
                                    </span>

                                    <strong>
                                        {{ $group?->name ?? '—' }}
                                    </strong>

                                </div>


                                <div>

                                    <span>
                                        Grado
                                    </span>

                                    <strong>
                                        {{ $group?->grade_name ?? '—' }}
                                    </strong>

                                </div>


                                <div>

                                    <span>
                                        Turno
                                    </span>

                                    <strong>
                                        {{ $group?->shift_name ?? '—' }}
                                    </strong>

                                </div>


                                <div>

                                    <span>
                                        Programa
                                    </span>

                                    <strong>
                                        {{ $group?->program_name ?? '—' }}
                                    </strong>

                                </div>


                                <div>

                                    <span>
                                        Inscripción
                                    </span>

                                    <strong>
                                        {{ $enrollment->enrolled_at
                                            ? $enrollment
                                                ->enrolled_at
                                                ->format('d/m/Y')
                                            : '—' }}
                                    </strong>

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

            @else

                <div class="record-empty">

                    <strong>
                        Sin historial académico
                    </strong>

                    <span>
                        Este alumno todavía no tiene
                        inscripciones registradas.
                    </span>

                </div>

            @endif

        </div>

    </section>

</div>


<style>

.student-record-page {
    display:flex;
    flex-direction:column;
    gap:22px;
}


/* =========================================================
   HEADER
   ========================================================= */

.record-header {
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:24px;

    padding:28px;

    border:1px solid #e2e8f0;
    border-radius:20px;

    background:
        linear-gradient(
            135deg,
            #ffffff,
            #f8fbff
        );

    box-shadow:
        0 10px 30px
        rgba(15,23,42,.05);
}

.record-header-main {
    display:flex;
    align-items:center;
    gap:16px;
    min-width:0;
}

.record-back {
    display:flex;
    align-items:center;
    justify-content:center;

    width:40px;
    height:40px;

    flex:0 0 40px;

    border:1px solid #dbe3ef;
    border-radius:12px;

    background:#ffffff;

    color:#475569;
    text-decoration:none;

    font-size:19px;
    font-weight:900;
}

.record-avatar {
    display:flex;
    align-items:center;
    justify-content:center;

    width:76px;
    height:76px;

    flex:0 0 76px;

    border-radius:20px;

    background:
        linear-gradient(
            135deg,
            #2563eb,
            #4f46e5
        );

    color:#ffffff;

    font-size:25px;
    font-weight:900;
}

.record-identity {
    min-width:0;
}

.record-eyebrow {
    margin-bottom:5px;

    color:#2563eb;

    font-size:11px;
    font-weight:900;

    text-transform:uppercase;
    letter-spacing:.08em;
}

.record-identity h1 {
    margin:0;

    color:#0f172a;

    font-size:28px;
    line-height:1.15;
}

.record-meta {
    display:flex;
    align-items:center;
    flex-wrap:wrap;
    gap:8px;

    margin-top:11px;
}

.record-enrollment,
.record-status,
.record-group {
    display:inline-flex;
    align-items:center;

    padding:6px 10px;

    border-radius:999px;

    font-size:12px;
    font-weight:800;
}

.record-enrollment {
    background:#f1f5f9;
    color:#475569;
    font-family:monospace;
}

.record-status {
    border:1px solid;
}

.record-group {
    background:#eef2ff;
    color:#4338ca;
}

.record-header-actions {
    display:flex;
    gap:10px;
    flex-wrap:wrap;
}

.record-btn {
    display:inline-flex;
    align-items:center;
    justify-content:center;

    min-height:42px;

    padding:10px 15px;

    border-radius:11px;

    text-decoration:none;

    font-size:13px;
    font-weight:800;
}

.record-btn-primary {
    background:#2563eb;
    color:#ffffff;
}

.record-btn-secondary {
    border:1px solid #dbe3ef;

    background:#ffffff;
    color:#475569;
}


/* =========================================================
   ALERTS
   ========================================================= */

.record-alert {
    padding:15px 18px;

    border:1px solid;
    border-radius:13px;

    line-height:1.5;
}

.record-alert strong {
    display:block;

    margin-bottom:3px;

    font-size:14px;
}

.record-alert span {
    font-size:13px;
}

.record-alert-warning {
    background:#fffbeb;
    border-color:#fde68a;
    color:#92400e;
}

.record-alert-danger {
    background:#fff1f2;
    border-color:#fecdd3;
    color:#9f1239;
}

.record-alert-info {
    background:#eff6ff;
    border-color:#bfdbfe;
    color:#1e40af;
}


/* =========================================================
   SUMMARY
   ========================================================= */

.record-summary-grid {
    display:grid;

    grid-template-columns:
        repeat(
            4,
            minmax(0,1fr)
        );

    gap:14px;
}

.summary-card {
    padding:18px;

    border:1px solid #e2e8f0;
    border-radius:15px;

    background:#ffffff;

    box-shadow:
        0 5px 16px
        rgba(15,23,42,.035);
}

.summary-label {
    color:#64748b;

    font-size:12px;
    font-weight:700;
}

.summary-value {
    margin-top:6px;

    color:#0f172a;

    font-size:21px;
    font-weight:900;

    line-height:1.2;
}

.summary-extra {
    margin-top:4px;

    color:#94a3b8;

    font-size:12px;
}


/* =========================================================
   GENERAL LAYOUT
   ========================================================= */

.record-main-grid {
    display:grid;

    grid-template-columns:
        repeat(
            2,
            minmax(0,1fr)
        );

    gap:18px;
}


/* =========================================================
   CARDS
   ========================================================= */

.record-card {
    overflow:hidden;

    border:1px solid #e2e8f0;
    border-radius:17px;

    background:#ffffff;

    box-shadow:
        0 5px 20px
        rgba(15,23,42,.035);
}

.record-card-header {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:14px;

    padding:18px 20px;

    border-bottom:1px solid #eef2f7;

    background:#fbfdff;
}

.record-card-kicker {
    display:block;

    margin-bottom:3px;

    color:#2563eb;

    font-size:10px;
    font-weight:900;

    text-transform:uppercase;
    letter-spacing:.08em;
}

.record-card-header h2 {
    margin:0;

    color:#0f172a;

    font-size:17px;
    font-weight:900;
}

.record-card-body {
    padding:22px;
}

.record-card-link {
    color:#2563eb;

    font-size:12px;
    font-weight:800;

    text-decoration:none;
}

.record-count {
    display:flex;
    align-items:center;
    justify-content:center;

    min-width:30px;
    height:30px;

    padding:0 8px;

    border-radius:999px;

    background:#eff6ff;
    color:#2563eb;

    font-size:12px;
    font-weight:900;
}


/* =========================================================
   INFO GRID
   ========================================================= */

.info-grid {
    display:grid;

    grid-template-columns:
        repeat(
            2,
            minmax(0,1fr)
        );

    gap:20px 24px;
}

.info-item span {
    display:block;

    margin-bottom:5px;

    color:#94a3b8;

    font-size:11px;
    font-weight:700;
}

.info-item strong {
    display:block;

    color:#1e293b;

    font-size:14px;
    font-weight:800;

    line-height:1.45;

    overflow-wrap:anywhere;
}

.mono {
    font-family:monospace;
}


/* =========================================================
   ACADEMIC
   ========================================================= */

.academic-highlight {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:16px;

    margin-bottom:18px;

    padding:15px 16px;

    border:1px solid #bfdbfe;
    border-radius:13px;

    background:#eff6ff;
}

.academic-highlight span {
    display:block;

    margin-bottom:4px;

    color:#64748b;

    font-size:11px;
}

.academic-highlight strong {
    display:block;

    color:#0f172a;

    font-size:15px;
}

.academic-badge {
    padding:5px 8px;

    border-radius:999px;

    background:#2563eb;
    color:#ffffff;

    font-size:10px;
    font-weight:900;
}

.academic-info-grid {
    margin-top:4px;
}


/* =========================================================
   CONTACT
   ========================================================= */

.contact-list {
    display:flex;
    flex-direction:column;
    gap:15px;
}

.contact-row {
    padding-bottom:14px;

    border-bottom:1px solid #eef2f7;
}

.contact-row:last-child {
    padding-bottom:0;
    border-bottom:0;
}

.contact-row span {
    display:block;

    margin-bottom:4px;

    color:#94a3b8;

    font-size:11px;
}

.contact-row strong,
.contact-row a {
    display:block;

    color:#1e293b;

    font-size:14px;
    font-weight:800;

    text-decoration:none;

    overflow-wrap:anywhere;
}

.contact-row a {
    color:#2563eb;
}


/* =========================================================
   ADDRESS
   ========================================================= */

.address-block {
    color:#475569;

    font-size:14px;
    line-height:1.75;
}

.address-main {
    display:block;

    margin-bottom:4px;

    color:#0f172a;

    font-size:15px;
}


/* =========================================================
   FAMILY
   ========================================================= */

.family-grid {
    display:grid;

    grid-template-columns:
        repeat(
            3,
            minmax(0,1fr)
        );

    gap:16px;
}

.family-person-card {
    padding:17px;

    border:1px solid #e2e8f0;
    border-radius:14px;

    background:#f8fafc;
}

.family-person-top {
    display:flex;
    align-items:center;
    gap:11px;

    margin-bottom:15px;
}

.family-person-icon {
    display:flex;
    align-items:center;
    justify-content:center;

    width:42px;
    height:42px;

    flex:0 0 42px;

    border-radius:12px;

    font-size:15px;
    font-weight:900;
}

.family-person-icon-father {
    background:#dbeafe;
    color:#1d4ed8;
}

.family-person-icon-mother {
    background:#fce7f3;
    color:#be185d;
}

.family-person-icon-guardian {
    background:#ede9fe;
    color:#6d28d9;
}

.family-person-top span {
    display:block;

    color:#94a3b8;

    font-size:10px;
    font-weight:800;

    text-transform:uppercase;
}

.family-person-top strong {
    display:block;

    margin-top:2px;

    color:#0f172a;

    font-size:14px;
}

.family-person-top small {
    display:block;

    margin-top:2px;

    color:#64748b;

    font-size:11px;
}

.family-details {
    display:flex;
    flex-direction:column;
    gap:12px;
}

.family-details span {
    display:block;

    margin-bottom:3px;

    color:#94a3b8;

    font-size:10px;
}

.family-details strong,
.family-details a {
    display:block;

    color:#334155;

    font-size:13px;
    font-weight:700;

    text-decoration:none;

    overflow-wrap:anywhere;
}

.family-details a {
    color:#2563eb;
}


/* =========================================================
   ATTENDANCE
   ========================================================= */

.attendance-kpis {
    display:grid;

    grid-template-columns:
        repeat(
            4,
            minmax(0,1fr)
        );

    gap:12px;
}

.attendance-kpi {
    padding:16px;

    border:1px solid #e2e8f0;
    border-radius:13px;

    background:#f8fafc;
}

.attendance-kpi span {
    display:block;

    margin-bottom:5px;

    color:#64748b;

    font-size:11px;
}

.attendance-kpi strong {
    color:#0f172a;

    font-size:22px;
    font-weight:900;
}

.last-attendance {
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:18px;

    margin-top:16px;

    padding:16px 18px;

    border-radius:13px;

    background:#0f172a;
    color:#ffffff;
}

.last-attendance span {
    display:block;

    margin-bottom:4px;

    color:#94a3b8;

    font-size:11px;
}

.last-attendance strong {
    display:block;

    font-size:14px;
}

.table-scroll {
    overflow-x:auto;

    margin-top:18px;

    border:1px solid #e2e8f0;
    border-radius:12px;
}

.record-table {
    width:100%;

    border-collapse:collapse;
}

.record-table th {
    padding:12px 14px;

    background:#f8fafc;

    color:#64748b;

    font-size:11px;
    text-align:left;
}

.record-table td {
    padding:12px 14px;

    border-top:1px solid #eef2f7;

    color:#334155;

    font-size:13px;
}


/* =========================================================
   JUSTIFICATIONS
   ========================================================= */

.justification-grid {
    display:grid;

    grid-template-columns:
        repeat(
            2,
            minmax(0,1fr)
        );

    gap:14px;
}

.justification-card {
    display:flex;
    gap:14px;

    padding:16px;

    border:1px solid #e2e8f0;
    border-radius:13px;

    background:#f8fafc;
}

.justification-date strong {
    color:#c2410c;

    font-size:13px;
}

.justification-type {
    display:block;

    margin-bottom:3px;

    color:#2563eb;

    font-size:10px;
    font-weight:900;

    text-transform:uppercase;
}

.justification-reason {
    display:block;

    color:#0f172a;

    font-size:14px;
}

.justification-card p {
    margin:5px 0;

    color:#64748b;

    font-size:12px;
    line-height:1.5;
}

.justification-card small {
    color:#94a3b8;

    font-size:11px;
}


/* =========================================================
   HISTORY
   ========================================================= */

.history-list {
    display:flex;
    flex-direction:column;
    gap:12px;
}

.history-item {
    display:grid;

    grid-template-columns:
        minmax(220px, .8fr)
        minmax(0, 2fr);

    gap:18px;

    padding:18px;

    border:1px solid #e2e8f0;
    border-radius:14px;

    background:#ffffff;
}

.history-item.is-current {
    border-color:#bfdbfe;
    background:#f8fbff;
}

.history-period strong {
    display:block;

    color:#0f172a;

    font-size:15px;
}

.history-period span {
    display:block;

    margin-top:4px;

    color:#64748b;

    font-size:11px;
}

.history-data {
    display:grid;

    grid-template-columns:
        repeat(
            5,
            minmax(0,1fr)
        );

    gap:12px;
}

.history-data span {
    display:block;

    margin-bottom:3px;

    color:#94a3b8;

    font-size:10px;
}

.history-data strong {
    color:#334155;

    font-size:13px;
}


/* =========================================================
   EMPTY
   ========================================================= */

.record-empty {
    padding:17px;

    border:1px dashed #cbd5e1;
    border-radius:12px;

    background:#f8fafc;

    color:#64748b;

    font-size:13px;
    line-height:1.6;
}

.record-empty strong {
    display:block;

    margin-bottom:3px;

    color:#334155;

    font-size:14px;
}

.record-empty.compact {
    padding:14px;
}


/* =========================================================
   RESPONSIVE
   ========================================================= */

@media (max-width:1100px) {

    .record-summary-grid {
        grid-template-columns:
            repeat(
                2,
                minmax(0,1fr)
            );
    }

    .family-grid {
        grid-template-columns:
            repeat(
                2,
                minmax(0,1fr)
            );
    }

    .history-data {
        grid-template-columns:
            repeat(
                3,
                minmax(0,1fr)
            );
    }
}


@media (max-width:850px) {

    .record-main-grid {
        grid-template-columns:1fr;
    }

    .attendance-kpis {
        grid-template-columns:
            repeat(
                2,
                minmax(0,1fr)
            );
    }

    .justification-grid {
        grid-template-columns:1fr;
    }

    .history-item {
        grid-template-columns:1fr;
    }
}


@media (max-width:650px) {

    .record-header {
        align-items:flex-start;
        flex-direction:column;
    }

    .record-header-main {
        align-items:flex-start;
    }

    .record-header-actions {
        width:100%;
    }

    .record-header-actions .record-btn {
        flex:1;
    }

    .record-avatar {
        width:58px;
        height:58px;

        flex-basis:58px;

        border-radius:16px;

        font-size:20px;
    }

    .record-identity h1 {
        font-size:22px;
    }

    .record-summary-grid {
        grid-template-columns:1fr;
    }

    .info-grid {
        grid-template-columns:1fr;
    }

    .family-grid {
        grid-template-columns:1fr;
    }

    .history-data {
        grid-template-columns:
            repeat(
                2,
                minmax(0,1fr)
            );
    }

    .last-attendance {
        align-items:flex-start;
        flex-direction:column;
    }
}


@media (max-width:450px) {

    .record-back {
        display:none;
    }

    .record-header-actions {
        flex-direction:column;
    }

    .record-header-actions .record-btn {
        width:100%;
    }

    .attendance-kpis {
        grid-template-columns:1fr;
    }

    .history-data {
        grid-template-columns:1fr;
    }
}

</style>

@endsection