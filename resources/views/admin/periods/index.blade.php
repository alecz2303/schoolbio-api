@extends('layouts.admin')

@section('title', 'Periodos académicos - SchoolBio')

@section('content')

@php
    $historyByYear =
        $historyPeriods
            ->getCollection()
            ->groupBy(
                function ($period) {
                    return $period
                        ->end_date
                        ->year;
                }
            );

    $nextPeriod =
        $upcomingPeriods
            ->getCollection()
            ->first();
@endphp


<div class="periods-page">

    {{-- =========================================================
         ENCABEZADO
         ========================================================= --}}

    <div class="periods-hero">

        <div>

            <div class="periods-eyebrow">
                Gestión académica
            </div>

            <h1 class="periods-title">
                Periodos académicos
            </h1>

            <div class="periods-description">
                Gestiona el ciclo actual, prepara los siguientes
                y consulta el historial académico de la institución.
            </div>

        </div>


        <a
            href="{{ route(
                'admin.periods.create'
            ) }}"
            class="
                btn
                btn-primary
                periods-new-button
            "
        >
            + Nuevo periodo
        </a>

    </div>


    {{-- =========================================================
         PERIODO ACTIVO
         ========================================================= --}}

    <section class="periods-active-section">

        <div class="periods-section-heading">

            <div>

                <span class="periods-section-kicker">
                    Operación actual
                </span>

                <h2>
                    Periodo activo
                </h2>

            </div>


            @if($activePeriod)

                <span class="periods-live-badge">
                    <span></span>
                    En curso
                </span>

            @endif

        </div>


        @if($activePeriod)

            <div class="period-active-card">

                <div class="period-active-main">

                    <div class="period-active-icon">
                        ◉
                    </div>


                    <div>

                        <div class="period-active-label">
                            Ciclo académico actual
                        </div>

                        <h3>
                            {{ $activePeriod->name }}
                        </h3>

                        <div class="period-active-dates">

                            <span>
                                {{
                                    $activePeriod
                                        ->start_date
                                        ->translatedFormat(
                                            'd M Y'
                                        )
                                }}
                            </span>

                            <strong>→</strong>

                            <span>
                                {{
                                    $activePeriod
                                        ->end_date
                                        ->translatedFormat(
                                            'd M Y'
                                        )
                                }}
                            </span>

                        </div>

                    </div>

                </div>


                <div class="period-active-metrics">

                    <div>

                        <span>
                            Inscritos
                        </span>

                        <strong>
                            {{
                                number_format(
                                    $activePeriod
                                        ->active_enrollments_count
                                )
                            }}
                        </strong>

                    </div>


                    <div>

                        <span>
                            Duración
                        </span>

                        <strong>
                            {{
                                $activePeriod
                                    ->admin_duration_text
                            }}
                        </strong>

                    </div>


                    <div>

                        <span>
                            Días del periodo
                        </span>

                        <strong>
                            {{
                                number_format(
                                    $activePeriod
                                        ->admin_duration_days
                                )
                            }}
                        </strong>

                    </div>

                </div>


                <div class="period-active-actions">

                    <a
                        href="{{ route(
                            'admin.enrollments.index',
                            $activePeriod
                        ) }}"
                        class="
                            btn
                            btn-secondary
                        "
                    >
                        Inscripciones
                    </a>


                    <a
                        href="{{ route(
                            'admin.promotions.index',
                            $activePeriod
                        ) }}"
                        class="
                            btn
                            btn-primary
                        "
                    >
                        Promoción
                    </a>


                    <a
                        href="{{ route(
                            'admin.calendar.edit',
                            $activePeriod
                        ) }}"
                        class="
                            btn
                            btn-secondary
                        "
                    >
                        Calendario
                    </a>


                    <div class="actions-menu">

                        <button
                            type="button"
                            class="
                                actions-menu-button
                                period-more-button
                            "
                            aria-label="Más acciones"
                        >
                            ⋮
                        </button>


                        <div class="actions-menu-dropdown">

                            <a
                                href="{{ route(
                                    'admin.periods.edit',
                                    $activePeriod
                                ) }}"
                                class="actions-menu-item"
                            >
                                ✎&nbsp;&nbsp;Editar periodo
                            </a>


                            <div
                                class="
                                    actions-menu-separator
                                "
                            ></div>


                            <form
                                method="POST"
                                action="{{ route(
                                    'admin.periods.finish',
                                    $activePeriod
                                ) }}"
                                class="period-finish-form"
                                data-period-name="{{
                                    $activePeriod->name
                                }}"
                            >

                                @csrf
                                @method('PATCH')

                                <button
                                    type="submit"
                                    class="
                                        actions-menu-item
                                        actions-menu-item-danger
                                    "
                                >
                                    ⏹&nbsp;&nbsp;Finalizar periodo
                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

        @else

            <div class="period-active-empty">

                <div class="period-active-empty-icon">
                    ◉
                </div>

                <div>

                    <strong>
                        No hay un periodo activo.
                    </strong>

                    <span>
                        Activa uno de los periodos próximos
                        para iniciar la operación académica.
                    </span>

                </div>

            </div>

        @endif

    </section>


    {{-- =========================================================
         PRÓXIMOS PERIODOS
         ========================================================= --}}

    <section class="periods-upcoming-section">

        <div class="periods-section-heading">

            <div>

                <span class="periods-section-kicker">
                    Planeación
                </span>

                <h2>
                    Próximos periodos
                </h2>

                <p>
                    Se muestran en orden cronológico.
                    El ciclo que iniciará primero aparece destacado.
                </p>

            </div>


            <span class="periods-count-badge">
                {{
                    number_format(
                        $upcomingPeriodsCount
                    )
                }}
            </span>

        </div>


        @if($upcomingPeriods->count())

            <div class="periods-upcoming-list">

                @foreach(
                    $upcomingPeriods
                    as $period
                )

                    <article
                        class="
                            upcoming-period
                            {{
                                $loop->first
                                    ? 'is-next'
                                    : ''
                            }}
                        "
                    >

                        <div class="upcoming-period-order">

                            @if($loop->first)

                                <span class="upcoming-next-badge">
                                    Siguiente
                                </span>

                            @else

                                <span class="upcoming-order-number">
                                    {{
                                        (
                                            $upcomingPeriods
                                                ->firstItem()
                                            ??
                                            1
                                        )
                                        +
                                        $loop->index
                                    }}
                                </span>

                            @endif

                        </div>


                        <div class="upcoming-period-main">

                            <h3>
                                {{ $period->name }}
                            </h3>

                            <div class="upcoming-period-dates">

                                {{
                                    $period
                                        ->start_date
                                        ->translatedFormat(
                                            'd M Y'
                                        )
                                }}

                                <span>→</span>

                                {{
                                    $period
                                        ->end_date
                                        ->translatedFormat(
                                            'd M Y'
                                        )
                                }}

                            </div>

                        </div>


                        <div class="upcoming-period-data">

                            <div>

                                <span>
                                    Inscritos
                                </span>

                                <strong>
                                    {{
                                        number_format(
                                            $period
                                                ->active_enrollments_count
                                        )
                                    }}
                                </strong>

                            </div>


                            <div>

                                <span>
                                    Duración
                                </span>

                                <strong>
                                    {{
                                        $period
                                            ->admin_duration_text
                                    }}
                                </strong>

                            </div>

                        </div>


                        <div class="upcoming-period-actions">

                            <a
                                href="{{ route(
                                    'admin.enrollments.index',
                                    $period
                                ) }}"
                                class="
                                    btn
                                    btn-secondary
                                    upcoming-button
                                "
                            >
                                Preparar
                            </a>


                            <div class="actions-menu">

                                <button
                                    type="button"
                                    class="
                                        actions-menu-button
                                        period-more-button
                                    "
                                    aria-label="Más acciones"
                                >
                                    ⋮
                                </button>


                                <div class="actions-menu-dropdown">

                                    <a
                                        href="{{ route(
                                            'admin.periods.edit',
                                            $period
                                        ) }}"
                                        class="actions-menu-item"
                                    >
                                        ✎&nbsp;&nbsp;Editar periodo
                                    </a>


                                    <a
                                        href="{{ route(
                                            'admin.calendar.edit',
                                            $period
                                        ) }}"
                                        class="actions-menu-item"
                                    >
                                        📅&nbsp;&nbsp;Calendario académico
                                    </a>


                                    <a
                                        href="{{ route(
                                            'admin.promotions.index',
                                            $period
                                        ) }}"
                                        class="actions-menu-item"
                                    >
                                        ⇧&nbsp;&nbsp;Promoción
                                    </a>


                                    <div
                                        class="
                                            actions-menu-separator
                                        "
                                    ></div>


                                    <form
                                        method="POST"
                                        action="{{ route(
                                            'admin.periods.activate',
                                            $period
                                        ) }}"
                                        class="period-activate-form"
                                        data-period-name="{{
                                            $period->name
                                        }}"
                                    >

                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="actions-menu-item"
                                            style="
                                                color:#2563eb;
                                            "
                                        >
                                            ▶&nbsp;&nbsp;Activar periodo
                                        </button>

                                    </form>

                                </div>

                            </div>

                        </div>

                    </article>

                @endforeach

            </div>


            @if($upcomingPeriods->hasPages())

                <div class="periods-mini-pagination">

                    @if($upcomingPeriods->onFirstPage())

                        <span class="is-disabled">
                            ← Anterior
                        </span>

                    @else

                        <a
                            href="{{
                                $upcomingPeriods
                                    ->previousPageUrl()
                            }}"
                        >
                            ← Anterior
                        </a>

                    @endif


                    <span>
                        Página
                        {{
                            $upcomingPeriods
                                ->currentPage()
                        }}
                        de
                        {{
                            $upcomingPeriods
                                ->lastPage()
                        }}
                    </span>


                    @if($upcomingPeriods->hasMorePages())

                        <a
                            href="{{
                                $upcomingPeriods
                                    ->nextPageUrl()
                            }}"
                        >
                            Siguiente →
                        </a>

                    @else

                        <span class="is-disabled">
                            Siguiente →
                        </span>

                    @endif

                </div>

            @endif

        @else

            <div class="periods-empty-block">

                <strong>
                    No hay periodos próximos.
                </strong>

                <span>
                    Puedes registrar el siguiente ciclo
                    con el botón “Nuevo periodo”.
                </span>

            </div>

        @endif

    </section>


    {{-- =========================================================
         HISTORIAL ACADÉMICO
         ========================================================= --}}

    <section class="periods-history-section">

        <div class="periods-history-header">

            <div>

                <span class="periods-section-kicker">
                    Archivo histórico
                </span>

                <h2>
                    Historial académico
                </h2>

                <p>
                    Consulta los ciclos cerrados sin mezclarlos
                    con la operación actual.
                </p>

            </div>


            <span class="periods-count-badge is-slate">
                {{
                    number_format(
                        $finishedPeriods
                    )
                }}
            </span>

        </div>


        <div class="history-toolbar">

            <form
                method="GET"
                action="{{ route(
                    'admin.periods.index'
                ) }}"
                class="history-search-form"
            >

                <div class="history-search">

                    <span>⌕</span>

                    <input
                        type="text"
                        name="history_search"
                        value="{{
                            request(
                                'history_search'
                            )
                        }}"
                        placeholder="Buscar en el historial..."
                    >

                </div>


                <select
                    name="history_year"
                    class="history-year"
                >

                    <option value="">
                        Todos los años
                    </option>

                    @foreach(
                        $historyYears
                        as $year
                    )

                        <option
                            value="{{ $year }}"
                            @selected(
                                (string)
                                request(
                                    'history_year'
                                )
                                ===
                                (string)
                                $year
                            )
                        >
                            {{ $year }}
                        </option>

                    @endforeach

                </select>


                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    Filtrar
                </button>


                @if(
                    request()->filled(
                        'history_search'
                    ) ||
                    request()->filled(
                        'history_year'
                    )
                )

                    <a
                        href="{{ route(
                            'admin.periods.index'
                        ) }}#historial"
                        class="btn btn-secondary"
                    >
                        Limpiar
                    </a>

                @endif

            </form>


            <div class="history-results">
                {{
                    number_format(
                        $historyPeriods
                            ->total()
                    )
                }}
                resultados
            </div>

        </div>


        <div id="historial">

            @if($historyPeriods->count())

                <div class="history-years">

                    @foreach(
                        $historyByYear
                        as $year => $yearPeriods
                    )

                        <div class="history-year-group">

                            <div class="history-year-heading">

                                <strong>
                                    {{ $year }}
                                </strong>

                                <span></span>

                            </div>


                            <div class="history-periods">

                                @foreach(
                                    $yearPeriods
                                    as $period
                                )

                                    <article class="history-period">

                                        <div class="history-period-icon">
                                            ✓
                                        </div>


                                        <div class="history-period-main">

                                            <strong>
                                                {{ $period->name }}
                                            </strong>

                                            <span>

                                                {{
                                                    $period
                                                        ->start_date
                                                        ->format(
                                                            'd/m/Y'
                                                        )
                                                }}

                                                →

                                                {{
                                                    $period
                                                        ->end_date
                                                        ->format(
                                                            'd/m/Y'
                                                        )
                                                }}

                                            </span>

                                        </div>


                                        <div class="history-period-enrolled">

                                            <strong>
                                                {{
                                                    number_format(
                                                        $period
                                                            ->active_enrollments_count
                                                    )
                                                }}
                                            </strong>

                                            <span>
                                                inscritos
                                            </span>

                                        </div>


                                        <div class="history-period-closed">

                                            <span>
                                                Finalizado
                                            </span>

                                            <strong>

                                                @if($period->closed_at)

                                                    {{
                                                        $period
                                                            ->closed_at
                                                            ->format(
                                                                'd/m/Y'
                                                            )
                                                    }}

                                                @else

                                                    —

                                                @endif

                                            </strong>

                                        </div>


                                        <button
                                            type="button"
                                            class="
                                                btn
                                                btn-secondary
                                                history-detail-button
                                            "
                                            data-name="{{
                                                $period->name
                                            }}"
                                            data-start="{{
                                                $period
                                                    ->start_date
                                                    ->format(
                                                        'd/m/Y'
                                                    )
                                            }}"
                                            data-end="{{
                                                $period
                                                    ->end_date
                                                    ->format(
                                                        'd/m/Y'
                                                    )
                                            }}"
                                            data-duration="{{
                                                $period
                                                    ->admin_duration_text
                                            }}"
                                            data-days="{{
                                                $period
                                                    ->admin_duration_days
                                            }}"
                                            data-enrolled="{{
                                                $period
                                                    ->active_enrollments_count
                                            }}"
                                            data-closed="{{
                                                $period->closed_at
                                                    ? $period
                                                        ->closed_at
                                                        ->format(
                                                            'd/m/Y H:i'
                                                        )
                                                    : 'Sin fecha registrada'
                                            }}"
                                            data-enrollments-url="{{
                                                route(
                                                    'admin.enrollments.index',
                                                    $period
                                                )
                                            }}"
                                        >
                                            Ver resumen
                                        </button>

                                    </article>

                                @endforeach

                            </div>

                        </div>

                    @endforeach

                </div>


                @if($historyPeriods->hasPages())

                    <div class="history-pagination">

                        <div>
                            Mostrando
                            <strong>
                                {{
                                    $historyPeriods
                                        ->firstItem()
                                }}
                            </strong>
                            a
                            <strong>
                                {{
                                    $historyPeriods
                                        ->lastItem()
                                }}
                            </strong>
                            de
                            <strong>
                                {{
                                    $historyPeriods
                                        ->total()
                                }}
                            </strong>
                        </div>


                        <div class="history-page-actions">

                            @if(
                                $historyPeriods
                                    ->onFirstPage()
                            )

                                <span class="history-page-button is-disabled">
                                    ←
                                </span>

                            @else

                                <a
                                    href="{{
                                        $historyPeriods
                                            ->previousPageUrl()
                                    }}#historial"
                                    class="history-page-button"
                                >
                                    ←
                                </a>

                            @endif


                            <span class="history-page-current">
                                {{
                                    $historyPeriods
                                        ->currentPage()
                                }}
                                /
                                {{
                                    $historyPeriods
                                        ->lastPage()
                                }}
                            </span>


                            @if(
                                $historyPeriods
                                    ->hasMorePages()
                            )

                                <a
                                    href="{{
                                        $historyPeriods
                                            ->nextPageUrl()
                                    }}#historial"
                                    class="history-page-button"
                                >
                                    →
                                </a>

                            @else

                                <span class="history-page-button is-disabled">
                                    →
                                </span>

                            @endif

                        </div>

                    </div>

                @endif

            @else

                <div class="periods-empty-block">

                    <strong>
                        No hay periodos finalizados
                        con estos filtros.
                    </strong>

                    <span>
                        El historial aparecerá aquí
                        conforme se cierren ciclos académicos.
                    </span>

                </div>

            @endif

        </div>

    </section>


    {{-- =========================================================
         NOTA
         ========================================================= --}}

    <div class="periods-info">

        <div class="periods-info-icon">
            i
        </div>

        <div>

            <strong>
                Ciclo de vida
            </strong>

            <span>
                Próximo → Activo → Finalizado.
                Un periodo cerrado permanece en el historial
                y no puede reactivarse desde la operación normal.
            </span>

        </div>

    </div>

