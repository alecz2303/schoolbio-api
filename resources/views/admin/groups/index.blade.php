@extends('layouts.admin')

@section('title', 'Grupos - SchoolBio')

@section('content')

<div class="page-header">

    <div>

        <h1 class="page-title">
            Grupos
        </h1>

        <div class="page-description">
            Consulta la estructura académica y los alumnos inscritos.
        </div>

    </div>

    <div
        style="
            display:flex;
            align-items:center;
            gap:12px;
            flex-wrap:wrap;
        "
    >

        <div class="period-badge">

            <span>
                Periodo activo
            </span>

            <strong>
                {{ $activePeriod?->name ?? 'Sin periodo activo' }}
            </strong>

        </div>

        <a
            href="{{ route('admin.groups.create') }}"
            class="btn btn-primary"
        >
            + Nuevo grupo
        </a>

    </div>

</div>


{{-- RESUMEN --}}

<div class="students-summary">

    <div class="mini-stat">

        <div class="mini-stat-label">
            Grupos registrados
        </div>

        <div class="mini-stat-value">
            {{ number_format($totalGroups) }}
        </div>

    </div>


    <div class="mini-stat">

        <div class="mini-stat-label">
            Grupos activos
        </div>

        <div class="mini-stat-value">
            {{ number_format($activeGroups) }}
        </div>

    </div>


    <div class="mini-stat">

        <div class="mini-stat-label">
            Alumnos inscritos
        </div>

        <div class="mini-stat-value">
            {{ number_format($studentsInGroups) }}
        </div>

    </div>

</div>


{{-- FILTROS --}}

<div class="filters-card">

    <form
        method="GET"
        action="{{ route('admin.groups.index') }}"
    >

        <div class="filters-grid">

            <div class="filter-field">

                <label>
                    Buscar
                </label>

                <input
                    type="text"
                    name="search"
                    class="filter-control"
                    value="{{ request('search') }}"
                    placeholder="Grupo, grado o programa"
                >

            </div>


            <div class="filter-field">

                <label>
                    Turno
                </label>

                <select
                    name="shift"
                    class="filter-control"
                >

                    <option value="">
                        Todos los turnos
                    </option>

                    @foreach($shifts as $shift)

                        <option
                            value="{{ $shift }}"
                            @selected(
                                request('shift') === $shift
                            )
                        >
                            {{ $shift }}
                        </option>

                    @endforeach

                </select>

            </div>


            <div class="filter-field">

                <label>
                    Programa
                </label>

                <select
                    name="program"
                    class="filter-control"
                >

                    <option value="">
                        Todos los programas
                    </option>

                    @foreach($programs as $program)

                        <option
                            value="{{ $program }}"
                            @selected(
                                request('program') === $program
                            )
                        >
                            {{ $program }}
                        </option>

                    @endforeach

                </select>

            </div>


            <div class="filter-field">

                <label>
                    Estado
                </label>

                <select
                    name="status"
                    class="filter-control"
                >

                    <option value="">
                        Todos
                    </option>

                    <option
                        value="active"
                        @selected(
                            request('status') === 'active'
                        )
                    >
                        Activos
                    </option>

                    <option
                        value="inactive"
                        @selected(
                            request('status') === 'inactive'
                        )
                    >
                        Inactivos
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
                href="{{ route('admin.groups.index') }}"
                class="btn btn-secondary"
            >
                Limpiar
            </a>

        </div>

    </form>

</div>


{{-- TABLA --}}

