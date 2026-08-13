@extends('layouts.admin')

@section('title', 'Configuración - SchoolBio')

@section('content')

@php
    $entryTimeValue =
        old(
            'entry_time',
            $setting->entry_time
                ? substr(
                    (string) $setting->entry_time,
                    0,
                    5
                )
                : ''
        );

    $minimumAttendanceValue =
        old(
            'minimum_attendance_percentage',
            $setting->minimum_attendance_percentage
        );

    $activeDevicePercentage =
        $devicesCount > 0
            ? round(
                (
                    $activeDevicesCount /
                    $devicesCount
                ) * 100,
                1
            )
            : 0;
@endphp


<div class="settings-page">

    {{-- =========================================================
         ENCABEZADO
         ========================================================= --}}

    <div class="settings-hero">

        <div>

            <div class="settings-eyebrow">
                SchoolBio · Administración del sistema
            </div>

            <h1 class="settings-title">
                Configuración
            </h1>

            <div class="settings-description">
                Define los datos generales, reglas de asistencia
                y parámetros operativos de SchoolBio.
            </div>

        </div>


        <div class="settings-status-card">

            <div class="settings-status-icon">
                ⚙
            </div>

            <div>

                <span>
                    Escuela activa
                </span>

                <strong>
                    {{ $school->name }}
                </strong>

            </div>

        </div>

    </div>


    {{-- =========================================================
         MENSAJES DE VALIDACIÓN
         ========================================================= --}}

    @if($errors->any())

        <div class="settings-alert settings-alert-error">

            <div class="settings-alert-icon">
                !
            </div>

            <div>

                <strong>
                    Revisa la configuración
                </strong>

                <ul>
                    @foreach($errors->all() as $error)
                        <li>
                            {{ $error }}
                        </li>
                    @endforeach
                </ul>

            </div>

        </div>

    @endif


    {{-- =========================================================
         LAYOUT PRINCIPAL
         ========================================================= --}}

    <div class="settings-layout">

        {{-- NAVEGACIÓN --}}

        <aside class="settings-sidebar">

            <div class="settings-sidebar-title">
                Configuración
            </div>


            <button
                type="button"
                class="
                    settings-nav-item
                    is-active
                "
                data-settings-section="general"
            >

                <span class="settings-nav-icon">
                    ◫
                </span>

                <span>

                    <strong>
                        General
                    </strong>

                    <small>
                        Escuela y zona horaria
                    </small>

                </span>

            </button>


            <button
                type="button"
                class="settings-nav-item"
                data-settings-section="attendance"
            >

                <span class="settings-nav-icon">
                    ✓
                </span>

                <span>

                    <strong>
                        Asistencia
                    </strong>

                    <small>
                        Horarios y tolerancias
                    </small>

                </span>

            </button>


            <button
                type="button"
                class="settings-nav-item"
                data-settings-section="devices"
            >

                <span class="settings-nav-icon">
                    ▣
                </span>

                <span>

                    <strong>
                        Dispositivos
                    </strong>

                    <small>
                        Conectividad operativa
                    </small>

                </span>

            </button>


            <button
                type="button"
                class="settings-nav-item"
                data-settings-section="system"
            >

                <span class="settings-nav-icon">
                    ◉
                </span>

                <span>

                    <strong>
                        Sistema
                    </strong>

                    <small>
                        Estado y estadísticas
                    </small>

                </span>

            </button>


            <div class="settings-sidebar-footer">

                <span>
                    Periodo activo
                </span>

                <strong>
                    {{
                        $activePeriod?->name
                        ??
                        'Sin periodo activo'
                    }}
                </strong>

            </div>

        </aside>


        {{-- CONTENIDO --}}

        <div class="settings-content">

            <form
                method="POST"
                action="{{ route(
                    'admin.settings.update'
                ) }}"
                id="settings-form"
            >

                @csrf
                @method('PUT')


                {{-- =================================================
                     GENERAL
                     ================================================= --}}

                <section
                    class="
                        settings-section
                        is-active
                    "
                    data-settings-panel="general"
                >

                    <div class="settings-section-header">

                        <div>

                            <div class="settings-section-kicker">
                                Identidad
                            </div>

                            <h2>
                                Configuración general
                            </h2>

                            <p>
                                Información principal de la escuela
                                y parámetros regionales del sistema.
                            </p>

                        </div>

                    </div>


                    <div class="settings-form-grid">

                        <div
                            class="
                                settings-field
                                settings-field-wide
                            "
                        >

                            <label for="school_name">
                                Nombre de la escuela
                            </label>

                            <input
                                type="text"
                                id="school_name"
                                name="school_name"
                                class="settings-control"
                                value="{{ old(
                                    'school_name',
                                    $school->name
                                ) }}"
                                maxlength="150"
                                required
                            >

                            <small>
                                Nombre que identifica a la institución
                                dentro de SchoolBio.
                            </small>

                        </div>


                        <div class="settings-field">

                            <label for="school_code">
                                Código de la escuela
                            </label>

                            <input
                                type="text"
                                id="school_code"
                                name="school_code"
                                class="settings-control"
                                value="{{ old(
                                    'school_code',
                                    $school->code
                                ) }}"
                                maxlength="50"
                                required
                            >

                            <small>
                                Identificador único de la institución.
                            </small>

                        </div>


                        <div class="settings-field">

                            <label for="timezone">
                                Zona horaria
                            </label>

                            <select
                                id="timezone"
                                name="timezone"
                                class="settings-control"
                                required
                            >

                                @foreach(
                                    $timezones
                                    as $value => $label
                                )

                                    <option
                                        value="{{ $value }}"
                                        @selected(
                                            old(
                                                'timezone',
                                                $setting->timezone
                                            )
                                            ===
                                            $value
                                        )
                                    >
                                        {{ $label }}
                                    </option>

                                @endforeach

                            </select>

                            <small>
                                Se utiliza para interpretar horarios
                                y registros del sistema.
                            </small>

                        </div>

                    </div>


                    <div class="settings-info-strip">

                        <div class="settings-info-icon">
                            i
                        </div>

                        <div>

                            <strong>
                                Periodo académico
                            </strong>

                            <span>
                                El periodo activo se administra desde
                                el módulo de Periodos académicos.
                            </span>

                        </div>


                        <div class="settings-info-value">
                            {{
                                $activePeriod?->name
                                ??
                                'Sin periodo activo'
                            }}
                        </div>

                    </div>

                </section>


                {{-- =================================================
                     ASISTENCIA
                     ================================================= --}}

                <section
                    class="settings-section"
                    data-settings-panel="attendance"
                >

                    <div class="settings-section-header">

                        <div>

                            <div class="settings-section-kicker">
                                Reglas operativas
                            </div>

                            <h2>
                                Configuración de asistencia
                            </h2>

                            <p>
                                Define el horario de entrada,
                                tolerancias y criterios generales
                                para el control diario.
                            </p>

                        </div>

                    </div>


                    <div class="settings-form-grid">

                        <div class="settings-field">

                            <label for="entry_time">
                                Hora habitual de entrada
                            </label>

                            <input
                                type="time"
                                id="entry_time"
                                name="entry_time"
                                class="settings-control"
                                value="{{ $entryTimeValue }}"
                            >

                            <small>
                                Horario base para evaluar llegadas
                                y retardos.
                            </small>

                        </div>


                        <div class="settings-field">

                            <label
                                for="late_tolerance_minutes"
                            >
                                Tolerancia para retardo
                            </label>

                            <div class="settings-input-suffix">

                                <input
                                    type="number"
                                    id="late_tolerance_minutes"
                                    name="late_tolerance_minutes"
                                    class="settings-control"
                                    value="{{ old(
                                        'late_tolerance_minutes',
                                        $setting
                                            ->late_tolerance_minutes
                                    ) }}"
                                    min="0"
                                    max="180"
                                    required
                                >

                                <span>
                                    min
                                </span>

                            </div>

                            <small>
                                Minutos adicionales permitidos
                                después de la hora de entrada.
                            </small>

                        </div>


                        <div class="settings-field">

                            <label
                                for="minimum_attendance_percentage"
                            >
                                Asistencia mínima esperada
                            </label>

                            <div class="settings-input-suffix">

                                <input
                                    type="number"
                                    id="minimum_attendance_percentage"
                                    name="minimum_attendance_percentage"
                                    class="settings-control"
                                    value="{{ $minimumAttendanceValue }}"
                                    min="0"
                                    max="100"
                                    step="0.01"
                                    required
                                >

                                <span>
                                    %
                                </span>

                            </div>

                            <small>
                                Umbral institucional para alertas
                                y análisis de asistencia.
                            </small>

                        </div>


                        <div class="settings-field">

                            <label>
                                Regla de asistencia diaria
                            </label>

                            <div class="settings-readonly-box">

                                <div class="settings-readonly-icon">
                                    ✓
                                </div>

                                <div>

                                    <strong>
                                        Primer marcaje del día
                                    </strong>

                                    <span>
                                        Cada alumno cuenta una sola vez
                                        como presente por día.
                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>


                    <div class="settings-policy-grid">

                        <div class="settings-policy-card">

                            <div class="settings-policy-icon">
                                ◉
                            </div>

                            <div>

                                <strong>
                                    Auditoría biométrica completa
                                </strong>

                                <span>
                                    Todos los marcajes recibidos
                                    permanecen almacenados aunque
                                    solo el primero cuente como asistencia.
                                </span>

                            </div>

                            <span class="settings-policy-state">
                                Activa
                            </span>

                        </div>


                        <div class="settings-policy-card">

                            <div class="settings-policy-icon">
                                ◫
                            </div>

                            <div>

                                <strong>
                                    Calendario académico
                                </strong>

                                <span>
                                    Los días de clase, festivos,
                                    vacaciones y suspensiones
                                    se administran por periodo.
                                </span>

                            </div>

                            @if($activePeriod)

                                <a
                                    href="{{ route(
                                        'admin.calendar.edit',
                                        $activePeriod
                                    ) }}"
                                    class="settings-policy-link"
                                >
                                    Configurar
                                </a>

                            @else

                                <span
                                    class="
                                        settings-policy-state
                                        is-muted
                                    "
                                >
                                    Sin periodo
                                </span>

                            @endif

                        </div>

                    </div>

                </section>


                {{-- =================================================
                     DISPOSITIVOS
                     ================================================= --}}

                <section
                    class="settings-section"
                    data-settings-panel="devices"
                >

                    <div class="settings-section-header">

                        <div>

                            <div class="settings-section-kicker">
                                SchoolBio Connect
                            </div>

                            <h2>
                                Dispositivos y credenciales
                            </h2>

                            <p>
                                Administra los equipos autorizados,
                                su conectividad y las credenciales
                                individuales de acceso a SchoolBio.
                            </p>

                        </div>


                        <button
                            type="button"
                            class="
                                btn
                                btn-primary
                            "
                            id="open-register-device"
                        >
                            + Registrar dispositivo
                        </button>

                    </div>


                    {{-- CONFIGURACIÓN DE CONECTIVIDAD --}}

                    <div class="device-settings-strip">

                        <div class="settings-field">

                            <label
                                for="device_offline_minutes"
                            >
                                Tiempo para considerar
                                un dispositivo sin conexión
                            </label>

                            <div class="settings-input-suffix">

                                <input
                                    type="number"
                                    id="device_offline_minutes"
                                    name="device_offline_minutes"
                                    class="settings-control"
                                    value="{{ old(
                                        'device_offline_minutes',
                                        $setting
                                            ->device_offline_minutes
                                    ) }}"
                                    min="1"
                                    max="1440"
                                    required
                                >

                                <span>
                                    min
                                </span>

                            </div>

                            <small>
                                Si un equipo no reporta actividad
                                durante este tiempo, SchoolBio lo
                                mostrará como desconectado.
                            </small>

                        </div>


                        <div class="device-settings-help">

                            <div class="device-settings-help-icon">
                                i
                            </div>

                            <div>

                                <strong>
                                    Un token por dispositivo
                                </strong>

                                <span>
                                    Cada SchoolBio Connect utiliza
                                    una credencial independiente.
                                    Regenerar un token no afecta
                                    a los demás equipos.
                                </span>

                            </div>

                        </div>

                    </div>


                    {{-- MÉTRICAS --}}

                    <div class="settings-metrics-grid">

                        <div class="settings-metric">

                            <span>
                                Registrados
                            </span>

                            <strong>
                                {{
                                    number_format(
                                        $devicesCount
                                    )
                                }}
                            </strong>

                        </div>


                        <div class="settings-metric">

                            <span>
                                Autorizados
                            </span>

                            <strong>
                                {{
                                    number_format(
                                        $activeDevicesCount
                                    )
                                }}
                            </strong>

                        </div>


                        <div class="settings-metric">

                            <span>
                                En línea
                            </span>

                            <strong>
                                {{
                                    number_format(
                                        $onlineDevicesCount
                                    )
                                }}
                            </strong>

                        </div>


                        <div class="settings-metric">

                            <span>
                                Última conexión
                            </span>

                            <strong class="settings-metric-small">

                                @if(
                                    $lastDeviceSeen?->last_seen_at
                                )

                                    {{
                                        $lastDeviceSeen
                                            ->last_seen_at
                                            ->format(
                                                'd/m/Y H:i'
                                            )
                                    }}

                                @else

                                    Sin registro

                                @endif

                            </strong>

                        </div>

                    </div>


                    {{-- LISTADO MULTIDISPOSITIVO --}}

                    <div class="device-manager">

                        <div class="device-manager-header">

                            <div>

                                <strong>
                                    SchoolBio Connect
                                </strong>

                                <span>
                                    {{
                                        number_format(
                                            $devicesCount
                                        )
                                    }}
                                    {{
                                        $devicesCount === 1
                                            ? 'dispositivo registrado'
                                            : 'dispositivos registrados'
                                    }}
                                </span>

                            </div>


                            <a
                                href="{{ route(
                                    'admin.devices.index'
                                ) }}"
                                class="settings-policy-link"
                            >
                                Vista avanzada →
                            </a>

                        </div>


                        @forelse($devices as $device)

                            <article
                                class="
                                    device-card
                                    {{
                                        !$device->active
                                            ? 'is-disabled'
                                            : ''
                                    }}
                                "
                            >

                                <div class="device-card-main">

                                    <div
                                        class="
                                            device-card-icon
                                            device-status-{{
                                                $device
                                                    ->admin_connection_status
                                            }}
                                        "
                                    >
                                        ▣
                                    </div>


                                    <div class="device-card-identity">

                                        <div class="device-card-title-line">

                                            <strong>
                                                {{ $device->name }}
                                            </strong>


                                            @if(!$device->active)

                                                <span
                                                    class="
                                                        device-state-badge
                                                        is-disabled
                                                    "
                                                >
                                                    Desactivado
                                                </span>

                                            @elseif(
                                                $device
                                                    ->admin_connection_status
                                                ===
                                                'online'
                                            )

                                                <span
                                                    class="
                                                        device-state-badge
                                                        is-online
                                                    "
                                                >
                                                    En línea
                                                </span>

                                            @elseif(
                                                $device
                                                    ->admin_connection_status
                                                ===
                                                'recent'
                                            )

                                                <span
                                                    class="
                                                        device-state-badge
                                                        is-recent
                                                    "
                                                >
                                                    Conexión reciente
                                                </span>

                                            @elseif(
                                                $device
                                                    ->admin_connection_status
                                                ===
                                                'offline'
                                            )

                                                <span
                                                    class="
                                                        device-state-badge
                                                        is-offline
                                                    "
                                                >
                                                    Sin conexión
                                                </span>

                                            @else

                                                <span
                                                    class="
                                                        device-state-badge
                                                        is-never
                                                    "
                                                >
                                                    Nunca conectado
                                                </span>

                                            @endif

                                        </div>


                                        <div class="device-card-code">
                                            {{
                                                $device
                                                    ->device_code
                                            }}
                                        </div>


                                        <div class="device-card-details">

                                            <span>

                                                Última conexión:

                                                <strong>

                                                    @if(
                                                        $device
                                                            ->last_seen_at
                                                    )

                                                        {{
                                                            $device
                                                                ->last_seen_at
                                                                ->format(
                                                                    'd/m/Y H:i'
                                                                )
                                                        }}

                                                    @else

                                                        Sin conexión registrada

                                                    @endif

                                                </strong>

                                            </span>


                                            <span>

                                                Versión:

                                                <strong>
                                                    {{
                                                        $device
                                                            ->app_version
                                                        ??
                                                        '—'
                                                    }}
                                                </strong>

                                            </span>


                                            <span>

                                                IP:

                                                <strong>
                                                    {{
                                                        $device
                                                            ->ip_address
                                                        ??
                                                        '—'
                                                    }}
                                                </strong>

                                            </span>

                                        </div>

                                    </div>

                                </div>


                                <div class="device-token-state">

                                    <span>
                                        Credencial
                                    </span>


                                    @if(
                                        $device
                                            ->admin_has_token
                                    )

                                        <strong class="has-token">
                                            ● Token configurado
                                        </strong>

                                        <small>
                                            El valor original no puede
                                            volver a visualizarse.
                                        </small>

                                    @else

                                        <strong class="no-token">
                                            ○ Sin token
                                        </strong>

                                        <small>
                                            Genera una credencial antes
                                            de configurar SchoolBio Desktop.
                                        </small>

                                    @endif

                                </div>


                                <div class="device-card-actions">

                                    <button
                                        type="submit"
                                        form="device-token-form-{{
                                            $device->id
                                        }}"
                                        class="
                                            btn
                                            {{
                                                $device
                                                    ->admin_has_token
                                                    ? 'btn-secondary'
                                                    : 'btn-primary'
                                            }}
                                            device-token-button
                                        "
                                        data-device-name="{{
                                            $device->name
                                        }}"
                                        data-has-token="{{
                                            $device
                                                ->admin_has_token
                                                ? '1'
                                                : '0'
                                        }}"
                                    >
                                        {{
                                            $device
                                                ->admin_has_token
                                                ? 'Regenerar token'
                                                : 'Generar token'
                                        }}
                                    </button>


                                    <button
                                        type="submit"
                                        form="device-status-form-{{
                                            $device->id
                                        }}"
                                        class="
                                            btn
                                            {{
                                                $device->active
                                                    ? 'btn-secondary'
                                                    : 'btn-primary'
                                            }}
                                            device-status-button
                                        "
                                        data-device-name="{{
                                            $device->name
                                        }}"
                                        data-current-status="{{
                                            $device->active
                                                ? 'active'
                                                : 'inactive'
                                        }}"
                                    >
                                        {{
                                            $device->active
                                                ? 'Desactivar'
                                                : 'Activar'
                                        }}
                                    </button>

                                </div>

                            </article>

                        @empty

                            <div class="device-manager-empty">

                                <div class="device-manager-empty-icon">
                                    ▣
                                </div>

                                <strong>
                                    Todavía no hay dispositivos registrados.
                                </strong>

                                <span>
                                    Registra el primer SchoolBio Connect
                                    y genera su token de acceso.
                                </span>

                                <button
                                    type="button"
                                    class="btn btn-primary"
                                    data-open-register-device
                                >
                                    + Registrar primer dispositivo
                                </button>

                            </div>

                        @endforelse

                    </div>

                </section>


                {{-- =================================================
                     SISTEMA
                     ================================================= --}}

                <section
                    class="settings-section"
                    data-settings-panel="system"
                >

                    <div class="settings-section-header">

                        <div>

                            <div class="settings-section-kicker">
                                Diagnóstico
                            </div>

                            <h2>
                                Estado del sistema
                            </h2>

                            <p>
                                Información operativa y volumen
                                actual de datos en SchoolBio.
                            </p>

                        </div>

                    </div>


                    <div class="settings-health-card">

                        <div class="settings-health-status">

                            <span class="settings-health-dot"></span>

                            <div>

                                <strong>
                                    SchoolBio operativo
                                </strong>

                                <span>
                                    API y panel administrativo disponibles.
                                </span>

                            </div>

                        </div>


                        <span class="settings-health-badge">
                            Operativo
                        </span>

                    </div>


                    <div class="settings-metrics-grid">

                        <div class="settings-metric">

                            <span>
                                Alumnos activos
                            </span>

                            <strong>
                                {{
                                    number_format(
                                        $studentsCount
                                    )
                                }}
                            </strong>

                        </div>


                        <div class="settings-metric">

                            <span>
                                Grupos activos
                            </span>

                            <strong>
                                {{
                                    number_format(
                                        $groupsCount
                                    )
                                }}
                            </strong>

                        </div>


                        <div class="settings-metric">

                            <span>
                                Inscripciones
                            </span>

                            <strong>
                                {{
                                    number_format(
                                        $enrollmentsCount
                                    )
                                }}
                            </strong>

                        </div>


                        <div class="settings-metric">

                            <span>
                                Marcajes biométricos
                            </span>

                            <strong>
                                {{
                                    number_format(
                                        $attendanceCount
                                    )
                                }}
                            </strong>

                        </div>

                    </div>


                    <div class="settings-system-list">

                        <div class="settings-system-row">

                            <span>
                                Última asistencia recibida
                            </span>

                            <strong>

                                @if($lastAttendance)

                                    {{
                                        $lastAttendance
                                            ->registered_at
                                            ->format(
                                                'd/m/Y H:i:s'
                                            )
                                    }}

                                @else

                                    Sin registros

                                @endif

                            </strong>

                        </div>


                        <div class="settings-system-row">

                            <span>
                                Modo de captura
                            </span>

                            <strong>
                                Biométrico
                            </strong>

                        </div>


                        <div class="settings-system-row">

                            <span>
                                Regla diaria
                            </span>

                            <strong>
                                Primer marcaje del día
                            </strong>

                        </div>


                        <div class="settings-system-row">

                            <span>
                                Conservación de marcajes
                            </span>

                            <strong>
                                Completa
                            </strong>

                        </div>

                    </div>

                </section>


                {{-- =================================================
                     BARRA DE GUARDADO
                     ================================================= --}}

                <div class="settings-save-bar">

                    <div>

                        <strong>
                            Configuración de SchoolBio
                        </strong>

                        <span>
                            Los cambios se aplicarán a la escuela activa.
                        </span>

                    </div>


                    <button
                        type="submit"
                        class="
                            btn
                            btn-primary
                            settings-save-button
                        "
                        id="settings-save-button"
                    >
                        Guardar configuración
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>




