<!DOCTYPE html>
<html lang="en" data-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediCare Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        /* ══════════════════════════════════════
       CSS Variables — Dark (default)
    ══════════════════════════════════════ */
        :root {
            --bg-gradient: linear-gradient(135deg, #0f172a, #111827, #020617);
            --bg-main: #0f172a;
            --bg-card: rgba(255, 255, 255, .05);
            --bg-table: #1e293b;
            --bg-table-even: #273449;
            --bg-table-hover: #334155;
            --bg-input: rgba(255, 255, 255, .08);
            --bg-nav: linear-gradient(135deg, #0f172a, #1e293b);
            --bg-chart: rgba(255, 255, 255, .04);
            --bg-stats: rgba(255, 255, 255, .08);
            --border-color: rgba(255, 255, 255, .08);
            --border-input: rgba(255, 255, 255, .12);
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --text-nav: #cbd5e1;
            --text-td: #f8fafc;
            --text-id: #38bdf8;
            --thead-bg: linear-gradient(135deg, #14b8a6, #0f766e);
            --details-th-bg: #172554;
            --details-td-bg: #1e293b;
            --page-btn-bg: rgba(255, 255, 255, .08);
            --page-btn-color: #e2e8f0;
            --page-btn-border: rgba(255, 255, 255, .1);
            --del-modal-bg: #1e293b;
            --footer-border: rgba(255, 255, 255, .05);
            --footer-color: #64748b;
            --shadow-main: 0 15px 40px rgba(0, 0, 0, .25);
            --grid-color: rgba(255, 255, 255, .06);
            --tick-color: #64748b;
        }

        /* ══════════════════════════════════════
       CSS Variables — Light
    ══════════════════════════════════════ */
        [data-theme="light"] {
            --bg-gradient: linear-gradient(135deg, #f0f9ff, #e0f2fe, #f8fafc);
            --bg-main: #f8fafc;
            --bg-card: rgba(255, 255, 255, .9);
            --bg-table: #ffffff;
            --bg-table-even: #f8fafc;
            --bg-table-hover: #e0f2fe;
            --bg-input: rgba(255, 255, 255, .95);
            --bg-nav: linear-gradient(135deg, #0f766e, #0f172a);
            --bg-chart: rgba(255, 255, 255, .9);
            --bg-stats: rgba(255, 255, 255, .85);
            --border-color: rgba(0, 0, 0, .08);
            --border-input: rgba(0, 0, 0, .15);
            --text-main: #0f172a;
            --text-muted: #64748b;
            --text-nav: #cbd5e1;
            --text-td: #1e293b;
            --text-id: #0284c7;
            --thead-bg: linear-gradient(135deg, #0f766e, #0d9488);
            --details-th-bg: #e0f2fe;
            --details-td-bg: #ffffff;
            --page-btn-bg: rgba(0, 0, 0, .05);
            --page-btn-color: #334155;
            --page-btn-border: rgba(0, 0, 0, .1);
            --del-modal-bg: #ffffff;
            --footer-border: rgba(0, 0, 0, .08);
            --footer-color: #94a3b8;
            --shadow-main: 0 15px 40px rgba(0, 0, 0, .08);
            --grid-color: rgba(0, 0, 0, .06);
            --tick-color: #94a3b8;
        }

        /* ══════════════════════════════════════
       Base — applied via variables
    ══════════════════════════════════════ */
        html,
        body {
            background: var(--bg-gradient) !important;
            min-height: 100vh;
            color: var(--text-main) !important;
            font-family: 'Segoe UI', sans-serif;
            transition: background .35s, color .35s;
        }

        /* ── Navbar ── */
        .medical-navbar {
            background: var(--bg-nav) !important;
            border-bottom: 1px solid var(--border-color);
            padding: 14px 0;
            transition: background .35s;
        }

        .medical-navbar .navbar-brand {
            font-size: 22px;
            font-weight: 700;
            color: #fff !important;
        }

        .medical-navbar .navbar-brand i {
            color: #14b8a6;
        }

        .medical-navbar .nav-link {
            color: var(--text-nav) !important;
            font-weight: 500;
            padding: 8px 14px !important;
            border-radius: 8px;
            transition: .2s;
            margin: 0 2px;
        }

        .medical-navbar .nav-link:hover,
        .medical-navbar .nav-link.active {
            color: #fff !important;
            background: rgba(255, 255, 255, .1);
        }

        .medical-navbar .nav-link i {
            margin-right: 6px;
        }

        .medical-navbar .logout {
            color: #f87171 !important;
        }

        .medical-navbar .logout:hover {
            background: rgba(239, 68, 68, .15) !important;
            color: #f87171 !important;
        }

        .navbar-toggler {
            border: none !important;
            box-shadow: none !important;
        }

        .navbar-toggler-icon {
            filter: invert(1);
        }

        /* ── Theme Toggle Button ── */
        .theme-toggle {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            border: 1.5px solid rgba(255, 255, 255, .2);
            background: rgba(255, 255, 255, .08);
            color: #fff;
            font-size: 17px;
            cursor: pointer;
            transition: .25s;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .theme-toggle:hover {
            background: rgba(20, 184, 166, .25);
            border-color: #14b8a6;
            transform: rotate(20deg) scale(1.08);
        }

        /* ── Main box (cards on every page) ── */
        .main-box {
            background: var(--bg-card) !important;
            border: 1px solid var(--border-color) !important;
            border-radius: 28px;
            padding: 30px;
            backdrop-filter: blur(15px);
            box-shadow: var(--shadow-main);
            transition: background .35s, border-color .35s;
        }

        /* ── Tables ── */
        .table-box {
            background: var(--bg-table) !important;
            border-radius: 24px;
            overflow: hidden;
            border: 1px solid var(--border-color) !important;
            transition: background .35s;
        }

        .table {
            background: var(--bg-table) !important;
            color: var(--text-td) !important;
        }

        .table thead {
            background: var(--thead-bg) !important;
        }

        .table thead th {
            color: #fff !important;
            border: none !important;
            padding: 16px 18px !important;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .table tbody tr {
            background: var(--bg-table) !important;
            transition: .2s;
        }

        .table tbody tr:nth-child(even) {
            background: var(--bg-table-even) !important;
        }

        .table tbody tr:hover td {
            background: var(--bg-table-hover) !important;
        }

        .table tbody td {
            color: var(--text-td) !important;
            padding: 15px 18px !important;
            border-color: var(--border-color) !important;
            background: transparent !important;
            font-size: 14px;
            vertical-align: middle;
        }

        .table tbody td:first-child {
            color: var(--text-id) !important;
            font-weight: 700;
        }

        /* ── Forms ── */
        .form-control,
        .form-select {
            height: 52px;
            border: 1.5px solid var(--border-input) !important;
            border-radius: 13px;
            background: var(--bg-input) !important;
            color: var(--text-main) !important;
            padding-left: 14px;
            transition: .2s;
            width: 100%;
        }

        .form-control:focus,
        .form-select:focus {
            background: var(--bg-input) !important;
            border-color: #14b8a6 !important;
            box-shadow: 0 0 0 3px rgba(20, 184, 166, .2) !important;
            outline: none;
            color: var(--text-main) !important;
        }

        .form-control::placeholder {
            color: var(--text-muted);
        }

        textarea.form-control {
            height: auto;
            padding-top: 12px;
        }

        label {
            color: var(--text-main);
            font-weight: 600;
            margin-bottom: 8px;
            display: block;
        }

        /* ── Details table ── */
        .details-table {
            width: 100%;
        }

        .details-table tr {
            border-bottom: 1px solid var(--border-color);
        }

        .details-table th {
            width: 200px;
            padding: 16px 18px;
            color: #14b8a6;
            background: var(--details-th-bg);
        }

        .details-table td {
            padding: 16px 18px;
            color: var(--text-main);
            background: var(--details-td-bg);
        }

        /* ── Pagination ── */
        .pagination-wrap {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 20px;
        }

        .pagination-info {
            font-size: 13px;
            color: var(--text-muted);
        }

        .pagination-nav {
            display: flex;
            gap: 6px;
        }

        .page-btn {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            background: var(--page-btn-bg);
            color: var(--page-btn-color);
            border: 1px solid var(--page-btn-border);
            transition: .2s;
        }

        .page-btn:hover:not(.disabled):not(.page-active) {
            border-color: #14b8a6;
            color: #14b8a6;
        }

        .page-active {
            background: linear-gradient(135deg, #14b8a6, #0f766e);
            color: #fff !important;
            border-color: transparent;
            box-shadow: 0 4px 12px rgba(20, 184, 166, .35);
        }

        .page-btn.disabled {
            opacity: .35;
            cursor: not-allowed;
        }

        /* ── Buttons (unchanged) ── */
        .btn {
            border: none;
            border-radius: 12px;
            transition: .25s;
            font-weight: 600;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .table .btn {
            width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            margin-right: 4px;
        }

        .btn-success {
            background: linear-gradient(135deg, #10b981, #059669);
            color: #fff !important;
        }

        .btn-primary {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: #fff !important;
        }

        .btn-danger {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: #fff !important;
        }

        .btn-secondary {
            background: linear-gradient(135deg, #64748b, #475569);
            color: #fff !important;
        }

        .btn-teal {
            background: linear-gradient(135deg, #14b8a6, #0f766e);
            color: #fff !important;
        }

        /* ── Alert ── */
        .alert {
            border: none;
            border-radius: 14px;
            font-weight: 600;
        }

        /* ── Delete Modal ── */
        .del-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .55);
            backdrop-filter: blur(4px);
            z-index: 99999;
            align-items: center;
            justify-content: center;
        }

        .del-overlay.active {
            display: flex;
        }

        .del-modal {
            background: var(--del-modal-bg);
            border: 1px solid var(--border-color);
            border-radius: 24px;
            padding: 36px 40px;
            text-align: center;
            max-width: 380px;
            width: 90%;
            box-shadow: 0 25px 60px rgba(0, 0, 0, .5);
            animation: popIn .3s cubic-bezier(.34, 1.56, .64, 1);
        }

        .del-icon {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: rgba(239, 68, 68, .15);
            color: #ef4444;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin: 0 auto 16px;
        }

        .del-name {
            color: var(--text-id);
            font-weight: 700;
        }

        .btn-del-confirm {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: #fff;
            border: none;
            border-radius: 50px;
            padding: 11px 28px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .btn-del-confirm:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(239, 68, 68, .35);
        }

        .btn-del-cancel {
            background: var(--page-btn-bg);
            color: var(--text-main);
            border: 1px solid var(--border-input);
            border-radius: 50px;
            padding: 11px 28px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
        }

        .btn-del-cancel:hover {
            opacity: .8;
        }

        /* ── Page title ── */
        .page-title {
            font-size: 30px;
            font-weight: 800;
            color: var(--text-main);
            margin: 0;
        }

        .page-title i {
            color: #14b8a6;
            margin-right: 10px;
        }

        /* ── Footer ── */
        footer {
            border-top: 1px solid var(--footer-border) !important;
            transition: .35s;
        }

        footer p {
            color: var(--footer-color) !important;
        }

        /* ── Select Options (always readable) ── */
        .form-select option,
        select option {
            background: #1e293b !important;
            color: #f1f5f9 !important;
            padding: 10px 14px;
            font-size: 14px;
        }

        .form-select option:checked,
        select option:checked {
            background: #14b8a6 !important;
            color: #fff !important;
        }

        .form-select option:hover,
        select option:hover {
            background: #0f766e !important;
            color: #fff !important;
        }

        [data-theme="light"] .form-select option,
        [data-theme="light"] select option {
            background: #ffffff !important;
            color: #1e293b !important;
        }

        [data-theme="light"] .form-select option:checked,
        [data-theme="light"] select option:checked {
            background: #0d9488 !important;
            color: #fff !important;
        }

        /* ── Buttons — brighter, more contrast ── */
        .btn-teal {
            background: linear-gradient(135deg, #14b8a6, #0f766e) !important;
            color: #fff !important;
            box-shadow: 0 4px 14px rgba(20, 184, 166, .35);
        }

        .btn-teal:hover {
            background: linear-gradient(135deg, #0d9488, #0f766e) !important;
            box-shadow: 0 8px 20px rgba(20, 184, 166, .5);
        }

        .btn-primary {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8) !important;
            color: #fff !important;
            box-shadow: 0 4px 14px rgba(59, 130, 246, .35);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #2563eb, #1e40af) !important;
            box-shadow: 0 8px 20px rgba(59, 130, 246, .5);
        }

        .btn-success {
            background: linear-gradient(135deg, #22c55e, #16a34a) !important;
            color: #fff !important;
            box-shadow: 0 4px 14px rgba(34, 197, 94, .35);
        }

        .btn-success:hover {
            box-shadow: 0 8px 20px rgba(34, 197, 94, .5);
        }

        .btn-danger {
            background: linear-gradient(135deg, #f87171, #dc2626) !important;
            color: #fff !important;
            box-shadow: 0 4px 14px rgba(239, 68, 68, .35);
        }

        .btn-danger:hover {
            box-shadow: 0 8px 20px rgba(239, 68, 68, .5);
        }

        .btn-secondary {
            background: linear-gradient(135deg, #64748b, #334155) !important;
            color: #f1f5f9 !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .2);
        }

        .btn-secondary:hover {
            background: linear-gradient(135deg, #475569, #1e293b) !important;
            box-shadow: 0 8px 18px rgba(0, 0, 0, .3);
        }

        .btn-warning {
            background: linear-gradient(135deg, #fbbf24, #d97706) !important;
            color: #1e293b !important;
            box-shadow: 0 4px 14px rgba(245, 158, 11, .35);
        }

        .btn-warning:hover {
            box-shadow: 0 8px 20px rgba(245, 158, 11, .5);
        }

        .btn-info {
            background: linear-gradient(135deg, #38bdf8, #0284c7) !important;
            color: #fff !important;
            box-shadow: 0 4px 14px rgba(56, 189, 248, .35);
        }

        /* links */
        a {
            color: #38bdf8;
        }

        a:hover {
            color: #7dd3fc;
        }

        .text-muted {
            color: #94a3b8 !important;
        }

        /* ── form-select arrow ── */
        .form-select,
        select.form-control {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3E%3Cpath fill='none' stroke='%2394a3b8' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3E%3C/svg%3E") !important;
            background-repeat: no-repeat !important;
            background-position: right 14px center !important;
            background-size: 14px !important;
            padding-right: 40px !important;
            appearance: none !important;
            -webkit-appearance: none !important;
        }

        /* ── Transitions ── */
        .main-box,
        .table-box,
        .form-control,
        .form-select,
        footer,
        .del-modal {
            transition: background .35s, border-color .35s, color .35s;
        }

        @keyframes popIn {
            from {
                opacity: 0;
                transform: scale(.85)
            }

            to {
                opacity: 1;
                transform: scale(1)
            }
        }

        /* ── Navbar User Avatar ── */
        .nav-user-wrap {
            position: relative;
        }

        .nav-user-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(255, 255, 255, .07);
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 50px;
            padding: 5px 14px 5px 5px;
            cursor: pointer;
            transition: .2s;
            color: #fff;
        }

        .nav-user-btn:hover,
        .nav-user-btn.show {
            background: rgba(255, 255, 255, .13);
            border-color: rgba(20, 184, 166, .4);
        }

        .nav-user-btn::after {
            display: none;
        }

        /* remove bootstrap caret */
        .nav-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid rgba(20, 184, 166, .5);
            flex-shrink: 0;
        }

        .nav-avatar-init {
            background: linear-gradient(135deg, #14b8a6, #0f766e);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 800;
            color: #fff;
        }

        .nav-user-name {
            font-size: 13px;
            font-weight: 700;
            color: #f1f5f9;
            line-height: 1.2;
            white-space: nowrap;
        }

        .nav-user-role {
            font-size: 10px;
            color: #14b8a6;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        /* ── Navbar Dropdown ── */
        .nav-dropdown {
            background: #1e293b !important;
            border: 1px solid rgba(255, 255, 255, .1) !important;
            border-radius: 18px !important;
            min-width: 240px;
            padding: 8px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, .4) !important;
            margin-top: 8px !important;
        }

        .nav-dd-header {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px 14px;
        }

        .nav-dd-avatar {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid rgba(20, 184, 166, .4);
            flex-shrink: 0;
        }

        .nav-dd-avatar-init {
            background: linear-gradient(135deg, #14b8a6, #0f766e);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            font-weight: 800;
            color: #fff;
        }

        .nav-dd-name {
            font-size: 14px;
            font-weight: 700;
            color: #f1f5f9;
        }

        .nav-dd-email {
            font-size: 11.5px;
            color: #64748b;
            margin-top: 1px;
        }

        .nav-dd-badge {
            display: inline-block;
            margin-top: 4px;
            font-size: 10px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 20px;
            background: rgba(20, 184, 166, .15);
            color: #14b8a6;
            border: 1px solid rgba(20, 184, 166, .25);
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        .nav-dd-item {
            border-radius: 10px !important;
            padding: 10px 14px !important;
            font-size: 13.5px !important;
            font-weight: 600 !important;
            color: #cbd5e1 !important;
            display: flex !important;
            align-items: center !important;
            gap: 10px !important;
            transition: .15s !important;
        }

        .nav-dd-item:hover {
            background: rgba(255, 255, 255, .08) !important;
            color: #fff !important;
        }

        .nav-dd-item i {
            width: 16px;
            text-align: center;
            color: #64748b;
        }

        .nav-dd-item:hover i {
            color: #14b8a6;
        }

        .nav-dd-logout {
            background: none;
            border: none;
            width: 100%;
            text-align: left;
        }

        .nav-dd-logout:hover {
            background: rgba(239, 68, 68, .1) !important;
            color: #f87171 !important;
        }

        .nav-dd-logout:hover i {
            color: #f87171;
        }

        @media(max-width:768px) {
            .page-title {
                font-size: 22px;
            }

            .main-box {
                padding: 18px;
            }

            .table thead {
                display: none;
            }

            .table,
            .table tbody,
            .table tr,
            .table td {
                display: block;
                width: 100%;
            }

            .table tr {
                margin-bottom: 14px;
                border-radius: 16px;
                overflow: hidden;
                background: var(--bg-table) !important;
            }

            .table td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 14px 16px !important;
                border-bottom: 1px solid var(--border-color);
            }
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand-lg medical-navbar">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">
                <i class="fa-solid fa-heart-pulse"></i> MediCare Admin
            </a>
            <div class="d-flex align-items-center gap-2 ms-auto d-lg-none">
                {{-- Mobile theme toggle --}}
                <button class="theme-toggle" id="themeToggleMobile" title="Toggle theme" aria-label="Toggle theme">
                    <i class="fas fa-moon" id="themeIconMobile"></i>
                </button>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>
            <div class="collapse navbar-collapse" id="nav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}"><i
                                class="fa-solid fa-chart-line"></i> Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.patients.index') }}"><i
                                class="fa-solid fa-user-injured"></i> Patients</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.researchers.index') }}"><i
                                class="fa-solid fa-user-doctor"></i> Researchers</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.studies.index') }}"><i
                                class="fa-solid fa-notes-medical"></i> Studies</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.study-patients.index') }}"><i
                                class="fa-solid fa-bed-pulse"></i> Study Patients</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.uploads.index') }}"><i
                                class="fa-solid fa-file-medical"></i> Uploads</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.csv.index') }}"><i
                                class="fa-solid fa-chart-pie"></i> AI Dashboard</a></li>
                    {{-- Desktop theme toggle --}}
                    <li class="nav-item d-none d-lg-flex align-items-center ms-2">
                        <button class="theme-toggle" id="themeToggleDesktop" title="Toggle theme"
                            aria-label="Toggle theme">
                            <i class="fas fa-moon" id="themeIconDesktop"></i>
                        </button>
                    </li>

                    {{-- User Avatar + Dropdown --}}
                    @php
                        $navUser     = auth()->user();
                        $navInitials = $navUser ? strtoupper(substr($navUser->name, 0, 2)) : 'ME';
                        // Determine correct avatar URL:
                        // RegisterOtpController stores in storage/profiles/
                        // ResearcherController stores in public/images/researchers/
                        $navAvatarUrl = null;
                        if ($navUser?->profile_picture) {
                            $pic = $navUser->profile_picture;
                            if (str_starts_with($pic, 'profiles/') || str_starts_with($pic, 'temp/')) {
                                $navAvatarUrl = asset('storage/' . $pic);
                            } else {
                                $navAvatarUrl = asset('images/researchers/' . $pic);
                            }
                        }
                    @endphp
                    <li class="nav-item ms-2 d-none d-lg-flex align-items-center">
                        <div class="nav-user-wrap dropdown">
                            <button class="nav-user-btn dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" type="button">
                                @if($navAvatarUrl)
                                  <img src="{{ $navAvatarUrl }}" alt="Avatar" class="nav-avatar">
                                @else
                                  <div class="nav-avatar nav-avatar-init">{{ $navInitials }}</div>
                                @endif
                                <div class="d-none d-xl-block">
                                    <div class="nav-user-name">{{ $navUser?->name ?? 'Admin' }}</div>
                                    <div class="nav-user-role">{{ strtoupper($navUser?->role ?? 'admin') }}</div>
                                </div>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end nav-dropdown">
                                <li>
                                    <div class="nav-dd-header">
                                        @if($navAvatarUrl)
                                          <img src="{{ $navAvatarUrl }}" alt="Avatar" class="nav-dd-avatar">
                                        @else
                                          <div class="nav-dd-avatar nav-dd-avatar-init">{{ $navInitials }}</div>
                                        @endif
                                        <div>
                                            <div class="nav-dd-name">{{ $navUser?->name ?? 'Admin' }}</div>
                                            <span class="nav-dd-badge">{{ strtoupper($navUser?->role ?? 'admin') }}</span>
                                        </div>
                                    </div>
                                </li>
                                <li><hr class="dropdown-divider" style="border-color:rgba(255,255,255,.08);margin:4px 12px;"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item nav-dd-item nav-dd-logout">
                                            <i class="fa-solid fa-right-from-bracket"></i> Sign Out
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <li class="nav-item ms-1 d-lg-none">
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="nav-link logout border-0 bg-transparent"><i
                                    class="fa-solid fa-right-from-bracket"></i> Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="flex-grow-1">
        @yield('content')
    </div>

    <footer class="text-center py-4 mt-5">
        <p class="mb-0">© 2026 MediCare System — All Rights Reserved</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        /* ══════════════════════════════════════
       Theme Manager
    ══════════════════════════════════════ */
        (function() {
            const STORAGE_KEY = 'medicare_theme';
            const root = document.documentElement;

            // Icons
            const ICON_DARK = 'fa-moon';
            const ICON_LIGHT = 'fa-sun';

            function getTheme() {
                return localStorage.getItem(STORAGE_KEY) || 'dark';
            }

            function applyTheme(theme) {
                root.setAttribute('data-theme', theme);
                localStorage.setItem(STORAGE_KEY, theme);

                const isDark = theme === 'dark';
                const newIcon = isDark ? ICON_DARK : ICON_LIGHT;

                ['themeIconDesktop', 'themeIconMobile'].forEach(id => {
                    const el = document.getElementById(id);
                    if (!el) return;
                    el.className = 'fas ' + newIcon;
                });

                // Tooltip title
                ['themeToggleDesktop', 'themeToggleMobile'].forEach(id => {
                    const btn = document.getElementById(id);
                    if (btn) btn.title = isDark ? 'Switch to Light Mode' : 'Switch to Dark Mode';
                });
            }

            function toggleTheme() {
                const current = getTheme();
                applyTheme(current === 'dark' ? 'light' : 'dark');
            }

            // Apply saved theme immediately (before render = no flash)
            applyTheme(getTheme());

            // Wire up buttons after DOM ready
            document.addEventListener('DOMContentLoaded', function() {
                ['themeToggleDesktop', 'themeToggleMobile'].forEach(id => {
                    const btn = document.getElementById(id);
                    if (btn) btn.addEventListener('click', toggleTheme);
                });
            });
        })();
    </script>

    @stack('scripts')

    {{-- ══ Global Alert Notifications (same system as PJ_3) ══ --}}
    @if (session('error') || session('message') || session('success'))
        @php
            $isError = session('error') ? true : false;
            $alertMsg = session('error') ?? (session('success') ?? session('message'));
        @endphp
        <div class="custom-alert {{ $isError ? 'error-alert' : 'success-alert' }}">
            <div class="alert-icon">
                <i class="fas {{ $isError ? 'fa-circle-xmark' : 'fa-circle-check' }}"></i>
            </div>
            <div class="alert-content">{{ $alertMsg }}</div>
            <button class="alert-close" onclick="closeAlert(this)" aria-label="Close">
                <i class="fas fa-xmark"></i>
            </button>
            <div class="toast-progress"></div>
        </div>
    @endif

    <style>
        .custom-alert {
            position: fixed;
            top: 25px;
            right: 25px;
            min-width: 320px;
            max-width: 420px;
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, .18);
            display: flex;
            align-items: center;
            padding: 18px;
            z-index: 99999;
            animation: slideIn .4s ease;
            overflow: hidden;
        }

        .success-alert {
            border-left: 5px solid #22c55e;
        }

        .error-alert {
            border-left: 5px solid #ef4444;
        }

        .alert-icon {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 14px;
            font-size: 21px;
            flex-shrink: 0;
        }

        .success-alert .alert-icon {
            background: #dcfce7;
            color: #16a34a;
        }

        .error-alert .alert-icon {
            background: #fee2e2;
            color: #dc2626;
        }

        .alert-content {
            flex: 1;
            font-size: 14.5px;
            font-weight: 500;
            color: #1e293b;
            line-height: 1.45;
        }

        .alert-close {
            background: none;
            border: none;
            color: #94a3b8;
            font-size: 18px;
            cursor: pointer;
            transition: color .2s;
            padding: 2px 4px;
            flex-shrink: 0;
        }

        .alert-close:hover {
            color: #0f172a;
        }

        .hide-alert {
            animation: slideOut .35s forwards;
        }

        .toast-progress {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 4px;
            width: 100%;
            animation: progress 4s linear forwards;
        }

        .success-alert .toast-progress {
            background: #22c55e;
        }

        .error-alert .toast-progress {
            background: #ef4444;
        }

        @keyframes progress {
            from {
                width: 100%;
            }

            to {
                width: 0%;
            }
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(120%);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideOut {
            to {
                opacity: 0;
                transform: translateX(120%);
            }
        }
    </style>

    <script>
        function closeAlert(button) {
            var alert = button.closest('.custom-alert');
            if (!alert) return;
            alert.classList.add('hide-alert');
            setTimeout(function() {
                if (alert.parentNode) alert.remove();
            }, 350);
        }

        window.addEventListener('load', function() {
            document.querySelectorAll('.custom-alert').forEach(function(alert) {
                setTimeout(function() {
                    alert.classList.add('hide-alert');
                    setTimeout(function() {
                        if (alert.parentNode) alert.remove();
                    }, 350);
                }, 4000);
            });
        });
    </script>

</body>

</html>
