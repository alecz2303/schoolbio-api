@extends('layouts.admin')

@section('title', 'Importar alumnos - SchoolBio')

@section('content')

<div class="page-header">
    <div>
        <h1 class="page-title">
            Importar alumnos
        </h1>

        <div class="page-description">
            Carga o actualiza alumnos masivamente mediante un archivo CSV.
        </div>
    </div>
</div>

<div class="import-grid">

    <div class="card import-card">

        <div class="card-header">
            <div>
                <div class="card-title">
                    Archivo CSV
                </div>

                <div class="card-subtitle">
                    Tamaño máximo: 5 MB.
                </div>
            </div>
        </div>

        <div class="import-card-body">

            @if($activePeriod)

                <div class="import-period-box">

                    <strong>
                        {{ $activePeriod->name }}
                    </strong>

                    <span>
                        Si el CSV incluye grupo, los alumnos serán inscritos o
                        actualizados dentro de este periodo.
                    </span>

                </div>

            @else

                <div class="import-warning-box">
                    No existe un periodo académico activo.
                </div>

            @endif

            @if($errors->any())

                <div class="import-errors">

                    <strong>
                        No fue posible importar el archivo.
                    </strong>

                    <ul>
                        @foreach($errors->all() as $error)
                            <li>
                                {{ $error }}
                            </li>
                        @endforeach
                    </ul>

                </div>

            @endif

            <form
                method="POST"
                action="{{ route('admin.students.import.store') }}"
                enctype="multipart/form-data"
            >
                @csrf

                <div class="filter-field import-file-field">

                    <label>
                        Seleccionar archivo
                    </label>

                    <input
                        type="file"
                        name="csv_file"
                        accept=".csv,.txt,text/csv,text/plain"
                        required
                        class="import-file-control"
                    >

                </div>

                <div class="import-actions">

                    <button
                        type="submit"
                        class="btn btn-primary"
                        @disabled(!$activePeriod)
                    >
                        Importar alumnos
                    </button>

                    <a
                        href="{{ route('admin.students.index') }}"
                        class="btn btn-secondary"
                    >
                        Cancelar
                    </a>

                </div>

            </form>

        </div>

    </div>

    <div class="card import-card">

        <div class="card-header">

            <div>
                <div class="card-title">
                    Formato del archivo
                </div>

                <div class="card-subtitle">
                    Columnas reconocidas por SchoolBio.
                </div>
            </div>

        </div>

        <div class="import-card-body">

            <div class="template-download-box">

                <div>

                    <strong>
                        Plantilla oficial SchoolBio
                    </strong>

                    <span>
                        Descárgala, ábrela en Excel y sustituye los datos de ejemplo.
                    </span>

                </div>

                <a
                    href="{{ asset('templates/plantilla_importacion_alumnos.csv') }}"
                    class="btn btn-template"
                    download
                >
                    Descargar plantilla CSV
                </a>

            </div>

            <div class="import-info">

                <strong>
                    Columnas mínimas
                </strong>

                <p>
                    <code>matricula</code> es obligatoria.
                    También debes incluir
                    <code>nombre_completo</code>
                    o
                    <code>nombres</code>.
                </p>

                <p>
                    <code>grupo</code> es opcional. Si lo incluyes,
                    SchoolBio crea o actualiza la inscripción del alumno
                    en el periodo activo.
                </p>

            </div>

            <div class="recognized-columns">

                <div class="recognized-title">
                    Datos del alumno
                </div>

                <div class="column-tags">
                    <span>matricula</span>
                    <span>nombre_completo</span>
                    <span>nombres</span>
                    <span>apellido_paterno</span>
                    <span>apellido_materno</span>
                    <span>curp</span>
                    <span>fecha_nacimiento</span>
                    <span>sexo</span>
                    <span>telefono</span>
                    <span>correo</span>
                </div>

                <div class="recognized-title">
                    Domicilio
                </div>

                <div class="column-tags">
                    <span>calle</span>
                    <span>numero</span>
                    <span>colonia</span>
                    <span>ciudad</span>
                    <span>estado</span>
                    <span>codigo_postal</span>
                </div>

                <div class="recognized-title">
                    Padre
                </div>

                <div class="column-tags">
                    <span>nombre_padre</span>
                    <span>telefono_padre</span>
                    <span>correo_padre</span>
                </div>

                <div class="recognized-title">
                    Madre
                </div>

                <div class="column-tags">
                    <span>nombre_madre</span>
                    <span>telefono_madre</span>
                    <span>correo_madre</span>
                </div>

                <div class="recognized-title">
                    Tutor / responsable
                </div>

                <div class="column-tags">
                    <span>nombre_tutor</span>
                    <span>parentesco</span>
                    <span>telefono_tutor</span>
                    <span>correo_tutor</span>
                </div>

                <div class="recognized-title">
                    Información académica
                </div>

                <div class="column-tags">
                    <span>grupo</span>
                    <span>grado</span>
                    <span>turno</span>
                    <span>programa</span>
                    <span>estatus</span>
                </div>

            </div>

            <div class="csv-example-title">
                Ejemplo
            </div>

            <pre class="csv-example">matricula;nombre_completo;grupo;grado;turno;programa