{{-- =============================================================
     FORMULARIOS INDEPENDIENTES DE DISPOSITIVOS
     ============================================================= --}}

@foreach($devices as $device)

    <form
        id="device-token-form-{{ $device->id }}"
        method="POST"
        action="{{ route(
            'admin.devices.generate-token',
            $device
        ) }}"
        class="hidden-device-form"
    >
        @csrf
    </form>


    <form
        id="device-status-form-{{ $device->id }}"
        method="POST"
        action="{{ route(
            'admin.devices.toggle-status',
            $device
        ) }}"
        class="hidden-device-form"
    >
        @csrf
        @method('PATCH')
    </form>

@endforeach


{{-- =============================================================
     MODAL: REGISTRAR DISPOSITIVO
     ============================================================= --}}

<div
    class="settings-modal-backdrop"
    id="register-device-modal"
    aria-hidden="true"
>

    <div
        class="settings-modal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="register-device-title"
    >

        <form
            method="POST"
            action="{{ route(
                'admin.devices.store'
            ) }}"
            id="register-device-form"
        >

            @csrf


            <div class="settings-modal-header">

                <div>

                    <span>
                        SchoolBio Connect
                    </span>

                    <h3 id="register-device-title">
                        Registrar dispositivo
                    </h3>

                    <p>
                        Agrega un nuevo equipo autorizado
                        para esta escuela.
                    </p>

                </div>


                <button
                    type="button"
                    class="settings-modal-close"
                    data-close-register-device
                    aria-label="Cerrar"
                >
                    ×
                </button>

            </div>


            <div class="settings-modal-body">

                <div class="settings-modal-field">

                    <label for="device_name">
                        Nombre del dispositivo
                    </label>

                    <input
                        type="text"
                        id="device_name"
                        name="name"
                        class="settings-control"
                        value="{{ old('name') }}"
                        placeholder="Ej. Entrada principal"
                        maxlength="120"
                        required
                    >

                    <small>
                        Utiliza un nombre que permita identificar
                        físicamente dónde se encuentra el equipo.
                    </small>

                    @error('name')

                        <div class="settings-modal-error">
                            {{ $message }}
                        </div>

                    @enderror

                </div>


                <div class="settings-modal-field">

                    <label for="device_code">
                        Código del dispositivo
                    </label>

                    <input
                        type="text"
                        id="device_code"
                        name="device_code"
                        class="settings-control"
                        value="{{ old('device_code') }}"
                        placeholder="Ej. SB-ENTRADA-01"
                        maxlength="100"
                        required
                    >

                    <small>
                        El código identifica de forma única
                        al SchoolBio Connect.
                    </small>

                    @error('device_code')

                        <div class="settings-modal-error">
                            {{ $message }}
                        </div>

                    @enderror

                </div>


                <div class="settings-modal-note">

                    <div>
                        i
                    </div>

                    <span>
                        Después de registrar el dispositivo podrás
                        generar su token individual de acceso.
                    </span>

                </div>

            </div>


            <div class="settings-modal-footer">

                <button
                    type="button"
                    class="btn btn-secondary"
                    data-close-register-device
                >
                    Cancelar
                </button>


                <button
                    type="submit"
                    class="btn btn-primary"
                    id="register-device-submit"
                >
                    Registrar dispositivo
                </button>

            </div>

        </form>

    </div>