<div class="card">

    <div class="results-bar">

        <div>

            <div class="card-title">
                Catálogo de grupos
            </div>

            <div class="card-subtitle">
                Grupos disponibles para la escuela.
            </div>

        </div>

        <div class="results-count">

            <strong>
                {{ number_format($groups->total()) }}
            </strong>

            grupos encontrados

        </div>

    </div>


    @if($groups->count())

        <div class="table-wrap">

            <table>

                <thead>

                <tr>
                    <th>Grupo</th>
                    <th>Grado</th>
                    <th>Turno</th>
                    <th>Programa</th>
                    <th>Alumnos</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>

                </thead>


                <tbody>

                @foreach($groups as $group)

                    <tr>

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
                                        ID {{ $group->id }}
                                    </div>

                                </div>

                            </div>

                        </td>


                        <td>
                            {{ $group->grade_name ?? '—' }}
                        </td>


                        <td>
                            {{ $group->shift_name ?? '—' }}
                        </td>


                        <td>
                            {{ $group->program_name ?? '—' }}
                        </td>


                        <td>

                            <div class="group-students">

                                <span class="group-students-number">
                                    {{ $group->active_enrollments_count }}
                                </span>

                                <span class="group-students-label">
                                    alumnos
                                </span>

                            </div>

                        </td>


                        <td>

                            @if($group->active)

                                <span class="pill pill-green">
                                    Activo
                                </span>

                            @else

                                <span class="pill pill-red">
                                    Inactivo
                                </span>

                            @endif

                        </td>

                        <td>

                            <div
                                style="
                                    display:flex;
                                    align-items:center;
                                    gap:8px;
                                    flex-wrap:wrap;
                                "
                            >

                                <a
                                    href="{{ route(
                                        'admin.groups.edit',
                                        $group
                                    ) }}"
                                    class="btn btn-secondary"
                                >
                                    Editar
                                </a>


                                <form
                                    method="POST"
                                    action="{{ route(
                                        'admin.groups.toggle-status',
                                        $group
                                    ) }}"
                                    class="group-status-form"
                                    data-group-name="{{ $group->name }}"
                                    data-current-status="{{ $group->active ? 'active' : 'inactive' }}"
                                >

                                    @csrf
                                    @method('PATCH')

                                    @if($group->active)

                                        <button
                                            type="submit"
                                            class="btn btn-danger"
                                        >
                                            Desactivar
                                        </button>

                                    @else

                                        <button
                                            type="submit"
                                            class="btn btn-primary"
                                        >
                                            Activar
                                        </button>

                                    @endif

                                </form>

                            </div>

                        </td>

                    </tr>

                @endforeach

                </tbody>

            </table>

        </div>


        @if($groups->hasPages())

            <div class="pagination-wrap">

                <div class="pagination">

                    @if($groups->onFirstPage())

                        <span class="disabled">
                            ←
                        </span>

                    @else

                        <a
                            href="{{ $groups->previousPageUrl() }}"
                        >
                            ←
                        </a>

                    @endif


                    @foreach(
                        range(
                            max(1, $groups->currentPage() - 2),
                            min(
                                $groups->lastPage(),
                                $groups->currentPage() + 2
                            )
                        )
                        as $page
                    )

                        @if(
                            $page ===
                            $groups->currentPage()
                        )

                            <span class="active">
                                {{ $page }}
                            </span>

                        @else

                            <a
                                href="{{ $groups->url($page) }}"
                            >
                                {{ $page }}
                            </a>

                        @endif

                    @endforeach


                    @if($groups->hasMorePages())

                        <a
                            href="{{ $groups->nextPageUrl() }}"
                        >
                            →
                        </a>

                    @else

                        <span class="disabled">
                            →

                        </span>

                    @endif

                </div>

            </div>

        @endif


    @else

        <div class="empty">
            No se encontraron grupos con los filtros seleccionados.
        </div>

    @endif

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const forms =
        document.querySelectorAll(
            '.group-status-form'
        );

    forms.forEach(function (form) {

        form.addEventListener(
            'submit',
            function (event) {

                event.preventDefault();

                const groupName =
                    form.dataset.groupName;

                const currentStatus =
                    form.dataset.currentStatus;

                const isActive =
                    currentStatus === 'active';

                Swal.fire({

                    title: isActive
                        ? '¿Desactivar grupo?'
                        : '¿Activar grupo?',

                    html: isActive
                        ? `
                            <div style="
                                color:#64748b;
                                font-size:14px;
                                line-height:1.6;
                            ">
                                Estás por desactivar el grupo
                                <strong style="color:#0f172a;">
                                    ${escapeHtml(groupName)}
                                </strong>.
                                <br><br>
                                Sus alumnos e inscripciones
                                permanecerán en el historial.
                            </div>
                        `
                        : `
                            <div style="
                                color:#64748b;
                                font-size:14px;
                                line-height:1.6;
                            ">
                                Estás por activar nuevamente
                                el grupo
                                <strong style="color:#0f172a;">
                                    ${escapeHtml(groupName)}
                                </strong>.
                            </div>
                        `,

                    icon: isActive
                        ? 'warning'
                        : 'question',

                    showCancelButton: true,

                    confirmButtonText: isActive
                        ? 'Sí, desactivar'
                        : 'Sí, activar',

                    cancelButtonText:
                        'Cancelar',

                    reverseButtons: true,

                    focusCancel: true,

                    confirmButtonColor: isActive
                        ? '#dc2626'
                        : '#2563eb',

                    cancelButtonColor:
                        '#64748b',

                    customClass: {
                        popup:
                            'schoolbio-confirm'
                    }

                }).then(function (result) {

                    if (result.isConfirmed) {
                        form.submit();
                    }

                });

            }
        );

    });


    function escapeHtml(value) {

        const div =
            document.createElement('div');

        div.textContent =
            value ?? '';

        return div.innerHTML;
    }

});
</script>

@endsection