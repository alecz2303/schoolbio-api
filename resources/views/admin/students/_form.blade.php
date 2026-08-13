@php

    $isEditing =
        isset($student) &&
        $student !== null;


    $formAction =
        $isEditing
            ? route(
                'admin.students.update',
                $student
            )
            : route(
                'admin.students.store'
            );


    $selectedGroup =
        old(
            'group_id',
            $currentEnrollment?->group_id
        );


    $studentActive =
        old(
            'active',
            $student
                ? (
                    $student->academic_status ===
                    \App\Models\Student::STATUS_ACTIVE
                        ? 1
                        : 0
                )
                : 1
        );


    $googleMapsKey =
        config(
            'services.google_maps.key'
        );

@endphp


<form
    method="POST"
    action="{{ $formAction }}"
    id="student-form"
>

    @csrf


    @if($isEditing)

        @method('PUT')

    @endif


    {{-- =========================================================
         RESUMEN SUPERIOR
         ========================================================= --}}

    <div class="student-form-hero">

        <div>

            <div class="student-form-kicker">
                Expediente académico
            </div>

            <h2>
                {{
                    $isEditing
                        ? 'Información del alumno'
                        : 'Nuevo expediente'
                }}
            </h2>

            <p>
                Captura la información académica,
                personal y de contacto del alumno.
            </p>

        </div>


        @if($activePeriod)

            <div class="student-period-chip">

                <span>
                    Periodo activo
                </span>

                <strong>
                    {{ $activePeriod->name }}
                </strong>

            </div>

        @else

            <div
                class="
                    student-period-chip
                    is-warning
                "
            >

                <span>
                    Periodo académico
                </span>

                <strong>
                    Sin periodo activo
                </strong>

            </div>

        @endif

    </div>


    {{-- =========================================================
         ERRORES
         ========================================================= --}}

    @if($errors->any())

        <div class="student-form-errors">

            <strong>
                Revisa la información capturada.
            </strong>

            <span>
                Hay campos que necesitan tu atención.
            </span>

        </div>

    @endif


    {{-- =========================================================
         INFORMACIÓN ACADÉMICA
         ========================================================= --}}

    <section class="student-form-card">

        <div class="student-form-card-header">

            <div class="student-form-card-number">
                01
            </div>

            <div>

                <h3>
                    Información académica
                </h3>

                <p>
                    Matrícula, inscripción y grupo actual.
                </p>

            </div>

        </div>


        <div class="student-form-card-body">

            <div class="student-form-grid">

                <div class="student-field">

                    <label for="enrollment">
                        Matrícula
                        <span>*</span>
                    </label>

                    <input
                        type="text"
                        id="enrollment"
                        name="enrollment"
                        class="student-control"
                        value="{{ old(
                            'enrollment',
                            $student?->enrollment
                        ) }}"
                        maxlength="50"
                        autocomplete="off"
                        required
                    >

                    @error('enrollment')

                        <small class="student-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                <div class="student-field">

                    <label>
                        Periodo académico
                    </label>

                    <div
                        class="
                            student-control
                            student-control-readonly
                        "
                    >
                        {{
                            $activePeriod?->name
                            ??
                            'Sin periodo activo'
                        }}
                    </div>

                </div>


                <div class="student-field">

                    <label for="group_id">
                        Grupo
                    </label>

                    <select
                        id="group_id"
                        name="group_id"
                        class="student-control"
                        @disabled(!$activePeriod)
                    >

                        <option value="">
                            Sin grupo asignado
                        </option>


                        @foreach($groups as $group)

                            <option
                                value="{{ $group->id }}"
                                @selected(
                                    (string)
                                    $selectedGroup ===
                                    (string)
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

                    @error('group_id')

                        <small class="student-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                <div class="student-field">

                    <label for="active">
                        Estado académico
                    </label>

                    <select
                        id="active"
                        name="active"
                        class="student-control"
                    >

                        <option
                            value="1"
                            @selected(
                                (int)
                                $studentActive === 1
                            )
                        >
                            Activo
                        </option>

                        <option
                            value="0"
                            @selected(
                                (int)
                                $studentActive === 0
                            )
                        >
                            Inactivo
                        </option>

                    </select>

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================================
         DATOS PERSONALES
         ========================================================= --}}

    <section class="student-form-card">

        <div class="student-form-card-header">

            <div class="student-form-card-number">
                02
            </div>

            <div>

                <h3>
                    Datos personales
                </h3>

                <p>
                    Información de identidad del alumno.
                </p>

            </div>

        </div>


        <div class="student-form-card-body">

            <div class="student-form-grid">

                <div class="student-field">

                    <label for="first_name">
                        Nombre(s)
                        <span>*</span>
                    </label>

                    <input
                        type="text"
                        id="first_name"
                        name="first_name"
                        class="student-control"
                        value="{{ old(
                            'first_name',
                            $student?->first_name
                        ) }}"
                        maxlength="100"
                        autocomplete="given-name"
                        required
                    >

                    @error('first_name')

                        <small class="student-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                <div class="student-field">

                    <label for="paternal_last_name">
                        Apellido paterno
                    </label>

                    <input
                        type="text"
                        id="paternal_last_name"
                        name="paternal_last_name"
                        class="student-control"
                        value="{{ old(
                            'paternal_last_name',
                            $student?->paternal_last_name
                        ) }}"
                        maxlength="100"
                    >

                    @error('paternal_last_name')

                        <small class="student-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                <div class="student-field">

                    <label for="maternal_last_name">
                        Apellido materno
                    </label>

                    <input
                        type="text"
                        id="maternal_last_name"
                        name="maternal_last_name"
                        class="student-control"
                        value="{{ old(
                            'maternal_last_name',
                            $student?->maternal_last_name
                        ) }}"
                        maxlength="100"
                    >

                    @error('maternal_last_name')

                        <small class="student-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                <div class="student-field">

                    <label>
                        Nombre completo
                    </label>

                    <div
                        class="
                            student-control
                            student-control-readonly
                        "
                        id="full-name-preview"
                    >
                        {{
                            old(
                                'full_name',
                                $student?->full_name
                            )
                            ?:
                            'Se generará automáticamente'
                        }}
                    </div>

                    <input
                        type="hidden"
                        name="full_name"
                        id="full_name"
                        value="{{ old(
                            'full_name',
                            $student?->full_name
                        ) }}"
                    >

                </div>


                <div class="student-field">

                    <label for="curp">
                        CURP
                    </label>

                    <input
                        type="text"
                        id="curp"
                        name="curp"
                        class="
                            student-control
                            student-uppercase
                        "
                        value="{{ old(
                            'curp',
                            $student?->curp
                        ) }}"
                        maxlength="18"
                        autocomplete="off"
                    >

                    @error('curp')

                        <small class="student-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                <div class="student-field">

                    <label for="birth_date">
                        Fecha de nacimiento
                    </label>

                    <input
                        type="date"
                        id="birth_date"
                        name="birth_date"
                        class="student-control"
                        value="{{ old(
                            'birth_date',
                            $student?->birth_date
                                ?->format('Y-m-d')
                        ) }}"
                    >

                    @error('birth_date')

                        <small class="student-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                <div class="student-field">

                    <label for="sex">
                        Sexo
                    </label>

                    <select
                        id="sex"
                        name="sex"
                        class="student-control"
                    >

                        <option value="">
                            Seleccionar
                        </option>

                        <option
                            value="female"
                            @selected(
                                old(
                                    'sex',
                                    $student?->sex
                                ) ===
                                'female'
                            )
                        >
                            Mujer
                        </option>

                        <option
                            value="male"
                            @selected(
                                old(
                                    'sex',
                                    $student?->sex
                                ) ===
                                'male'
                            )
                        >
                            Hombre
                        </option>

                        <option
                            value="other"
                            @selected(
                                old(
                                    'sex',
                                    $student?->sex
                                ) ===
                                'other'
                            )
                        >
                            Otro
                        </option>

                        <option
                            value="unspecified"
                            @selected(
                                old(
                                    'sex',
                                    $student?->sex
                                ) ===
                                'unspecified'
                            )
                        >
                            Prefiere no especificar
                        </option>

                    </select>

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================================
         CONTACTO DEL ALUMNO
         ========================================================= --}}

    <section class="student-form-card">

        <div class="student-form-card-header">

            <div class="student-form-card-number">
                03
            </div>

            <div>

                <h3>
                    Contacto del alumno
                </h3>

                <p>
                    Información para comunicación directa.
                </p>

            </div>

        </div>


        <div class="student-form-card-body">

            <div class="student-form-grid">

                <div class="student-field">

                    <label for="phone">
                        Teléfono
                    </label>

                    <input
                        type="tel"
                        id="phone"
                        name="phone"
                        class="student-control"
                        value="{{ old(
                            'phone',
                            $student?->phone
                        ) }}"
                        maxlength="30"
                    >

                </div>


                <div class="student-field">

                    <label for="email">
                        Correo electrónico
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="student-control"
                        value="{{ old(
                            'email',
                            $student?->email
                        ) }}"
                        maxlength="150"
                    >

                    @error('email')

                        <small class="student-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================================
         DOMICILIO
         ========================================================= --}}

    <section class="student-form-card">

        <div class="student-form-card-header">

            <div class="student-form-card-number">
                04
            </div>

            <div>

                <h3>
                    Domicilio
                </h3>

                <p>
                    Dirección registrada del alumno.
                </p>

            </div>

        </div>


        <div class="student-form-card-body">

            <div class="address-search-panel">

                <div class="address-search-heading">

                    <div>

                        <strong>
                            Buscar dirección
                        </strong>

                        <span>
                            Escribe una dirección y selecciona una
                            sugerencia para completar automáticamente
                            los datos del domicilio.
                        </span>

                    </div>

                    <div class="address-search-badge">
                        Google Places
                    </div>

                </div>


                @if($googleMapsKey)

                    <div
                        id="address-autocomplete-wrapper"
                        class="address-autocomplete-wrapper"
                    >

                        <gmp-place-autocomplete
                            id="schoolbio-address-autocomplete"
                            included-primary-types="street_address"
                            included-region-codes="MX"
                            placeholder="Ej. 6a Oriente Norte 132, Tuxtla Gutiérrez"
                            requested-language="es"
                            requested-region="MX"
                        ></gmp-place-autocomplete>

                    </div>


                    <div
                        id="address-autocomplete-status"
                        class="address-autocomplete-status"
                    >
                        Los campos también pueden editarse manualmente.
                    </div>

                @else

                    <div class="address-autocomplete-warning">
                        La clave de Google Maps no está configurada.
                        Puedes capturar el domicilio manualmente.
                    </div>

                @endif

            </div>


            <div class="student-form-grid">

                <div
                    class="
                        student-field
                        student-field-wide
                    "
                >

                    <label for="address_street">
                        Calle
                    </label>

                    <input
                        type="text"
                        id="address_street"
                        name="address_street"
                        class="student-control"
                        value="{{ old(
                            'address_street',
                            $student?->address_street
                        ) }}"
                        maxlength="150"
                        autocomplete="address-line1"
                    >

                </div>


                <div class="student-field">

                    <label for="address_number">
                        Número
                    </label>

                    <input
                        type="text"
                        id="address_number"
                        name="address_number"
                        class="student-control"
                        value="{{ old(
                            'address_number',
                            $student?->address_number
                        ) }}"
                        maxlength="30"
                    >

                </div>


                <div class="student-field">

                    <label for="address_neighborhood">
                        Colonia / Localidad
                    </label>

                    <input
                        type="text"
                        id="address_neighborhood"
                        name="address_neighborhood"
                        class="student-control"
                        value="{{ old(
                            'address_neighborhood',
                            $student?->address_neighborhood
                        ) }}"
                        maxlength="120"
                    >

                </div>


                <div class="student-field">

                    <label for="address_city">
                        Municipio / Ciudad
                    </label>

                    <input
                        type="text"
                        id="address_city"
                        name="address_city"
                        class="student-control"
                        value="{{ old(
                            'address_city',
                            $student?->address_city
                        ) }}"
                        maxlength="120"
                        autocomplete="address-level2"
                    >

                </div>


                <div class="student-field">

                    <label for="address_state">
                        Estado
                    </label>

                    <input
                        type="text"
                        id="address_state"
                        name="address_state"
                        class="student-control"
                        value="{{ old(
                            'address_state',
                            $student?->address_state
                                ?? 'Chiapas'
                        ) }}"
                        maxlength="120"
                        autocomplete="address-level1"
                    >

                </div>


                <div class="student-field">

                    <label for="postal_code">
                        Código postal
                    </label>

                    <input
                        type="text"
                        id="postal_code"
                        name="postal_code"
                        class="student-control"
                        value="{{ old(
                            'postal_code',
                            $student?->postal_code
                        ) }}"
                        maxlength="10"
                        autocomplete="postal-code"
                    >

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================================
         CONTACTOS FAMILIARES
         ========================================================= --}}

    <section class="student-form-card">

        <div class="student-form-card-header">

            <div class="student-form-card-number">
                05
            </div>

            <div>

                <h3>
                    Padres y tutor
                </h3>

                <p>
                    Captura únicamente los responsables
                    que correspondan al alumno.
                </p>

            </div>

        </div>


        <div class="student-form-card-body">

            <div class="family-intro">

                Puedes registrar
                <strong>Padre y Madre</strong>,
                <strong>Padre y Tutor</strong>,
                <strong>Madre y Tutor</strong>
                o solamente uno de ellos.

            </div>


            <div class="family-grid">

                {{-- PADRE --}}

                <div class="family-card">

                    <div class="family-card-header">

                        <div class="family-avatar">
                            P
                        </div>

                        <div>

                            <strong>
                                Padre
                            </strong>

                            <span>
                                Datos del padre
                            </span>

                        </div>

                    </div>


                    <div class="family-card-body">

                        <div class="student-field">

                            <label for="father_name">
                                Nombre completo
                            </label>

                            <input
                                type="text"
                                id="father_name"
                                name="father_name"
                                class="student-control"
                                value="{{ old(
                                    'father_name',
                                    $student?->father_name
                                ) }}"
                            >

                        </div>


                        <div class="student-field">

                            <label for="father_phone">
                                Teléfono
                            </label>

                            <input
                                type="tel"
                                id="father_phone"
                                name="father_phone"
                                class="student-control"
                                value="{{ old(
                                    'father_phone',
                                    $student?->father_phone
                                ) }}"
                            >

                        </div>


                        <div class="student-field">

                            <label for="father_email">
                                Correo
                            </label>

                            <input
                                type="email"
                                id="father_email"
                                name="father_email"
                                class="student-control"
                                value="{{ old(
                                    'father_email',
                                    $student?->father_email
                                ) }}"
                            >

                        </div>

                    </div>

                </div>


                {{-- MADRE --}}

                <div class="family-card">

                    <div class="family-card-header">

                        <div class="family-avatar">
                            M
                        </div>

                        <div>

                            <strong>
                                Madre
                            </strong>

                            <span>
                                Datos de la madre
                            </span>

                        </div>

                    </div>


                    <div class="family-card-body">

                        <div class="student-field">

                            <label for="mother_name">
                                Nombre completo
                            </label>

                            <input
                                type="text"
                                id="mother_name"
                                name="mother_name"
                                class="student-control"
                                value="{{ old(
                                    'mother_name',
                                    $student?->mother_name
                                ) }}"
                            >

                        </div>


                        <div class="student-field">

                            <label for="mother_phone">
                                Teléfono
                            </label>

                            <input
                                type="tel"
                                id="mother_phone"
                                name="mother_phone"
                                class="student-control"
                                value="{{ old(
                                    'mother_phone',
                                    $student?->mother_phone
                                ) }}"
                            >

                        </div>


                        <div class="student-field">

                            <label for="mother_email">
                                Correo
                            </label>

                            <input
                                type="email"
                                id="mother_email"
                                name="mother_email"
                                class="student-control"
                                value="{{ old(
                                    'mother_email',
                                    $student?->mother_email
                                ) }}"
                            >

                        </div>

                    </div>

                </div>


                {{-- TUTOR --}}

                <div class="family-card">

                    <div class="family-card-header">

                        <div class="family-avatar">
                            T
                        </div>

                        <div>

                            <strong>
                                Tutor / responsable
                            </strong>

                            <span>
                                Cuando sea una persona distinta
                                al padre o madre
                            </span>

                        </div>

                    </div>


                    <div class="family-card-body">

                        <div class="student-field">

                            <label for="guardian_name">
                                Nombre completo
                            </label>

                            <input
                                type="text"
                                id="guardian_name"
                                name="guardian_name"
                                class="student-control"
                                value="{{ old(
                                    'guardian_name',
                                    $student?->guardian_name
                                ) }}"
                            >

                        </div>


                        <div class="student-field">

                            <label for="guardian_relationship">
                                Parentesco
                            </label>

                            <input
                                type="text"
                                id="guardian_relationship"
                                name="guardian_relationship"
                                class="student-control"
                                value="{{ old(
                                    'guardian_relationship',
                                    $student
                                        ?->guardian_relationship
                                ) }}"
                                placeholder="
                                    Ej. Abuela, tío, hermano
                                "
                            >

                        </div>


                        <div class="student-field">

                            <label for="guardian_phone">
                                Teléfono
                            </label>

                            <input
                                type="tel"
                                id="guardian_phone"
                                name="guardian_phone"
                                class="student-control"
                                value="{{ old(
                                    'guardian_phone',
                                    $student?->guardian_phone
                                ) }}"
                            >

                        </div>


                        <div class="student-field">

                            <label for="guardian_email">
                                Correo
                            </label>

                            <input
                                type="email"
                                id="guardian_email"
                                name="guardian_email"
                                class="student-control"
                                value="{{ old(
                                    'guardian_email',
                                    $student?->guardian_email
                                ) }}"
                            >

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================================
         ACCIONES
         ========================================================= --}}

    <div class="student-form-actions">

        <a
            href="{{ route(
                'admin.students.index'
            ) }}"
            class="btn btn-secondary"
        >
            Cancelar
        </a>


        <button
            type="submit"
            class="btn btn-primary"
            id="student-submit"
        >
            {{
                $isEditing
                    ? 'Guardar cambios'
                    : 'Registrar alumno'
            }}
        </button>

    </div>