</div>


{{-- =============================================================
     MODAL: TOKEN GENERADO - SOLO UNA VEZ
     ============================================================= --}}

@if(session('generated_device_token'))

    @php
        $generatedToken =
            session('generated_device_token');
    @endphp

    <div
        class="
            settings-modal-backdrop
            token-modal-backdrop
        "
        id="generated-token-modal"
        aria-hidden="true"
    >

        <div
            class="
                settings-modal
                token-modal
            "
            role="dialog"
            aria-modal="true"
            aria-labelledby="generated-token-title"
        >

            <div class="settings-modal-header">

                <div>

                    <span>
                        Credencial generada
                    </span>

                    <h3 id="generated-token-title">
                        {{
                            $generatedToken[
                                'device_name'
                            ]
                        }}
                    </h3>

                    <p>
                        Código:
                        <strong>
                            {{
                                $generatedToken[
                                    'device_code'
                                ]
                            }}
                        </strong>
                    </p>

                </div>

            </div>


            <div class="settings-modal-body">

                <div class="token-warning">

                    <div class="token-warning-icon">
                        !
                    </div>

                    <div>

                        <strong>
                            Este token se mostrará una sola vez
                        </strong>

                        <span>
                            Cópialo y guárdalo en SchoolBio Desktop
                            antes de cerrar esta ventana.
                            El servidor conservará únicamente su hash.
                        </span>

                    </div>

                </div>


                <div class="token-value-wrap">

                    <div
                        class="token-value"
                        id="generated-token-value"
                    >{{
                        $generatedToken[
                            'token'
                        ]
                    }}</div>


                    <button
                        type="button"
                        class="
                            btn
                            btn-primary
                            token-copy-button
                        "
                        id="copy-generated-token"
                    >
                        Copiar token
                    </button>

                </div>


                <div
                    class="token-copy-result"
                    id="token-copy-result"
                    aria-live="polite"
                ></div>

            </div>


            <div class="settings-modal-footer">

                <button
                    type="button"
                    class="btn btn-primary"
                    id="close-generated-token"
                >
                    Ya lo guardé
                </button>

            </div>

        </div>

    </div>

