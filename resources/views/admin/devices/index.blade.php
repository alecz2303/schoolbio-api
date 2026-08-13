@extends('layouts.admin')

@section('title', 'Dispositivos - SchoolBio')

@section('content')

<div class="page-header">

    <div>

        <h1 class="page-title">
            Dispositivos
        </h1>

        <div class="page-description">
            Equipos SchoolBio Connect autorizados para esta escuela.
        </div>

    </div>

</div>


<div class="students-summary">

    <div class="mini-stat">

        <div class="mini-stat-label">
            Dispositivos registrados
        </div>

        <div class="mini-stat-value">
            {{ number_format($totalDevices) }}
        </div>

    </div>


    <div class="mini-stat">

        <div class="mini-stat-label">
            Dispositivos activos
        </div>

        <div class="mini-stat-value">
            {{ number_format($activeDevices) }}
        </div>

    </div>


    <div class="mini-stat">

        <div class="mini-stat-label">
            Conectados recientemente
        </div>

        <div class="mini-stat-value">
            {{ number_format($recentDevices) }}
        </div>

    </div>

</div>


<div class="filters-card">

    <form
        method="GET"
        action="{{ route('admin.devices.index') }}"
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
                    placeholder="Nombre, código o IP"
                >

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
                href="{{ route('admin.devices.index') }}"
                class="btn btn-secondary"
            >
                Limpiar
            </a>

        </div>

    </form>

</div>


<div class="card">

    <div class="results-bar">

        <div>

            <div class="card-title">
                SchoolBio Connect
            </div>

            <div class="card-subtitle">
                Terminales registradas y estado de conexión.
            </div>

        </div>

        <div class="results-count">

            <strong>
                {{ number_format($devices->total()) }}
            </strong>

            dispositivos encontrados

        </div>

    </div>


    @if($devices->count())

        <div class="table-wrap">

            <table>

                <thead>

                <tr>
                    <th>Dispositivo</th>
                    <th>Conexión</th>
                    <th>Última conexión</th>
                    <th>Versión</th>
                    <th>IP</th>
                    <th>Estado</th>
                </tr>

                </thead>

                <tbody>

                @foreach($devices as $device)

                    <tr>

                        <td>

                            <div class="device-table-cell">

                                <div class="device-table-icon">
                                    ▣
                                </div>

                                <div>

                                    <div class="device-table-name">
                                        {{ $device->name }}
                                    </div>

                                    <div class="device-table-code">
                                        {{ $device->device_code }}
                                    </div>

                                </div>

                            </div>

                        </td>


                        <td>

                            @if(
                                $device->admin_connection_status
                                === 'online'
                            )

                                <span
                                    class="
                                        connection-status
                                        connection-online
                                    "
                                >
                                    <span class="connection-dot"></span>
                                    En línea
                                </span>

                            @elseif(
                                $device->admin_connection_status
                                === 'recent'
                            )

                                <span
                                    class="
                                        connection-status
                                        connection-recent
                                    "
                                >
                                    <span class="connection-dot"></span>
                                    Reciente
                                </span>

                            @elseif(
                                $device->admin_connection_status
                                === 'offline'
                            )

                                <span
                                    class="
                                        connection-status
                                        connection-offline
                                    "
                                >
                                    <span class="connection-dot"></span>
                                    Sin conexión
                                </span>

                            @else

                                <span
                                    class="
                                        connection-status
                                        connection-never
                                    "
                                >
                                    <span class="connection-dot"></span>
                                    Nunca conectado
                                </span>

                            @endif

                        </td>


                        <td>

                            @if($device->last_seen_at)

                                <strong>
                                    {{ $device->last_seen_at
                                        ->format('d/m/Y H:i:s') }}
                                </strong>

                                <div class="student-enrollment">
                                    {{ $device->last_seen_at
                                        ->diffForHumans() }}
                                </div>

                            @else

                                —

                            @endif

                        </td>


                        <td>
                            {{ $device->app_version ?? '—' }}
                        </td>


                        <td>
                            {{ $device->ip_address ?? '—' }}
                        </td>


                        <td>

                            @if($device->active)

                                <span class="pill pill-green">
                                    Autorizado
                                </span>

                            @else

                                <span class="pill pill-red">
                                    Deshabilitado
                                </span>

                            @endif

                        </td>

                    </tr>

                @endforeach

                </tbody>

            </table>

        </div>

    @else

        <div class="empty">
            No se encontraron dispositivos.
        </div>

    @endif

</div>

@endsection