</form>


<style>

.student-form-hero {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:20px;

    margin-top:18px;
    margin-bottom:18px;

    padding:20px 22px;

    border:1px solid #e2e8f0;
    border-radius:16px;

    background:
        linear-gradient(
            135deg,
            #ffffff,
            #f8fbff
        );
}

.student-form-kicker {
    font-size:8px;
    font-weight:900;
    letter-spacing:.08em;
    text-transform:uppercase;
    color:#2563eb;
}

.student-form-hero h2 {
    margin:4px 0 0;

    font-size:17px;
    font-weight:950;

    color:#0f172a;
}

.student-form-hero p {
    margin:4px 0 0;

    font-size:9px;
    color:#64748b;
}

.student-period-chip {
    min-width:190px;

    padding:11px 13px;

    border:1px solid #dbeafe;
    border-radius:11px;

    background:#eff6ff;
}

.student-period-chip span {
    display:block;

    font-size:7px;
    font-weight:900;
    text-transform:uppercase;
    color:#3b82f6;
}

.student-period-chip strong {
    display:block;
    margin-top:3px;

    font-size:10px;
    color:#1e3a8a;
}

.student-period-chip.is-warning {
    border-color:#fed7aa;
    background:#fff7ed;
}

.student-period-chip.is-warning span,
.student-period-chip.is-warning strong {
    color:#c2410c;
}