</div>


{{-- =============================================================
     MODAL DE HISTORIAL
     ============================================================= --}}

<div
    class="period-modal-backdrop"
    id="period-history-modal"
    aria-hidden="true"
>

    <div
        class="period-modal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="period-modal-title"
    >

        <div class="period-modal-header">

            <div>

                <span>
                    Periodo finalizado
                </span>

                <h3 id="period-modal-title">
                    —
                </h3>

            </div>


            <button
                type="button"
                class="period-modal-close"
                data-close-period-modal
                aria-label="Cerrar"
            >
                ×
            </button>

        </div>


        <div class="period-modal-body">

            <div class="period-modal-status">

                <span>✓</span>

                <div>

                    <strong>
                        Ciclo académico cerrado
                    </strong>

                    <small id="period-modal-closed">
                        —
                    </small>

                </div>

            </div>


            <div class="period-modal-grid">

                <div>

                    <span>
                        Fecha de inicio
                    </span>

                    <strong id="period-modal-start">
                        —
                    </strong>

                </div>


                <div>

                    <span>
                        Fecha de término
                    </span>

                    <strong id="period-modal-end">
                        —
                    </strong>

                </div>


                <div>

                    <span>
                        Duración
                    </span>

                    <strong id="period-modal-duration">
                        —
                    </strong>

                </div>


                <div>

                    <span>
                        Días del periodo
                    </span>

                    <strong id="period-modal-days">
                        —
                    </strong>

                </div>


                <div>

                    <span>
                        Inscritos
                    </span>

                    <strong id="period-modal-enrolled">
                        —
                    </strong>

                </div>

            </div>

        </div>


        <div class="period-modal-footer">

            <button
                type="button"
                class="btn btn-secondary"
                data-close-period-modal
            >
                Cerrar
            </button>


            <a
                href="#"
                class="btn btn-primary"
                id="period-modal-enrollments"
            >
                Ver inscripciones
            </a>

        </div>

    </div>

