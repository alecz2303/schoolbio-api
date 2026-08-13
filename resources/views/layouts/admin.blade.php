<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <title>
        @yield('title', 'SchoolBio')
    </title>

    <style>
        :root {
            --bg: #f5f7fb;
            --surface: #ffffff;

            --sidebar: #0f172a;
            --sidebar-secondary: #172033;

            --primary: #2563eb;
            --primary-soft: #eff6ff;

            --success: #16a34a;
            --success-soft: #f0fdf4;

            --warning: #ea580c;
            --warning-soft: #fff7ed;

            --purple: #7c3aed;
            --purple-soft: #f5f3ff;

            --danger: #dc2626;

            --text: #0f172a;
            --muted: #64748b;
            --border: #e2e8f0;

            --radius: 18px;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            padding: 0;
            margin: 0;
        }

        body {
            background:
                linear-gradient(
                    135deg,
                    #f8fafc 0%,
                    #f1f5f9 100%
                );

            color: var(--text);

            font-family:
                Inter,
                "Segoe UI",
                Arial,
                sans-serif;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .app {
            min-height: 100vh;
            display: flex;
        }

        /* ===========================
           SIDEBAR
        =========================== */

        .sidebar {
            width: 272px;

            background:
                radial-gradient(
                    circle at top left,
                    rgba(79,70,229,.16),
                    transparent 32%
                ),
                linear-gradient(
                    180deg,
                    #0b1224 0%,
                    #0f172a 55%,
                    #111827 100%
                );

            color: white;

            display: flex;
            flex-direction: column;

            position: fixed;
            inset: 0 auto 0 0;

            z-index: 100;

            border-right:
                1px solid rgba(148,163,184,.10);

            box-shadow:
                14px 0 44px
                rgba(15, 23, 42, .10);

            transition:
                width .22s ease,
                transform .22s ease;
        }

        .sidebar.collapsed {
            width: 88px;
        }

        .brand {
            min-height: 98px;

            display: flex;
            align-items: center;

            padding: 0 18px;

            border-bottom:
                1px solid rgba(255,255,255,.07);

            position: relative;
        }

        .brand-mark {
            width: 46px;
            height: 46px;

            border-radius: 15px;

            display: grid;
            place-items: center;

            flex: 0 0 46px;

            margin-right: 13px;

            font-weight: 900;
            font-size: 20px;

            background:
                linear-gradient(
                    135deg,
                    #2563eb,
                    #6366f1 55%,
                    #8b5cf6
                );

            box-shadow:
                0 12px 28px
                rgba(79,70,229,.30);
        }

        .brand-copy {
            min-width: 0;
            transition:
                opacity .15s ease,
                width .22s ease;
        }

        .brand-name {
            font-size: 20px;
            font-weight: 850;
            letter-spacing: -.55px;
            white-space: nowrap;
        }

        .brand-subtitle {
            margin-top: 3px;
            font-size: 10px;
            color: #94a3b8;
            white-space: nowrap;
        }

        .sidebar-toggle {
            position: absolute;
            right: -15px;
            top: 34px;

            width: 30px;
            height: 30px;

            display: grid;
            place-items: center;

            border:
                1px solid rgba(148,163,184,.22);

            border-radius: 10px;

            background: #111827;
            color: #cbd5e1;

            box-shadow:
                0 8px 18px
                rgba(15,23,42,.18);

            cursor: pointer;

            font-size: 15px;
            font-weight: 900;

            z-index: 3;

            transition:
                transform .18s ease,
                background .18s ease,
                color .18s ease;
        }

        .sidebar-toggle:hover {
            background: #1e293b;
            color: #ffffff;
        }

        .sidebar.collapsed
        .sidebar-toggle {
            transform: rotate(180deg);
        }

        .navigation {
            padding: 18px 12px 16px;
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .navigation::-webkit-scrollbar {
            width: 5px;
        }

        .navigation::-webkit-scrollbar-thumb {
            border-radius: 999px;
            background:
                rgba(148,163,184,.18);
        }

        .nav-section {
            display: flex;
            align-items: center;
            gap: 10px;

            color: #64748b;

            font-size: 9px;
            font-weight: 900;

            letter-spacing: 1.5px;

            padding: 13px 12px 8px;

            text-transform: uppercase;

            white-space: nowrap;
        }

        .nav-section::after {
            content: "";

            height: 1px;
            flex: 1;

            background:
                rgba(148,163,184,.12);
        }

        .nav-item {
            min-height: 50px;

            padding: 0 12px;
            margin-bottom: 5px;

            border-radius: 13px;

            display: flex;
            align-items: center;
            gap: 11px;

            position: relative;

            color: #cbd5e1;

            font-size: 13px;
            font-weight: 700;

            transition:
                background .18s ease,
                color .18s ease,
                transform .18s ease,
                box-shadow .18s ease;
        }

        .nav-item:hover {
            background:
                rgba(255,255,255,.055);

            color: white;

            transform:
                translateX(2px);
        }

        .nav-item.active {
            color: white;

            background:
                linear-gradient(
                    90deg,
                    rgba(37,99,235,.98),
                    rgba(79,70,229,.92)
                );

            box-shadow:
                0 10px 24px
                rgba(37,99,235,.22);
        }

        .nav-item.active::before {
            content: "";

            position: absolute;
            left: -12px;
            top: 12px;

            width: 3px;
            height: 26px;

            border-radius:
                0 999px 999px 0;

            background: #60a5fa;

            box-shadow:
                0 0 14px
                rgba(96,165,250,.65);
        }

        .nav-icon {
            width: 34px;
            height: 34px;

            flex: 0 0 34px;

            display: grid;
            place-items: center;

            border-radius: 10px;

            background:
                rgba(255,255,255,.045);

            color: #94a3b8;

            transition:
                background .18s ease,
                color .18s ease,
                transform .18s ease;
        }

        .nav-icon svg {
            width: 18px;
            height: 18px;
            stroke: currentColor;
        }

        .nav-item:hover
        .nav-icon {
            color: #ffffff;
            background:
                rgba(255,255,255,.075);
        }

        .nav-item.active
        .nav-icon {
            color: #ffffff;
            background:
                rgba(255,255,255,.14);
        }

        .nav-copy {
            min-width: 0;
            flex: 1;
            transition:
                opacity .15s ease,
                width .22s ease;
        }

        .nav-label {
            display: block;
            white-space: nowrap;
        }

        .nav-description {
            display: none;
            margin-top: 2px;

            color:
                rgba(219,234,254,.72);

            font-size: 9px;
            font-weight: 500;

            white-space: nowrap;
        }

        .nav-item.active
        .nav-description {
            display: block;
        }

        .nav-chevron {
            color: #64748b;
            font-size: 16px;

            transition:
                color .18s ease,
                transform .18s ease;
        }

        .nav-item:hover
        .nav-chevron,
        .nav-item.active
        .nav-chevron {
            color: #e2e8f0;
            transform:
                translateX(2px);
        }

        .sidebar-footer {
            padding: 14px;

            border-top:
                1px solid rgba(255,255,255,.07);
        }

        .school-mini {
            display: flex;
            align-items: center;
            gap: 11px;

            padding: 12px;

            border:
                1px solid rgba(148,163,184,.10);

            border-radius: 14px;

            background:
                linear-gradient(
                    135deg,
                    rgba(255,255,255,.055),
                    rgba(255,255,255,.025)
                );
        }

        .school-mini-avatar {
            width: 36px;
            height: 36px;

            flex: 0 0 36px;

            display: grid;
            place-items: center;

            border-radius: 11px;

            background:
                linear-gradient(
                    135deg,
                    rgba(37,99,235,.95),
                    rgba(99,102,241,.95)
                );

            color: #ffffff;

            font-size: 12px;
            font-weight: 900;
        }

        .school-mini-copy {
            min-width: 0;
            transition:
                opacity .15s ease,
                width .22s ease;
        }

        .school-mini strong {
            font-size: 11px;
            display: block;

            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .school-mini span {
            display: block;

            color: #94a3b8;
            font-size: 9px;

            margin-top: 3px;

            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .sidebar.collapsed
        .brand {
            justify-content: center;
            padding:
                0 14px;
        }

        .sidebar.collapsed
        .brand-mark {
            margin-right: 0;
        }

        .sidebar.collapsed
        .brand-copy,
        .sidebar.collapsed
        .nav-copy,
        .sidebar.collapsed
        .nav-chevron,
        .sidebar.collapsed
        .school-mini-copy,
        .sidebar.collapsed
        .nav-section {
            width: 0;
            opacity: 0;
            overflow: hidden;
            pointer-events: none;
        }

        .sidebar.collapsed
        .navigation {
            padding-left: 10px;
            padding-right: 10px;
        }

        .sidebar.collapsed
        .nav-item {
            justify-content: center;
            padding:
                0 8px;
            transform: none;
        }

        .sidebar.collapsed
        .nav-item.active::before {
            left: -10px;
        }

        .sidebar.collapsed
        .school-mini {
            justify-content: center;
            padding:
                10px 8px;
        }

        .sidebar.collapsed
        .nav-item::after {
            content:
                attr(data-tooltip);

            position: absolute;
            left: calc(100% + 12px);
            top: 50%;

            transform:
                translateY(-50%)
                translateX(-4px);

            opacity: 0;
            pointer-events: none;

            padding:
                8px 10px;

            border:
                1px solid #e2e8f0;

            border-radius: 9px;

            background: #ffffff;
            color: #0f172a;

            box-shadow:
                0 12px 30px
                rgba(15,23,42,.15);

            font-size: 11px;
            font-weight: 800;

            white-space: nowrap;

            transition:
                opacity .15s ease,
                transform .15s ease;

            z-index: 500;
        }

        .sidebar.collapsed
        .nav-item:hover::after {
            opacity: 1;

            transform:
                translateY(-50%)
                translateX(0);
        }

        .mobile-menu-button {
            display: none;

            width: 40px;
            height: 40px;

            border:
                1px solid var(--border);

            border-radius: 11px;

            background: #ffffff;
            color: var(--text);

            cursor: pointer;
        }

        .sidebar-backdrop {
            display: none;
        }

        /* ===========================
           MAIN
        =========================== */

        .main {
            flex: 1;
            margin-left: 272px;

            transition:
                margin-left .22s ease;
        }

        .app.sidebar-collapsed
        .main {
            margin-left: 88px;
        }

        .topbar {
            height: 78px;

            background:
                rgba(255,255,255,.85);

            backdrop-filter: blur(20px);

            border-bottom:
                1px solid var(--border);

            display: flex;
            align-items: center;
            justify-content: space-between;

            padding: 0 34px;

            position: sticky;
            top: 0;

            z-index: 50;
        }

        .topbar-school {
            font-size: 14px;
            color: var(--muted);
        }

        .topbar-school strong {
            color: var(--text);
        }

        .server-status {
            display: flex;
            align-items: center;
            gap: 8px;

            font-size: 13px;
            font-weight: 700;

            color: var(--success);

            background: var(--success-soft);

            padding: 9px 14px;

            border-radius: 30px;
        }

        .status-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;

            background: var(--success);

            box-shadow:
                0 0 0 4px
                rgba(22,163,74,.12);
        }

        .content {
            padding: 34px;
            max-width: 1600px;
            margin: auto;
        }

        /* ===========================
           PAGE HEADER
        =========================== */

        .page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;

            gap: 20px;

            margin-bottom: 28px;
        }

        .page-title {
            margin: 0;

            font-size: 30px;
            font-weight: 850;

            letter-spacing: -1px;
        }

        .page-description {
            color: var(--muted);
            margin-top: 7px;
            font-size: 14px;
        }

        .period-badge {
            background: white;

            border: 1px solid var(--border);

            border-radius: 13px;

            padding: 11px 15px;

            box-shadow:
                0 5px 20px
                rgba(15,23,42,.04);

            font-size: 13px;
        }

        .period-badge span {
            display: block;
            color: var(--muted);
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .8px;
        }

        .period-badge strong {
            display: block;
            margin-top: 3px;
        }

        /* ===========================
           STATS
        =========================== */

        .stats-grid {
            display: grid;

            grid-template-columns:
                repeat(4, minmax(0, 1fr));

            gap: 20px;

            margin-bottom: 25px;
        }

        .stat-card {
            background: white;

            border: 1px solid var(--border);

            border-radius: var(--radius);

            padding: 22px;

            position: relative;
            overflow: hidden;

            box-shadow:
                0 8px 30px
                rgba(15,23,42,.04);
        }

        .stat-icon {
            width: 48px;
            height: 48px;

            border-radius: 15px;

            display: grid;
            place-items: center;

            font-size: 22px;

            margin-bottom: 20px;
        }

        .stat-blue {
            background: var(--primary-soft);
            color: var(--primary);
        }

        .stat-green {
            background: var(--success-soft);
            color: var(--success);
        }

        .stat-orange {
            background: var(--warning-soft);
            color: var(--warning);
        }

        .stat-purple {
            background: var(--purple-soft);
            color: var(--purple);
        }

        .stat-label {
            font-size: 12px;
            font-weight: 700;

            color: var(--muted);

            text-transform: uppercase;
            letter-spacing: .6px;
        }

        .stat-value {
            font-size: 34px;
            font-weight: 850;

            letter-spacing: -1px;

            margin-top: 7px;
        }

        .stat-footer {
            margin-top: 8px;

            color: var(--muted);
            font-size: 12px;
        }

        /* ===========================
           CARDS
        =========================== */

        .dashboard-grid {
            display: grid;

            grid-template-columns:
                minmax(0, 2fr)
                minmax(280px, .85fr);

            gap: 22px;
        }

        .card {
            background: white;

            border: 1px solid var(--border);

            border-radius: var(--radius);

            box-shadow:
                0 8px 30px
                rgba(15,23,42,.04);

            overflow: hidden;
        }

        .card-header {
            padding: 20px 22px;

            display: flex;
            justify-content: space-between;
            align-items: center;

            border-bottom:
                1px solid var(--border);
        }

        .card-title {
            font-size: 16px;
            font-weight: 800;
        }

        .card-subtitle {
            font-size: 12px;
            color: var(--muted);
            margin-top: 3px;
        }

        .card-link {
            color: var(--primary);
            font-size: 12px;
            font-weight: 700;
        }

        /* ===========================
           TABLE
        =========================== */

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;

            padding: 13px 20px;

            font-size: 10px;
            letter-spacing: .7px;

            color: var(--muted);

            background: #f8fafc;

            text-transform: uppercase;
        }

        td {
            padding: 15px 20px;

            font-size: 13px;

            border-top:
                1px solid #f1f5f9;
        }

        tbody tr {
            transition: .15s ease;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        .student-name {
            font-weight: 700;
        }

        .student-enrollment {
            font-size: 11px;
            color: var(--muted);
            margin-top: 3px;
        }

        .pill {
            display: inline-flex;
            align-items: center;

            padding: 6px 10px;

            border-radius: 30px;

            font-size: 11px;
            font-weight: 700;
        }

        .pill-green {
            background: var(--success-soft);
            color: var(--success);
        }

        .pill-blue {
            background: var(--primary-soft);
            color: var(--primary);
        }

        /* ===========================
           DEVICES
        =========================== */

        .device-list {
            padding: 7px 18px 18px;
        }

        .device {
            display: flex;
            gap: 13px;
            align-items: center;

            padding: 14px 4px;

            border-bottom:
                1px solid #f1f5f9;
        }

        .device:last-child {
            border-bottom: 0;
        }

        .device-icon {
            width: 42px;
            height: 42px;

            flex: 0 0 42px;

            border-radius: 13px;

            display: grid;
            place-items: center;

            background: var(--success-soft);
        }

        .device-info {
            flex: 1;
            min-width: 0;
        }

        .device-name {
            font-size: 13px;
            font-weight: 700;
        }

        .device-meta {
            font-size: 11px;
            color: var(--muted);

            margin-top: 4px;
        }

        .device-dot {
            width: 9px;
            height: 9px;

            border-radius: 50%;

            background: var(--success);
        }

        /* ===========================
           QUICK ACTIONS
        =========================== */

        .quick-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;

            padding: 18px;
        }

        .quick-action {
            border: 1px solid var(--border);

            border-radius: 13px;

            padding: 15px;

            transition: .18s ease;
        }

        .quick-action:hover {
            border-color: #bfdbfe;

            background: #f8fbff;

            transform: translateY(-1px);
        }

        .quick-action-icon {
            font-size: 20px;
        }

        .quick-action strong {
            display: block;
            margin-top: 9px;

            font-size: 12px;
        }

        .empty {
            padding: 35px;
            text-align: center;

            color: var(--muted);

            font-size: 13px;
        }

        /* ===========================
        STUDENTS
        =========================== */

        .student-avatar {
            width: 42px;
            height: 42px;

            border-radius: 13px;

            display: grid;
            place-items: center;

            flex: 0 0 42px;

            background:
                linear-gradient(
                    135deg,
                    #eff6ff,
                    #eef2ff
                );

            color: var(--primary);

            font-weight: 850;
            font-size: 14px;
        }

        .student-cell {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .student-main {
            min-width: 0;
        }

        .student-main strong {
            display: block;
            font-size: 13px;
        }

        .student-main span {
            display: block;

            font-size: 11px;
            color: var(--muted);

            margin-top: 3px;
        }

        .pill-gray {
            background: #f1f5f9;
            color: #64748b;
        }

        .pill-red {
            background: #fef2f2;
            color: #dc2626;
        }

        .students-summary {
            display: grid;

            grid-template-columns:
                repeat(3, minmax(0, 1fr));

            gap: 15px;

            margin-bottom: 22px;
        }

        .mini-stat {
            background: white;

            border: 1px solid var(--border);

            border-radius: 15px;

            padding: 17px 18px;

            box-shadow:
                0 6px 22px
                rgba(15,23,42,.035);
        }

        .mini-stat-label {
            color: var(--muted);

            font-size: 10px;
            font-weight: 800;

            text-transform: uppercase;
            letter-spacing: .6px;
        }

        .mini-stat-value {
            margin-top: 5px;

            font-size: 24px;
            font-weight: 850;
        }

        @media (max-width: 750px) {
            .students-summary {
                grid-template-columns: 1fr;
            }
        }

        /* ===========================
        GROUPS
        =========================== */

        .group-name {
            font-size: 14px;
            font-weight: 800;
        }

        .group-meta {
            margin-top: 4px;

            color: var(--muted);

            font-size: 11px;
        }

        .group-icon {
            width: 42px;
            height: 42px;

            border-radius: 13px;

            display: grid;
            place-items: center;

            flex: 0 0 42px;

            background: var(--purple-soft);
            color: var(--purple);

            font-size: 18px;
            font-weight: 800;
        }

        .group-cell {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .group-students {
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }

        .group-students-number {
            font-size: 14px;
            font-weight: 850;
        }

        .group-students-label {
            font-size: 11px;
            color: var(--muted);
        }

        /* ===========================
        PERIODS
        =========================== */

        .period-cell {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .period-icon {
            width: 42px;
            height: 42px;

            border-radius: 13px;

            display: grid;
            place-items: center;

            flex: 0 0 42px;

            background: var(--warning-soft);
            color: var(--warning);

            font-size: 18px;
            font-weight: 800;
        }

        .period-name {
            font-size: 14px;
            font-weight: 800;
        }

        .period-meta {
            margin-top: 4px;

            color: var(--muted);
            font-size: 11px;
        }

        .period-dates {
            font-size: 12px;
        }

        .period-dates strong {
            display: block;
            font-size: 13px;
        }

        .period-dates span {
            display: block;
            margin-top: 3px;

            color: var(--muted);
        }

        .pill-orange {
            background: var(--warning-soft);
            color: var(--warning);
        }

        /* ===========================
        DEVICES PAGE
        =========================== */

        .device-table-cell {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .device-table-icon {
            width: 42px;
            height: 42px;

            border-radius: 13px;

            display: grid;
            place-items: center;

            flex: 0 0 42px;

            background: var(--success-soft);
            color: var(--success);

            font-weight: 800;
        }

        .device-table-name {
            font-size: 14px;
            font-weight: 800;
        }

        .device-table-code {
            margin-top: 4px;

            font-size: 11px;
            color: var(--muted);
        }

        .connection-status {
            display: inline-flex;
            align-items: center;
            gap: 7px;

            font-size: 11px;
            font-weight: 800;
        }

        .connection-dot {
            width: 8px;
            height: 8px;

            border-radius: 50%;
        }

        .connection-online {
            color: var(--success);
        }

        .connection-online .connection-dot {
            background: var(--success);

            box-shadow:
                0 0 0 4px
                rgba(22,163,74,.12);
        }

        .connection-recent {
            color: var(--warning);
        }

        .connection-recent .connection-dot {
            background: var(--warning);
        }

        .connection-offline {
            color: var(--danger);
        }

        .connection-offline .connection-dot {
            background: var(--danger);
        }

        .connection-never {
            color: var(--muted);
        }

        .connection-never .connection-dot {
            background: #cbd5e1;
        }

        /* ===========================
        ACCIONES
        =========================== */

        .actions-menu {
            position: relative;
            display: inline-block;
        }

        .actions-menu-button {
            width: 40px;
            height: 40px;

            padding: 0;

            border-radius: 11px;

            border: 1px solid var(--border);

            background: white;

            color: var(--text);

            cursor: pointer;

            font-size: 20px;
            font-weight: 800;

            line-height: 1;

            transition: .15s ease;
        }

        .actions-menu-button:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
        }

        .actions-menu-dropdown {
            position: absolute;

            right: 0;
            top: calc(100% + 8px);

            width: 190px;

            padding: 7px;

            border-radius: 13px;

            background: white;

            border: 1px solid var(--border);

            box-shadow:
                0 18px 45px
                rgba(15,23,42,.14);

            display: none;

            z-index: 200;
        }

        .actions-menu.open
        .actions-menu-dropdown {
            display: block;
        }

        .actions-menu-item {
            width: 100%;

            padding: 10px 12px;

            border: 0;

            border-radius: 9px;

            background: transparent;

            color: var(--text);

            display: flex;
            align-items: center;

            cursor: pointer;

            font-size: 12px;
            font-weight: 700;

            text-align: left;

            transition: .12s ease;
        }

        .actions-menu-item:hover {
            background: #f8fafc;
        }

        .actions-menu-item-danger {
            color: #dc2626;
        }

        .actions-menu-item-danger:hover {
            background: #fef2f2;
        }

        .actions-menu-separator {
            height: 1px;

            margin: 6px 4px;

            background: var(--border);
        }

        /* ===========================
        SETTINGS
        =========================== */

        .settings-grid {
            display: grid;

            grid-template-columns:
                repeat(2, minmax(0, 1fr));

            gap: 22px;
        }

        .settings-card {
            background: white;

            border: 1px solid var(--border);

            border-radius: var(--radius);

            box-shadow:
                0 8px 30px
                rgba(15,23,42,.04);

            overflow: hidden;
        }

        .settings-card-header {
            padding: 20px 22px;

            border-bottom:
                1px solid var(--border);
        }

        .settings-card-title {
            font-size: 16px;
            font-weight: 800;
        }

        .settings-card-subtitle {
            margin-top: 4px;

            font-size: 12px;
            color: var(--muted);
        }

        .settings-card-body {
            padding: 20px 22px;
        }

        .settings-row {
            display: flex;
            align-items: center;
            justify-content: space-between;

            gap: 20px;

            padding: 13px 0;

            border-bottom:
                1px solid #f1f5f9;
        }

        .settings-row:last-child {
            border-bottom: 0;
        }

        .settings-label {
            font-size: 12px;
            color: var(--muted);
        }

        .settings-value {
            font-size: 13px;
            font-weight: 800;

            text-align: right;
        }

        .system-good {
            color: var(--success);
        }

        .system-warning {
            color: var(--warning);
        }

        .settings-highlight {
            padding: 18px;

            border-radius: 15px;

            background:
                linear-gradient(
                    135deg,
                    #eff6ff,
                    #f5f3ff
                );

            border:
                1px solid #dbeafe;
        }

        .settings-highlight strong {
            display: block;

            font-size: 15px;
        }

        .settings-highlight span {
            display: block;

            margin-top: 5px;

            font-size: 12px;
            color: var(--muted);
        }

        @media (max-width: 900px) {
            .settings-grid {
                grid-template-columns: 1fr;
            }
        }

        /* ===========================
        FILTERS
        =========================== */

        .filters-card {
            background: white;

            border: 1px solid var(--border);

            border-radius: var(--radius);

            padding: 20px;

            margin-bottom: 22px;

            box-shadow:
                0 8px 30px
                rgba(15,23,42,.04);
        }

        .filters-grid {
            display: grid;

            grid-template-columns:
                repeat(4, minmax(0, 1fr));

            gap: 15px;
        }

        .filter-field label {
            display: block;

            margin-bottom: 7px;

            color: var(--muted);

            font-size: 11px;
            font-weight: 800;

            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .filter-control {
            width: 100%;
            height: 42px;

            padding: 0 12px;

            border:
                1px solid var(--border);

            border-radius: 11px;

            background: white;

            color: var(--text);

            font-size: 13px;

            outline: none;

            transition: .15s ease;
        }

        .filter-control:focus {
            border-color: #93c5fd;

            box-shadow:
                0 0 0 3px
                rgba(59,130,246,.10);
        }

        .filters-actions {
            display: flex;
            gap: 10px;

            margin-top: 17px;
        }

        .btn {
            min-height: 40px;

            padding: 0 17px;

            border-radius: 11px;

            border: 0;

            display: inline-flex;
            align-items: center;
            justify-content: center;

            cursor: pointer;

            font-size: 12px;
            font-weight: 800;

            transition: .15s ease;
        }

        .btn-primary {
            background:
                linear-gradient(
                    135deg,
                    #2563eb,
                    #4f46e5
                );

            color: white;

            box-shadow:
                0 7px 18px
                rgba(37,99,235,.20);
        }

        .btn-primary:hover {
            transform: translateY(-1px);
        }

        .btn-secondary {
            background: #f8fafc;

            color: var(--text);

            border:
                1px solid var(--border);
        }

        .btn-danger {
            color: #b91c1c;

            background: #fef2f2;

            border:
                1px solid #fecaca;
        }

        .btn-danger:hover {
            color: #991b1b;

            background: #fee2e2;

            border-color: #fca5a5;
        }

        .results-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;

            gap: 15px;

            padding: 16px 20px;

            border-bottom:
                1px solid var(--border);
        }

        .results-count {
            font-size: 13px;
            color: var(--muted);
        }

        .results-count strong {
            color: var(--text);
        }

        /* ===========================
        TOASTS
        =========================== */

        .schoolbio-toast {
            width: 390px !important;

            padding: 14px 16px !important;

            border-radius: 16px !important;

            border:
                1px solid #e2e8f0 !important;

            background:
                rgba(255, 255, 255, .98) !important;

            box-shadow:
                0 20px 45px
                rgba(15, 23, 42, .14),
                0 4px 12px
                rgba(15, 23, 42, .06) !important;

            font-family:
                Inter,
                "Segoe UI",
                Arial,
                sans-serif !important;
        }

        .schoolbio-toast-title {
            color: #0f172a !important;

            font-size: 14px !important;

            font-weight: 700 !important;

            line-height: 1.45 !important;

            text-align: left !important;
        }

        .schoolbio-toast-progress {
            background:
                linear-gradient(
                    90deg,
                    #2563eb,
                    #6366f1
                ) !important;
        }

        .swal2-container {
            z-index: 99999 !important;
        }

        .schoolbio-confirm {
            border-radius: 22px !important;

            padding:
                26px 28px 30px !important;

            box-shadow:
                0 30px 80px
                rgba(15, 23, 42, .18) !important;

            border:
                1px solid #e2e8f0 !important;

            font-family:
                Inter,
                "Segoe UI",
                Arial,
                sans-serif !important;
        }

        .schoolbio-confirm .swal2-title {
            color: #0f172a !important;

            font-size: 22px !important;

            font-weight: 800 !important;
        }

        .schoolbio-confirm .swal2-confirm,
        .schoolbio-confirm .swal2-cancel {
            border-radius: 10px !important;

            padding:
                10px 18px !important;

            font-size: 12px !important;

            font-weight: 800 !important;

            box-shadow: none !important;
        }

        /* ===========================
        PAGINATION
        =========================== */

        .pagination-wrap {
            padding: 18px 20px;

            display: flex;
            justify-content: flex-end;

            border-top:
                1px solid var(--border);
        }

        .pagination {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        .pagination a,
        .pagination span {
            min-width: 36px;
            height: 36px;

            padding: 0 10px;

            border:
                1px solid var(--border);

            border-radius: 9px;

            display: inline-flex;
            align-items: center;
            justify-content: center;

            background: white;

            color: var(--text);

            font-size: 12px;
            font-weight: 700;
        }

        .pagination .active {
            color: white;
            background: var(--primary);
            border-color: var(--primary);
        }

        .pagination .disabled {
            color: #cbd5e1;
            background: #f8fafc;
        }

        @media (max-width: 1100px) {
            .filters-grid {
                grid-template-columns:
                    repeat(2, 1fr);
            }
        }

        @media (max-width: 650px) {
            .filters-grid {
                grid-template-columns: 1fr;
            }
        }

        /* ===========================
           RESPONSIVE
        =========================== */

        @media (max-width: 1200px) {
            .stats-grid {
                grid-template-columns:
                    repeat(2, 1fr);
            }

            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 800px) {

            .sidebar {
                width: 272px;
                transform:
                    translateX(-105%);
            }

            .sidebar.mobile-open {
                transform:
                    translateX(0);
            }

            .sidebar.collapsed {
                width: 272px;
            }

            .sidebar.collapsed
            .brand-copy,
            .sidebar.collapsed
            .nav-copy,
            .sidebar.collapsed
            .nav-chevron,
            .sidebar.collapsed
            .school-mini-copy,
            .sidebar.collapsed
            .nav-section {
                width: auto;
                opacity: 1;
                overflow: visible;
                pointer-events: auto;
            }

            .sidebar.collapsed
            .brand {
                justify-content: flex-start;
                padding:
                    0 18px;
            }

            .sidebar.collapsed
            .brand-mark {
                margin-right: 13px;
            }

            .sidebar.collapsed
            .navigation {
                padding:
                    18px 12px 16px;
            }

            .sidebar.collapsed
            .nav-item {
                justify-content: flex-start;
                padding:
                    0 12px;
            }

            .sidebar.collapsed
            .school-mini {
                justify-content: flex-start;
                padding:
                    12px;
            }

            .sidebar-toggle {
                display: none;
            }

            .sidebar-backdrop {
                position: fixed;
                inset: 0;
                z-index: 90;

                background:
                    rgba(15,23,42,.52);

                backdrop-filter:
                    blur(2px);
            }

            .sidebar-backdrop.is-visible {
                display: block;
            }

            .mobile-menu-button {
                display: grid;
                place-items: center;
            }

            .main,
            .app.sidebar-collapsed
            .main {
                margin-left: 0;
            }

            .topbar {
                gap: 12px;
                padding:
                    0 18px;
            }

            .topbar-school {
                flex: 1;
                min-width: 0;

                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            .content {
                padding: 20px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .page-header {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>

    @stack('styles')

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

<div class="app">

    <aside
        class="sidebar"
        id="app-sidebar"
    >

        <div class="brand">

            <div class="brand-mark">
                S
            </div>


            <div class="brand-copy">

                <div class="brand-name">
                    SchoolBio
                </div>

                <div class="brand-subtitle">
                    Control biométrico escolar
                </div>

            </div>


            <button
                type="button"
                class="sidebar-toggle"
                id="sidebar-toggle"
                aria-label="Contraer menú"
                title="Contraer menú"
            >
                ‹
            </button>

        </div>


        <nav class="navigation">

            <div class="nav-section">
                Operación
            </div>


            <a
                href="{{ route('admin.dashboard') }}"
                class="nav-item
                    {{ request()->routeIs('admin.dashboard')
                        ? 'active'
                        : '' }}"
                data-tooltip="Dashboard"
            >

                <span class="nav-icon">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <path d="M3 12l9-8 9 8"></path>
                        <path d="M5 10v10h14V10"></path>
                        <path d="M9 20v-6h6v6"></path>
                    </svg>

                </span>


                <span class="nav-copy">

                    <span class="nav-label">
                        Dashboard
                    </span>

                    <span class="nav-description">
                        Resumen general del sistema
                    </span>

                </span>


                <span class="nav-chevron">
                    ›
                </span>

            </a>


            <a
                href="{{ route('admin.attendances.index') }}"
                class="nav-item
                    {{ request()->routeIs('admin.attendances.*')
                        ? 'active'
                        : '' }}"
                data-tooltip="Asistencias"
            >

                <span class="nav-icon">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <path d="M12 3a7 7 0 0 0-7 7"></path>
                        <path d="M12 7a3 3 0 0 0-3 3"></path>
                        <path d="M8 18c3-2 5-5 5-8"></path>
                        <path d="M12 21c4-3 7-7 7-12"></path>
                        <path d="M5 14c1 0 2-.4 3-1.2"></path>
                    </svg>

                </span>


                <span class="nav-copy">

                    <span class="nav-label">
                        Asistencias
                    </span>

                    <span class="nav-description">
                        Control biométrico diario
                    </span>

                </span>


                <span class="nav-chevron">
                    ›
                </span>

            </a>


            <a
                href="{{ route('admin.reports.index') }}"
                class="nav-item
                    {{ request()->routeIs('admin.reports.*')
                        ? 'active'
                        : '' }}"
                data-tooltip="Reportes"
            >

                <span class="nav-icon">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <path d="M4 19V9"></path>
                        <path d="M10 19V5"></path>
                        <path d="M16 19v-7"></path>
                        <path d="M22 19H2"></path>
                    </svg>

                </span>


                <span class="nav-copy">

                    <span class="nav-label">
                        Reportes
                    </span>

                    <span class="nav-description">
                        Indicadores y exportaciones
                    </span>

                </span>


                <span class="nav-chevron">
                    ›
                </span>

            </a>


            <div class="nav-section">
                Gestión académica
            </div>


            <a
                href="{{ route('admin.students.index') }}"
                class="nav-item
                    {{ request()->routeIs('admin.students.*')
                        ? 'active'
                        : '' }}"
                data-tooltip="Alumnos"
            >

                <span class="nav-icon">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <circle cx="9" cy="8" r="3"></circle>
                        <path d="M3.5 19c.7-3 2.5-5 5.5-5s4.8 2 5.5 5"></path>
                        <path d="M16 6.5a2.5 2.5 0 0 1 0 5"></path>
                        <path d="M17 14c2.2.4 3.4 1.8 4 4"></path>
                    </svg>

                </span>


                <span class="nav-copy">

                    <span class="nav-label">
                        Alumnos
                    </span>

                    <span class="nav-description">
                        Expedientes e historial académico
                    </span>

                </span>


                <span class="nav-chevron">
                    ›
                </span>

            </a>


            <a
                href="{{ route('admin.groups.index') }}"
                class="nav-item
                    {{ request()->routeIs('admin.groups.*')
                        ? 'active'
                        : '' }}"
                data-tooltip="Grupos"
            >

                <span class="nav-icon">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <circle cx="8" cy="8" r="2.5"></circle>
                        <circle cx="16" cy="8" r="2.5"></circle>
                        <path d="M3.5 18c.6-2.7 2.1-4.4 4.5-4.4s3.9 1.7 4.5 4.4"></path>
                        <path d="M11.5 18c.6-2.7 2.1-4.4 4.5-4.4s3.9 1.7 4.5 4.4"></path>
                    </svg>

                </span>


                <span class="nav-copy">

                    <span class="nav-label">
                        Grupos
                    </span>

                    <span class="nav-description">
                        Organización escolar
                    </span>

                </span>


                <span class="nav-chevron">
                    ›
                </span>

            </a>


            <a
                href="{{ route('admin.periods.index') }}"
                class="nav-item
                    {{ request()->routeIs('admin.periods.*')
                        ? 'active'
                        : '' }}"
                data-tooltip="Periodos"
            >

                <span class="nav-icon">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <rect x="3" y="5" width="18" height="16" rx="2"></rect>
                        <path d="M8 3v4"></path>
                        <path d="M16 3v4"></path>
                        <path d="M3 10h18"></path>
                    </svg>

                </span>


                <span class="nav-copy">

                    <span class="nav-label">
                        Periodos
                    </span>

                    <span class="nav-description">
                        Ciclos y cierres académicos
                    </span>

                </span>


                <span class="nav-chevron">
                    ›
                </span>

            </a>


            <div class="nav-section">
                Sistema
            </div>


            <a
                href="{{ route('admin.devices.index') }}"
                class="nav-item
                    {{ request()->routeIs('admin.devices.*')
                        ? 'active'
                        : '' }}"
                data-tooltip="Dispositivos"
            >

                <span class="nav-icon">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <rect x="4" y="3" width="16" height="14" rx="2"></rect>
                        <path d="M8 21h8"></path>
                        <path d="M12 17v4"></path>
                    </svg>

                </span>


                <span class="nav-copy">

                    <span class="nav-label">
                        Dispositivos
                    </span>

                    <span class="nav-description">
                        SchoolBio Connect y credenciales
                    </span>

                </span>


                <span class="nav-chevron">
                    ›
                </span>

            </a>


            <a
                href="{{ route('admin.settings.index') }}"
                class="nav-item
                    {{ request()->routeIs('admin.settings.*')
                        ? 'active'
                        : '' }}"
                data-tooltip="Configuración"
            >

                <span class="nav-icon">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <circle cx="12" cy="12" r="3"></circle>
                        <path d="M19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1-2.8 2.8-.1-.1a1.7 1.7 0 0 0-1.9-.3 1.7 1.7 0 0 0-1 1.6V21h-4v-.1a1.7 1.7 0 0 0-1-1.6 1.7 1.7 0 0 0-1.9.3l-.1.1L4.2 17l.1-.1a1.7 1.7 0 0 0 .3-1.9A1.7 1.7 0 0 0 3 14H3v-4h.1a1.7 1.7 0 0 0 1.6-1 1.7 1.7 0 0 0-.3-1.9L4.3 7 7.1 4.2l.1.1a1.7 1.7 0 0 0 1.9.3A1.7 1.7 0 0 0 10 3h4a1.7 1.7 0 0 0 1 1.6 1.7 1.7 0 0 0 1.9-.3l.1-.1L19.8 7l-.1.1a1.7 1.7 0 0 0-.3 1.9A1.7 1.7 0 0 0 21 10h.1v4H21a1.7 1.7 0 0 0-1.6 1z"></path>
                    </svg>

                </span>


                <span class="nav-copy">

                    <span class="nav-label">
                        Configuración
                    </span>

                    <span class="nav-description">
                        Reglas y parámetros del sistema
                    </span>

                </span>


                <span class="nav-chevron">
                    ›
                </span>

            </a>

        </nav>


        <div class="sidebar-footer">

            <div class="school-mini">

                <div class="school-mini-avatar">
                    {{
                        strtoupper(
                            substr(
                                $school->name ?? 'S',
                                0,
                                1
                            )
                        )
                    }}
                </div>


                <div class="school-mini-copy">

                    <strong>
                        {{ $school->name ?? 'SchoolBio' }}
                    </strong>

                    <span>
                        {{ $school->code ?? '' }}
                    </span>

                </div>

            </div>

        </div>

    </aside>


    <div
        class="sidebar-backdrop"
        id="sidebar-backdrop"
    ></div>



    <main class="main">

        <header class="topbar">

            <button
                type="button"
                class="mobile-menu-button"
                id="mobile-menu-button"
                aria-label="Abrir menú"
            >
                ☰
            </button>

            <div class="topbar-school">
                Panel administrativo ·
                <strong>
                    {{ $school->name ?? 'SchoolBio' }}
                </strong>
            </div>

            <div
                style="
                    display:flex;
                    align-items:center;
                    gap:14px;
                "
            >

                <div class="server-status">
                    <span class="status-dot"></span>
                    Sistema operativo
                </div>

                <div
                    style="
                        font-size:12px;
                        color:var(--muted);
                        text-align:right;
                    "
                >
                    <strong
                        style="
                            display:block;
                            color:var(--text);
                        "
                    >
                        {{ auth()->user()->name }}
                    </strong>

                    {{ auth()->user()->email }}
                </div>

                <form
                    method="POST"
                    action="{{ route('logout') }}"
                >
                    @csrf

                    <button
                        type="submit"
                        class="btn btn-secondary"
                    >
                        Salir
                    </button>
                </form>

            </div>

        </header>


        <section class="content">

            <script>
            document.addEventListener('DOMContentLoaded', function () {

                const SchoolBioToast = Swal.mixin({
                    toast: true,
                    position: 'top-end',

                    showConfirmButton: false,

                    showCloseButton: true,

                    timer: 3500,

                    timerProgressBar: true,

                    customClass: {
                        popup: 'schoolbio-toast',
                        title: 'schoolbio-toast-title',
                        timerProgressBar: 'schoolbio-toast-progress'
                    },

                    didOpen: (toast) => {
                        toast.addEventListener(
                            'mouseenter',
                            Swal.stopTimer
                        );

                        toast.addEventListener(
                            'mouseleave',
                            Swal.resumeTimer
                        );
                    }
                });


                @if(session('success'))

                    SchoolBioToast.fire({
                        icon: 'success',
                        title: @json(session('success'))
                    });

                @endif


                @if(session('error'))

                    SchoolBioToast.fire({
                        icon: 'error',
                        title: @json(session('error'))
                    });

                @endif


                @if(session('warning'))

                    SchoolBioToast.fire({
                        icon: 'warning',
                        title: @json(session('warning'))
                    });

                @endif


                @if(session('info'))

                    SchoolBioToast.fire({
                        icon: 'info',
                        title: @json(session('info'))
                    });

                @endif

            });
            </script>


            @if(session('import_errors') &&
                count(session('import_errors')))

                <div
                    style="
                        padding:16px 18px;
                        margin-bottom:20px;
                        border-radius:13px;
                        background:#fff7ed;
                        color:#9a3412;
                        border:1px solid #fed7aa;
                        font-size:12px;
                    "
                >

                    <strong>
                        Algunas filas presentaron errores:
                    </strong>

                    <ul style="margin-bottom:0;">

                        @foreach(
                            array_slice(
                                session('import_errors'),
                                0,
                                10
                            )
                            as $error
                        )

                            <li>
                                {{ $error }}
                            </li>

                        @endforeach

                    </ul>

                </div>

            @endif

            @yield('content')

        </section>

    </main>

</div>

<script>
document.addEventListener(
    'DOMContentLoaded',
    function () {

        const app =
            document.querySelector(
                '.app'
            );

        const sidebar =
            document.getElementById(
                'app-sidebar'
            );

        const toggle =
            document.getElementById(
                'sidebar-toggle'
            );

        const mobileButton =
            document.getElementById(
                'mobile-menu-button'
            );

        const backdrop =
            document.getElementById(
                'sidebar-backdrop'
            );


        function applyCollapsedState(
            collapsed
        ) {

            if (
                !app ||
                !sidebar
            ) {
                return;
            }


            sidebar.classList.toggle(
                'collapsed',
                collapsed
            );

            app.classList.toggle(
                'sidebar-collapsed',
                collapsed
            );


            if (toggle) {

                toggle.setAttribute(
                    'aria-label',
                    collapsed
                        ? 'Expandir menú'
                        : 'Contraer menú'
                );

                toggle.setAttribute(
                    'title',
                    collapsed
                        ? 'Expandir menú'
                        : 'Contraer menú'
                );
            }
        }


        if (
            window.innerWidth > 800
        ) {

            const savedState =
                localStorage.getItem(
                    'schoolbio_sidebar_collapsed'
                );

            applyCollapsedState(
                savedState === '1'
            );
        }


        if (toggle) {

            toggle.addEventListener(
                'click',
                function () {

                    if (
                        window.innerWidth <=
                        800
                    ) {
                        return;
                    }


                    const collapsed =
                        !sidebar
                            .classList
                            .contains(
                                'collapsed'
                            );


                    applyCollapsedState(
                        collapsed
                    );


                    localStorage.setItem(
                        'schoolbio_sidebar_collapsed',
                        collapsed
                            ? '1'
                            : '0'
                    );
                }
            );
        }


        function openMobileMenu() {

            if (
                !sidebar ||
                !backdrop
            ) {
                return;
            }


            sidebar.classList.add(
                'mobile-open'
            );

            backdrop.classList.add(
                'is-visible'
            );

            document.body.style.overflow =
                'hidden';
        }


        function closeMobileMenu() {

            if (
                !sidebar ||
                !backdrop
            ) {
                return;
            }


            sidebar.classList.remove(
                'mobile-open'
            );

            backdrop.classList.remove(
                'is-visible'
            );

            document.body.style.overflow =
                '';
        }


        if (mobileButton) {

            mobileButton.addEventListener(
                'click',
                openMobileMenu
            );
        }


        if (backdrop) {

            backdrop.addEventListener(
                'click',
                closeMobileMenu
            );
        }


        document.querySelectorAll(
            '.nav-item'
        ).forEach(
            function (item) {

                item.addEventListener(
                    'click',
                    function () {

                        if (
                            window.innerWidth <=
                            800
                        ) {
                            closeMobileMenu();
                        }
                    }
                );
            }
        );


        window.addEventListener(
            'resize',
            function () {

                if (
                    window.innerWidth >
                    800
                ) {

                    closeMobileMenu();

                    const savedState =
                        localStorage.getItem(
                            'schoolbio_sidebar_collapsed'
                        );

                    applyCollapsedState(
                        savedState === '1'
                    );
                } else {

                    app?.classList.remove(
                        'sidebar-collapsed'
                    );

                    sidebar?.classList.remove(
                        'collapsed'
                    );
                }
            }
        );

    }
);
</script>

@stack('scripts')

</body>
</html>