.student-form-errors {
    margin-bottom:16px;
    padding:12px 14px;

    border:1px solid #fecaca;
    border-radius:11px;

    background:#fef2f2;
}

.student-form-errors strong {
    display:block;

    font-size:10px;
    color:#991b1b;
}

.student-form-errors span {
    display:block;

    margin-top:2px;

    font-size:8px;
    color:#dc2626;
}


.student-form-card {
    overflow:hidden;

    margin-bottom:16px;

    border:1px solid #e2e8f0;
    border-radius:15px;

    background:#ffffff;

    box-shadow:
        0 4px 18px
        rgba(15,23,42,.025);
}

.student-form-card-header {
    display:flex;
    align-items:center;
    gap:11px;

    padding:14px 18px;

    border-bottom:1px solid #eef2f7;

    background:#fbfdff;
}

.student-form-card-number {
    width:32px;
    height:32px;

    display:flex;
    align-items:center;
    justify-content:center;

    flex:0 0 32px;

    border-radius:9px;

    background:#eff6ff;

    color:#2563eb;

    font-size:8px;
    font-weight:950;
}

.student-form-card-header h3 {
    margin:0;

    font-size:12px;
    font-weight:950;
    color:#0f172a;
}

.student-form-card-header p {
    margin:3px 0 0;

    font-size:8px;
    color:#94a3b8;
}