@endif


<style>
.settings-page {
    display:grid;
    gap:22px;
}

.settings-hero {
    display:flex;
    align-items:flex-end;
    justify-content:space-between;
    gap:24px;
    padding:4px 2px 0;
}

.settings-eyebrow {
    margin-bottom:6px;
    font-size:10px;
    font-weight:900;
    letter-spacing:.11em;
    text-transform:uppercase;
    color:#2563eb;
}

.settings-title {
    margin:0;
    font-size:34px;
    line-height:1.1;
    font-weight:950;
    letter-spacing:-.04em;
    color:#0f172a;
}

.settings-description {
    margin-top:8px;
    max-width:680px;
    font-size:14px;
    line-height:1.6;
    color:#64748b;
}

.settings-status-card {
    min-width:260px;
    display:flex;
    align-items:center;
    gap:12px;
    padding:13px 16px;
    border:1px solid #dbe3ef;
    border-radius:15px;
    background:#ffffff;
    box-shadow:
        0 8px 24px rgba(15,23,42,.04);
}

.settings-status-icon {
    width:38px;
    height:38px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:11px;
    background:#eff6ff;
    color:#2563eb;
    font-size:17px;
    font-weight:900;
}

.settings-status-card span {
    display:block;
    font-size:9px;
    font-weight:900;
    letter-spacing:.08em;
    text-transform:uppercase;
    color:#64748b;
}

.settings-status-card strong {
    display:block;
    margin-top:4px;
    font-size:14px;
    color:#0f172a;
}

.settings-alert {
    display:flex;
    align-items:flex-start;
    gap:12px;
    padding:14px 16px;
    border-radius:14px;
}

.settings-alert-error {
    border:1px solid #fecaca;
    background:#fef2f2;
    color:#991b1b;
}

.settings-alert-icon {
    width:30px;
    height:30px;
    flex:0 0 30px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:9px;
    background:#fee2e2;
    font-weight:900;
}

.settings-alert strong {
    display:block;
    font-size:12px;
}

.settings-alert ul {
    margin:6px 0 0 18px;
    padding:0;
    font-size:11px;
    line-height:1.6;
}

.settings-layout {
    display:grid;
    grid-template-columns:
        245px minmax(0,1fr);
    gap:18px;
    align-items:start;
}

.settings-sidebar {
    position:sticky;
    top:18px;
    overflow:hidden;
    border:1px solid #e2e8f0;
    border-radius:18px;
    background:#ffffff;
    box-shadow:
        0 10px 32px rgba(15,23,42,.045);
}

.settings-sidebar-title {
    padding:18px 18px 12px;
    font-size:10px;
    font-weight:900;
    letter-spacing:.08em;
    text-transform:uppercase;
    color:#94a3b8;
}

.settings-nav-item {
    width:100%;
    display:flex;
    align-items:center;
    gap:11px;
    padding:12px 16px;
    border:0;
    border-left:3px solid transparent;
    background:transparent;
    text-align:left;
    cursor:pointer;
    transition:
        background .15s ease,
        border-color .15s ease;
}

.settings-nav-item:hover {
    background:#f8fafc;
}

.settings-nav-item.is-active {
    border-left-color:#2563eb;
    background:#eff6ff;
}

.settings-nav-icon {
    width:32px;
    height:32px;
    flex:0 0 32px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:9px;
    background:#f8fafc;
    color:#64748b;
    font-size:13px;
    font-weight:900;
}

.settings-nav-item.is-active
.settings-nav-icon {
    background:#dbeafe;
    color:#2563eb;
}

.settings-nav-item strong {
    display:block;
    font-size:11px;
    color:#0f172a;
}

.settings-nav-item small {
    display:block;
    margin-top:2px;
    font-size:9px;
    color:#94a3b8;
}

.settings-sidebar-footer {
    margin-top:8px;
    padding:14px 16px;
    border-top:1px solid #eef2f7;
    background:#f8fafc;
}

