@extends('layouts.admin')

@section(
    'title',
    'Calendario académico - SchoolBio'
)

@section('content')

<div class="page-header">

    <div>

        <h1 class="page-title">
            Calendario académico
        </h1>

        <div class="page-description">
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
            Inicio
        </div>

        <div
            style="
                margin-top:8px;
                font-size:16px;
                font-weight:800;
            "
        >
            {{ $period->start_date
                ->format('d/m/Y') }}
        </div>

    </div>


    <div class="mini-stat">

        <div class="mini-stat-label">
            Término
        </div>

        <div
            style="
                margin-top:8px;
                font-size:16px;
                font-weight:800;
            "
        >
            {{ $period->end_date
                ->format('d/m/Y') }}
        </div>

    </div>


    <div class="mini-stat">

        <div class="mini-stat-label">
            Fechas especiales
        </div>

        <div class="mini-stat-value">
            {{ $exceptions->count() }}
        </div>

    </div>

</div>


<div class="filters-card">

    <div class="card-title">
        Días normales de clase
    </div>

    <div class="card-subtitle">
        Selecciona los días de la semana
        en los que normalmente hay clases.
    </div>


    <form
        method="POST"
        action="{{ route(
            'admin.calendar.update',
            $period
        ) }}"
        style="margin-top:18px;"
    >

        @csrf
        @method('PUT')


        <div
            style="
                display:grid;
                grid-template-columns:
                    repeat(
                        auto-fit,
                        minmax(150px, 1fr)
                    );
                gap:12px;
            "
        >

            @php
                $weekDays = [
                    'monday' =>
                        'Lunes',

                    'tuesday' =>
                        'Martes',

                    'wednesday' =>
                        'Miércoles',

                    'thursday' =>
                        'Jueves',

                    'friday' =>
                        'Viernes',

                    'saturday' =>
                        'Sábado',

                    'sunday' =>
                        'Domingo',
                ];
            @endphp


            @foreach(
                $weekDays
                as $field => $label
            )

                <label
                    style="
                        display:flex;
                        gap:10px;
                        align-items:center;
                        padding:14px;
                        border:1px solid
                            var(--border);
                        border-radius:12px;
                        cursor:pointer;
                    "
                >

                    <input
                        type="checkbox"
                        name="{{ $field }}"
                        value="1"
                        @checked(
                            old(
                                $field,
                                $setting->$field
                            )
                        )
                    >

                    <strong>
                        {{ $label }}
                    </strong>

                </label>

            @endforeach

        </div>


        <div
            class="filters-actions"
            style="margin-top:18px;"
        >

            <button
                type="submit"
                class="btn btn-primary"
            >
                Guardar días de clase
            </button>

        </div>

    </form>

</div>


<div
    class="filters-card"
    style="margin-top:22px;"
>

    <div class="card-title">
        Agregar fecha especial
    </div>

    <div class="card-subtitle">
        Registra días festivos,
        vacaciones, suspensiones o
        clases extraordinarias.
    </div>


    <form
        method="POST"
        action="{{ route(
            'admin.calendar.exceptions.store',
            $period
        ) }}"
        style="margin-top:18px;"
    >

        @csrf


        <div class="filters-grid">

            <div class="filter-field">

                <label>
                    Fecha
                </label>

                <input
                    type="date"
                    name="date"
                    class="filter-control"
                    min="{{ $period->start_date
                        ->format('Y-m-d') }}"
                    max="{{ $period->end_date
                        ->format('Y-m-d') }}"
                    required
                >

            </div>


            <div class="filter-field">

                <label>
                    Tipo
                </label>

                <select
                    name="type"
                    class="filter-control"
                    required
                >

                    <option value="">
                        Seleccionar...
                    </option>

                    @foreach(
                        $exceptionTypes
                        as $value => $label
                    )

                        <option
                            value="{{ $value }}"
                        >
                            {{ $label }}
                        </option>

                    @endforeach

                </select>

            </div>


            <div class="filter-field">

                <label>
                    Nombre
                </label>

                <input
                    type="text"
                    name="name"
                    class="filter-control"
                    placeholder="
                        Ej. Día de la Constitución
                    "
                    required
                >

            </div>

        </div>


        <div
            class="filter-field"
            style="margin-top:14px;"
        >

            <label>
                Notas
            </label>

            <textarea
                name="notes"
                class="filter-control"
                rows="3"
                placeholder="
                    Información adicional...
                "
            ></textarea>

        </div>


        <div
            class="filters-actions"
            style="margin-top:18px;"
        >

            <button
                type="submit"
                class="btn btn-primary"
            >
                Agregar fecha especial
            </button>

        </div>

    </form>

</div>


<div
    class="card"
    style="margin-top:22px;"
>

    <div class="results-bar">

        <div>

            <div class="card-title">
                Fechas especiales
            </div>

            <div class="card-subtitle">
                Excepciones del calendario
                de este periodo.
            </div>

        </div>

        <div class="results-count">

            <strong>
                {{ $exceptions->count() }}
            </strong>

            registros

        </div>

    </div>


    @if($exceptions->count())

        <div class="table-wrap">

            <table>

                <thead>

                <tr>
                    <th>Fecha</th>
                    <th>Tipo</th>
                    <th>Nombre</th>
                    <th>Notas</th>
                    <th>Acciones</th>
                </tr>

                </thead>


                <tbody>

                @foreach(
                    $exceptions
                    as $exception
                )

                    <tr>

                        <td>
                            <strong>
                                {{ $exception->date
                                    ->format(
                                        'd/m/Y'
                                    ) }}
                            </strong>
                        </td>


                        <td>

                            <span class="pill pill-blue">

                                {{
                                    $exceptionTypes[
                                        $exception->type
                                    ]
                                    ??
                                    $exception->type
                                }}

                            </span>

                        </td>


                        <td>
                            {{ $exception->name }}
                        </td>


                        <td>
                            {{ $exception->notes
                                ?: '—' }}
                        </td>


                        <td>

                            <form
                                method="POST"
                                action="{{ route(
                                    'admin.calendar.exceptions.destroy',
                                    [
                                        $period,
                                        $exception,
                                    ]
                                ) }}"
                                class="calendar-exception-delete-form"
                                data-name="{{ $exception->name }}"
                            >

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="btn btn-danger"
                                >
                                    Eliminar
                                </button>

                            </form>

                        </td>

                    </tr>

                @endforeach

                </tbody>

            </table>

        </div>

    @else

        <div class="empty">
            No hay fechas especiales registradas.
        </div>

    @endif

</div>


<script>
document.addEventListener(
    'DOMContentLoaded',
    function () {

        const forms =
            document.querySelectorAll(
                '.calendar-exception-delete-form'
            );

        forms.forEach(
            function (form) {

                form.addEventListener(
                    'submit',
                    function (event) {

                        event.preventDefault();

                        const name =
                            form.dataset.name;

                        Swal.fire({

                            title:
                                '¿Eliminar fecha especial?',

                            html:
                                'Se eliminará <strong>' +
                                escapeHtml(name) +
                                '</strong> del calendario.',

                            icon:
                                'warning',

                            showCancelButton:
                                true,

                            confirmButtonText:
                                'Sí, eliminar',

                            cancelButtonText:
                                'Cancelar',

                            reverseButtons:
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