.student-form-card-body {
    padding:18px;
}


.student-form-grid {
    display:grid;

    grid-template-columns:
        repeat(
            3,
            minmax(0,1fr)
        );

    gap:14px;
}

.student-field {
    min-width:0;
}

.student-field-wide {
    grid-column:span 2;
}

.student-field label {
    display:block;

    margin-bottom:6px;

    font-size:9px;
    font-weight:850;

    color:#334155;
}

.student-field label span {
    color:#dc2626;
}

.student-control {
    width:100%;
    min-height:40px;

    padding:9px 11px;

    border:1px solid #cbd5e1;
    border-radius:10px;

    outline:none;

    background:#ffffff;
    color:#0f172a;

    font-size:10px;

    transition:
        border-color .16s ease,
        box-shadow .16s ease;
}

.student-control:focus {
    border-color:#60a5fa;

    box-shadow:
        0 0 0 3px
        rgba(59,130,246,.10);
}

.student-control-readonly {
    display:flex;
    align-items:center;

    background:#f8fafc;
    color:#64748b;
}

.student-uppercase {
    text-transform:uppercase;
}

.student-error {
    display:block;

    margin-top:5px;

    font-size:8px;
    color:#dc2626;
}



.address-search-panel {
    margin-bottom:18px;

    padding:15px;

    border:1px solid #dbeafe;
    border-radius:13px;

    background:
        linear-gradient(
            135deg,
            #f8fbff,
            #eff6ff
        );
}