.settings-sidebar-footer span {
    display:block;
    font-size:8px;
    font-weight:900;
    letter-spacing:.07em;
    text-transform:uppercase;
    color:#94a3b8;
}

.settings-sidebar-footer strong {
    display:block;
    margin-top:4px;
    font-size:10px;
    color:#475569;
}

.settings-content {
    min-width:0;
}

.settings-content form {
    display:grid;
    gap:18px;
}

.settings-section {
    display:none;
    overflow:hidden;
    border:1px solid #e2e8f0;
    border-radius:18px;
    background:#ffffff;
    box-shadow:
        0 10px 32px rgba(15,23,42,.045);
}

.settings-section.is-active {
    display:block;
}

.settings-section-header {
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    gap:20px;
    padding:22px 24px 18px;
    border-bottom:1px solid #eef2f7;
}

.settings-section-kicker {
    margin-bottom:4px;
    font-size:9px;
    font-weight:900;
    letter-spacing:.08em;
    text-transform:uppercase;
    color:#2563eb;
}

.settings-section-header h2 {
    margin:0;
    font-size:19px;
    font-weight:950;
    letter-spacing:-.02em;
    color:#0f172a;
}

.settings-section-header p {
    margin:6px 0 0;
    max-width:680px;
    font-size:11px;
    line-height:1.55;
    color:#64748b;
}

.settings-form-grid {
    display:grid;
    grid-template-columns:
        repeat(
            2,
            minmax(0,1fr)
        );
    gap:18px;
    padding:22px 24px;
}

.settings-field-wide {
    grid-column:1 / -1;
}

.settings-field label {
    display:block;
    margin-bottom:7px;
    font-size:10px;
    font-weight:900;
    color:#334155;
}

.settings-control {
    width:100%;
    min-height:43px;
    box-sizing:border-box;
    padding:0 12px;
    border:1px solid #dbe3ef;
    border-radius:11px;
    background:#ffffff;
    color:#0f172a;
    font-size:12px;
    outline:none;
    transition:
        border-color .15s ease,
        box-shadow .15s ease;
}

.settings-control:focus {
    border-color:#60a5fa;
    box-shadow:
        0 0 0 3px rgba(37,99,235,.08);
}

.settings-field small {
    display:block;
    margin-top:6px;
    font-size:9px;
    line-height:1.45;
    color:#94a3b8;
}

.settings-input-suffix {
    position:relative;
}

.settings-input-suffix
.settings-control {
    padding-right:52px;
}

.settings-input-suffix span {
    position:absolute;
    top:50%;
    right:12px;
    transform:translateY(-50%);
    padding-left:10px;
    border-left:1px solid #e2e8f0;
    font-size:9px;
    font-weight:800;
    color:#64748b;
}

.settings-readonly-box {
    min-height:43px;
    display:flex;
    align-items:center;
    gap:10px;
    padding:10px 12px;
    border:1px solid #dbe3ef;
    border-radius:11px;
    background:#f8fafc;
}

.settings-readonly-icon {
    width:28px;
    height:28px;
    flex:0 0 28px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:8px;
    background:#dcfce7;
    color:#047857;
    font-size:11px;
    font-weight:900;
}

.settings-readonly-box strong {
    display:block;
    font-size:10px;
    color:#0f172a;
}

.settings-readonly-box span {
    display:block;
    margin-top:2px;
    font-size:9px;
    color:#64748b;
}

.settings-info-strip {
    display:grid;
    grid-template-columns:
        34px minmax(0,1fr) auto;
    align-items:center;
    gap:12px;
    margin:0 24px 22px;
    padding:13px 14px;
    border:1px solid #dbeafe;
    border-radius:12px;
    background:#eff6ff;
}

.settings-info-icon {
    width:30px;
    height:30px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:9px;
    background:#dbeafe;
    color:#2563eb;
    font-size:11px;
    font-weight:900;
}

.settings-info-strip strong {
    display:block;
    font-size:10px;
    color:#1e3a8a;
}

.settings-info-strip span {
    display:block;
    margin-top:2px;
    font-size:9px;
    color:#3b82f6;
}

.settings-info-value {
    padding:7px 10px;
    border-radius:999px;
    background:#ffffff;
    color:#1e40af;
    font-size:9px;
    font-weight:900;
    white-space:nowrap;
}

.settings-policy-grid {
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:14px;
    padding:0 24px 22px;
}

.settings-policy-card {
    display:grid;
    grid-template-columns:
        34px minmax(0,1fr) auto;
    align-items:center;
    gap:11px;
    padding:14px;
    border:1px solid #e2e8f0;
    border-radius:13px;
    background:#ffffff;
}

.settings-policy-icon {
    width:32px;
    height:32px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:9px;
    background:#f8fafc;
    color:#475569;
    font-size:11px;
    font-weight:900;
}

.settings-policy-card strong {
    display:block;
    font-size:10px;
    color:#0f172a;
}

.settings-policy-card span {
    display:block;
    margin-top:3px;
    font-size:9px;
    line-height:1.4;
    color:#64748b;
}

.settings-policy-state {
    padding:6px 8px;
    border-radius:999px;
    background:#ecfdf5;
    color:#047857 !important;
    font-size:8px !important;
    font-weight:900;
    text-transform:uppercase;
}

.settings-policy-state.is-muted {
    background:#f1f5f9;
    color:#64748b !important;
}

.settings-policy-link {
    padding:7px 9px;
    border-radius:9px;
    background:#eff6ff;
    color:#2563eb;
    font-size:9px;
    font-weight:900;
    text-decoration:none;
}

.settings-metrics-grid {
    display:grid;
    grid-template-columns:
        repeat(
            4,
            minmax(0,1fr)
        );
    gap:12px;
    padding:0 24px 22px;
}

.settings-metric {
    min-height:100px;
    padding:15px;
    border:1px solid #e2e8f0;
    border-radius:13px;
    background:#f8fafc;
}

.settings-metric span {
    display:block;
    font-size:8px;
    font-weight:900;
    letter-spacing:.06em;
    text-transform:uppercase;
    color:#94a3b8;
}

.settings-metric strong {
    display:block;
    margin-top:8px;
    font-size:21px;
    font-weight:950;
    color:#0f172a;
}

.settings-metric
.settings-metric-small {
    font-size:11px;
    line-height:1.45;
}

.settings-section-action {
    padding:0 24px 22px;
}

.settings-health-card {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:18px;
    margin:22px 24px;
    padding:15px 16px;
    border:1px solid #bbf7d0;
    border-radius:13px;
    background:#f0fdf4;
}

.settings-health-status {
    display:flex;
    align-items:center;
    gap:10px;
}

.settings-health-dot {
    width:10px;
    height:10px;
    border-radius:50%;
    background:#22c55e;
    box-shadow:
        0 0 0 5px rgba(34,197,94,.1);
}

.settings-health-status strong {
    display:block;
    font-size:11px;
    color:#166534;
}

.settings-health-status span {
    display:block;
    margin-top:3px;
    font-size:9px;
    color:#15803d;
}

.settings-health-badge {
    padding:6px 9px;
    border-radius:999px;
    background:#dcfce7;
    color:#166534;
    font-size:8px;
    font-weight:900;
    text-transform:uppercase;
}

.settings-system-list {
    display:grid;
    margin:0 24px 22px;
    border:1px solid #e2e8f0;
    border-radius:13px;
    overflow:hidden;
}

.settings-system-row {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:18px;
    padding:13px 15px;
    border-bottom:1px solid #eef2f7;
}

.settings-system-row:last-child {
    border-bottom:none;
}

.settings-system-row span {
    font-size:10px;
    color:#64748b;
}

.settings-system-row strong {
    font-size:10px;
    color:#0f172a;
    text-align:right;
}

.settings-save-bar {
    position:sticky;
    bottom:14px;
    z-index:20;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:18px;
    padding:14px 16px;
    border:1px solid #dbe3ef;
    border-radius:15px;
    background:
        rgba(255,255,255,.96);
    box-shadow:
        0 14px 40px rgba(15,23,42,.12);
    backdrop-filter:
        blur(10px);
}

