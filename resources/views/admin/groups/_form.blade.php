<div class="filters-card">

    <div class="filters-grid">

        <div class="filter-field">

            <label>
                Nombre del grupo
            </label>

            <input
                type="text"
                name="name"
                class="filter-control"
                value="{{ old(
                    'name',
                    $group->name ?? ''
                ) }}"
                placeholder="Ej. 3A"
                required
            >

            @error('name')
                <small style="color:#dc2626;">
                    {{ $message }}
                </small>
            @enderror

        </div>


        <div class="filter-field">

            <label>
                Grado
            </label>

            <input
                type="text"
                name="grade_name"
                class="filter-control"
                value="{{ old(
                    'grade_name',
                    $group->grade_name ?? ''
                ) }}"
                placeholder="Ej. 3"
            >

            @error('grade_name')
                <small style="color:#dc2626;">
                    {{ $message }}
                </small>
            @enderror

        </div>


        <div class="filter-field">

            <label>
                Turno
            </label>

            <input
                type="text"
                name="shift_name"
                class="filter-control"
                value="{{ old(
                    'shift_name',
                    $group->shift_name ?? ''
                ) }}"
                placeholder="Ej. Matutino"
            >

            @error('shift_name')
                <small style="color:#dc2626;">
                    {{ $message }}
                </small>
            @enderror

        </div>


        <div class="filter-field">

            <label>
                Programa
            </label>

            <input
                type="text"
                name="program_name"
                class="filter-control"
                value="{{ old(
                    'program_name',
                    $group->program_name ?? ''
                ) }}"
                placeholder="Ej. Secundaria"
            >

            @error('program_name')
                <small style="color:#dc2626;">
                    {{ $message }}
                </small>
            @enderror

        </div>


        <div class="filter-field">

            <label>
                Estado
            </label>

            <select
                name="active"
                class="filter-control"
            >

                <option
                    value="1"
                    @selected(
                        old(
                            'active',
                            isset($group)
                                ? (int) $group->active
                                : 1
                        ) == 1
                    )
                >
                    Activo
                </option>

                <option
                    value="0"
                    @selected(
                        old(
                            'active',
                            isset($group)
                                ? (int) $group->active
                                : 1
                        ) == 0
                    )
                >
                    Inactivo
                </option>

            </select>

        </div>

    </div>


    <div class="filters-actions">

        <button
            type="submit"
            class="btn btn-primary"
        >
            Guardar grupo
        </button>

        <a
            href="{{ route('admin.groups.index') }}"
            class="btn btn-secondary"
        >
            Cancelar
        </a>

    </div>

</div>