.address-search-heading {
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    gap:12px;

    margin-bottom:11px;
}

.address-search-heading strong {
    display:block;

    font-size:10px;
    color:#0f172a;
}

.address-search-heading span {
    display:block;

    margin-top:3px;

    max-width:650px;

    font-size:8px;
    line-height:1.5;

    color:#64748b;
}

.address-search-badge {
    flex:0 0 auto;

    padding:5px 8px;

    border:1px solid #bfdbfe;
    border-radius:999px;

    background:#ffffff;

    font-size:7px;
    font-weight:900;
    color:#2563eb;
}

.address-autocomplete-wrapper {
    width:100%;
}

#schoolbio-address-autocomplete {
    display:block;
    width:100%;
}

.address-autocomplete-status {
    margin-top:7px;

    font-size:8px;
    color:#64748b;
}

.address-autocomplete-status.is-success {
    color:#15803d;
}

.address-autocomplete-status.is-error {
    color:#b91c1c;
}

.address-autocomplete-warning {
    padding:10px 12px;

    border:1px solid #fed7aa;
    border-radius:10px;

    background:#fff7ed;

    font-size:8px;
    color:#9a3412;
}


.family-intro {
    margin-bottom:14px;

    padding:10px 12px;

    border-radius:10px;

    background:#f8fafc;

    font-size:9px;
    line-height:1.55;

    color:#64748b;
}