.settings-save-bar strong {
    display:block;
    font-size:11px;
    color:#0f172a;
}

.settings-save-bar span {
    display:block;
    margin-top:3px;
    font-size:9px;
    color:#64748b;
}

.settings-save-button {
    min-width:190px;
}


/* ================================================================
   ADMINISTRACIÓN DE DISPOSITIVOS
   ================================================================ */

.device-settings-strip {
    display:grid;
    grid-template-columns:
        minmax(260px,.8fr)
        minmax(300px,1fr);
    gap:16px;
    align-items:center;
    padding:22px 24px 18px;
}

.device-settings-help {
    display:flex;
    align-items:flex-start;
    gap:10px;
    padding:13px 14px;
    border:1px solid #dbeafe;
    border-radius:12px;
    background:#eff6ff;
}

.device-settings-help-icon {
    width:28px;
    height:28px;
    flex:0 0 28px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:8px;
    background:#dbeafe;
    color:#2563eb;
    font-size:10px;
    font-weight:900;
}

.device-settings-help strong {
    display:block;
    font-size:10px;
    color:#1e3a8a;
}

.device-settings-help span {
    display:block;
    margin-top:3px;
    font-size:9px;
    line-height:1.45;
    color:#3b82f6;
}

.device-manager {
    margin:0 24px 22px;
    overflow:visible;
    border:1px solid #e2e8f0;
    border-radius:14px;
    background:#ffffff;
}

.device-manager-header {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:16px;
    padding:14px 15px;
    border-bottom:1px solid #eef2f7;
    background:#fbfdff;
}

.device-manager-header strong {
    display:block;
    font-size:11px;
    color:#0f172a;
}

.device-manager-header span {
    display:block;
    margin-top:2px;
    font-size:9px;
    color:#94a3b8;
}

.device-card {
    display:grid;
    grid-template-columns:
        minmax(300px,1.4fr)
        minmax(190px,.65fr)
        auto;
    align-items:center;
    gap:18px;
    padding:15px;
    border-bottom:1px solid #eef2f7;
}

.device-card:last-child {
    border-bottom:none;
}

.device-card.is-disabled {
    background:#fbfcfd;
}

.device-card-main {
    display:flex;
    align-items:center;
    gap:12px;
    min-width:0;
}

.device-card-icon {
    width:42px;
    height:42px;
    flex:0 0 42px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:12px;
    font-size:15px;
    font-weight:900;
}

.device-status-online {
    background:#ecfdf5;
    color:#16a34a;
}

.device-status-recent {
    background:#fff7ed;
    color:#ea580c;
}

.device-status-offline {
    background:#fef2f2;
    color:#dc2626;
}

.device-status-never {
    background:#f1f5f9;
    color:#64748b;
}

.device-status-disabled {
    background:#f1f5f9;
    color:#94a3b8;
}

.device-card-identity {
    min-width:0;
}

.device-card-title-line {
    display:flex;
    align-items:center;
    gap:7px;
    flex-wrap:wrap;
}

.device-card-title-line > strong {
    font-size:11px;
    color:#0f172a;
}

.device-state-badge {
    display:inline-flex;
    align-items:center;
    padding:4px 7px;
    border-radius:999px;
    font-size:7px;
    font-weight:900;
    text-transform:uppercase;
}

.device-state-badge.is-online {
    background:#ecfdf5;
    color:#047857;
}

.device-state-badge.is-recent {
    background:#fff7ed;
    color:#c2410c;
}

.device-state-badge.is-offline {
    background:#fef2f2;
    color:#b91c1c;
}

.device-state-badge.is-never {
    background:#f1f5f9;
    color:#64748b;
}

.device-state-badge.is-disabled {
    background:#f1f5f9;
    color:#64748b;
}

.device-card-code {
    margin-top:3px;
    font-size:8px;
    font-weight:900;
    letter-spacing:.04em;
    color:#64748b;
}

.device-card-details {
    display:flex;
    align-items:center;
    gap:10px;
    flex-wrap:wrap;
    margin-top:6px;
}

.device-card-details span {
    font-size:8px;
    color:#94a3b8;
}

.device-card-details strong {
    color:#64748b;
}

.device-token-state {
    display:grid;
    gap:3px;
}

.device-token-state > span {
    font-size:7px;
    font-weight:900;
    letter-spacing:.06em;
    text-transform:uppercase;
    color:#94a3b8;
}

.device-token-state strong {
    font-size:9px;
}

.device-token-state .has-token {
    color:#047857;
}

.device-token-state .no-token {
    color:#b45309;
}

.device-token-state small {
    max-width:220px;
    font-size:8px;
    line-height:1.4;
    color:#94a3b8;
}

.device-card-actions {
    display:flex;
    align-items:center;
    justify-content:flex-end;
    gap:7px;
    white-space:nowrap;
}

.device-token-button,
.device-status-button {
    min-height:36px;
    font-size:9px;
}

.device-manager-empty {
    display:grid;
    justify-items:center;
    gap:6px;
    padding:32px 20px;
    text-align:center;
}

.device-manager-empty-icon {
    width:44px;
    height:44px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:13px;
    background:#eff6ff;
    color:#2563eb;
    font-size:16px;
}

.device-manager-empty strong {
    font-size:11px;
    color:#0f172a;
}

.device-manager-empty span {
    margin-bottom:7px;
    font-size:9px;
    color:#94a3b8;
}

.hidden-device-form {
    display:none;
}


/* ================================================================
   MODALES
   ================================================================ */

.settings-modal-backdrop {
    position:fixed;
    inset:0;
    z-index:9999;
    display:none;
    align-items:center;
    justify-content:center;
    padding:20px;
    background:rgba(15,23,42,.5);
    backdrop-filter:blur(4px);
}

.settings-modal-backdrop.is-open {
    display:flex;
}

.settings-modal {
    width:min(560px,100%);
    overflow:hidden;
    border-radius:18px;
    background:#ffffff;
    box-shadow:
        0 30px 90px rgba(15,23,42,.28);
}

.settings-modal-header {
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    gap:18px;
    padding:20px;
    border-bottom:1px solid #eef2f7;
}

.settings-modal-header > div > span {
    display:block;
    font-size:8px;
    font-weight:900;
    letter-spacing:.07em;
    text-transform:uppercase;
    color:#2563eb;
}

.settings-modal-header h3 {
    margin:4px 0 0;
    font-size:18px;
    font-weight:950;
    letter-spacing:-.02em;
    color:#0f172a;
}

.settings-modal-header p {
    margin:5px 0 0;
    font-size:9px;
    line-height:1.5;
    color:#64748b;
}

.settings-modal-close {
    width:34px;
    height:34px;
    flex:0 0 34px;
    border:0;
    border-radius:9px;
    background:#f8fafc;
    color:#64748b;
    font-size:21px;
    line-height:1;
    cursor:pointer;
}

.settings-modal-body {
    display:grid;
    gap:16px;
    padding:20px;
}

.settings-modal-field label {
    display:block;
    margin-bottom:7px;
    font-size:10px;
    font-weight:900;
    color:#334155;
}

.settings-modal-field small {
    display:block;
    margin-top:6px;
    font-size:8px;
    line-height:1.45;
    color:#94a3b8;
}

.settings-modal-error {
    margin-top:6px;
    font-size:9px;
    color:#dc2626;
}

.settings-modal-note {
    display:flex;
    align-items:center;
    gap:10px;
    padding:11px 12px;
    border:1px solid #dbeafe;
    border-radius:11px;
    background:#eff6ff;
}

.settings-modal-note > div {
    width:25px;
    height:25px;
    flex:0 0 25px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:7px;
    background:#dbeafe;
    color:#2563eb;
    font-size:9px;
    font-weight:900;
}

.settings-modal-note span {
    font-size:8px;
    line-height:1.45;
    color:#3b82f6;
}