</div>


<style>
.periods-page {
    display:grid;
    gap:22px;
}

.periods-hero {
    display:flex;
    align-items:flex-end;
    justify-content:space-between;
    gap:22px;
}

.periods-eyebrow {
    margin-bottom:6px;
    font-size:9px;
    font-weight:900;
    letter-spacing:.1em;
    text-transform:uppercase;
    color:#2563eb;
}

.periods-title {
    margin:0;
    font-size:33px;
    line-height:1.1;
    font-weight:950;
    letter-spacing:-.04em;
    color:#0f172a;
}

.periods-description {
    margin-top:7px;
    max-width:720px;
    font-size:13px;
    line-height:1.5;
    color:#64748b;
}

.periods-new-button {
    min-height:44px;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    padding:0 17px;
}

.periods-section-heading,
.periods-history-header {
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    gap:18px;
}

.periods-section-kicker {
    display:block;
    margin-bottom:4px;
    font-size:8px;
    font-weight:900;
    letter-spacing:.08em;
    text-transform:uppercase;
    color:#94a3b8;
}

.periods-section-heading h2,
.periods-history-header h2 {
    margin:0;
    font-size:17px;
    font-weight:950;
    letter-spacing:-.02em;
    color:#0f172a;
}

.periods-section-heading p,
.periods-history-header p {
    margin:5px 0 0;
    font-size:10px;
    color:#64748b;
}