.family-intro strong {
    color:#334155;
}

.family-grid {
    display:grid;

    grid-template-columns:
        repeat(
            3,
            minmax(0,1fr)
        );

    gap:13px;
}

.family-card {
    overflow:hidden;

    border:1px solid #e2e8f0;
    border-radius:13px;

    background:#ffffff;
}

.family-card-header {
    display:flex;
    align-items:center;
    gap:9px;

    padding:12px;

    border-bottom:1px solid #eef2f7;

    background:#fafcff;
}

.family-avatar {
    width:33px;
    height:33px;

    flex:0 0 33px;

    display:flex;
    align-items:center;
    justify-content:center;

    border-radius:10px;

    background:
        linear-gradient(
            135deg,
            #2563eb,
            #6366f1
        );

    color:#ffffff;

    font-size:10px;
    font-weight:950;
}

.family-card-header strong {
    display:block;

    font-size:10px;
    color:#0f172a;
}

.family-card-header span {
    display:block;

    margin-top:2px;

    font-size:7px;
    color:#94a3b8;
}

.family-card-body {
    display:grid;
    gap:11px;

    padding:13px;
}


.student-form-actions {
    position:sticky;
    bottom:14px;

    z-index:20;

    display:flex;
    align-items:center;
    justify-content:flex-end;
    gap:8px;

    margin-top:18px;

    padding:12px 14px;

    border:1px solid #e2e8f0;
    border-radius:13px;

    background:
        rgba(255,255,255,.96);

    box-shadow:
        0 12px 35px
        rgba(15,23,42,.10);

    backdrop-filter:
        blur(10px);
}