.settings-modal-footer {
    display:flex;
    align-items:center;
    justify-content:flex-end;
    gap:8px;
    padding:14px 20px;
    border-top:1px solid #eef2f7;
    background:#fbfdff;
}


/* ================================================================
   TOKEN DE UNA SOLA VISUALIZACIÓN
   ================================================================ */

.token-modal {
    width:min(650px,100%);
}

.token-warning {
    display:flex;
    align-items:flex-start;
    gap:11px;
    padding:13px 14px;
    border:1px solid #fde68a;
    border-radius:12px;
    background:#fffbeb;
}

.token-warning-icon {
    width:30px;
    height:30px;
    flex:0 0 30px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:9px;
    background:#fef3c7;
    color:#b45309;
    font-size:11px;
    font-weight:900;
}

.token-warning strong {
    display:block;
    font-size:10px;
    color:#92400e;
}

.token-warning span {
    display:block;
    margin-top:3px;
    font-size:9px;
    line-height:1.5;
    color:#b45309;
}

.token-value-wrap {
    display:grid;
    gap:10px;
}

.token-value {
    overflow-wrap:anywhere;
    padding:15px;
    border:1px solid #cbd5e1;
    border-radius:12px;
    background:#0f172a;
    color:#e2e8f0;
    font-family:
        ui-monospace,
        SFMono-Regular,
        Menlo,
        Monaco,
        Consolas,
        monospace;
    font-size:11px;
    line-height:1.7;
    user-select:all;
}

.token-copy-button {
    justify-self:start;
}

.token-copy-result {
    min-height:16px;
    font-size:9px;
    font-weight:800;
    color:#047857;
}

@media (max-width:1050px) {

    .settings-layout {
        grid-template-columns:1fr;
    }

    .settings-sidebar {
        position:static;
        display:grid;
        grid-template-columns:
            repeat(
                4,
                minmax(0,1fr)
            );
    }

    .settings-sidebar-title,
    .settings-sidebar-footer {
        display:none;
    }

    .settings-nav-item {
        border-left:0;
        border-bottom:3px solid transparent;
    }

    .settings-nav-item.is-active {
        border-bottom-color:#2563eb;
    }

    .settings-metrics-grid {
        grid-template-columns:
            repeat(
                2,
                minmax(0,1fr)
            );
    }
}

@media (max-width:760px) {

    .settings-hero {
        flex-direction:column;
        align-items:stretch;
    }

    .settings-status-card {
        min-width:0;
    }

    .settings-sidebar {
        grid-template-columns:
            repeat(
                2,
                minmax(0,1fr)
            );
    }

    .settings-form-grid,
    .settings-policy-grid {
        grid-template-columns:1fr;
    }

    .settings-field-wide {
        grid-column:auto;
    }

    .settings-info-strip {
        grid-template-columns:
            34px minmax(0,1fr);
    }

    .settings-info-value {
        grid-column:2;
        justify-self:start;
    }

    .settings-metrics-grid {
        grid-template-columns:1fr 1fr;
    }

    .settings-save-bar {
        align-items:stretch;
        flex-direction:column;
    }

    .settings-save-button {
        width:100%;
    }
}

@media (max-width:520px) {

    .settings-sidebar {
        grid-template-columns:1fr;
    }

    .settings-metrics-grid {
        grid-template-columns:1fr;
    }

    .settings-system-row {
        align-items:flex-start;
        flex-direction:column;
    }

    .settings-system-row strong {
        text-align:left;
    }
}

@media (max-width:1100px) {

    .device-card {
        grid-template-columns:
            minmax(280px,1fr)
            minmax(180px,.7fr);
    }

    .device-card-actions {
        grid-column:1 / -1;
        justify-content:flex-start;
    }
}

@media (max-width:760px) {

    .device-settings-strip {
        grid-template-columns:1fr;
    }

    .device-manager-header {
        align-items:flex-start;
        flex-direction:column;
    }

    .device-card {
        grid-template-columns:1fr;
    }

    .device-token-state,
    .device-card-actions {
        grid-column:auto;
    }

    .device-card-actions {
        flex-wrap:wrap;
    }

    .device-token-button,
    .device-status-button {
        flex:1;
    }

    .settings-modal-footer {
        align-items:stretch;
        flex-direction:column-reverse;
    }

    .settings-modal-footer .btn {
        width:100%;
    }
}

</style>


