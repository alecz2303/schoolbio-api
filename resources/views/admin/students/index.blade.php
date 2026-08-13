@extends('layouts.admin')

@section('title', 'Alumnos - SchoolBio')

@section('content')

<div class="page-header">

    <div>

        <h1 class="page-title">
            Alumnos
        </h1>

        <div class="page-description">
            Catálogo académico de alumnos registrados en SchoolBio.
        </div>

    </div>


    <div class="students-header-actions">

        <a
            href="{{ route('admin.students.import') }}"
            class="btn btn-secondary"
        >
            Importar CSV
        </a>


        <a
            href="{{ route('admin.students.create') }}"
            class="btn btn-primary"
        >
            + Nuevo alumno
        </a>

    </div>

</div>


{{-- =========================================================
     RESUMEN
     ========================================================= --}}

<div class="students-summary">

    <div class="mini-stat">

        <div class="mini-stat-label">
            Alumnos registrados
        </div>

        <div class="mini-stat-value">
            {{ number_format($totalStudents) }}
        </div>

    </div>


    <div class="mini-stat">

        <div class="mini-stat-label">
            Alumnos activos
        </div>

        <div class="mini-stat-value">
            {{ number_format($activeStudents) }}
        </div>

    </div>


    <div class="mini-stat">

        <div class="mini-stat-label">
            Inscritos en periodo
        </div>

        <div class="mini-stat-value">
            {{ number_format($enrolledStudents) }}
        </div>

    </div>

</div>


{{-- =========================================================
     FILTROS DINÁMICOS
     ========================================================= --}}