.periods-live-badge {
    display:inline-flex;
    align-items:center;
    gap:7px;
    padding:7px 10px;
    border-radius:999px;
    background:#ecfdf5;
    color:#047857;
    font-size:8px;
    font-weight:900;
    text-transform:uppercase;
}

.periods-live-badge span {
    width:7px;
    height:7px;
    border-radius:50%;
    background:#22c55e;
    box-shadow:
        0 0 0 4px rgba(34,197,94,.1);
}

.periods-active-section {
    display:grid;
    gap:11px;
}

.period-active-card {
    display:grid;
    grid-template-columns:
        minmax(280px,1.15fr)
        minmax(360px,1fr)
        auto;
    align-items:center;
    gap:24px;
    padding:22px;
    border:1px solid #bbf7d0;
    border-radius:19px;
    background:
        linear-gradient(
            135deg,
            #f0fdf4 0%,
            #ffffff 55%
        );
    box-shadow:
        0 13px 36px rgba(22,163,74,.06);
}

.period-active-main {
    display:flex;
    align-items:center;
    gap:14px;
}

.period-active-icon {
    width:50px;
    height:50px;
    flex:0 0 50px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:15px;
    background:#dcfce7;
    color:#16a34a;
    font-size:20px;
    font-weight:900;
}

.period-active-label {
    font-size:8px;
    font-weight:900;
    letter-spacing:.07em;
    text-transform:uppercase;
    color:#16a34a;
}

