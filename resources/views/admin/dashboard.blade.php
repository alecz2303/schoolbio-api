@extends('layouts.admin')

@section('title', 'Dashboard - SchoolBio')

@section('content')

@php
    $attentionGroups =
        $groupStats
            ->sortBy('rate')
            ->take(5)
            ->values();

    $bestGroups =
        $groupStats
            ->sortByDesc('rate')
            ->take(3)
            ->values();

    $hasAttendanceData =
        $enrolledStudentsCount > 0;
@endphp


<div class="dashboard-page">

    {{-- =========================================================
         ENCABEZADO
         ========================================================= --}}

    <div class="dashboard-hero">

        <div>

            <div class="dashboard-eyebrow">
                SchoolBio · Control académico y biométrico
            </div>

            <h1 class="dashboard-title">
                Dashboard
            </h1>

            <div class="dashboard-description">
                Panorama operativo del periodo activo y la asistencia del día.
            </div>

        </div>


        <div class="dashboard-period">

            <div class="dashboard-period-icon">
                ◫
            </div>

            <div>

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

        </div>

    </div>


    {{-- =========================================================
         KPIs PRINCIPALES
         ========================================================= --}}

    <div class="dashboard-kpis">

        <div class="dashboard-kpi">

            <div
                class="
                    dashboard-kpi-icon
                    dashboard-kpi-blue
                "
            >
                👥
            </div>

            <div class="dashboard-kpi-content">

                <div class="dashboard-kpi-label">
                    Alumnos activos
                </div>

                <div class="dashboard-kpi-value">
                    {{
                        number_format(
                            $studentsCount
                        )
                    }}
                </div>

                <div class="dashboard-kpi-footer">
                    Registrados actualmente
                </div>

            </div>

        </div>


        <div class="dashboard-kpi">

            <div
                class="
                    dashboard-kpi-icon
                    dashboard-kpi-purple
                "
            >
                🎓
            </div>

            <div class="dashboard-kpi-content">

                <div class="dashboard-kpi-label">
                    Inscritos
                </div>

                <div class="dashboard-kpi-value">
                    {{
                        number_format(
                            $enrolledStudentsCount
                        )
                    }}
                </div>

                <div class="dashboard-kpi-footer">
                    En el periodo activo
                </div>

            </div>

        </div>


        <div class="dashboard-kpi">

            <div
                class="
                    dashboard-kpi-icon
                    dashboard-kpi-green
                "
            >
                ✓
            </div>

            <div class="dashboard-kpi-content">

                <div class="dashboard-kpi-label">
                    Presentes hoy
                </div>

                <div class="dashboard-kpi-value">
                    {{
                        number_format(
                            $todayStudentsCount
                        )
                    }}
                </div>

                <div class="dashboard-kpi-footer">

                    {{
                        number_format(
                            $todayAttendanceRate,
                            1
                        )
                    }}%

                    de asistencia

                </div>

            </div>

        </div>


        <div class="dashboard-kpi">

            <div
                class="
                    dashboard-kpi-icon
                    dashboard-kpi-red
                "
            >
                !
            </div>

            <div class="dashboard-kpi-content">

                <div class="dashboard-kpi-label">
                    Ausentes hoy
                </div>

                <div class="dashboard-kpi-value">
                    {{
                        number_format(
                            $todayAbsentCount
                        )
                    }}
                </div>

                <div class="dashboard-kpi-footer">
                    Sin registro de asistencia
                </div>

            </div>

        </div>


        <div class="dashboard-kpi">

            <div
                class="
                    dashboard-kpi-icon
                    dashboard-kpi-orange
                "
            >
                ▣
            </div>

            <div class="dashboard-kpi-content">

                <div class="dashboard-kpi-label">
                    Dispositivos
                </div>

                <div class="dashboard-kpi-value">
                    {{
                        number_format(
                            $activeDevicesCount
                        )
                    }}
                </div>

                <div class="dashboard-kpi-footer">
                    Equipos autorizados
                </div>

            </div>

        </div>

    </div>


    {{-- =========================================================
         ZONA EJECUTIVA
         ========================================================= --}}

    <div class="dashboard-executive-grid">

        {{-- TENDENCIA --}}

        <div class="dashboard-card dashboard-card-chart">

            <div class="dashboard-card-header">

                <div>

                    <div class="dashboard-card-kicker">
                        Tendencia
                    </div>

                    <div class="dashboard-card-title">
                        Asistencia de los últimos 7 días
                    </div>

                    <div class="dashboard-card-subtitle">
                        Evolución de alumnos presentes y marcajes biométricos.
                    </div>

                </div>


                <div class="dashboard-chart-badge">
                    7 días
                </div>

            </div>


            <div class="dashboard-chart-large">

                <canvas
                    id="attendanceTrendChart"
                ></canvas>

            </div>

        </div>


        {{-- SITUACIÓN DE HOY --}}

        <div class="dashboard-card dashboard-today-card">

            <div class="dashboard-card-header">

                <div>

                    <div class="dashboard-card-kicker">
                        Operación diaria
                    </div>

                    <div class="dashboard-card-title">
                        Situación de hoy
                    </div>

                    <div class="dashboard-card-subtitle">
                        Estado actual del control de asistencia.
                    </div>

                </div>

            </div>


            <div class="dashboard-today-body">

                <div class="dashboard-donut-wrap">

                    <div class="dashboard-chart-donut">

                        <canvas
                            id="todayAttendanceChart"
                        ></canvas>

                    </div>


                    <div class="dashboard-donut-center">

                        <strong>
                            {{
                                number_format(
                                    $todayAttendanceRate,
                                    1
                                )
                            }}%
                        </strong>

                        <span>
                            asistencia
                        </span>

                    </div>

                </div>


                <div class="dashboard-today-metrics">

                    <div class="dashboard-today-metric">

                        <div>
                            <span
                                class="
                                    dashboard-legend-dot
                                    dashboard-legend-green
                                "
                            ></span>

                            Presentes
                        </div>

                        <strong>
                            {{
                                number_format(
                                    $todayStudentsCount
                                )
                            }}
                        </strong>

                    </div>


                    <div class="dashboard-today-metric">

                        <div>
                            <span
                                class="
                                    dashboard-legend-dot
                                    dashboard-legend-red
                                "
                            ></span>

                            Ausentes
                        </div>

                        <strong>
                            {{
                                number_format(
                                    $todayAbsentCount
                                )
                            }}
                        </strong>

                    </div>


                    <div class="dashboard-today-metric">

                        <div>
                            <span
                                class="
                                    dashboard-legend-dot
                                    dashboard-legend-gray
                                "
                            ></span>

                            Marcajes biométricos
                        </div>

                        <strong>
                            {{
                                number_format(
                                    $todayAttendancesCount
                                )
                            }}
                        </strong>

                    </div>


                    <div class="dashboard-today-metric">

                        <div>
                            <span
                                class="
                                    dashboard-legend-dot
                                    dashboard-legend-blue
                                "
                            ></span>

                            Inscritos
                        </div>

                        <strong>
                            {{
                                number_format(
                                    $enrolledStudentsCount
                                )
                            }}
                        </strong>

                    </div>

                </div>


                <a
                    href="{{ route(
                        'admin.attendances.index'
                    ) }}"
                    class="dashboard-primary-link"
                >
                    Consultar asistencia de hoy
                    <span>→</span>
                </a>

            </div>

        </div>

    </div>


    {{-- =========================================================
         ASISTENCIA POR GRUPO
         ========================================================= --}}

    <div class="dashboard-card">

        <div class="dashboard-card-header">

            <div>

                <div class="dashboard-card-kicker">
                    Rendimiento diario
                </div>

                <div class="dashboard-card-title">
                    Asistencia por grupo
                </div>

                <div class="dashboard-card-subtitle">
                    Comparativo de presentes, ausentes y porcentaje de asistencia.
                </div>

            </div>


            <a
                href="{{ route(
                    'admin.attendances.index'
                ) }}"
                class="dashboard-card-link"
            >
                Ir a asistencias →
            </a>

        </div>


        @if($groupStats->count())

            <div class="dashboard-groups">

                @foreach(
                    $groupStats
                    as $stat
                )

                    <div class="dashboard-group-row">

                        <div class="dashboard-group-info">

                            <div class="dashboard-group-avatar">
                                {{
                                    $stat[
                                        'group'
                                    ]->name
                                }}
                            </div>


                            <div>

                                <strong>
                                    {{
                                        $stat[
                                            'group'
                                        ]->name
                                    }}
                                </strong>

                                <span>
                                    {{
                                        number_format(
                                            $stat[
                                                'enrolled'
                                            ]
                                        )
                                    }}
                                    inscritos
                                </span>

                            </div>

                        </div>


                        <div class="dashboard-group-progress-wrap">

                            <div class="dashboard-group-progress-meta">

                                <span>
                                    {{
                                        $stat[
                                            'present'
                                        ]
                                    }}
                                    presentes
                                </span>

                                <strong>
                                    {{
                                        number_format(
                                            $stat[
                                                'rate'
                                            ],
                                            1
                                        )
                                    }}%
                                </strong>

                            </div>


                            <div class="dashboard-progress">

                                <div
                                    class="dashboard-progress-bar"
                                    style="
                                        width:{{
                                            min(
                                                100,
                                                max(
                                                    0,
                                                    $stat[
                                                        'rate'
                                                    ]
                                                )
                                            )
                                        }}%;
                                    "
                                ></div>

                            </div>

                        </div>


                        <div class="dashboard-group-badges">

                            <span
                                class="
                                    dashboard-small-badge
                                    dashboard-small-badge-green
                                "
                            >
                                {{
                                    $stat[
                                        'present'
                                    ]
                                }}
                                presentes
                            </span>

                            <span
                                class="
                                    dashboard-small-badge
                                    dashboard-small-badge-red
                                "
                            >
                                {{
                                    $stat[
                                        'absent'
                                    ]
                                }}
                                ausentes
                            </span>

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="dashboard-empty">
                No hay grupos inscritos en el periodo activo.
            </div>

        @endif

    </div>


    {{-- =========================================================
         BLOQUE OPERATIVO INFERIOR
         ========================================================= --}}

    <div class="dashboard-bottom-grid">

        {{-- GRUPOS QUE REQUIEREN ATENCIÓN --}}

        <div class="dashboard-card">

            <div class="dashboard-card-header">

                <div>

                    <div class="dashboard-card-kicker">
                        Atención
                    </div>

                    <div class="dashboard-card-title">
                        Grupos con menor asistencia hoy
                    </div>

                    <div class="dashboard-card-subtitle">
                        Prioriza los grupos con mayor número de ausencias.
                    </div>

                </div>

            </div>


            @if($attentionGroups->count())

                <div class="dashboard-attention-list">

                    @foreach(
                        $attentionGroups
                        as $index => $stat
                    )

                        <div class="dashboard-attention-item">

                            <div
                                class="
                                    dashboard-attention-position
                                "
                            >
                                {{
                                    $index + 1
                                }}
                            </div>


                            <div class="dashboard-attention-main">

                                <div class="dashboard-attention-name">
                                    {{
                                        $stat[
                                            'group'
                                        ]->name
                                    }}
                                </div>

                                <div class="dashboard-attention-meta">

                                    {{
                                        number_format(
                                            $stat[
                                                'enrolled'
                                            ]
                                        )
                                    }}
                                    inscritos

                                    ·

                                    {{
                                        number_format(
                                            $stat[
                                                'present'
                                            ]
                                        )
                                    }}
                                    presentes

                                </div>

                            </div>


                            <div class="dashboard-attention-rate">

                                <strong>
                                    {{
                                        number_format(
                                            $stat[
                                                'rate'
                                            ],
                                            1
                                        )
                                    }}%
                                </strong>

                                <span>
                                    asistencia
                                </span>

                            </div>


                            <div class="dashboard-attention-absent">

                                <strong>
                                    {{
                                        $stat[
                                            'absent'
                                        ]
                                    }}
                                </strong>

                                <span>
                                    ausentes
                                </span>

                            </div>

                        </div>

                    @endforeach

                </div>

            @else

                <div class="dashboard-empty">
                    No hay información de grupos disponible.
                </div>

            @endif

        </div>


        {{-- COLUMNA LATERAL --}}

        <div class="dashboard-side">

            {{-- DISPOSITIVOS --}}

            <div class="dashboard-card">

                <div class="dashboard-card-header">

                    <div>

                        <div class="dashboard-card-kicker">
                            Infraestructura
                        </div>

                        <div class="dashboard-card-title">
                            Dispositivos
                        </div>

                        <div class="dashboard-card-subtitle">
                            Estado de SchoolBio Connect.
                        </div>

                    </div>


                    <a
                        href="{{ route(
                            'admin.devices.index'
                        ) }}"
                        class="dashboard-card-link"
                    >
                        Administrar
                    </a>

                </div>


                <div class="dashboard-devices">

                    @forelse(
                        $devices
                        as $device
                    )

                        <div class="dashboard-device">

                            <div class="dashboard-device-icon">
                                ▣
                            </div>


                            <div class="dashboard-device-info">

                                <strong>
                                    {{ $device->name }}
                                </strong>

                                <span>

                                    @if(
                                        $device
                                            ->last_seen_at
                                    )

                                        Última conexión:
                                        {{
                                            $device
                                                ->last_seen_at
                                                ->diffForHumans()
                                        }}

                                    @else

                                        Sin conexión registrada

                                    @endif

                                </span>

                            </div>


                            <span
                                class="
                                    dashboard-device-status
                                    {{
                                        $device->active
                                            ? 'is-active'
                                            : ''
                                    }}
                                "
                            ></span>

                        </div>

                    @empty

                        <div class="dashboard-empty">
                            No hay dispositivos registrados.
                        </div>

                    @endforelse

                </div>

            </div>


            {{-- ACCESOS RÁPIDOS --}}

            <div class="dashboard-card">

                <div class="dashboard-card-header">

                    <div>

                        <div class="dashboard-card-kicker">
                            Navegación
                        </div>

                        <div class="dashboard-card-title">
                            Accesos rápidos
                        </div>

                        <div class="dashboard-card-subtitle">
                            Operaciones frecuentes.
                        </div>

                    </div>

                </div>


                <div class="dashboard-actions">

                    <a
                        href="{{ route(
                            'admin.attendances.index'
                        ) }}"
                        class="dashboard-action"
                    >

                        <span>✓</span>

                        <div>

                            <strong>
                                Asistencias
                            </strong>

                            <small>
                                Revisar control diario
                            </small>

                        </div>

                    </a>


                    <a
                        href="{{ route(
                            'admin.students.index'
                        ) }}"
                        class="dashboard-action"
                    >

                        <span>👥</span>

                        <div>

                            <strong>
                                Alumnos
                            </strong>

                            <small>
                                Catálogo e historial
                            </small>

                        </div>

                    </a>


                    <a
                        href="{{ route(
                            'admin.groups.index'
                        ) }}"
                        class="dashboard-action"
                    >

                        <span>▦</span>

                        <div>

                            <strong>
                                Grupos
                            </strong>

                            <small>
                                Organización académica
                            </small>

                        </div>

                    </a>


                    <a
                        href="{{ route(
                            'admin.devices.index'
                        ) }}"
                        class="dashboard-action"
                    >

                        <span>▣</span>

                        <div>

                            <strong>
                                Dispositivos
                            </strong>

                            <small>
                                SchoolBio Connect
                            </small>

                        </div>

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>


