<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <title>
        Reporte de asistencias - SchoolBio
    </title>

    <style>
        @page {
            margin: 24px 26px 28px 26px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #0f172a;
            background: #ffffff;
        }

        .header {
            width: 100%;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 10px;
            margin-bottom: 12px;
        }

        .header-table,
        .summary-table,
        .info-table,
        .report-table {
            width: 100%;
            border-collapse: collapse;
        }

        .brand {
            font-size: 22px;
            font-weight: bold;
            color: #0f172a;
            margin: 0;
        }

        .subtitle {
            margin-top: 3px;
            color: #64748b;
            font-size: 9px;
        }

        .report-title {
            text-align: right;
            font-size: 15px;
            font-weight: bold;
            color: #0f172a;
        }

        .generated-at {
            text-align: right;
            margin-top: 4px;
            color: #64748b;
            font-size: 8px;
        }

        .section-title {
            margin: 15px 0 7px 0;
            font-size: 11px;
            font-weight: bold;
            color: #0f172a;
        }

        .info-box {
            border: 1px solid #dbe3ef;
            background: #f8fafc;
            padding: 9px 10px;
            margin-bottom: 10px;
        }

        .info-table td {
            padding: 3px 8px 3px 0;
            vertical-align: top;
        }

        .info-label {
            color: #64748b;
            font-size: 8px;
        }

        .info-value {
            font-weight: bold;
            font-size: 9px;
            margin-top: 1px;
        }

        .summary-table {
            table-layout: fixed;
            margin-bottom: 8px;
        }

        .summary-table td {
            border: 1px solid #dbe3ef;
            background: #f8fafc;
            padding: 8px 7px;
            vertical-align: top;
        }

        .metric-label {
            color: #64748b;
            font-size: 7px;
            margin-bottom: 3px;
        }

        .metric-value {
            font-size: 14px;
            font-weight: bold;
            color: #0f172a;
        }

        .metric-value.blue {
            color: #2563eb;
        }

        .report-table {
            table-layout: fixed;
            font-size: 7.5px;
        }

        .report-table thead {
            display: table-header-group;
        }

        .report-table tr {
            page-break-inside: avoid;
        }

        .report-table th {
            background: #eef4ff;
            border: 1px solid #cbd5e1;
            padding: 6px 5px;
            text-align: left;
            font-weight: bold;
            color: #334155;
        }

        .report-table td {
            border: 1px solid #e2e8f0;
            padding: 5px;
            vertical-align: middle;
        }

        .report-table tbody tr:nth-child(even) td {
            background: #f8fafc;
        }

        .text-center {
            text-align: center !important;
        }

        .text-right {
            text-align: right !important;
        }

        .student-name {
            font-weight: bold;
        }

        .student-enrollment {
            color: #64748b;
            font-size: 6.8px;
            margin-top: 2px;
        }

        .percentage {
            font-weight: bold;
        }

        .percentage-good {
            color: #15803d;
        }

        .percentage-medium {
            color: #b45309;
        }

        .percentage-low {
            color: #b91c1c;
        }

        .muted {
            color: #64748b;
        }

        .empty {
            padding: 18px;
            text-align: center;
            color: #64748b;
            border: 1px solid #dbe3ef;
        }

        .page-break {
            page-break-before: always;
        }

        .footer-note {
            margin-top: 10px;
            padding-top: 7px;
            border-top: 1px solid #e2e8f0;
            color: #64748b;
            font-size: 7px;
        }

        .daily-status {
            font-weight: bold;
        }

        .daily-present {
            color: #15803d;
        }

        .daily-justified {
            color: #b45309;
        }

        .daily-absent {
            color: #b91c1c;
        }
    </style>
</head>