.period-active-main h3 {
    margin:3px 0 0;
    font-size:18px;
    font-weight:950;
    letter-spacing:-.02em;
    color:#14532d;
}

.period-active-dates {
    display:flex;
    align-items:center;
    gap:7px;
    margin-top:6px;
    font-size:9px;
    color:#4b7b5b;
}

.period-active-dates strong {
    color:#22c55e;
}

.period-active-metrics {
    display:grid;
    grid-template-columns:
        repeat(
            3,
            minmax(0,1fr)
        );
    gap:10px;
}

.period-active-metrics > div {
    min-height:70px;
    display:flex;
    flex-direction:column;
    justify-content:center;
    padding:11px 13px;
    border:1px solid #dcfce7;
    border-radius:12px;
    background:
        rgba(255,255,255,.82);
}

.period-active-metrics span {
    font-size:7px;
    font-weight:900;
    letter-spacing:.06em;
    text-transform:uppercase;
    color:#86a78f;
}

.period-active-metrics strong {
    margin-top:5px;
    font-size:12px;
    color:#14532d;
}

.period-active-actions {
    display:flex;
    align-items:center;
    justify-content:flex-end;
    gap:7px;
    white-space:nowrap;
}

.period-active-empty {
    display:flex;
    align-items:center;
    gap:13px;
    padding:20px;
    border:1px dashed #cbd5e1;
    border-radius:17px;
    background:#ffffff;
}

.period-active-empty-icon {
    width:43px;
    height:43px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:12px;
    background:#f1f5f9;
    color:#94a3b8;
}

.period-active-empty strong {
    display:block;
    font-size:11px;
    color:#334155;
}

.period-active-empty span {
    display:block;
    margin-top:3px;
    font-size:9px;
    color:#94a3b8;
}

.periods-upcoming-section,
.periods-history-section {
    overflow:visible;
    border:1px solid #e2e8f0;
    border-radius:18px;
    background:#ffffff;
    box-shadow:
        0 10px 30px rgba(15,23,42,.04);
}

.periods-upcoming-section
.periods-section-heading,
.periods-history-header {
    padding:18px 20px;
    border-bottom:1px solid #eef2f7;
}

.periods-count-badge {
    min-width:28px;
    height:28px;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    padding:0 9px;
    border-radius:999px;
    background:#fff7ed;
    color:#ea580c;
    font-size:9px;
    font-weight:900;
}

.periods-count-badge.is-slate {
    background:#f1f5f9;
    color:#64748b;
}

.periods-upcoming-list {
    display:grid;
}

.upcoming-period {
    display:grid;
    grid-template-columns:
        84px
        minmax(220px,1.2fr)
        minmax(260px,.85fr)
        auto;
    align-items:center;
    gap:18px;
    min-height:91px;
    padding:14px 20px;
    border-bottom:1px solid #eef2f7;
}

.upcoming-period:last-child {
    border-bottom:none;
}

.upcoming-period.is-next {
    background:
        linear-gradient(
            90deg,
            rgba(249,115,22,.055),
            transparent 42%
        );
}

.upcoming-period-order {
    display:flex;
    align-items:center;
}

.upcoming-next-badge {
    padding:6px 8px;
    border-radius:999px;
    background:#fff7ed;
    color:#ea580c;
    font-size:8px;
    font-weight:900;
    text-transform:uppercase;
}

.upcoming-order-number {
    width:26px;
    height:26px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:8px;
    background:#f8fafc;
    color:#94a3b8;
    font-size:9px;
    font-weight:900;
}

.upcoming-period-main h3 {
    margin:0;
    font-size:12px;
    font-weight:950;
    color:#0f172a;
}

.upcoming-period-dates {
    margin-top:5px;
    font-size:9px;
    color:#64748b;
}

.upcoming-period-dates span {
    margin:0 5px;
    color:#cbd5e1;
}

.upcoming-period-data {
    display:grid;
    grid-template-columns:1fr 1.6fr;
    gap:14px;
}

.upcoming-period-data span {
    display:block;
    margin-bottom:3px;
    font-size:7px;
    font-weight:900;
    letter-spacing:.06em;
    text-transform:uppercase;
    color:#94a3b8;
}

.upcoming-period-data strong {
    display:block;
    font-size:9px;
    color:#475569;
}

.upcoming-period-actions {
    display:flex;
    align-items:center;
    justify-content:flex-end;
    gap:7px;
}