@media (max-width:1050px) {

    .student-form-grid {
        grid-template-columns:
            repeat(
                2,
                minmax(0,1fr)
            );
    }

    .family-grid {
        grid-template-columns:1fr;
    }
}


@media (max-width:700px) {

    .student-form-hero {
        align-items:flex-start;
        flex-direction:column;
    }

    .student-period-chip {
        width:100%;
    }

    .student-form-grid {
        grid-template-columns:1fr;
    }

    .student-field-wide {
        grid-column:auto;
    }

    .student-form-actions {
        flex-direction:column-reverse;
        align-items:stretch;
    }

    .student-form-actions .btn {
        width:100%;
    }

    .address-search-heading {
        flex-direction:column;
    }
}

</style>


<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {

        /*
         * =========================================================
         * MATRÍCULA
         * =========================================================
         */

        const enrollment =
            document.getElementById(
                'enrollment'
            );


        function normalizeEnrollment() {

            if (!enrollment) {
                return;
            }


            enrollment.value =
                enrollment.value
                    .toUpperCase()
                    .replace(
                        /\s+/g,
                        ''
                    );
        }


        if (enrollment) {

            enrollment.addEventListener(
                'input',
                normalizeEnrollment
            );


            normalizeEnrollment();
        }


        /*
         * =========================================================
         * NOMBRE COMPLETO
         * =========================================================
         */

        const firstName =
            document.getElementById(
                'first_name'
            );


        const paternal =
            document.getElementById(
                'paternal_last_name'
            );


        const maternal =
            document.getElementById(
                'maternal_last_name'
            );


        const fullName =
            document.getElementById(
                'full_name'
            );


        const preview =
            document.getElementById(
                'full-name-preview'
            );


        function rebuildFullName() {

            const parts = [
                firstName?.value,
                paternal?.value,
                maternal?.value,
            ]
                .map(
                    function (value) {

                        return (
                            value ?? ''
                        ).trim();
                    }
                )
                .filter(Boolean);


            const value =
                parts.join(' ');


            if (fullName) {
                fullName.value =
                    value;
            }


            if (preview) {
                preview.textContent =
                    value ||
                    'Se generará automáticamente';
            }
        }


        [
            firstName,
            paternal,
            maternal,
        ].forEach(
            function (input) {

                if (!input) {
                    return;
                }


                input.addEventListener(
                    'input',
                    rebuildFullName
                );
            }
        );


        /*
         * =========================================================
         * CURP
         * =========================================================
         */

        const curp =
            document.getElementById(
                'curp'
            );


        function normalizeCurp() {

            if (!curp) {
                return;
            }


            curp.value =
                curp.value
                    .toUpperCase()
                    .replace(
                        /\s+/g,
                        ''
                    );
        }


        if (curp) {

            curp.addEventListener(
                'input',
                normalizeCurp
            );


            normalizeCurp();
        }


        /*
         * =========================================================
         * ENVÍO DEL FORMULARIO
         * =========================================================
         */

        const form =
            document.getElementById(
                'student-form'
            );


        const submitButton =
            document.getElementById(
                'student-submit'
            );


        if (
            form &&
            submitButton
        ) {

            form.addEventListener(
                'submit',
                function () {

                    rebuildFullName();

                    normalizeEnrollment();

                    normalizeCurp();


                    submitButton.disabled =
                        true;


                    submitButton.textContent =
                        'Guardando...';
                }
            );
        }

    }
);


/*
 * =============================================================
 * GOOGLE PLACES - AUTOCOMPLETADO DE DOMICILIO
 * =============================================================
 */

