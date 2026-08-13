<div class="filters-grid">

    <div class="filter-field">

        <label>
            Nombre del periodo
        </label>

        <input
            type="text"
            name="name"
            class="filter-control"
            value="{{ old(
                'name',
                $period->name ?? ''
            ) }}"
            placeholder="Ej. Enero - Junio 2027"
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
            Fecha de inicio
        </label>

        <input
            type="date"
            name="start_date"
            class="filter-control"
            value="{{ old(
                'start_date',
                isset($period)
                    ? $period->start_date->format('Y-m-d')
                    : ''
            ) }}"
            required
        >

        @error('start_date')

            <small style="color:#dc2626;">
                {{ $message }}
            </small>

        @enderror

    </div>


    <div class="filter-field">

        <label>
            Fecha de término
        </label>

        <input
            type="date"
            name="end_date"
            class="filter-control"
            value="{{ old(
                'end_date',
                isset($period)
                    ? $period->end_date->format('Y-m-d')
                    : ''
            ) }}"
            required
        >

        @error('end_date')

            <small style="color:#dc2626;">
                {{ $message }}
            </small>

        @enderror

    </div>


    <div class="filter-field">

        <label>
            Estado inicial
        </label>

        @php
            $selectedActive =
                old(
                    'active',
                    isset($period)
                        ? (int) $period->active
                        : 0
                );
        @endphp

        <select
            name="active"
            class="filter-control"
            required
        >

            <option
                value="0"
                @selected(
                    (int) $selectedActive === 0
                )
            >
                Próximo
            </option>

            <option
                value="1"
                @selected(
                    (int) $selectedActive === 1
                )
            >
                Activo
            </option>

        </select>


        <small
            style="
                display:block;
                margin-top:6px;
                color:#64748b;
                font-size:10px;
                line-height:1.5;
            "
        >
            Los periodos nuevos normalmente se registran
            como <strong>Próximos</strong> y se activan
            cuando corresponde iniciar el ciclo.
        </small>


        @error('active')

            <small
                style="
                    display:block;
                    margin-top:6px;
                    color:#dc2626;
                "
            >
                {{ $message }}
            </small>

        @enderror

    </div>

</div>


@if(
    isset($activePeriod) &&
    $activePeriod &&
    (
        !isset($period) ||
        $activePeriod->id !== $period->id
    )
)

    <div
        style="
            margin-top:18px;
            padding:14px 16px;
            border-radius:12px;
            background:#fff7ed;
            color:#9a3412;
            border:1px solid #fed7aa;
            font-size:12px;
            line-height:1.6;
        "
    >
        <strong>
            Periodo activo actual:
        </strong>

        {{ $activePeriod->name }}.

        <br><br>

        Mientras este periodo continúe activo,
        SchoolBio no permitirá activar otro.

        Primero deberás

        <strong>
            finalizar el periodo actual
        </strong>

        desde Periodos académicos.
    </div>

@endif


@if(
    isset($period) &&
    $period &&
    $period->status ===
        \App\Models\AcademicPeriod::STATUS_ACTIVE
)

    <div
        style="
            margin-top:18px;
            padding:14px 16px;
            border-radius:12px;
            background:#eff6ff;
            color:#1e40af;
            border:1px solid #bfdbfe;
            font-size:12px;
            line-height:1.6;
        "
    >
        Este periodo se encuentra actualmente

        <strong>
            Activo
        </strong>.

        <br>

        Para cerrarlo no cambies su estado desde aquí.
        Utiliza la opción

        <strong>
            Finalizar periodo
        </strong>

        desde la pantalla de Periodos académicos.
    </div>

@endif


<div class="filters-actions">

    <button
        type="submit"
        class="btn btn-primary"
    >
        {{
            isset($period) && $period
                ? 'Guardar cambios'
                : 'Guardar periodo'
        }}
    </button>

    <a
        href="{{ route(
            'admin.periods.index'
        ) }}"
        class="btn btn-secondary"
    >
        Cancelar
    </a>

</div>