.upcoming-button {
    min-height:36px;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    font-size:9px;
}

.period-more-button {
    width:36px;
    height:36px;
    border:1px solid #dbe3ef;
    border-radius:10px;
    background:#ffffff;
    color:#0f172a;
    font-size:17px;
    cursor:pointer;
}

.actions-menu {
    position:relative;
}

.actions-menu-dropdown {
    right:0;
    min-width:220px;
    z-index:70;
}

.periods-mini-pagination {
    display:flex;
    align-items:center;
    justify-content:flex-end;
    gap:16px;
    padding:12px 18px;
    border-top:1px solid #eef2f7;
    background:#fbfdff;
    font-size:8px;
    color:#94a3b8;
}

.periods-mini-pagination a {
    color:#2563eb;
    font-weight:800;
    text-decoration:none;
}

.periods-mini-pagination .is-disabled {
    color:#cbd5e1;
}

.history-toolbar {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:18px;
    padding:13px 20px;
    border-bottom:1px solid #eef2f7;
    background:#fbfdff;
}

.history-search-form {
    display:flex;
    align-items:center;
    gap:8px;
    flex:1;
}

.history-search {
    position:relative;
    width:min(390px,100%);
}

.history-search > span {
    position:absolute;
    top:50%;
    left:12px;
    transform:translateY(-50%);
    color:#94a3b8;
    font-size:14px;
}

.history-search input,
.history-year {
    min-height:38px;
    box-sizing:border-box;
    border:1px solid #dbe3ef;
    border-radius:10px;
    background:#ffffff;
    color:#0f172a;
    font-size:10px;
    outline:none;
}

.history-search input {
    width:100%;
    padding:0 11px 0 36px;
}

.history-year {
    min-width:150px;
    padding:0 10px;
}

.history-search input:focus,
.history-year:focus {
    border-color:#60a5fa;
    box-shadow:
        0 0 0 3px rgba(37,99,235,.07);
}

.history-results {
    font-size:8px;
    color:#94a3b8;
    white-space:nowrap;
}

.history-years {
    display:grid;
    padding:4px 20px 18px;
}

.history-year-group {
    display:grid;
}

.history-year-heading {
    display:flex;
    align-items:center;
    gap:12px;
    padding:16px 0 8px;
}

.history-year-heading strong {
    font-size:12px;
    color:#475569;
}

.history-year-heading span {
    height:1px;
    flex:1;
    background:#eef2f7;
}

.history-periods {
    display:grid;
    border:1px solid #eef2f7;
    border-radius:13px;
    overflow:hidden;
}

.history-period {
    display:grid;
    grid-template-columns:
        34px
        minmax(220px,1fr)
        90px
        125px
        auto;
    align-items:center;
    gap:14px;
    padding:12px 14px;
    border-bottom:1px solid #eef2f7;
    background:#ffffff;
}

.history-period:last-child {
    border-bottom:none;
}

.history-period:hover {
    background:#fbfdff;
}

.history-period-icon {
    width:30px;
    height:30px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:9px;
    background:#f1f5f9;
    color:#64748b;
    font-size:10px;
    font-weight:900;
}

.history-period-main strong {
    display:block;
    font-size:10px;
    color:#0f172a;
}

.history-period-main span {
    display:block;
    margin-top:3px;
    font-size:8px;
    color:#94a3b8;
}

.history-period-enrolled,
.history-period-closed {
    display:grid;
    gap:2px;
}

.history-period-enrolled strong,
.history-period-closed strong {
    font-size:9px;
    color:#475569;
}

.history-period-enrolled span,
.history-period-closed span {
    font-size:7px;
    font-weight:900;
    letter-spacing:.05em;
    text-transform:uppercase;
    color:#94a3b8;
}

.history-detail-button {
    min-height:34px;
    font-size:8px;
}

.history-pagination {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:14px;
    padding:13px 20px;
    border-top:1px solid #eef2f7;
    background:#fbfdff;
    font-size:8px;
    color:#94a3b8;
}

.history-pagination strong {
    color:#475569;
}

.history-page-actions {
    display:flex;
    align-items:center;
    gap:6px;
}

.history-page-button {
    width:31px;
    height:31px;
    display:flex;
    align-items:center;
    justify-content:center;
    border:1px solid #dbe3ef;
    border-radius:8px;
    background:#ffffff;
    color:#2563eb;
    font-weight:900;
    text-decoration:none;
}

.history-page-button.is-disabled {
    background:#f8fafc;
    color:#cbd5e1;
}

.history-page-current {
    padding:0 7px;
    color:#64748b;
}

.periods-empty-block {
    display:grid;
    gap:4px;
    padding:26px 20px;
    text-align:center;
}

.periods-empty-block strong {
    font-size:10px;
    color:#475569;
}

.periods-empty-block span {
    font-size:8px;
    color:#94a3b8;
}

.periods-info {
    display:flex;
    align-items:center;
    gap:11px;
    padding:12px 14px;
    border:1px solid #dbeafe;
    border-radius:13px;
    background:#eff6ff;
}

.periods-info-icon {
    width:29px;
    height:29px;
    flex:0 0 29px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:50%;
    background:#2563eb;
    color:#ffffff;
    font-size:10px;
    font-weight:900;
}

.periods-info strong {
    display:block;
    font-size:9px;
    color:#1e3a8a;
}

.periods-info span {
    display:block;
    margin-top:2px;
    font-size:8px;
    color:#3b82f6;
}