window.initSchoolBioAddressAutocomplete =
    async function () {

        const autocomplete =
            document.getElementById(
                'schoolbio-address-autocomplete'
            );


        if (!autocomplete) {
            return;
        }


        const status =
            document.getElementById(
                'address-autocomplete-status'
            );


        const street =
            document.getElementById(
                'address_street'
            );


        const number =
            document.getElementById(
                'address_number'
            );


        const neighborhood =
            document.getElementById(
                'address_neighborhood'
            );


        const city =
            document.getElementById(
                'address_city'
            );


        const state =
            document.getElementById(
                'address_state'
            );


        const postalCode =
            document.getElementById(
                'postal_code'
            );


        function setStatus(
            message,
            type = null
        ) {

            if (!status) {
                return;
            }


            status.textContent =
                message;


            status.classList.remove(
                'is-success',
                'is-error'
            );


            if (type) {
                status.classList.add(
                    type
                );
            }
        }


        function componentValue(
            components,
            types,
            preferShort = false
        ) {

            for (
                const wantedType
                of types
            ) {

                const component =
                    components.find(
                        function (item) {

                            return (
                                item.types ||
                                []
                            ).includes(
                                wantedType
                            );
                        }
                    );


                if (component) {

                    return preferShort
                        ? (
                            component.shortText ||
                            component.longText ||
                            ''
                        )
                        : (
                            component.longText ||
                            component.shortText ||
                            ''
                        );
                }
            }


            return '';
        }


        try {

            await google.maps.importLibrary(
                'places'
            );


            autocomplete.addEventListener(
                'gmp-select',
                async function ({
                    placePrediction
                }) {

                    try {

                        setStatus(
                            'Completando domicilio...'
                        );


                        const place =
                            placePrediction
                                .toPlace();


                        await place.fetchFields({
                            fields: [
                                'addressComponents',
                            ],
                        });


                        const components =
                            place.addressComponents ||
                            [];


                        const route =
                            componentValue(
                                components,
                                [
                                    'route',
                                    'street_address',
                                ]
                            );


                        const streetNumber =
                            componentValue(
                                components,
                                [
                                    'street_number',
                                ]
                            );


                        /*
                         * Para México Google puede devolver
                         * colonia/localidad con distintos tipos.
                         */
                        const colony =
                            componentValue(
                                components,
                                [
                                    'neighborhood',
                                    'sublocality_level_1',
                                    'sublocality',
                                    'administrative_area_level_3',
                                ]
                            );


                        /*
                         * Para municipio/ciudad priorizamos
                         * locality y usamos nivel administrativo
                         * como respaldo.
                         */
                        const municipality =
                            componentValue(
                                components,
                                [
                                    'locality',
                                    'administrative_area_level_2',
                                ]
                            );


                        const stateValue =
                            componentValue(
                                components,
                                [
                                    'administrative_area_level_1',
                                ]
                            );


                        const postal =
                            componentValue(
                                components,
                                [
                                    'postal_code',
                                ]
                            );


                        if (
                            street &&
                            route
                        ) {
                            street.value =
                                route;
                        }


                        if (
                            number &&
                            streetNumber
                        ) {
                            number.value =
                                streetNumber;
                        }


                        if (
                            neighborhood &&
                            colony
                        ) {
                            neighborhood.value =
                                colony;
                        }


                        if (
                            city &&
                            municipality
                        ) {
                            city.value =
                                municipality;
                        }


                        if (
                            state &&
                            stateValue
                        ) {
                            state.value =
                                stateValue;
                        }


                        if (
                            postalCode &&
                            postal
                        ) {
                            postalCode.value =
                                postal;
                        }


                        setStatus(
                            'Dirección completada. Revisa los datos antes de guardar.',
                            'is-success'
                        );


                        /*
                         * Si Google no regresó número,
                         * dejamos al usuario listo para
                         * capturarlo manualmente.
                         */
                        if (
                            number &&
                            !streetNumber
                        ) {
                            number.focus();
                        }

                    } catch (error) {

                        console.error(
                            'SchoolBio Places:',
                            error
                        );


                        setStatus(
                            'No fue posible completar la dirección. Puedes capturarla manualmente.',
                            'is-error'
                        );
                    }
                }
            );


            setStatus(
                'Busca una dirección y selecciona una sugerencia. Los campos seguirán siendo editables.'
            );

        } catch (error) {

            console.error(
                'SchoolBio Google Maps:',
                error
            );


            setStatus(
                'Google Places no pudo cargarse. Puedes capturar el domicilio manualmente.',
                'is-error'
            );
        }
    };

</script>


@if($googleMapsKey)

    <script
        async
        src="https://maps.googleapis.com/maps/api/js?key={{ urlencode($googleMapsKey) }}&loading=async&libraries=places&language=es&region=MX&callback=initSchoolBioAddressAutocomplete"
    ></script>

@endif