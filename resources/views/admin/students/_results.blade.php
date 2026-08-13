<div class="card students-results-card">

    <div class="results-bar">

        <div>

            <div class="card-title">
                Catálogo de alumnos
            </div>

            <div class="card-subtitle">
                Información académica del periodo actual.
            </div>

        </div>


        <div class="results-count">

            <strong>
                {{ number_format($students->total()) }}
            </strong>

            alumnos encontrados

        </div>

    </div>


    @if($students->count())

        <div class="table-wrap">

            <table>

                <thead>

                    <tr>
                        <th>Alumno</th>
                        <th>Grupo</th>
                        <th>Grado</th>
                        <th>Turno</th>
                        <th>Programa</th>
                        <th>Asistencias</th>
                        <th>Inscripción</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>

                </thead>


                <tbody>

                    @foreach($students as $student)

                        <tr>

                            <td>

                                <a
                                    href="{{ route(
                                        'admin.students.show',
                                        $student
                                    ) }}"
                                    class="student-cell student-cell-link"
                                >

                                    <div class="student-avatar">

                                        {{
                                            mb_strtoupper(
                                                mb_substr(
                                                    $student->full_name,
                                                    0,
                                                    1
                                                )
                                            )
                                        }}

                                    </div>


                                    <div class="student-main">

                                        <strong>
                                            {{ $student->full_name }}
                                        </strong>

                                        <span>
                                            {{ $student->enrollment }}
                                        </span>

                                    </div>

                                </a>

                            </td>


                            <td>
                                {{ $student->admin_group_name ?? '—' }}
                            </td>


                            <td>
                                {{ $student->admin_grade_name ?? '—' }}
                            </td>


                            <td>
                                {{ $student->admin_shift_name ?? '—' }}
                            </td>


                            <td>
                                {{ $student->admin_program_name ?? '—' }}
                            </td>


                            <td>

                                <span class="pill pill-blue">
                                    {{ $student->attendances_count }}
                                </span>

                            </td>


                            <td>

                                @if(
                                    $student->admin_enrollment_status
                                    === 'active'
                                )

                                    <span class="pill pill-green">
                                        Inscrito
                                    </span>

                                @else

                                    <span class="pill pill-gray">
                                        No inscrito
                                    </span>

                                @endif

                            </td>


                            <td>

                                @switch($student->academic_status)

                                    @case('active')

                                        <span class="pill pill-green">
                                            Activo
                                        </span>

                                        @break


                                    @case('temporary_leave')

                                        <span class="pill pill-orange">
                                            Baja temporal
                                        </span>

                                        @break


                                    @case('withdrawn')

                                        <span class="pill pill-red">
                                            Baja definitiva
                                        </span>

                                        @break


                                    @case('graduated')

                                        <span class="pill pill-blue">
                                            Egresado
                                        </span>

                                        @break


                                    @default

                                        <span class="pill pill-gray">
                                            Sin estado
                                        </span>

                                @endswitch

                            </td>


                            <td>

                                <div class="student-actions">

                                    <a
                                        href="{{ route(
                                            'admin.students.show',
                                            $student
                                        ) }}"
                                        class="btn btn-primary"
                                    >
                                        Ver expediente
                                    </a>


                                    <a
                                        href="{{ route(
                                            'admin.students.edit',
                                            $student
                                        ) }}"
                                        class="btn btn-secondary"
                                    >
                                        Editar
                                    </a>


                                    <a
                                        href="{{ route(
                                            'admin.students.history',
                                            $student
                                        ) }}"
                                        class="btn btn-secondary"
                                    >
                                        Historial
                                    </a>


                                    <form
                                        method="POST"
                                        action="{{ route(
                                            'admin.students.toggle-status',
                                            $student
                                        ) }}"
                                        class="student-status-form"
                                        data-student-name="{{
                                            $student->full_name
                                        }}"
                                        data-current-status="{{
                                            $student->academic_status
                                        }}"
                                    >

                                        @csrf
                                        @method('PATCH')


                                        @if(
                                            $student->academic_status ===
                                            'active'
                                        )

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


        @if($students->hasPages())

            <div class="pagination-wrap">

                <div class="pagination">

                    @if($students->onFirstPage())

                        <span class="disabled">
                            ←
                        </span>

                    @else

                        <a
                            href="{{ $students->previousPageUrl() }}"
                            data-students-page
                        >
                            ←
                        </a>

                    @endif


                    @foreach(
                        range(
                            max(
                                1,
                                $students->currentPage() - 2
                            ),
                            min(
                                $students->lastPage(),
                                $students->currentPage() + 2
                            )
                        )
                        as $page
                    )

                        @if(
                            $page ===
                            $students->currentPage()
                        )

                            <span class="active">
                                {{ $page }}
                            </span>

                        @else

                            <a
                                href="{{ $students->url($page) }}"
                                data-students-page
                            >
                                {{ $page }}
                            </a>

                        @endif

                    @endforeach


                    @if($students->hasMorePages())

                        <a
                            href="{{ $students->nextPageUrl() }}"
                            data-students-page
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

        <div class="students-empty-state">

            <div class="students-empty-icon">
                ⌕
            </div>

            <strong>
                No encontramos alumnos
            </strong>

            <span>
                Prueba cambiando el texto de búsqueda
                o alguno de los filtros seleccionados.
            </span>

        </div>

    @endif

</div>