.period-modal-backdrop {
    position:fixed;
    inset:0;
    z-index:9999;
    display:none;
    align-items:center;
    justify-content:center;
    padding:20px;
    background:rgba(15,23,42,.48);
    backdrop-filter:blur(4px);
}

.period-modal-backdrop.is-open {
    display:flex;
}

.period-modal {
    width:min(570px,100%);
    overflow:hidden;
    border-radius:18px;
    background:#ffffff;
    box-shadow:
        0 30px 90px rgba(15,23,42,.25);
}

.period-modal-header {
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    gap:16px;
    padding:19px 20px;
    border-bottom:1px solid #eef2f7;
}

.period-modal-header span {
    display:block;
    font-size:8px;
    font-weight:900;
    letter-spacing:.07em;
    text-transform:uppercase;
    color:#64748b;
}

.period-modal-header h3 {
    margin:4px 0 0;
    font-size:17px;
    font-weight:950;
    color:#0f172a;
}

.period-modal-close {
    width:34px;
    height:34px;
    border:0;
    border-radius:9px;
    background:#f8fafc;
    color:#64748b;
    font-size:22px;
    line-height:1;
    cursor:pointer;
}

.period-modal-body {
    display:grid;
    gap:16px;
    padding:20px;
}

.period-modal-status {
    display:flex;
    align-items:center;
    gap:10px;
    padding:12px;
    border-radius:12px;
    background:#f8fafc;
}

.period-modal-status > span {
    width:30px;
    height:30px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:50%;
    background:#e2e8f0;
    color:#475569;
    font-size:10px;
    font-weight:900;
}

.period-modal-status strong {
    display:block;
    font-size:10px;
    color:#334155;
}

.period-modal-status small {
    display:block;
    margin-top:2px;
    font-size:8px;
    color:#94a3b8;
}

.period-modal-grid {
    display:grid;
    grid-template-columns:
        repeat(
            2,
            minmax(0,1fr)
        );
    gap:10px;
}

.period-modal-grid > div {
    min-height:70px;
    padding:12px;
    border:1px solid #e2e8f0;
    border-radius:11px;
    background:#ffffff;
}

.period-modal-grid span {
    display:block;
    font-size:7px;
    font-weight:900;
    letter-spacing:.05em;
    text-transform:uppercase;
    color:#94a3b8;
}

.period-modal-grid strong {
    display:block;
    margin-top:5px;
    font-size:11px;
    color:#0f172a;
}

.period-modal-footer {
    display:flex;
    align-items:center;
    justify-content:flex-end;
    gap:8px;
    padding:14px 20px;
    border-top:1px solid #eef2f7;
    background:#fbfdff;
}

@media (max-width:1150px) {

    .period-active-card {
        grid-template-columns:
            1fr 1fr;
    }

    .period-active-actions {
        grid-column:1 / -1;
        justify-content:flex-start;
    }

    .upcoming-period {
        grid-template-columns:
            70px
            minmax(200px,1fr)
            auto;
    }

    .upcoming-period-data {
        grid-column:2;
    }

    .upcoming-period-actions {
        grid-column:3;
        grid-row:1 / span 2;
    }
}

@media (max-width:780px) {

    .periods-hero,
    .periods-section-heading,
    .periods-history-header,
    .history-toolbar,
    .history-pagination {
        align-items:stretch;
        flex-direction:column;
    }

    .periods-hero {
        display:flex;
    }

    .periods-new-button {
        width:100%;
    }

    .period-active-card {
        grid-template-columns:1fr;
    }

    .period-active-metrics {
        grid-template-columns:1fr;
    }

    .period-active-actions {
        grid-column:auto;
        flex-wrap:wrap;
    }

    .period-active-actions .btn {
        flex:1;
    }

    .upcoming-period {
        grid-template-columns:1fr;
        gap:10px;
    }

    .upcoming-period-data,
    .upcoming-period-actions {
        grid-column:auto;
        grid-row:auto;
    }

    .upcoming-period-actions {
        justify-content:flex-start;
    }

    .history-toolbar {
        display:flex;
    }

    .history-search-form {
        align-items:stretch;
        flex-direction:column;
    }

    .history-search,
    .history-year {
        width:100%;
        min-width:0;
    }

    .history-period {
        grid-template-columns:
            34px minmax(0,1fr);
    }

    .history-period-enrolled,
    .history-period-closed,
    .history-detail-button {
        grid-column:2;
    }

    .history-detail-button {
        justify-self:start;
    }

    .history-pagination {
        display:flex;
    }

    .period-modal-grid {
        grid-template-columns:1fr;
    }
}
</style>