<script>
document.addEventListener(
    'DOMContentLoaded',
    function () {

        /*
         * =========================================================
         * NAVEGACIÓN DE CONFIGURACIÓN
         * =========================================================
         */

        const navItems =
            document.querySelectorAll(
                '.settings-nav-item'
            );


        const panels =
            document.querySelectorAll(
                '.settings-section'
            );


        function activateSection(
            section
        ) {

            navItems.forEach(
                function (item) {

                    item.classList.toggle(
                        'is-active',
                        item.dataset
                            .settingsSection ===
                            section
                    );
                }
            );


            panels.forEach(
                function (panel) {

                    panel.classList.toggle(
                        'is-active',
                        panel.dataset
                            .settingsPanel ===
                            section
                    );
                }
            );


            if (
                window.history &&
                window.history.replaceState
            ) {

                window.history.replaceState(
                    null,
                    '',
                    '#' + section
                );
            }
        }


        navItems.forEach(
            function (item) {

                item.addEventListener(
                    'click',
                    function () {

                        activateSection(
                            item.dataset
                                .settingsSection
                        );
                    }
                );
            }
        );


        const hash =
            window.location.hash
                .replace(
                    '#',
                    ''
                );


        if (
            hash &&
            document.querySelector(
                '[data-settings-panel="' +
                hash +
                '"]'
            )
        ) {

            activateSection(
                hash
            );
        }


        /*
         * Si Laravel regresó errores,
         * abrimos automáticamente la
         * sección más relacionada.
         */
        @if(
            $errors->has('name') ||
            $errors->has('device_code')
        )

            activateSection(
                'devices'
            );

        @elseif(
            $errors->has('entry_time') ||
            $errors->has(
                'late_tolerance_minutes'
            ) ||
            $errors->has(
                'minimum_attendance_percentage'
            )
        )

            activateSection(
                'attendance'
            );

        @elseif(
            $errors->has(
                'device_offline_minutes'
            )
        )

            activateSection(
                'devices'
            );

        @elseif($errors->any())

            activateSection(
                'general'
            );

        @endif


        /*
         * =========================================================
         * FORMULARIO PRINCIPAL
         * =========================================================
         */

        const form =
            document.getElementById(
                'settings-form'
            );


        const saveButton =
            document.getElementById(
                'settings-save-button'
            );


        if (
            form &&
            saveButton
        ) {

            form.addEventListener(
                'submit',
                function () {

                    saveButton.disabled =
                        true;

                    saveButton.textContent =
                        'Guardando...';
                }
            );
        }


        /*
         * =========================================================
         * MODAL REGISTRAR DISPOSITIVO
         * =========================================================
         */

        const registerModal =
            document.getElementById(
                'register-device-modal'
            );


        const registerOpeners =
            document.querySelectorAll(
                '#open-register-device,' +
                '[data-open-register-device]'
            );


        const registerClosers =
            document.querySelectorAll(
                '[data-close-register-device]'
            );


        function openRegisterModal() {

            if (!registerModal) {
                return;
            }


            activateSection(
                'devices'
            );


            registerModal.classList.add(
                'is-open'
            );


            registerModal.setAttribute(
                'aria-hidden',
                'false'
            );


            document.body.style.overflow =
                'hidden';


            const nameInput =
                document.getElementById(
                    'device_name'
                );


            if (nameInput) {

                window.setTimeout(
                    function () {
                        nameInput.focus();
                    },
                    100
                );
            }
        }


        function closeRegisterModal() {

            if (!registerModal) {
                return;
            }


            registerModal.classList.remove(
                'is-open'
            );


            registerModal.setAttribute(
                'aria-hidden',
                'true'
            );


            document.body.style.overflow =
                '';
        }


        registerOpeners.forEach(
            function (button) {

                button.addEventListener(
                    'click',
                    openRegisterModal
                );
            }
        );


        registerClosers.forEach(
            function (button) {

                button.addEventListener(
                    'click',
                    closeRegisterModal
                );
            }
        );


        if (registerModal) {

            registerModal.addEventListener(
                'click',
                function (event) {

                    if (
                        event.target ===
                        registerModal
                    ) {
                        closeRegisterModal();
                    }
                }
            );
        }


        const registerForm =
            document.getElementById(
                'register-device-form'
            );


        const registerSubmit =
            document.getElementById(
                'register-device-submit'
            );


        if (
            registerForm &&
            registerSubmit
        ) {

            registerForm.addEventListener(
                'submit',
                function () {

                    registerSubmit.disabled =
                        true;

                    registerSubmit.textContent =
                        'Registrando...';
                }
            );
        }


        @if(
            $errors->has('name') ||
            $errors->has('device_code')
        )

            openRegisterModal();

        @endif


        /*
         * =========================================================
         * GENERAR / REGENERAR TOKEN
         * =========================================================
         */

        const tokenButtons =
            document.querySelectorAll(
                '.device-token-button'
            );


        tokenButtons.forEach(
            function (button) {

                button.addEventListener(
                    'click',
                    function (event) {

                        const hasToken =
                            button.dataset.hasToken ===
                            '1';


                        if (!hasToken) {
                            return;
                        }


                        event.preventDefault();


                        const deviceName =
                            button.dataset.deviceName;


                        Swal.fire({

                            title:
                                '¿Regenerar token?',

                            html:
                                `
                                <div
                                    style="
                                        color:#64748b;
                                        font-size:14px;
                                        line-height:1.7;
                                    "
                                >
                                    Vas a generar una nueva
                                    credencial para

                                    <strong
                                        style="
                                            color:#0f172a;
                                        "
                                    >
                                        ${escapeHtml(
                                            deviceName
                                        )}
                                    </strong>.

                                    <br><br>

                                    El token actual dejará de
                                    funcionar inmediatamente y
                                    SchoolBio Desktop deberá
                                    configurarse con el nuevo token.

                                    <br><br>

                                    Los demás dispositivos
                                    <strong>
                                        no serán afectados.
                                    </strong>
                                </div>
                                `,

                            icon:
                                'warning',

                            showCancelButton:
                                true,

                            confirmButtonText:
                                'Sí, regenerar',

                            cancelButtonText:
                                'Cancelar',

                            reverseButtons:
                                true,

                            focusCancel:
                                true,

                            confirmButtonColor:
                                '#dc2626',

                            cancelButtonColor:
                                '#64748b'

                        }).then(
                            function (result) {

                                if (
                                    result.isConfirmed
                                ) {

                                    const targetForm =
                                        document.getElementById(
                                            button.getAttribute(
                                                'form'
                                            )
                                        );


                                    if (targetForm) {
                                        targetForm.submit();
                                    }
                                }
                            }
                        );
                    }
                );
            }
        );


        /*
         * =========================================================
         * ACTIVAR / DESACTIVAR DISPOSITIVO
         * =========================================================
         */

        const statusButtons =
            document.querySelectorAll(
                '.device-status-button'
            );


        statusButtons.forEach(
            function (button) {

                button.addEventListener(
                    'click',
                    function (event) {

                        event.preventDefault();


                        const deviceName =
                            button.dataset.deviceName;


                        const isActive =
                            button.dataset
                                .currentStatus ===
                                'active';


                        Swal.fire({

                            title:
                                isActive
                                    ? '¿Desactivar dispositivo?'
                                    : '¿Activar dispositivo?',

                            html:
                                `
                                <div
                                    style="
                                        color:#64748b;
                                        font-size:14px;
                                        line-height:1.7;
                                    "
                                >
                                    ${isActive
                                        ? 'El equipo dejará de poder autenticarse contra SchoolBio.'
                                        : 'El equipo volverá a estar autorizado para autenticarse.'}

                                    <br><br>

                                    Dispositivo:

                                    <strong
                                        style="
                                            color:#0f172a;
                                        "
                                    >
                                        ${escapeHtml(
                                            deviceName
                                        )}
                                    </strong>.

                                    ${isActive
                                        ? '<br><br>Su historial y asistencias no serán eliminados.'
                                        : ''}
                                </div>
                                `,

                            icon:
                                isActive
                                    ? 'warning'
                                    : 'question',

                            showCancelButton:
                                true,

                            confirmButtonText:
                                isActive
                                    ? 'Sí, desactivar'
                                    : 'Sí, activar',

                            cancelButtonText:
                                'Cancelar',

                            reverseButtons:
                                true,

                            focusCancel:
                                true,

                            confirmButtonColor:
                                isActive
                                    ? '#dc2626'
                                    : '#2563eb',

                            cancelButtonColor:
                                '#64748b'

                        }).then(
                            function (result) {

                                if (
                                    result.isConfirmed
                                ) {

                                    const targetForm =
                                        document.getElementById(
                                            button.getAttribute(
                                                'form'
                                            )
                                        );


                                    if (targetForm) {
                                        targetForm.submit();
                                    }
                                }
                            }
                        );
                    }
                );
            }
        );


        /*
         * =========================================================
         * TOKEN MOSTRADO UNA SOLA VEZ
         * =========================================================
         */

        const tokenModal =
            document.getElementById(
                'generated-token-modal'
            );


        const copyButton =
            document.getElementById(
                'copy-generated-token'
            );


        const closeTokenButton =
            document.getElementById(
                'close-generated-token'
            );


        const tokenValue =
            document.getElementById(
                'generated-token-value'
            );


        const copyResult =
            document.getElementById(
                'token-copy-result'
            );


        function openTokenModal() {

            if (!tokenModal) {
                return;
            }


            activateSection(
                'devices'
            );


            tokenModal.classList.add(
                'is-open'
            );


            tokenModal.setAttribute(
                'aria-hidden',
                'false'
            );


            document.body.style.overflow =
                'hidden';
        }


        function closeTokenModal() {

            if (!tokenModal) {
                return;
            }


            tokenModal.classList.remove(
                'is-open'
            );


            tokenModal.setAttribute(
                'aria-hidden',
                'true'
            );


            document.body.style.overflow =
                '';
        }


        if (
            copyButton &&
            tokenValue
        ) {

            copyButton.addEventListener(
                'click',
                async function () {

                    const token =
                        tokenValue.textContent.trim();


                    try {

                        await navigator
                            .clipboard
                            .writeText(
                                token
                            );


                        copyButton.textContent =
                            '✓ Copiado';


                        if (copyResult) {
                            copyResult.textContent =
                                'Token copiado al portapapeles.';
                        }


                        window.setTimeout(
                            function () {
                                copyButton.textContent =
                                    'Copiar token';
                            },
                            1800
                        );

                    } catch (error) {

                        const range =
                            document.createRange();


                        range.selectNodeContents(
                            tokenValue
                        );


                        const selection =
                            window.getSelection();


                        selection.removeAllRanges();
                        selection.addRange(
                            range
                        );


                        if (copyResult) {
                            copyResult.textContent =
                                'Selecciona el token y cópialo manualmente.';
                        }
                    }
                }
            );
        }


        if (closeTokenButton) {

            closeTokenButton.addEventListener(
                'click',
                closeTokenModal
            );
        }


        @if(session('generated_device_token'))

            openTokenModal();

        @endif


        /*
         * =========================================================
         * UTILIDAD
         * =========================================================
         */

        function escapeHtml(
            value
        ) {

            const div =
                document.createElement(
                    'div'
                );

            div.textContent =
                value ?? '';

            return div.innerHTML;
        }


        document.addEventListener(
            'keydown',
            function (event) {

                if (
                    event.key ===
                    'Escape'
                ) {

                    if (
                        registerModal &&
                        registerModal
                            .classList
                            .contains(
                                'is-open'
                            )
                    ) {
                        closeRegisterModal();
                    }
                }
            }
        );

    }
);
</script>

@endsection