A001;Ana López García;1A;1;Matutino;Secundaria
A002;Luis Pérez Díaz;1A;1;Matutino;Secundaria</pre>

            <div class="import-note">
                <strong>Importante:</strong>
                guarda el archivo en UTF-8. SchoolBio acepta
                coma <code>,</code> o punto y coma <code>;</code>
                como separador.
            </div>

            <div class="import-note">
                Los alumnos existentes se identifican por
                <strong>matrícula</strong>. Si ya existen,
                se actualizan únicamente los campos incluidos
                en el CSV; los campos que no vengan en el archivo
                se conservan.
            </div>

        </div>

    </div>

</div>

<style>
.import-grid {
    display:grid;
    grid-template-columns:minmax(0, 1fr) minmax(0, 1fr);
    gap:22px;
}

.import-card-body {
    padding:20px 22px 24px;
}

.import-period-box {
    padding:17px 18px;
    border-radius:15px;
    background:linear-gradient(135deg, #eff6ff, #f5f3ff);
    border:1px solid #dbeafe;
    margin-bottom:24px;
}

.import-period-box strong {
    display:block;
    font-size:15px;
}

.import-period-box span {
    display:block;
    margin-top:6px;
    color:var(--muted);
    font-size:12px;
    line-height:1.5;
}

.import-warning-box {
    padding:15px 16px;
    border:1px solid #fed7aa;
    background:#fff7ed;
    color:#9a3412;
    border-radius:13px;
    margin-bottom:22px;
    font-size:12px;
    font-weight:700;
}

.import-errors {
    padding:15px 17px;
    border-radius:13px;
    background:#fef2f2;
    border:1px solid #fecaca;
    color:#991b1b;
    margin-bottom:20px;
    font-size:12px;
}

.import-errors ul {
    margin:8px 0 0 18px;
    padding:0;
}

.import-file-field {
    margin-top:4px;
}

.import-file-control {
    display:block;
    width:100%;
    padding:10px 12px;
    border:1px solid var(--border);
    border-radius:11px;
    background:#ffffff;
    color:var(--text);
    font-size:12px;
}

.import-actions {
    display:flex;
    gap:10px;
    flex-wrap:wrap;
    margin-top:18px;
}

.template-download-box {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:18px;
    padding:16px 17px;
    background:#ecfdf5;
    border:1px solid #bbf7d0;
    border-radius:14px;
    margin-bottom:20px;
}

.template-download-box strong {
    display:block;
    font-size:13px;
    color:#166534;
}

.template-download-box span {
    display:block;
    margin-top:4px;
    color:#4b5563;
    font-size:11px;
    line-height:1.45;
}

.btn-template {
    flex:0 0 auto;
    background:#16a34a;
    color:#ffffff;
    border:1px solid #16a34a;
}

.btn-template:hover {
    background:#15803d;
    border-color:#15803d;
    color:#ffffff;
}

.import-info {
    margin-bottom:18px;
    color:#475569;
    font-size:12px;
    line-height:1.6;
}

.import-info strong {
    display:block;
    color:#0f172a;
    font-size:13px;
    margin-bottom:5px;
}

.import-info p {
    margin:4px 0;
}

.import-info code,
.import-note code {
    padding:2px 5px;
    border-radius:5px;
    background:#f1f5f9;
    color:#334155;
    font-size:11px;
}

.recognized-columns {
    padding:15px 16px;
    border:1px solid var(--border);
    border-radius:14px;
    background:#f8fafc;
}

.recognized-title {
    margin-top:13px;
    margin-bottom:7px;
    font-size:10px;
    color:#64748b;
    font-weight:900;
    text-transform:uppercase;
    letter-spacing:.5px;
}

.recognized-title:first-child {
    margin-top:0;
}

.column-tags {
    display:flex;
    flex-wrap:wrap;
    gap:6px;
}

.column-tags span {
    display:inline-flex;
    align-items:center;
    padding:5px 8px;
    border-radius:999px;
    background:#ffffff;
    border:1px solid #e2e8f0;
    color:#475569;
    font-size:10px;
    font-weight:700;
}

.csv-example-title {
    margin-top:20px;
    margin-bottom:8px;
    font-size:11px;
    font-weight:900;
    color:#0f172a;
}

.csv-example {
    margin:0;
    padding:15px 16px;
    border-radius:13px;
    background:#0f172a;
    color:#e2e8f0;
    overflow:auto;
    font-size:10px;
    line-height:1.7;
    font-family:Consolas, "Courier New", monospace;
}

.import-note {
    margin-top:15px;
    color:#64748b;
    font-size:11px;
    line-height:1.55;
}

@media (max-width:1000px) {
    .import-grid {
        grid-template-columns:1fr;
    }
}

@media (max-width:650px) {
    .template-download-box {
        align-items:flex-start;
        flex-direction:column;
    }

    .btn-template {
        width:100%;
    }
}
</style>

@endsection