<body>

    <div class="header">
        <table class="header-table">
            <tr>
                <td style="width:55%;">
                    <div class="brand">
                        SchoolBio
                    </div>

                    <div class="subtitle">
                        {{ $school->name ?? 'Sistema de control de asistencia' }}
                    </div>
                </td>

                <td style="width:45%;">
                    <div class="report-title">
                        Reporte de asistencias
                    </div>

                    <div class="generated-at">
                        Generado:
                        {{ now()->format('d/m/Y H:i') }}
                    </div>
                </td>
            </tr>
        </table>
    </div>


    <div class="info-box">
        <table class="info-table">
            <tr>
                <td style="width:25%;">
                    <div class="info-label">
                        Periodo académico
                    </div>

                    <div class="info-value">
                        {{ $selectedPeriod?->name ?? 'Sin periodo seleccionado' }}
                    </div>
                </td>

                <td style="width:25%;">
                    <div class="info-label">
                        Rango consultado
                    </div>

                    <div class="info-value">
                        {{ \Carbon\Carbon::parse($dateFrom)->format('d/m/Y') }}
                        -
                        {{ \Carbon\Carbon::parse($dateTo)->format('d/m/Y') }}
                    </div>
                </td>

                <td style="width:25%;">
                    <div class="info-label">
                        Grupo
                    </div>

                    <div class="info-value">
                        {{ $selectedGroup?->name ?? 'Todos los grupos' }}
                    </div>
                </td>

                <td style="width:25%;">
                    <div class="info-label">
                        Alumno
                    </div>

                    <div class="info-value">
                        {{ $selectedStudent?->full_name ?? 'Todos los alumnos' }}
                    </div>
                </td>
            </tr>
        </table>
    </div>


    <div class="section-title">
        Resumen general
    </div>

    <table class="summary-table">
        <tr>
            <td>
                <div class="metric-label">
                    Alumnos
                </div>
                <div class="metric-value">
                    {{ number_format($totals['students'] ?? 0) }}
                </div>
            </td>

            <td>
                <div class="metric-label">
                    Días esperados
                </div>
                <div class="metric-value">
                    {{ number_format($totals['expected_days'] ?? 0) }}
                </div>
            </td>

            <td>
                <div class="metric-label">
                    Presentes
                </div>
                <div class="metric-value">
                    {{ number_format($totals['present_days'] ?? 0) }}
                </div>
            </td>

            <td>
                <div class="metric-label">
                    Justificadas
                </div>
                <div class="metric-value">
                    {{ number_format($totals['justified_absences'] ?? 0) }}
                </div>
            </td>

            <td>
                <div class="metric-label">
                    Injustificadas
                </div>
                <div class="metric-value">
                    {{ number_format($totals['unjustified_absences'] ?? 0) }}
                </div>
            </td>

            <td>
                <div class="metric-label">
                    Marcajes
                </div>
                <div class="metric-value">
                    {{ number_format($totals['attendance_records'] ?? 0) }}
                </div>
            </td>

            <td>
                <div class="metric-label">
                    Asistencia
                </div>
                <div class="metric-value blue">
                    {{ number_format($totals['attendance_percentage'] ?? 0, 2) }}%
                </div>
            </td>
        </tr>
    </table>


    @if($groupSummaries->count())
        <div class="section-title">
            Resumen por grupo
        </div>

        <table class="report-table">
            <thead>
                <tr>
                    <th style="width:20%;">
                        Grupo
                    </th>

                    <th class="text-center" style="width:10%;">
                        Alumnos
                    </th>

                    <th class="text-center" style="width:13%;">
                        Esperados
                    </th>

                    <th class="text-center" style="width:13%;">
                        Presentes
                    </th>

                    <th class="text-center" style="width:13%;">
                        Justificadas
                    </th>

                    <th class="text-center" style="width:13%;">
                        Injustificadas
                    </th>

                    <th class="text-center" style="width:18%;">
                        Asistencia
                    </th>
                </tr>
            </thead>

            <tbody>
                @foreach($groupSummaries as $summary)
                    <tr>
                        <td>
                            <strong>
                                {{ $summary['group']?->name ?? 'Sin grupo' }}
                            </strong>
                        </td>

                        <td class="text-center">
                            {{ number_format($summary['students'] ?? 0) }}
                        </td>

                        <td class="text-center">
                            {{ number_format($summary['expected_days'] ?? 0) }}
                        </td>

                        <td class="text-center">
                            {{ number_format($summary['present_days'] ?? 0) }}
                        </td>

                        <td class="text-center">
                            {{ number_format($summary['justified_absences'] ?? 0) }}
                        </td>

                        <td class="text-center">
                            {{ number_format($summary['unjustified_absences'] ?? 0) }}
                        </td>

                        <td class="text-center percentage">
                            {{ number_format($summary['attendance_percentage'] ?? 0, 2) }}%
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif


    <div class="section-title">
        Detalle por alumno
    </div>

    @if($studentRows->count())
        <table class="report-table">
            <thead>
                <tr>
                    <th style="width:23%;">
                        Alumno
                    </th>

                    <th style="width:9%;">
                        Grupo
                    </th>

                    <th class="text-center" style="width:10%;">
                        Esperados
                    </th>

                    <th class="text-center" style="width:10%;">
                        Presentes
                    </th>

                    <th class="text-center" style="width:11%;">
                        Justificadas
                    </th>

                    <th class="text-center" style="width:12%;">
                        Injustificadas
                    </th>

                    <th class="text-center" style="width:10%;">
                        Marcajes
                    </th>

                    <th class="text-center" style="width:15%;">
                        Asistencia
                    </th>
                </tr>
            </thead>

            <tbody>
                @foreach($studentRows as $row)
                    @php
                        $percentage =
                            (float) (
                                $row['attendance_percentage']
                                ?? 0
                            );

                        $percentageClass =
                            $percentage >= 90
                                ? 'percentage-good'
                                : (
                                    $percentage >= 75
                                        ? 'percentage-medium'
                                        : 'percentage-low'
                                );
                    @endphp

                    <tr>
                        <td>
                            <div class="student-name">
                                {{ $row['student']->full_name }}
                            </div>

                            <div class="student-enrollment">
                                {{ $row['student']->enrollment }}
                            </div>
                        </td>

                        <td>
                            {{ $row['group']?->name ?? 'Sin grupo' }}
                        </td>

                        <td class="text-center">
                            {{ number_format($row['expected_days'] ?? 0) }}
                        </td>

                        <td class="text-center">
                            {{ number_format($row['present_days'] ?? 0) }}
                        </td>

                        <td class="text-center">
                            {{ number_format($row['justified_absences'] ?? 0) }}
                        </td>

                        <td class="text-center">
                            {{ number_format($row['unjustified_absences'] ?? 0) }}
                        </td>

                        <td class="text-center">
                            {{ number_format($row['attendance_records'] ?? 0) }}
                        </td>

                        <td class="text-center percentage {{ $percentageClass }}">
                            {{ number_format($percentage, 2) }}%
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="empty">
            No se encontraron alumnos para los filtros seleccionados.
        </div>
    @endif


    @if($selectedStudent && $studentRows->count() === 1)
        @php
            $selectedRow =
                $studentRows->first();

            $dailyStatuses =
                collect(
                    $selectedRow['daily_status']
                    ?? []
                );
        @endphp

        @if($dailyStatuses->count())
            <div class="page-break"></div>

            <div class="section-title">
                Detalle diario:
                {{ $selectedStudent->full_name }}
            </div>

            <table class="report-table">
                <thead>
                    <tr>
                        <th style="width:18%;">
                            Fecha
                        </th>

                        <th style="width:18%;">
                            Estado
                        </th>

                        <th style="width:18%;">
                            Entrada
                        </th>

                        <th style="width:18%;">
                            Salida
                        </th>

                        <th style="width:28%;">
                            Observación
                        </th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($dailyStatuses as $day)
                        @php
                            $status =
                                $day['status']
                                ?? '';

                            $statusClass =
                                $status === 'present'
                                    ? 'daily-present'
                                    : (
                                        $status === 'justified'
                                            ? 'daily-justified'
                                            : 'daily-absent'
                                    );

                            $statusLabel =
                                $status === 'present'
                                    ? 'Presente'
                                    : (
                                        $status === 'justified'
                                            ? 'Justificada'
                                            : 'Inasistencia'
                                    );
                        @endphp

                        <tr>
                            <td>
                                {{ \Carbon\Carbon::parse($day['date'])->format('d/m/Y') }}
                            </td>

                            <td class="daily-status {{ $statusClass }}">
                                {{ $statusLabel }}
                            </td>

                            <td>
                                {{ $day['first_check_in'] ?? '—' }}
                            </td>

                            <td>
                                {{ $day['last_check_out'] ?? '—' }}
                            </td>

                            <td>
                                {{ $day['notes'] ?? '—' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    @endif


    <div class="footer-note">
        Documento generado por SchoolBio.
        Los resultados corresponden a los filtros y al calendario académico
        aplicados al momento de generar el reporte.
    </div>

</body>
</html>