<style>
.dashboard-page {
    display:grid;
    gap:22px;
}

.dashboard-hero {
    display:flex;
    align-items:flex-end;
    justify-content:space-between;
    gap:24px;
    padding:4px 2px 0;
}

.dashboard-eyebrow {
    margin-bottom:6px;
    font-size:10px;
    font-weight:900;
    letter-spacing:.11em;
    text-transform:uppercase;
    color:#2563eb;
}

.dashboard-title {
    margin:0;
    font-size:34px;
    line-height:1.1;
    font-weight:950;
    letter-spacing:-.04em;
    color:#0f172a;
}

.dashboard-description {
    margin-top:8px;
    font-size:14px;
    color:#64748b;
}

.dashboard-period {
    min-width:245px;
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

.dashboard-period-icon {
    width:36px;
    height:36px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:10px;
    background:#eff6ff;
    color:#2563eb;
    font-weight:900;
}

.dashboard-period span {
    display:block;
    font-size:9px;
    font-weight:900;
    letter-spacing:.08em;
    text-transform:uppercase;
    color:#64748b;
}

.dashboard-period strong {
    display:block;
    margin-top:4px;
    font-size:14px;
    color:#0f172a;
}

.dashboard-kpis {
    display:grid;
    grid-template-columns:
        repeat(
            5,
            minmax(0,1fr)
        );
    gap:14px;
}

.dashboard-kpi {
    position:relative;
    overflow:hidden;
    min-height:145px;
    padding:18px;
    border:1px solid #e2e8f0;
    border-radius:18px;
    background:#ffffff;
    box-shadow:
        0 10px 28px rgba(15,23,42,.045);
}

.dashboard-kpi::after {
    content:"";
    position:absolute;
    right:-26px;
    bottom:-36px;
    width:105px;
    height:105px;
    border-radius:50%;
    background:rgba(148,163,184,.06);
}

.dashboard-kpi-icon {
    width:40px;
    height:40px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:12px;
    font-size:17px;
    font-weight:900;
}

.dashboard-kpi-blue {
    background:#eff6ff;
    color:#2563eb;
}

.dashboard-kpi-purple {
    background:#f5f3ff;
    color:#7c3aed;
}

.dashboard-kpi-green {
    background:#ecfdf5;
    color:#059669;
}

.dashboard-kpi-red {
    background:#fef2f2;
    color:#dc2626;
}

.dashboard-kpi-orange {
    background:#fff7ed;
    color:#ea580c;
}

.dashboard-kpi-content {
    position:relative;
    z-index:1;
    margin-top:15px;
}

.dashboard-kpi-label {
    font-size:10px;
    font-weight:900;
    letter-spacing:.07em;
    text-transform:uppercase;
    color:#64748b;
}

.dashboard-kpi-value {
    margin-top:3px;
    font-size:28px;
    line-height:1.15;
    font-weight:950;
    letter-spacing:-.03em;
    color:#0f172a;
}

.dashboard-kpi-footer {
    margin-top:7px;
    font-size:11px;
    color:#64748b;
}

.dashboard-card {
    overflow:hidden;
    border:1px solid #e2e8f0;
    border-radius:18px;
    background:#ffffff;
    box-shadow:
        0 10px 32px rgba(15,23,42,.045);
}

.dashboard-card-header {
    min-height:76px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:18px;
    padding:18px 20px;
    border-bottom:1px solid #eef2f7;
}

.dashboard-card-kicker {
    margin-bottom:3px;
    font-size:9px;
    font-weight:900;
    letter-spacing:.08em;
    text-transform:uppercase;
    color:#94a3b8;
}

.dashboard-card-title {
    font-size:15px;
    font-weight:900;
    color:#0f172a;
}

.dashboard-card-subtitle {
    margin-top:4px;
    font-size:11px;
    color:#64748b;
}

.dashboard-card-link {
    color:#2563eb;
    font-size:12px;
    font-weight:800;
    text-decoration:none;
}

.dashboard-chart-badge {
    padding:7px 10px;
    border-radius:999px;
    background:#f1f5f9;
    color:#475569;
    font-size:10px;
    font-weight:800;
}

.dashboard-executive-grid {
    display:grid;
    grid-template-columns:
        minmax(0,1.75fr)
        minmax(310px,.75fr);
    gap:18px;
}

.dashboard-chart-large {
    height:320px;
    padding:18px 20px 22px;
}

.dashboard-today-body {
    display:grid;
}

.dashboard-donut-wrap {
    position:relative;
    height:220px;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:12px 16px 4px;
}

.dashboard-chart-donut {
    width:190px;
    height:190px;
}

.dashboard-donut-center {
    position:absolute;
    top:50%;
    left:50%;
    transform:
        translate(-50%,-50%);
    display:grid;
    text-align:center;
}

.dashboard-donut-center strong {
    font-size:25px;
    font-weight:950;
    color:#0f172a;
}

.dashboard-donut-center span {
    margin-top:2px;
    font-size:9px;
    font-weight:800;
    text-transform:uppercase;
    letter-spacing:.06em;
    color:#64748b;
}

.dashboard-today-metrics {
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:8px;
    padding:0 18px 16px;
}

.dashboard-today-metric {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:10px;
    padding:10px 11px;
    border-radius:11px;
    background:#f8fafc;
}

.dashboard-today-metric > div {
    display:flex;
    align-items:center;
    gap:7px;
    font-size:10px;
    color:#64748b;
}

.dashboard-today-metric strong {
    font-size:12px;
    color:#0f172a;
}

.dashboard-legend-dot {
    width:8px;
    height:8px;
    flex:0 0 8px;
    border-radius:50%;
}

.dashboard-legend-green {
    background:#22c55e;
}

.dashboard-legend-red {
    background:#ef4444;
}

.dashboard-legend-gray {
    background:#94a3b8;
}

.dashboard-legend-blue {
    background:#2563eb;
}

.dashboard-primary-link {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    margin:0 18px 18px;
    padding:12px 14px;
    border-radius:12px;
    background:#0f172a;
    color:#ffffff;
    font-size:11px;
    font-weight:800;
    text-decoration:none;
}

.dashboard-primary-link span {
    font-size:15px;
}

.dashboard-groups {
    display:grid;
}

.dashboard-group-row {
    display:grid;
    grid-template-columns:
        minmax(210px,.8fr)
        minmax(280px,1.2fr)
        minmax(220px,.75fr);
    align-items:center;
    gap:22px;
    padding:15px 20px;
    border-bottom:1px solid #eef2f7;
}

.dashboard-group-row:last-child {
    border-bottom:none;
}

.dashboard-group-info {
    display:flex;
    align-items:center;
    gap:12px;
}

.dashboard-group-avatar {
    min-width:44px;
    height:44px;
    padding:0 10px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:12px;
    background:#eef2ff;
    color:#4f46e5;
    font-size:13px;
    font-weight:950;
}

.dashboard-group-info strong {
    display:block;
    font-size:13px;
    color:#0f172a;
}

.dashboard-group-info span {
    display:block;
    margin-top:3px;
    font-size:10px;
    color:#64748b;
}

.dashboard-group-progress-meta {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:10px;
    margin-bottom:7px;
    font-size:10px;
    color:#64748b;
}

.dashboard-group-progress-meta strong {
    color:#0f172a;
}

.dashboard-progress {
    height:7px;
    overflow:hidden;
    border-radius:999px;
    background:#e2e8f0;
}

.dashboard-progress-bar {
    height:100%;
    border-radius:999px;
    background:
        linear-gradient(
            90deg,
            #2563eb,
            #22c55e
        );
}

.dashboard-group-badges {
    display:flex;
    justify-content:flex-end;
    gap:7px;
    flex-wrap:wrap;
}

.dashboard-small-badge {
    display:inline-flex;
    align-items:center;
    padding:6px 9px;
    border-radius:999px;
    font-size:9px;
    font-weight:800;
}

.dashboard-small-badge-green {
    background:#ecfdf5;
    color:#047857;
}

.dashboard-small-badge-red {
    background:#fef2f2;
    color:#b91c1c;
}

.dashboard-bottom-grid {
    display:grid;
    grid-template-columns:
        minmax(0,1.45fr)
        minmax(320px,.55fr);
    gap:18px;
    align-items:start;
}

.dashboard-side {
    display:grid;
    gap:18px;
}

.dashboard-attention-list {
    display:grid;
}

.dashboard-attention-item {
    display:grid;
    grid-template-columns:
        34px
        minmax(0,1fr)
        100px
        85px;
    align-items:center;
    gap:14px;
    padding:14px 18px;
    border-bottom:1px solid #eef2f7;
}

.dashboard-attention-item:last-child {
    border-bottom:none;
}

.dashboard-attention-position {
    width:30px;
    height:30px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:9px;
    background:#f8fafc;
    color:#64748b;
    font-size:10px;
    font-weight:900;
}

.dashboard-attention-name {
    font-size:12px;
    font-weight:900;
    color:#0f172a;
}

.dashboard-attention-meta {
    margin-top:3px;
    font-size:9px;
    color:#64748b;
}

.dashboard-attention-rate {
    text-align:right;
}

.dashboard-attention-rate strong {
    display:block;
    font-size:15px;
    color:#0f172a;
}

.dashboard-attention-rate span {
    display:block;
    margin-top:2px;
    font-size:8px;
    text-transform:uppercase;
    color:#94a3b8;
}

.dashboard-attention-absent {
    text-align:right;
}

.dashboard-attention-absent strong {
    display:block;
    font-size:15px;
    color:#dc2626;
}

.dashboard-attention-absent span {
    display:block;
    margin-top:2px;
    font-size:8px;
    text-transform:uppercase;
    color:#94a3b8;
}

.dashboard-devices {
    display:grid;
}

.dashboard-device {
    display:grid;
    grid-template-columns:
        40px minmax(0,1fr) 10px;
    align-items:center;
    gap:10px;
    padding:13px 18px;
    border-bottom:1px solid #eef2f7;
}

.dashboard-device:last-child {
    border-bottom:none;
}

.dashboard-device-icon {
    width:36px;
    height:36px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:10px;
    background:#f8fafc;
    color:#475569;
}

.dashboard-device-info strong {
    display:block;
    font-size:11px;
    color:#0f172a;
}

.dashboard-device-info span {
    display:block;
    margin-top:3px;
    font-size:9px;
    line-height:1.4;
    color:#64748b;
}

.dashboard-device-status {
    width:8px;
    height:8px;
    border-radius:50%;
    background:#cbd5e1;
}

.dashboard-device-status.is-active {
    background:#22c55e;
    box-shadow:
        0 0 0 4px rgba(34,197,94,.1);
}

.dashboard-actions {
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:10px;
    padding:16px;
}

.dashboard-action {
    min-height:92px;
    display:flex;
    align-items:flex-start;
    gap:10px;
    padding:13px;
    border:1px solid #e2e8f0;
    border-radius:13px;
    background:#ffffff;
    color:inherit;
    text-decoration:none;
    transition:
        transform .16s ease,
        box-shadow .16s ease,
        border-color .16s ease;
}

.dashboard-action:hover {
    transform:translateY(-2px);
    border-color:#bfdbfe;
    box-shadow:
        0 10px 24px rgba(37,99,235,.08);
}

.dashboard-action > span {
    width:31px;
    height:31px;
    flex:0 0 31px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:9px;
    background:#eff6ff;
    color:#2563eb;
    font-size:13px;
}

.dashboard-action strong {
    display:block;
    font-size:11px;
    color:#0f172a;
}

.dashboard-action small {
    display:block;
    margin-top:5px;
    font-size:9px;
    line-height:1.35;
    color:#64748b;
}

.dashboard-empty {
    padding:28px 20px;
    text-align:center;
    font-size:12px;
    color:#64748b;
}

@media (max-width:1250px) {

    .dashboard-kpis {
        grid-template-columns:
            repeat(
                3,
                minmax(0,1fr)
            );
    }

    .dashboard-bottom-grid {
        grid-template-columns:1fr;
    }

    .dashboard-side {
        grid-template-columns:1fr 1fr;
    }
}

@media (max-width:950px) {

    .dashboard-executive-grid {
        grid-template-columns:1fr;
    }

    .dashboard-group-row {
        grid-template-columns:1fr;
        gap:12px;
    }

    .dashboard-group-badges {
        justify-content:flex-start;
    }
}

@media (max-width:760px) {

    .dashboard-hero {
        align-items:stretch;
        flex-direction:column;
    }

    .dashboard-period {
        min-width:0;
    }

    .dashboard-kpis {
        grid-template-columns:
            repeat(
                2,
                minmax(0,1fr)
            );
    }

    .dashboard-side {
        grid-template-columns:1fr;
    }

    .dashboard-attention-item {
        grid-template-columns:
            32px minmax(0,1fr);
    }

    .dashboard-attention-rate,
    .dashboard-attention-absent {
        grid-column:2;
        text-align:left;
    }

    .dashboard-actions {
        grid-template-columns:1fr;
    }
}
</style>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener(
    'DOMContentLoaded',
    function () {

        if (
            typeof Chart ===
            'undefined'
        ) {
            return;
        }


        Chart.defaults.font.family =
            'Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif';

        Chart.defaults.color =
            '#64748b';


        /*
         * =========================================================
         * TENDENCIA DE ASISTENCIA
         * =========================================================
         */

        const trendCanvas =
            document.getElementById(
                'attendanceTrendChart'
            );


        if (trendCanvas) {

            new Chart(
                trendCanvas,
                {
                    type:
                        'line',

                    data: {
                        labels:
                            @json(
                                $trendLabels
                            ),

                        datasets: [
                            {
                                label:
                                    'Alumnos presentes',

                                data:
                                    @json(
                                        $trendStudents
                                    ),

                                borderColor:
                                    '#2563eb',

                                backgroundColor:
                                    'rgba(37,99,235,.08)',

                                borderWidth:
                                    3,

                                pointRadius:
                                    4,

                                pointHoverRadius:
                                    6,

                                pointBackgroundColor:
                                    '#ffffff',

                                pointBorderColor:
                                    '#2563eb',

                                pointBorderWidth:
                                    2,

                                fill:
                                    true,

                                tension:
                                    .38
                            },
                            {
                                label:
                                    'Marcajes',

                                data:
                                    @json(
                                        $trendRecords
                                    ),

                                borderColor:
                                    '#94a3b8',

                                backgroundColor:
                                    'transparent',

                                borderWidth:
                                    2,

                                pointRadius:
                                    0,

                                pointHoverRadius:
                                    4,

                                borderDash:
                                    [
                                        5,
                                        5
                                    ],

                                tension:
                                    .35
                            }
                        ]
                    },

                    options: {

                        responsive:
                            true,

                        maintainAspectRatio:
                            false,

                        interaction: {
                            mode:
                                'index',

                            intersect:
                                false
                        },

                        plugins: {

                            legend: {
                                position:
                                    'top',

                                align:
                                    'end',

                                labels: {
                                    usePointStyle:
                                        true,

                                    boxWidth:
                                        7,

                                    boxHeight:
                                        7,

                                    padding:
                                        18,

                                    font: {
                                        size:
                                            10,

                                        weight:
                                            '600'
                                    }
                                }
                            },

                            tooltip: {
                                padding:
                                    12,

                                cornerRadius:
                                    10
                            }
                        },

                        scales: {

                            x: {
                                grid: {
                                    display:
                                        false
                                },

                                border: {
                                    display:
                                        false
                                },

                                ticks: {
                                    font: {
                                        size:
                                            10
                                    }
                                }
                            },

                            y: {
                                beginAtZero:
                                    true,

                                grid: {
                                    color:
                                        'rgba(148,163,184,.14)'
                                },

                                border: {
                                    display:
                                        false
                                },

                                ticks: {
                                    precision:
                                        0,

                                    font: {
                                        size:
                                            10
                                    }
                                }
                            }
                        }
                    }
                }
            );
        }


        /*
         * =========================================================
         * DONA DE ASISTENCIA DE HOY
         * =========================================================
         */

        const todayCanvas =
            document.getElementById(
                'todayAttendanceChart'
            );


        if (todayCanvas) {

            new Chart(
                todayCanvas,
                {
                    type:
                        'doughnut',

                    data: {

                        labels: [
                            'Presentes',
                            'Ausentes'
                        ],

                        datasets: [
                            {
                                data: [
                                    {{
                                        $todayStudentsCount
                                    }},
                                    {{
                                        $todayAbsentCount
                                    }}
                                ],

                                backgroundColor: [
                                    '#22c55e',
                                    '#ef4444'
                                ],

                                borderWidth:
                                    0,

                                hoverOffset:
                                    3
                            }
                        ]
                    },

                    options: {

                        responsive:
                            true,

                        maintainAspectRatio:
                            false,

                        cutout:
                            '77%',

                        plugins: {
                            legend: {
                                display:
                                    false
                            },

                            tooltip: {
                                padding:
                                    10,

                                cornerRadius:
                                    9
                            }
                        }
                    }
                }
            );
        }

    }
);
</script>

@endsection