<script>
document.addEventListener(
    'DOMContentLoaded',
    function () {

        /*
         * =========================================================
         * MENÚS DE ACCIONES
         * =========================================================
         */

        const actionMenus =
            document.querySelectorAll(
                '.actions-menu'
            );


        actionMenus.forEach(
            function (menu) {

                const button =
                    menu.querySelector(
                        '.actions-menu-button'
                    );


                if (!button) {
                    return;
                }


                button.addEventListener(
                    'click',
                    function (event) {

                        event.stopPropagation();


                        actionMenus.forEach(
                            function (otherMenu) {

                                if (
                                    otherMenu !==
                                    menu
                                ) {

                                    otherMenu
                                        .classList
                                        .remove('open');
                                }
                            }
                        );


                        menu
                            .classList
                            .toggle('open');
                    }
                );
            }
        );


        document.addEventListener(
            'click',
            function () {

                actionMenus.forEach(
                    function (menu) {

                        menu
                            .classList
                            .remove('open');
                    }
                );
            }
        );


        /*
         * =========================================================
         * ACTIVAR PERIODO
         * =========================================================
         */

        const activateForms =
            document.querySelectorAll(
                '.period-activate-form'
            );


        activateForms.forEach(
            function (form) {

                form.addEventListener(
                    'submit',
                    function (event) {

                        event.preventDefault();


                        const periodName =
                            form.dataset.periodName;


                        Swal.fire({

                            title:
                                '¿Activar periodo?',

                            html:
                                `
                                <div
                                    style="
                                        color:#64748b;
                                        font-size:14px;
                                        line-height:1.7;
                                    "
                                >
                                    Estás por activar

                                    <strong
                                        style="
                                            color:#0f172a;
                                        "
                                    >
                                        ${escapeHtml(
                                            periodName
                                        )}
                                    </strong>.

                                    <br><br>

                                    SchoolBio solo permite
                                    un periodo activo.

                                    <br><br>

                                    Si todavía existe otro periodo
                                    activo, primero deberás finalizarlo.
                                </div>
                                `,

                            icon:
                                'question',

                            showCancelButton:
                                true,

                            confirmButtonText:
                                'Sí, activar',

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
         * FINALIZAR PERIODO
         * =========================================================
         */

        const finishForms =
            document.querySelectorAll(
                '.period-finish-form'
            );


        finishForms.forEach(
            function (form) {

                form.addEventListener(
                    'submit',
                    function (event) {

                        event.preventDefault();


                        const periodName =
                            form.dataset.periodName;


                        Swal.fire({

                            title:
                                '¿Finalizar periodo?',

                            html:
                                `
                                <div
                                    style="
                                        color:#64748b;
                                        font-size:14px;
                                        line-height:1.7;
                                        text-align:left;
                                    "
                                >
                                    Estás por finalizar

                                    <strong
                                        style="
                                            color:#0f172a;
                                        "
                                    >
                                        ${escapeHtml(
                                            periodName
                                        )}
                                    </strong>.

                                    <br><br>

                                    Al finalizarlo:

                                    <ul
                                        style="
                                            margin:10px 0 0 18px;
                                            padding:0;
                                        "
                                    >
                                        <li>
                                            dejará de ser el
                                            periodo activo;
                                        </li>

                                        <li>
                                            quedará registrado
                                            como periodo finalizado;
                                        </li>

                                        <li>
                                            no podrá volver a
                                            activarse desde la
                                            operación normal;
                                        </li>

                                        <li>
                                            conservará inscripciones,
                                            asistencias e historial.
                                        </li>
                                    </ul>

                                </div>
                                `,

                            icon:
                                'warning',

                            showCancelButton:
                                true,

                            confirmButtonText:
                                'Sí, finalizar',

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
         * MODAL DE PERIODO FINALIZADO
         * =========================================================
         */

        const modal =
            document.getElementById(
                'period-history-modal'
            );


        const detailButtons =
            document.querySelectorAll(
                '.history-detail-button'
            );


        const closeButtons =
            document.querySelectorAll(
                '[data-close-period-modal]'
            );


        function openHistoryModal(
            button
        ) {

            if (!modal) {
                return;
            }


            document.getElementById(
                'period-modal-title'
            ).textContent =
                button.dataset.name;


            document.getElementById(
                'period-modal-start'
            ).textContent =
                button.dataset.start;


            document.getElementById(
                'period-modal-end'
            ).textContent =
                button.dataset.end;


            document.getElementById(
                'period-modal-duration'
            ).textContent =
                button.dataset.duration;


            document.getElementById(
                'period-modal-days'
            ).textContent =
                button.dataset.days;


            document.getElementById(
                'period-modal-enrolled'
            ).textContent =
                button.dataset.enrolled;


            document.getElementById(
                'period-modal-closed'
            ).textContent =
                'Finalizado: ' +
                button.dataset.closed;


            document.getElementById(
                'period-modal-enrollments'
            ).href =
                button.dataset.enrollmentsUrl;


            modal
                .classList
                .add('is-open');


            modal.setAttribute(
                'aria-hidden',
                'false'
            );


            document.body.style.overflow =
                'hidden';
        }


        function closeHistoryModal() {

            if (!modal) {
                return;
            }


            modal
                .classList
                .remove('is-open');


            modal.setAttribute(
                'aria-hidden',
                'true'
            );


            document.body.style.overflow =
                '';
        }


        detailButtons.forEach(
            function (button) {

                button.addEventListener(
                    'click',
                    function () {

                        openHistoryModal(
                            button
                        );
                    }
                );
            }
        );


        closeButtons.forEach(
            function (button) {

                button.addEventListener(
                    'click',
                    closeHistoryModal
                );
            }
        );


        if (modal) {

            modal.addEventListener(
                'click',
                function (event) {

                    if (
                        event.target ===
                        modal
                    ) {
                        closeHistoryModal();
                    }
                }
            );
        }


        document.addEventListener(
            'keydown',
            function (event) {

                if (
                    event.key ===
                    'Escape'
                ) {
                    closeHistoryModal();
                }
            }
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

    }
);
</script>

@endsection