<div class="filters-card students-filter-card">

    <form
        method="GET"
        action="{{ route('admin.students.index') }}"
        id="students-filter-form"
        autocomplete="off"
    >

        <div class="filters-grid">

            <div class="filter-field students-search-field">

                <label for="students-search">
                    Buscar alumno
                </label>


                <div class="students-search-control">

                    <span class="students-search-icon">
                        ⌕
                    </span>


                    <input
                        type="search"
                        id="students-search"
                        name="search"
                        class="filter-control"
                        placeholder="Nombre, matrícula, CURP, teléfono..."
                        value="{{ request('search') }}"
                    >


                    <div
                        id="students-search-spinner"
                        class="students-search-spinner"
                        aria-hidden="true"
                    ></div>

                </div>


                <small class="students-filter-help">
                    La búsqueda se actualiza automáticamente mientras escribes.
                </small>

            </div>


            <div class="filter-field">

                <label for="students-group-filter">
                    Grupo
                </label>

                <select
                    id="students-group-filter"
                    name="group_id"
                    class="filter-control students-auto-filter"
                >

                    <option value="">
                        Todos los grupos
                    </option>


                    @foreach($groups as $group)

                        <option
                            value="{{ $group->id }}"
                            @selected(
                                request('group_id') ==
                                $group->id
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

                <label for="students-status-filter">
                    Estado del alumno
                </label>

                <select
                    id="students-status-filter"
                    name="status"
                    class="filter-control students-auto-filter"
                >

                    <option value="">
                        Todos
                    </option>


                    <option
                        value="active"
                        @selected(
                            request('status') ===
                            'active'
                        )
                    >
                        Activos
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
                        value="graduated"
                        @selected(
                            request('status') ===
                            'graduated'
                        )
                    >
                        Egresados
                    </option>

                </select>

            </div>


            <div class="filter-field">

                <label for="students-enrollment-filter">
                    Inscripción
                </label>

                <select
                    id="students-enrollment-filter"
                    name="enrollment_status"
                    class="filter-control students-auto-filter"
                >

                    <option value="">
                        Todos
                    </option>


                    <option
                        value="enrolled"
                        @selected(
                            request(
                                'enrollment_status'
                            ) ===
                            'enrolled'
                        )
                    >
                        Inscritos
                    </option>


                    <option
                        value="not_enrolled"
                        @selected(
                            request(
                                'enrollment_status'
                            ) ===
                            'not_enrolled'
                        )
                    >
                        No inscritos
                    </option>

                </select>

            </div>

        </div>


        <div class="students-filter-footer">

            <div
                id="students-filter-status"
                class="students-filter-status"
                aria-live="polite"
            >
                Los filtros se aplican automáticamente.
            </div>


            <button
                type="button"
                id="students-clear-filters"
                class="btn btn-secondary"
            >
                Limpiar filtros
            </button>

        </div>

    </form>

</div>


{{-- =========================================================
     RESULTADOS DINÁMICOS
     ========================================================= --}}

<div
    id="students-results"
    class="students-results-container"
>

    @include(
        'admin.students._results',
        [
            'students' => $students,
        ]
    )

</div>


<style>

.students-header-actions {
    display:flex;
    align-items:center;
    gap:10px;
    flex-wrap:wrap;
}

.students-filter-card {
    position:relative;
}

.students-search-field {
    position:relative;
}

.students-search-control {
    position:relative;
}

.students-search-control
.filter-control {
    padding-left:35px;
    padding-right:37px;
}

.students-search-icon {
    position:absolute;
    left:12px;
    top:50%;

    z-index:2;

    transform:translateY(-50%);

    color:#94a3b8;
    font-size:15px;

    pointer-events:none;
}

.students-search-spinner {
    position:absolute;
    top:50%;
    right:12px;

    width:14px;
    height:14px;

    margin-top:-7px;

    border:2px solid #dbeafe;
    border-top-color:#2563eb;
    border-radius:50%;

    opacity:0;

    animation:
        students-spin .65s linear infinite;

    transition:
        opacity .15s ease;
}

.students-search-spinner.is-visible {
    opacity:1;
}

@keyframes students-spin {
    to {
        transform:rotate(360deg);
    }
}

.students-filter-help {
    display:block;

    margin-top:5px;

    color:#94a3b8;
    font-size:10px;
    line-height:1.4;
}

.students-filter-footer {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;

    margin-top:14px;
}

.students-filter-status {
    display:flex;
    align-items:center;
    gap:6px;

    color:#64748b;
    font-size:11px;
}

.students-filter-status.is-loading {
    color:#2563eb;
}

.students-filter-status.is-error {
    color:#dc2626;
}

.students-results-container {
    position:relative;

    min-height:160px;
}

.students-results-container.is-loading {
    pointer-events:none;
}

.students-results-container.is-loading::after {
    content:"";

    position:absolute;
    inset:0;

    z-index:20;

    border-radius:14px;

    background:
        rgba(248,250,252,.52);

    backdrop-filter:
        blur(1px);
}

.student-cell-link {
    color:inherit;
    text-decoration:none;
}

.student-cell-link:hover
.student-main strong {
    color:#2563eb;
}

.student-actions {
    display:flex;
    align-items:center;
    gap:7px;
    flex-wrap:wrap;
}

.students-empty-state {
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;

    min-height:210px;

    padding:28px;

    text-align:center;
}

.students-empty-icon {
    display:flex;
    align-items:center;
    justify-content:center;

    width:48px;
    height:48px;

    margin-bottom:10px;

    border-radius:14px;

    background:#eff6ff;
    color:#2563eb;

    font-size:22px;
}

.students-empty-state strong {
    color:#0f172a;
    font-size:14px;
}

.students-empty-state span {
    max-width:360px;

    margin-top:5px;

    color:#64748b;
    font-size:12px;
    line-height:1.5;
}

@media (max-width:700px) {

    .students-filter-footer {
        align-items:stretch;
        flex-direction:column;
    }

    .students-filter-footer .btn {
        width:100%;
    }

}

</style>


<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {

        const form =
            document.getElementById(
                'students-filter-form'
            );


        const results =
            document.getElementById(
                'students-results'
            );


        const searchInput =
            document.getElementById(
                'students-search'
            );


        const autoFilters =
            document.querySelectorAll(
                '.students-auto-filter'
            );


        const clearButton =
            document.getElementById(
                'students-clear-filters'
            );


        const spinner =
            document.getElementById(
                'students-search-spinner'
            );


        const filterStatus =
            document.getElementById(
                'students-filter-status'
            );


        if (
            !form ||
            !results
        ) {
            return;
        }


        let debounceTimer = null;
        let activeRequest = null;


        /*
         * =========================================================
         * ESTADO VISUAL
         * =========================================================
         */

        function setLoading(
            loading
        ) {

            results.classList.toggle(
                'is-loading',
                loading
            );


            spinner?.classList.toggle(
                'is-visible',
                loading
            );


            if (loading) {

                filterStatus?.classList.remove(
                    'is-error'
                );

                filterStatus?.classList.add(
                    'is-loading'
                );

                if (filterStatus) {
                    filterStatus.textContent =
                        'Buscando alumnos...';
                }

            } else {

                filterStatus?.classList.remove(
                    'is-loading'
                );
            }
        }


        function setReadyStatus() {

            if (!filterStatus) {
                return;
            }


            filterStatus.classList.remove(
                'is-loading',
                'is-error'
            );


            filterStatus.textContent =
                'Resultados actualizados.';
        }


        function setErrorStatus() {

            if (!filterStatus) {
                return;
            }


            filterStatus.classList.remove(
                'is-loading'
            );


            filterStatus.classList.add(
                'is-error'
            );


            filterStatus.textContent =
                'No fue posible actualizar los resultados.';
        }


        /*
         * =========================================================
         * URL DE FILTROS
         * =========================================================
         */

        function buildFilterUrl(
            pageUrl = null
        ) {

            const baseUrl =
                new URL(
                    pageUrl ||
                    form.action,
                    window.location.origin
                );


            const formData =
                new FormData(
                    form
                );


            /*
             * Al modificar filtros regresamos a página 1.
             * Si estamos navegando la paginación, respetamos
             * el page que ya viene dentro del enlace.
             */
            const page =
                pageUrl
                    ? baseUrl.searchParams.get(
                        'page'
                    )
                    : null;


            baseUrl.search = '';


            for (
                const [
                    key,
                    value
                ]
                of formData.entries()
            ) {

                const cleanValue =
                    String(
                        value
                    ).trim();


                if (
                    cleanValue !== ''
                ) {
                    baseUrl.searchParams.set(
                        key,
                        cleanValue
                    );
                }
            }


            if (page) {
                baseUrl.searchParams.set(
                    'page',
                    page
                );
            }


            return baseUrl;
        }


        /*
         * =========================================================
         * CARGA AJAX
         * =========================================================
         */

        async function loadStudents(
            pageUrl = null
        ) {

            const url =
                buildFilterUrl(
                    pageUrl
                );


            /*
             * Si el usuario sigue escribiendo, cancelamos la
             * petición anterior para evitar resultados fuera
             * de orden.
             */
            if (activeRequest) {
                activeRequest.abort();
            }


            activeRequest =
                new AbortController();


            setLoading(
                true
            );


            try {

                const response =
                    await fetch(
                        url.toString(),
                        {
                            method:
                                'GET',

                            headers: {
                                'X-Requested-With':
                                    'XMLHttpRequest',

                                'Accept':
                                    'text/html',
                            },

                            signal:
                                activeRequest.signal,
                        }
                    );


                if (!response.ok) {
                    throw new Error(
                        'HTTP ' +
                        response.status
                    );
                }


                const html =
                    await response.text();


                results.innerHTML =
                    html;


                /*
                 * Actualizamos la URL del navegador sin recargar.
                 * Esto permite copiar el enlace o usar Atrás.
                 */
                window.history.replaceState(
                    {
                        studentsFilters:
                            true,
                    },
                    '',
                    url.toString()
                );


                setReadyStatus();


            } catch (error) {

                if (
                    error.name ===
                    'AbortError'
                ) {
                    return;
                }


                console.error(
                    'SchoolBio alumnos:',
                    error
                );


                setErrorStatus();


            } finally {

                /*
                 * Solo apagamos el loading si esta sigue siendo
                 * la petición más reciente.
                 */
                if (
                    !activeRequest ||
                    !activeRequest.signal.aborted
                ) {
                    setLoading(
                        false
                    );
                }
            }
        }


        /*
         * =========================================================
         * BÚSQUEDA MIENTRAS ESCRIBES
         * =========================================================
         */

        if (searchInput) {

            searchInput.addEventListener(
                'input',
                function () {

                    window.clearTimeout(
                        debounceTimer
                    );


                    debounceTimer =
                        window.setTimeout(
                            function () {

                                loadStudents();

                            },
                            350
                        );
                }
            );
        }


        /*
         * =========================================================
         * SELECTS INSTANTÁNEOS
         * =========================================================
         */

        autoFilters.forEach(
            function (filter) {

                filter.addEventListener(
                    'change',
                    function () {

                        window.clearTimeout(
                            debounceTimer
                        );


                        loadStudents();
                    }
                );
            }
        );


        /*
         * =========================================================
         * SUBMIT MANUAL / ENTER
         * =========================================================
         */

        form.addEventListener(
            'submit',
            function (event) {

                event.preventDefault();


                window.clearTimeout(
                    debounceTimer
                );


                loadStudents();
            }
        );


        /*
         * =========================================================
         * LIMPIAR
         * =========================================================
         */

        clearButton?.addEventListener(
            'click',
            function () {

                searchInput.value =
                    '';


                autoFilters.forEach(
                    function (filter) {

                        filter.value =
                            '';
                    }
                );


                window.clearTimeout(
                    debounceTimer
                );


                loadStudents();


                searchInput?.focus();
            }
        );


        /*
         * =========================================================
         * PAGINACIÓN AJAX
         * =========================================================
         *
         * Usamos delegación porque los enlaces se reemplazan
         * cada vez que actualizamos #students-results.
         */

        results.addEventListener(
            'click',
            function (event) {

                const paginationLink =
                    event.target.closest(
                        'a[data-students-page]'
                    );


                if (!paginationLink) {
                    return;
                }


                event.preventDefault();


                loadStudents(
                    paginationLink.href
                );


                results.scrollIntoView({
                    behavior:
                        'smooth',

                    block:
                        'start',
                });
            }
        );


        /*
         * =========================================================
         * ACTIVAR / DESACTIVAR
         * =========================================================
         *
         * También usamos delegación para que funcione después
         * de cualquier búsqueda AJAX.
         */

        results.addEventListener(
            'submit',
            function (event) {

                const statusForm =
                    event.target.closest(
                        '.student-status-form'
                    );


                if (!statusForm) {
                    return;
                }


                event.preventDefault();


                const studentName =
                    statusForm
                        .dataset
                        .studentName;


                const currentStatus =
                    statusForm
                        .dataset
                        .currentStatus;


                const isActive =
                    currentStatus ===
                    'active';


                Swal.fire({

                    title:
                        isActive
                            ? '¿Desactivar alumno?'
                            : '¿Activar alumno?',

                    html:
                        isActive
                            ? `
                                <div style="
                                    color:#64748b;
                                    font-size:14px;
                                    line-height:1.6;
                                ">
                                    Estás por desactivar a
                                    <strong style="
                                        color:#0f172a;
                                    ">
                                        ${escapeHtml(
                                            studentName
                                        )}
                                    </strong>.
                                    <br><br>
                                    El alumno conservará su
                                    historial, asistencias e
                                    información académica.
                                </div>
                            `
                            : `
                                <div style="
                                    color:#64748b;
                                    font-size:14px;
                                    line-height:1.6;
                                ">
                                    Estás por activar nuevamente a
                                    <strong style="
                                        color:#0f172a;
                                    ">
                                        ${escapeHtml(
                                            studentName
                                        )}
                                    </strong>.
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
                        '#64748b',

                    customClass: {
                        popup:
                            'schoolbio-confirm',
                    },

                }).then(
                    function (result) {

                        if (
                            result.isConfirmed
                        ) {
                            statusForm.submit();
                        }
                    }
                );
            }
        );


        /*
         * =========================================================
         * HTML SEGURO PARA SWEETALERT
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

    }
);

</script>

@endsection