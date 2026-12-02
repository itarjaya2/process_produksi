@extends('layouts.main')

@section('page-title', 'Profil Karyawan')

@section('main-content')
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,1,0" />

    <style>
        .employee-profile,
        .profile-modal {
            --profile-accent: var(--bs-primary);
            --profile-accent-soft: var(--bs-primary-bg-subtle);
            --profile-accent-border: var(--bs-primary-border-subtle);
            --profile-text: var(--bs-body-color);
            --profile-muted: var(--bs-secondary-color);
            --profile-border: var(--bs-border-color);
            --profile-surface: var(--bs-paper-bg);
            --profile-surface-soft: var(--bs-body-bg);
            --profile-success: var(--bs-success-text-emphasis);
            --profile-success-soft: var(--bs-success-bg-subtle);
            --profile-success-border: var(--bs-success-border-subtle);
            --profile-warning: var(--bs-warning-text-emphasis);
            --profile-warning-soft: var(--bs-warning-bg-subtle);
            --profile-warning-border: var(--bs-warning-border-subtle);
            --profile-danger: var(--bs-danger-text-emphasis);
            --profile-danger-soft: var(--bs-danger-bg-subtle);
            --profile-danger-border: var(--bs-danger-border-subtle);
            --profile-radius-panel: 6px;
            --profile-radius-card: 6px;
            --profile-radius-control: 4px;
            --profile-radius-icon: 5px;
            --profile-radius-pill: 4px;
            --profile-shadow: var(--bs-box-shadow);
            --profile-shadow-soft: var(--bs-box-shadow-sm);
        }

        .profile-flash-success {
            border: 1px solid var(--profile-success-border);
            border-radius: var(--profile-radius-card);
            background: var(--profile-success-soft);
            color: var(--profile-success);
        }

        .employee-profile .text-muted,
        .profile-modal .text-muted,
        .employee-profile .form-text,
        .profile-modal .form-text {
            color: var(--profile-muted) !important;
        }

        .employee-profile .text-danger,
        .profile-modal .text-danger {
            color: var(--profile-danger) !important;
        }

        .employee-profile .alert-danger,
        .profile-modal .alert-danger {
            border: 1px solid var(--profile-danger-border);
            border-radius: var(--profile-radius-card);
            background: var(--profile-danger-soft);
            color: var(--profile-danger);
        }

        .profile-hero {
            position: relative;
            border: 1px solid var(--profile-border);
            border-radius: 14px;
            overflow: hidden;
            background: var(--profile-surface);
            box-shadow: var(--profile-shadow);
        }

        .profile-hero::before {
            content: '';
            position: absolute;
            inset: 18px auto 18px 0;
            width: 3px;
            border-radius: 0 4px 4px 0;
            background: var(--profile-accent);
        }

        .profile-hero-content {
            padding: 16px 20px;
        }

        .profile-hero-main {
            display: flex;
            min-width: 0;
            align-items: center;
            flex: 1 1 580px;
            gap: 14px;
        }

        .profile-identity-copy {
            min-width: 0;
            flex: 1 1 auto;
        }

        .profile-offboarding-countdown {
            display: flex;
            min-width: 174px;
            flex-direction: column;
            align-items: flex-end;
            gap: 2px;
            padding: 0;
            text-align: right;
        }

        .profile-offboarding-countdown strong {
            color: var(--profile-warning);
            font-size: 24px;
            line-height: 1.2;
            white-space: nowrap;
        }

        .profile-offboarding-countdown small {
            color: var(--profile-muted);
            font-size: 11px;
            font-weight: 500;
        }

        .profile-offboarding-countdown .countdown-label {
            color: var(--profile-muted);
            font-size: 9px;
            font-weight: 700;
            letter-spacing: .04em;
            line-height: 1.2;
        }

        .profile-offboarding-countdown.is-urgent strong {
            color: var(--profile-danger);
        }

        .profile-offboarding-countdown.is-urgent {
            border: 0;
            background: transparent;
        }

        .profile-avatar {
            display: flex;
            width: 54px;
            height: 54px;
            flex: 0 0 54px;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--profile-accent-border);
            border-radius: 50%;
            background: var(--profile-accent-soft);
            color: var(--profile-accent);
            box-shadow: var(--bs-box-shadow-sm);
            font-size: 24px;
        }

        .profile-name {
            color: var(--profile-text);
            font-size: clamp(21px, 2.2vw, 27px);
            font-weight: 700;
            line-height: 1.15;
            overflow-wrap: anywhere;
        }

        .profile-meta {
            color: var(--profile-muted);
            font-size: 13px;
        }

        .profile-meta-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
            margin-bottom: 0;
        }

        .profile-meta-badge {
            --meta-icon-bg: var(--profile-accent-soft);
            --meta-icon-color: var(--profile-accent);
            --meta-border: var(--profile-accent-border);
            --meta-bg: var(--profile-surface-soft);
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 5px 10px 5px 6px;
            border: 1px solid var(--meta-border);
            border-radius: 999px;
            background: var(--profile-surface);
            box-shadow: var(--profile-shadow-soft);
            color: var(--profile-text);
            font-size: 11px;
            font-weight: 600;
            line-height: 1.2;
        }

        .profile-meta-badge .material-symbols-outlined {
            display: inline-flex;
            width: 23px;
            height: 23px;
            flex: 0 0 23px;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: var(--meta-icon-bg);
            color: var(--meta-icon-color);
            font-size: 14px;
        }

        .profile-status,
        .item-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border-radius: var(--profile-radius-pill);
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .profile-status {
            min-height: 35px;
            padding: 5px 10px 5px 8px;
            border: 1px solid var(--profile-success-border);
            border-radius: 999px;
            background: var(--profile-success-soft);
            color: var(--profile-success);
            font-size: 11px;
            font-weight: 700;
            line-height: 1.2;
        }

        .profile-status.is-inactive {
            border-color: var(--profile-danger-border);
            background: var(--profile-danger-soft);
            color: var(--profile-danger);
        }

        .profile-status.is-onboarding {
            border-color: var(--profile-warning-border);
            background: var(--profile-warning-soft);
            color: var(--profile-warning);
        }

        .status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
        }

        .profile-nav {
            display: flex;
            flex-wrap: nowrap;
            justify-content: flex-start;
            gap: 8px;
            overflow-x: auto;
            padding: 7px 10px;
            border: 1px solid var(--profile-border);
            border-radius: var(--profile-radius-panel);
            background: var(--profile-surface);
            box-shadow: var(--profile-shadow-soft);
            scrollbar-width: thin;
        }

        .profile-nav .nav-link {
            display: inline-flex;
            flex: 0 0 auto;
            min-height: 42px;
            align-items: center;
            gap: 7px;
            padding: 8px 12px;
            border: 1px solid transparent;
            border-radius: var(--profile-radius-control);
            color: var(--bs-primary);
            font-size: 11px;
            font-weight: 600;
            line-height: 1.2;
            white-space: nowrap;
            transition: background-color .15s ease, border-color .15s ease, color .15s ease;
        }

        .profile-nav .nav-link:hover,
        .profile-nav .nav-link:focus:not(.active) {
            border-color: transparent;
            background: transparent;
            color: var(--profile-accent);
        }

        .profile-nav .nav-link.active,
        .profile-nav .nav-link[aria-selected="true"] {
            border-color: var(--bs-primary-border-subtle) !important;
            background-color: var(--bs-primary-bg-subtle) !important;
            color: var(--bs-primary) !important;
        }

        .profile-nav .material-symbols-outlined {
            flex: 0 0 18px;
            font-size: 18px;
        }

        .profile-nav .nav-link:focus-visible {
            outline: 2px solid var(--profile-accent);
            outline-offset: 2px;
        }

        .profile-panel {
            border: 1px solid var(--profile-border);
            border-radius: var(--profile-radius-panel);
            background: var(--profile-surface);
            box-shadow: var(--profile-shadow);
            scroll-margin-top: 20px;
        }

        .profile-panel-heading {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-start;
            gap: 12px;
            padding: 18px 22px;
            border-bottom: 1px solid var(--profile-border);
            background: var(--profile-surface);
        }

        .profile-panel-icon + div {
            flex: 1 1 200px;
        }

        .profile-panel-icon {
            display: flex;
            width: 38px;
            height: 38px;
            flex: 0 0 38px;
            align-items: center;
            justify-content: center;
            border-radius: var(--profile-radius-icon);
            background: var(--profile-accent-soft);
            color: var(--profile-accent);
        }

        .profile-panel-title {
            margin: 0 0 3px;
            color: var(--profile-text);
            font-size: 15px;
            font-weight: 700;
        }

        .profile-panel-description {
            margin: 0;
            color: var(--profile-muted);
            font-size: 12px;
        }

        .profile-panel-content {
            padding: 22px 24px 24px;
        }

        .employee-profile .alert {
            border-radius: var(--profile-radius-card);
        }

        .employee-profile .btn,
        .profile-modal .btn {
            border-radius: var(--profile-radius-control);
        }

        .employee-profile .form-label,
        .profile-modal .form-label {
            color: var(--profile-text);
            font-weight: 600;
        }

        .employee-profile .form-control,
        .employee-profile .form-select,
        .profile-modal .form-control,
        .profile-modal .form-select {
            border-color: var(--profile-border);
            border-radius: var(--profile-radius-control);
        }

        .employee-profile .form-control:focus,
        .employee-profile .form-select:focus,
        .profile-modal .form-control:focus,
        .profile-modal .form-select:focus {
            border-color: var(--profile-accent);
            box-shadow: 0 0 0 var(--bs-focus-ring-width) var(--bs-primary-bg-subtle);
        }

        .profile-modal .modal-content {
            overflow: hidden;
            border: 1px solid var(--profile-border);
            border-radius: var(--profile-radius-panel);
            box-shadow: var(--profile-shadow);
        }

        .profile-modal .modal-header,
        .profile-modal .modal-footer {
            border-color: var(--profile-border);
        }

        .profile-modal .modal-header {
            background: var(--profile-surface-soft);
        }

        .profile-modal .modal-footer {
            background: var(--profile-surface-soft);
        }

        .info-card {
            height: 100%;
            padding: 16px 18px;
            border: 1px solid var(--profile-border);
            border-radius: var(--profile-radius-card);
            background: var(--profile-surface);
        }

        .info-card-title {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0 0 11px;
            color: var(--profile-text);
            font-size: 12px;
            font-weight: 700;
        }

        .info-card-title .material-symbols-outlined {
            color: var(--profile-accent);
            font-size: 17px;
        }

        .profile-details {
            margin: 0;
        }

        .profile-detail-row {
            display: grid;
            grid-template-columns: minmax(115px, 40%) minmax(0, 1fr);
            gap: 12px;
            padding: 11px 0;
            border-bottom: 1px solid var(--profile-border);
        }

        .profile-detail-row:first-child {
            padding-top: 0;
        }

        .profile-detail-row:last-child {
            padding-bottom: 0;
            border-bottom: 0;
        }

        .profile-detail-label {
            color: var(--profile-muted);
            font-size: 12px;
        }

        .profile-detail-value {
            overflow-wrap: anywhere;
            color: var(--profile-text);
            font-size: 12px;
            font-weight: 600;
        }

        .personal-summary {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            align-items: stretch;
            gap: 8px;
            margin: 0 0 16px;
        }

        .personal-summary-item,
        .personal-section {
            min-width: 0;
            height: 100%;
            box-sizing: border-box;
            padding: 14px 16px;
            border: 1px solid var(--profile-border);
            border-radius: var(--profile-radius-card);
            background: var(--profile-surface);
        }

        .personal-summary > .personal-summary-item {
            display: flex;
            align-items: center;
            gap: 8px;
            min-height: 76px;
            padding: 10px;
            border: 1px solid var(--profile-border);
            border-radius: var(--profile-radius-card);
            background: var(--profile-surface);
            box-shadow: none;
        }

        .personal-summary-icon {
            display: inline-flex;
            width: 28px;
            height: 28px;
            flex: 0 0 28px;
            align-items: center;
            justify-content: center;
            border-radius: var(--profile-radius-icon);
            background: var(--profile-accent-soft);
            color: var(--profile-accent);
        }

        .personal-summary-icon .material-symbols-outlined {
            font-size: 19px;
        }

        .personal-summary-icon.is-alert {
            background: var(--profile-danger-soft);
            color: var(--profile-danger);
        }

        .personal-summary-content {
            min-width: 0;
            flex: 1 1 auto;
        }

        .personal-summary-label {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 4px;
            min-width: 0;
            color: var(--profile-muted);
            font-size: 11px;
            font-weight: 600;
        }

        .personal-summary-label .material-symbols-outlined {
            flex: 0 0 18px;
            color: var(--profile-accent);
            font-size: 18px;
        }

        .personal-summary-value {
            margin: 0;
            color: var(--profile-text);
            font-size: 15px;
            font-weight: 700;
            line-height: 1.3;
            overflow-wrap: anywhere;
        }

        .personal-summary > .personal-summary-item .personal-summary-value {
            font-size: clamp(11px, .9vw, 14px);
            white-space: nowrap;
            overflow-wrap: normal;
        }

        .personal-sections {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            grid-auto-rows: 1fr;
            align-items: stretch;
            gap: 12px;
        }

        .personal-section-title {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0 0 7px;
            color: var(--profile-text);
            font-size: 12px;
            font-weight: 700;
        }

        .personal-section-title .material-symbols-outlined {
            flex: 0 0 18px;
            color: var(--profile-accent);
            font-size: 18px;
        }

        .personal-section .profile-detail-row {
            grid-template-columns: minmax(105px, 38%) minmax(0, 1fr);
            gap: 10px;
            padding: 7px 0;
        }

        .personal-section .profile-detail-label,
        .personal-section .profile-detail-value {
            font-size: 11px;
            line-height: 1.4;
        }

        .personal-section {
            border-color: var(--profile-border);
            border-radius: var(--profile-radius-card);
            box-shadow: var(--profile-shadow-soft);
        }

        .personal-extra-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            align-items: stretch;
            gap: 12px;
            margin-top: 12px;
        }

        .personal-section p {
            margin: 0;
            color: var(--profile-text);
            font-size: 12px;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .personal-section.is-wide {
            grid-column: 1 / -1;
        }

        .item-status {
            padding: 4px 9px;
        }

        .item-status.is-ready {
            border: 1px solid var(--profile-success-border);
            background: var(--profile-success-soft);
            color: var(--profile-success);
        }

        .item-status.is-info {
            border: 1px solid var(--profile-accent-border);
            background: var(--profile-accent-soft);
            color: var(--profile-accent);
        }

        .profile-table {
            margin-bottom: 0;
            vertical-align: middle;
        }

        .profile-table thead th:first-child {
            border-top-left-radius: var(--profile-radius-control);
        }

        .profile-table thead th:last-child {
            border-top-right-radius: var(--profile-radius-control);
        }

        .profile-table tbody tr {
            transition: background-color .15s ease;
        }

        .profile-empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 5px;
            padding: 24px 12px;
            color: var(--profile-muted);
        }

        .profile-empty-state .material-symbols-outlined {
            color: var(--profile-muted);
            font-size: 28px;
        }

        .profile-table thead th {
            padding: 10px 12px;
            border-bottom-color: var(--profile-border);
            background: var(--profile-surface-soft);
            color: var(--profile-muted);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .45px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .profile-table tbody td {
            padding: 12px;
            border-bottom-color: var(--profile-border);
            color: var(--profile-text);
            font-size: 12px;
        }

        .profile-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .profile-table.table-hover tbody tr:hover > * {
            background: var(--profile-surface-soft);
        }

        .employee-profile .progress {
            overflow: hidden;
            border-radius: var(--profile-radius-pill);
            background: var(--profile-surface-soft);
        }

        .employee-profile .progress-bar {
            border-radius: var(--profile-radius-pill);
            background: var(--profile-accent);
        }

        @media (max-width: 1399.98px) {
            .personal-summary {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .personal-summary > .personal-summary-item {
                gap: 8px;
                padding: 8px;
            }

            .personal-summary-icon {
                width: 30px;
                height: 30px;
                flex-basis: 30px;
            }
        }

        @media (max-width: 767.98px) {
            .personal-summary {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 575.98px) {
            .personal-summary {
                grid-template-columns: 1fr;
            }

            .profile-hero::before {
                inset: 14px auto 14px 0;
            }

            .profile-hero-content {
                padding: 14px 14px 14px 16px;
            }

            .profile-hero-main {
                align-items: flex-start;
                flex-basis: 100%;
                gap: 10px;
            }

            .profile-offboarding-countdown {
                width: 100%;
                min-width: 0;
                align-items: flex-start;
                text-align: left;
            }

            .profile-panel-heading {
                padding: 16px;
            }

            .profile-avatar {
                width: 42px;
                height: 42px;
                flex-basis: 42px;
                border-radius: var(--profile-radius-card);
            }

            .profile-name {
                font-size: clamp(20px, 5vw, 25px);
            }

            .profile-nav {
                justify-content: flex-start;
                gap: 2px;
                padding: 5px;
            }

            .profile-nav .nav-link {
                min-height: 38px;
                gap: 6px;
                padding: 6px 9px;
                font-size: 10px;
            }

            .profile-nav .nav-link .material-symbols-outlined {
                flex-basis: 16px;
                font-size: 17px;
            }

            .profile-panel-content {
                padding: 16px;
            }

            .personal-summary-item,
            .personal-section {
                padding: 10px;
            }

            .personal-summary > .personal-summary-item {
                gap: 8px;
                min-height: 72px;
            }

            .personal-summary-icon {
                width: 32px;
                height: 32px;
                flex-basis: 32px;
                border-radius: var(--profile-radius-icon);
            }

            .personal-summary-value {
                font-size: 14px;
            }

            .personal-sections {
                grid-template-columns: 1fr;
                grid-auto-rows: auto;
            }

            .personal-extra-grid {
                grid-template-columns: 1fr;
            }

            .personal-section.is-wide {
                grid-column: auto;
            }

            .personal-section .profile-detail-row {
                grid-template-columns: minmax(100px, 40%) minmax(0, 1fr);
                gap: 7px;
            }

            .profile-detail-row {
                grid-template-columns: minmax(100px, 42%) minmax(0, 1fr);
                gap: 8px;
            }
        }

    </style>

    @php
        $canViewContractDocument = auth()->check();
        $isActiveEmployee = $karyawanstaff->status === 'AKTIF';
        $isInactiveEmployee = in_array($karyawanstaff->status, ['TIDAK AKTIF', 'TIDAKAKTIF'], true);
        $employeeStatusLabel = match ($karyawanstaff->status) {
            'ONBOARDING' => 'Onboarding',
            'AKTIF' => 'Aktif',
            'OFFBOARDING' => 'Offboarding',
            'TIDAK AKTIF', 'TIDAKAKTIF' => 'Tidak Aktif',
            default => 'Belum diisi',
        };
        $personal = $karyawanstaff->personal;
        $today = today();
        $contractEndDate = $karyawanstaff->kontrak_berakhir
            ? \Carbon\Carbon::parse($karyawanstaff->kontrak_berakhir)->startOfDay()
            : null;
        $contractDaysRemaining = $contractEndDate && $contractEndDate->greaterThanOrEqualTo($today)
            ? $today->diffInDays($contractEndDate)
            : null;
        $contractDaysOverdue = $contractEndDate && $contractEndDate->lessThan($today)
            ? $contractEndDate->diffInDays($today)
            : null;
        $contractEndsSoon = $contractDaysRemaining !== null && $contractDaysRemaining < 30;
        $lastWorkingDay = $contractEndDate;
        $isOffboarding = $karyawanstaff->status === 'OFFBOARDING' && $offboardingRecord;
        $daysUntilLastWorkingDay = $isOffboarding && $lastWorkingDay?->isAfter(today())
            ? today()->diffInDays($lastWorkingDay)
            : null;
        $isLastWorkingDayToday = $isOffboarding && $lastWorkingDay?->isToday();
        $daysSinceLastWorkingDay = $isOffboarding && $lastWorkingDay?->isBefore(today())
            ? $lastWorkingDay->diffInDays(today())
            : null;
        $profilePersonal = [
            'Identitas Dasar' => [
                'Nama Lengkap' => $karyawanstaff->nama ?: 'Belum diisi',
                'Nomor Induk Kependudukan (NIK)' => $personal?->nik ?: 'Belum diisi',
                'Tempat dan Tanggal Lahir' => trim(implode(', ', array_filter([
                    $personal?->tempat_lahir,
                    $personal?->tanggal_lahir?->format('d M Y'),
                ]))) ?: 'Belum diisi',
                'Jenis Kelamin' => $personal?->jenis_kelamin ?: 'Belum diisi',
                'Status Perkawinan' => $personal?->status_pernikahan ?: 'Belum diisi',
                'Agama' => $personal?->agama ?: 'Belum diisi',
                'Golongan Darah' => $personal?->golongan_darah ?: 'Belum diisi',
            ],
            'Kontak dan Alamat' => [
                'Nomor Telepon' => $personal?->no_telepon ?: 'Belum diisi',
                'Email Pribadi' => $personal?->email_pribadi ?: 'Belum diisi',
                'Alamat Domisili' => $personal?->alamat ?: 'Belum diisi',
                'Alamat KTP' => $personal?->alamat_ktp ?: 'Belum diisi',
            ],
            'Kontak Darurat' => [
                'Nama Kontak' => $personal?->nama_kontak_darurat ?: 'Belum diisi',
                'Hubungan' => $personal?->hubungan_kontak_darurat ?: 'Belum diisi',
                'Nomor Telepon' => $personal?->telepon_kontak_darurat ?: 'Belum diisi',
            ],
            'Informasi Perbankan' => [
                'Nama Bank' => $personal?->nama_bank ?: 'Belum diisi',
                'Cabang Bank' => $personal?->cabang_bank ?: 'Belum diisi',
                'Nomor Rekening' => $personal?->nomor_rekening ?: 'Belum diisi',
                'Nama Pemilik Rekening' => $personal?->nama_pemilik_rekening ?: 'Belum diisi',
            ],
        ];

        $profileEmployee = [
            'Informasi Pekerjaan' => [
                'Nomor Pokok Karyawan (NPK)' => $karyawanstaff->npk ?: 'Belum diisi',
                'Status Karyawan' => match ($karyawanstaff->status) {
                    'AKTIF' => 'Aktif',
                    'ONBOARDING' => 'Onboarding',
                    'OFFBOARDING' => 'Offboarding',
                    'TIDAK AKTIF', 'TIDAKAKTIF' => 'Tidak Aktif',
                    default => 'Belum diisi',
                },
                'Departemen' => $karyawanstaff->departement ?: 'Belum diisi',
                'Jabatan' => $karyawanstaff->jabatan ?: 'Belum diisi',
                'Mulai Kontrak' => $karyawanstaff->tmk
                    ? \Carbon\Carbon::parse($karyawanstaff->tmk)->format('d M Y')
                    : 'Belum diisi',
                'Kontrak Berakhir' => $karyawanstaff->kontrak_berakhir
                    ? \Carbon\Carbon::parse($karyawanstaff->kontrak_berakhir)->format('d M Y')
                    : 'Belum diisi',
                'Dokumen Kontrak' => $karyawanstaff->dokumen_kontrak ? 'Dokumen tersimpan' : 'Belum diunggah',
            ],
        ];

        $profileEducation = $personal?->pendidikan;
        $profileExperience = $personal?->pengalaman_kerja;
        $profileAdditional = $personal?->informasi_tambahan;
        $profileFacilities = $karyawanstaff->facilities;
        $serviceDuration = $karyawanstaff->tmk
            ? \Carbon\Carbon::parse($karyawanstaff->tmk)->diff(now())->format('%y tahun %m bulan %d hari')
            : 'Belum diisi';

        $profileTabs = [
            ['id' => 'personal', 'label' => 'Data Pribadi', 'icon' => 'person'],
            ['id' => 'employee', 'label' => 'Pekerjaan', 'icon' => 'badge'],
        ];
        if ($karyawanstaff->status === 'ONBOARDING') {
            $profileTabs[] = ['id' => 'onboarding', 'label' => 'Onboarding', 'icon' => 'checklist'];
        }
        if ($karyawanstaff->status === 'OFFBOARDING' && $offboardingRecord) {
            $profileTabs[] = ['id' => 'offboarding', 'label' => 'Offboarding', 'icon' => 'assignment_return'];
        }
        $profileTabs[] = ['id' => 'training', 'label' => 'Pelatihan', 'icon' => 'school'];
        $completedOnboardingTasks = $karyawanstaff->onboardingAssignments
            ->where('status', 'selesai')
            ->count();
        $totalOnboardingTasks = $karyawanstaff->onboardingAssignments->count();
        $completedOffboardingTasks = $karyawanstaff->offboardingAssignments
            ->where('status', 'selesai')
            ->count();
        $totalOffboardingTasks = $karyawanstaff->offboardingAssignments->count();
    @endphp

    <div class="container-xxl flex-grow-1 container-p-y employee-profile">
        @if (session('success'))
            <div class="alert profile-flash-success d-flex align-items-center gap-2" role="status" aria-live="polite">
                <i class="bx bx-check-circle" aria-hidden="true"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-3">
            <div>
                <div class="small text-muted mb-1">HRD <span class="mx-1">/</span> Karyawan &amp; Departemen</div>
                <h4 class="fw-bold mb-0">Profil Karyawan</h4>
            </div>

            <div class="d-flex flex-wrap gap-2 ms-auto">
                <a href="{{ route('staff.index') }}" class="btn btn-label-secondary btn-sm text-nowrap">
                    <span class="material-symbols-outlined align-middle me-1" style="font-size:17px" aria-hidden="true">arrow_back</span>
                    Kembali ke Daftar Karyawan
                </a>
                @if ($karyawanstaff->status === 'AKTIF')
                    <button type="button" class="btn btn-label-danger btn-sm text-nowrap" data-bs-toggle="modal"
                        data-bs-target="#startOffboardingModal">
                        <span class="material-symbols-outlined align-middle me-1" style="font-size:17px" aria-hidden="true">logout</span>
                        Mulai Offboarding
                    </button>
                @endif
                <a href="{{ route('staff.edit', $karyawanstaff->id) }}" class="btn btn-label-primary btn-sm text-nowrap">
                    <span class="material-symbols-outlined align-middle me-1" style="font-size:17px" aria-hidden="true">edit</span>
                    Edit profil
                </a>
            </div>
        </div>

        <section class="card profile-hero mb-3" aria-label="Ringkasan karyawan">
            <div class="card-body profile-hero-content">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 gap-md-4">
                    <div class="profile-hero-main">
                        <div class="profile-avatar" aria-hidden="true"><i class="bx bx-user"></i></div>
                        <div class="profile-identity-copy">
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                <div class="profile-name mb-0">{{ $karyawanstaff->nama ?: 'Nama belum diisi' }}</div>
                            </div>
                            <div class="profile-meta-badges">
                                <span class="profile-status {{ $isActiveEmployee ? '' : (in_array($karyawanstaff->status, ['ONBOARDING', 'OFFBOARDING'], true) ? 'is-onboarding' : 'is-inactive') }}">
                                    <span class="status-dot" aria-hidden="true"></span>
                                    Karyawan {{ $employeeStatusLabel }}
                                </span>
                                @if ($karyawanstaff->jabatan)
                                    <span class="badge profile-meta-badge">
                                        <span class="material-symbols-outlined" aria-hidden="true">work</span>
                                        {{ $karyawanstaff->jabatan }}
                                    </span>
                                @endif
                                @if ($karyawanstaff->departement)
                                    <span class="badge profile-meta-badge">
                                        <span class="material-symbols-outlined" aria-hidden="true">domain</span>
                                        {{ $karyawanstaff->departement }}
                                    </span>
                                @endif
                                @if ($karyawanstaff->npk)
                                    <span class="badge profile-meta-badge">
                                        <span class="material-symbols-outlined" aria-hidden="true">badge</span>
                                        NPK: {{ $karyawanstaff->npk }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    @if ($isOffboarding && $lastWorkingDay)
                        <div class="profile-offboarding-countdown {{ $isLastWorkingDayToday || $daysSinceLastWorkingDay !== null ? 'is-urgent' : '' }}"
                            role="status" aria-live="polite">
                            <small class="countdown-label">HARI TERAKHIR KERJA</small>
                            @if ($daysUntilLastWorkingDay !== null)
                                <strong>H-{{ $daysUntilLastWorkingDay }}</strong>
                                <small>{{ $lastWorkingDay->format('d M Y') }}</small>
                            @elseif ($isLastWorkingDayToday)
                                <strong>HARI INI</strong>
                                <small>{{ $lastWorkingDay->format('d M Y') }}</small>
                            @else
                                <strong>Lewat {{ $daysSinceLastWorkingDay }} hari</strong>
                                <small>{{ $lastWorkingDay->format('d M Y') }}</small>
                            @endif
                        </div>
                    @elseif ($isOffboarding)
                        <div class="profile-offboarding-countdown is-urgent" role="status">
                            <small class="countdown-label">HARI TERAKHIR KERJA</small>
                            <strong>Tanggal kontrak belum diisi</strong>
                        </div>
                    @endif
                </div>
            </div>
        </section>

        <nav class="profile-nav mb-3" aria-label="Bagian profil karyawan" role="tablist">
            @foreach ($profileTabs as $index => $tab)
                <button
                    class="nav-link {{ $index === 0 ? 'active' : '' }}"
                    id="tab-{{ $tab['id'] }}"
                    data-bs-toggle="tab"
                    data-bs-target="#panel-{{ $tab['id'] }}"
                    type="button"
                    role="tab"
                    aria-controls="panel-{{ $tab['id'] }}"
                    aria-selected="{{ $index === 0 ? 'true' : 'false' }}">
                    <span class="material-symbols-outlined" aria-hidden="true">{{ $tab['icon'] }}</span>
                    {{ $tab['label'] }}
                </button>
            @endforeach
        </nav>

        <div class="tab-content">
            <section class="tab-pane fade show active" id="panel-personal" role="tabpanel"
                aria-labelledby="tab-personal" tabindex="0">
                <div class="profile-panel">
                    <div class="profile-panel-heading">
                        <div class="profile-panel-icon"><span class="material-symbols-outlined" aria-hidden="true">person</span></div>
                        <div>
                            <h5 class="profile-panel-title">Data Pribadi</h5>
                            <p class="profile-panel-description">Informasi identitas, alamat, dan kontak karyawan.</p>
                        </div>
                    </div>
                    <div class="profile-panel-content">

                        <div class="personal-summary">
                            <div class="personal-summary-item">
                                <span class="personal-summary-icon" aria-hidden="true">
                                    <span class="material-symbols-outlined">event_available</span>
                                </span>
                                <div class="personal-summary-content">
                                    <div class="personal-summary-label">Mulai Kontrak</div>
                                    <p class="personal-summary-value">{{ $karyawanstaff->tmk ? \Carbon\Carbon::parse($karyawanstaff->tmk)->format('d M Y') : 'Belum diisi' }}</p>
                                </div>
                            </div>
                            <div class="personal-summary-item">
                                <span class="personal-summary-icon" aria-hidden="true">
                                    <span class="material-symbols-outlined">event_busy</span>
                                </span>
                                <div class="personal-summary-content">
                                    <div class="personal-summary-label">Kontrak Berakhir</div>
                                    <p class="personal-summary-value">{{ $karyawanstaff->kontrak_berakhir ? \Carbon\Carbon::parse($karyawanstaff->kontrak_berakhir)->format('d M Y') : 'Belum diisi' }}</p>
                                </div>
                            </div>
                            <div class="personal-summary-item">
                                <span class="personal-summary-icon {{ $contractDaysOverdue !== null || $contractDaysRemaining === 0 || $contractEndsSoon ? 'is-alert' : '' }}" aria-hidden="true">
                                    <span class="material-symbols-outlined">{{ $contractDaysOverdue !== null || $contractDaysRemaining === 0 || $contractEndsSoon ? 'warning' : 'hourglass_bottom' }}</span>
                                </span>
                                <div class="personal-summary-content">
                                    <div class="personal-summary-label">Sisa Kontrak</div>
                                    @if ($contractEndDate === null)
                                        <p class="personal-summary-value text-danger">Belum diisi</p>
                                        <span class="small text-muted">Tanggal akhir belum ditentukan</span>
                                    @elseif ($contractDaysOverdue !== null)
                                        <p class="personal-summary-value text-danger">Sudah berakhir</p>
                                        <span class="small text-danger d-inline-flex align-items-center gap-1">
                                            Berakhir {{ $contractDaysOverdue }} hari lalu
                                        </span>
                                    @elseif ($contractDaysRemaining === 0)
                                        <p class="personal-summary-value text-danger">Hari ini</p>
                                        <span class="small text-danger d-inline-flex align-items-center gap-1">
                                            Kontrak berakhir hari ini
                                        </span>
                                    @elseif ($contractEndsSoon)
                                        <p class="personal-summary-value text-danger">{{ $contractDaysRemaining }} hari</p>
                                    @else
                                        <p class="personal-summary-value text-danger">{{ $contractDaysRemaining }} hari</p>
                                        <span class="small text-muted">tersisa</span>
                                    @endif
                                </div>
                            </div>
                            <div class="personal-summary-item">
                                <span class="personal-summary-icon" aria-hidden="true">
                                    <span class="material-symbols-outlined">schedule</span>
                                </span>
                                <div class="personal-summary-content">
                                    <div class="personal-summary-label">Masa Kerja</div>
                                    <p class="personal-summary-value">{{ $serviceDuration }}</p>
                                </div>
                            </div>
                            <div class="personal-summary-item">
                                <span class="personal-summary-icon" aria-hidden="true">
                                    <span class="material-symbols-outlined">badge</span>
                                </span>
                                <div class="personal-summary-content">
                                    <div class="personal-summary-label">Status Karyawan</div>
                                    <p class="personal-summary-value">{{ match ($karyawanstaff->status) {
                                        'ONBOARDING' => 'Onboarding',
                                        'AKTIF' => 'Aktif',
                                        'OFFBOARDING' => 'Offboarding',
                                        'TIDAK AKTIF', 'TIDAKAKTIF' => 'Tidak Aktif',
                                        default => 'Belum diisi',
                                    } }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="personal-sections">
                            @foreach ($profilePersonal as $group => $fields)
                                <section class="personal-section">
                                    <h6 class="personal-section-title">
                                        <span class="material-symbols-outlined" aria-hidden="true">
                                            {{ match ($group) {
                                                'Identitas Dasar' => 'id_card',
                                                'Kontak dan Alamat' => 'location_on',
                                                'Kontak Darurat' => 'contact_phone',
                                                'Informasi Perbankan' => 'account_balance',
                                                default => 'person',
                                            } }}
                                        </span>
                                        {{ $group }}
                                    </h6>
                                    <dl class="profile-details">
                                        @foreach ($fields as $label => $value)
                                            <div class="profile-detail-row">
                                                <dt class="profile-detail-label">{{ $label }}</dt>
                                                <dd class="profile-detail-value mb-0">
                                                    {{ $value }}
                                                </dd>
                                            </div>
                                        @endforeach
                                    </dl>
                                </section>
                            @endforeach
                        </div>
                        <div class="personal-extra-grid">
                            <section class="personal-section">
                                <h6 class="info-card-title">
                                    <span class="material-symbols-outlined" aria-hidden="true">workspace_premium</span>
                                    Pendidikan
                                </h6>
                                <p>{{ $profileEducation ?: 'Belum ada informasi pendidikan.' }}</p>
                            </section>
                            <section class="personal-section">
                                <h6 class="info-card-title">
                                    <span class="material-symbols-outlined" aria-hidden="true">work_history</span>
                                    Pengalaman Kerja
                                </h6>
                                <p>{{ $profileExperience ?: 'Belum ada informasi pengalaman kerja.' }}</p>
                            </section>
                            <section class="personal-section is-wide">
                                <h6 class="info-card-title">
                                    <span class="material-symbols-outlined" aria-hidden="true">info</span>
                                    Informasi Tambahan
                                </h6>
                                <p>{{ $profileAdditional ?: 'Belum ada informasi tambahan.' }}</p>
                            </section>
                        </div>
                    </div>
                </div>
            </section>

            <section class="tab-pane fade" id="panel-employee" role="tabpanel"
                aria-labelledby="tab-employee" tabindex="0">
                <div class="profile-panel">
                    <div class="profile-panel-heading">
                        <div class="profile-panel-icon"><span class="material-symbols-outlined" aria-hidden="true">badge</span></div>
                        <div>
                            <h5 class="profile-panel-title">Pekerjaan</h5>
                            <p class="profile-panel-description">Informasi pekerjaan untuk karyawan yang dipilih.</p>
                        </div>
                    </div>
                    <div class="profile-panel-content">
                        <div class="row g-3">
                            @foreach ($profileEmployee as $group => $fields)
                                <div class="col-lg-6">
                                    <div class="info-card">
                                        <h6 class="info-card-title">
                                            <span class="material-symbols-outlined" aria-hidden="true">{{ $loop->first ? 'work' : 'description' }}</span>
                                            {{ $group }}
                                        </h6>
                                        <dl class="profile-details">
                                            @foreach ($fields as $label => $value)
                                                <div class="profile-detail-row">
                                                    <dt class="profile-detail-label">{{ $label }}</dt>
                                                    <dd class="profile-detail-value mb-0">
                                                        @if ($label === 'Dokumen Kontrak' && $karyawanstaff->dokumen_kontrak && $canViewContractDocument)
                                                            <a href="{{ route('staff.contract-document', $karyawanstaff) }}"
                                                                target="_blank" rel="noopener">
                                                                <i class="bx bx-file me-1" aria-hidden="true"></i>Lihat dokumen
                                                            </a>
                                                        @else
                                                            {{ $value }}
                                                        @endif
                                                    </dd>
                                                </div>
                                            @endforeach
                                        </dl>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="row g-3 mt-1">
                            <div class="col-12">
                                <section class="info-card" id="employee-facilities" tabindex="-1"
                                    aria-labelledby="employee-facilities-heading">
                                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                        <h6 class="info-card-title mb-0" id="employee-facilities-heading">
                                            <span class="material-symbols-outlined" aria-hidden="true">apparel</span>
                                            Fasilitas
                                        </h6>
                                        <button type="button" class="btn btn-sm btn-outline-primary"
                                            data-bs-toggle="modal" data-bs-target="#addFacilityModal">
                                            <span class="material-symbols-outlined align-middle me-1" style="font-size:17px" aria-hidden="true">add</span>
                                            Tambah Fasilitas
                                        </button>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-hover profile-table">
                                            <thead>
                                                <tr><th>Aset</th><th>Kode Aset</th><th>Tanggal Pemberian</th><th>Kondisi</th><th>Tanggal Pengembalian</th><th>Keterangan</th></tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($profileFacilities as $facility)
                                                    <tr>
                                                        <td class="fw-semibold">{{ $facility->asset?->name ?: '—' }}</td>
                                                        <td>{{ $facility->asset?->code ?: '—' }}</td>
                                                        <td>{{ $facility->tanggal_pemberian?->format('d M Y') }}</td>
                                                        <td>{{ $facility->kondisi ?: '—' }}</td>
                                                        <td>{{ $facility->tanggal_pengembalian?->format('d M Y') ?: '—' }}</td>
                                                        <td>{{ $facility->keterangan ?: '—' }}</td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="6">
                                                            <div class="profile-empty-state">
                                                                <span class="material-symbols-outlined" aria-hidden="true">inventory_2</span>
                                                                <span>Belum ada fasilitas yang tercatat untuk karyawan ini.</span>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </section>
                            </div>
                        </div>
                    </div>
            </section>

            @if ($karyawanstaff->status === 'ONBOARDING')
                <section class="tab-pane fade" id="panel-onboarding" role="tabpanel"
                    aria-labelledby="tab-onboarding" tabindex="0">
                <div class="profile-panel">
                    <div class="profile-panel-heading">
                        <div class="profile-panel-icon"><span class="material-symbols-outlined" aria-hidden="true">checklist</span></div>
                        <div class="flex-grow-1">
                            <h5 class="profile-panel-title">Onboarding</h5>
                            <p class="profile-panel-description">Daftar tugas onboarding dan status pengerjaan karyawan.</p>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <button type="button" id="onboardingFacilityShortcut"
                                class="btn btn-outline-primary btn-sm" aria-controls="panel-employee">
                                <span class="material-symbols-outlined align-middle me-1" style="font-size:17px"
                                    aria-hidden="true">apparel</span>
                                Lihat Fasilitas
                            </button>
                            @if ($availableOnboardingTasks->isNotEmpty())
                                <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#addOnboardingTaskModal">
                                    Tambah Tugas
                                </button>
                            @endif
                            <a href="{{ route('onboarding.index') }}" class="btn btn-outline-primary btn-sm">Kelola onboarding</a>
                        </div>
                    </div>
                    <div class="profile-panel-content">
                        @if ($totalOnboardingTasks > 0)
                            @php
                                $onboardingProgress = (int) round(
                                    ($completedOnboardingTasks / $totalOnboardingTasks) * 100
                                );
                            @endphp
                            <div class="mb-3">
                                <div class="d-flex justify-content-between small text-muted mb-1">
                                    <span>{{ $completedOnboardingTasks }} dari {{ $totalOnboardingTasks }} tugas selesai</span>
                                    <span>{{ $onboardingProgress }}%</span>
                                </div>
                                <div class="progress" style="height: 8px" role="progressbar"
                                    aria-label="Progress onboarding"
                                    aria-valuenow="{{ $onboardingProgress }}" aria-valuemin="0" aria-valuemax="100">
                                    <div class="progress-bar" style="width: {{ $onboardingProgress }}%"></div>
                                </div>
                            </div>
                        @endif
                        @if ($karyawanstaff->onboardingAssignments->isNotEmpty())
                            <form id="onboardingStatusesForm"
                                action="{{ route('onboarding.staff.statuses', $karyawanstaff) }}" method="POST">
                                @csrf
                                @method('PATCH')
                        @endif
                        <div class="table-responsive">
                            <table class="table table-hover profile-table">
                                <thead>
                                    <tr>
                                        <th>Tugas</th>
                                        <th>Status</th>
                                        <th>Perbarui Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($karyawanstaff->onboardingAssignments as $assignment)
                                        <tr>
                                            <td class="fw-semibold">{{ $assignment->onboardingTask->nama_task }}</td>
                                            <td>
                                                <span class="item-status {{ $assignment->status === 'selesai' ? 'is-ready' : 'is-info' }}">
                                                    {{ ucfirst($assignment->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <select name="statuses[{{ $assignment->id }}]" class="form-select form-select-sm"
                                                    aria-label="Status tugas {{ $assignment->onboardingTask->nama_task }}">
                                                    <option value="belum selesai" {{ $assignment->status === 'belum selesai' ? 'selected' : '' }}>Belum selesai</option>
                                                    <option value="selesai" {{ $assignment->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                                </select>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3">
                                                <div class="profile-empty-state">
                                                    <span class="material-symbols-outlined" aria-hidden="true">checklist</span>
                                                    <span>Belum ada tugas onboarding untuk karyawan ini.</span>
                                                    <a href="{{ route('onboarding.index') }}">Buka pengelolaan onboarding</a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        @if ($karyawanstaff->onboardingAssignments->isNotEmpty())
                            </form>
                        @endif
                        @if ($karyawanstaff->onboardingAssignments->isNotEmpty())
                            <div class="d-flex justify-content-end mt-3">
                                <button type="submit" form="onboardingStatusesForm"
                                    class="btn btn-outline-primary">Simpan Perubahan</button>
                            </div>
                            <p class="form-text text-end mt-2 mb-0">
                                Simpan checklist di sini. Persetujuan akhir dilakukan HR dari halaman Onboarding.
                            </p>
                        @endif
                    </div>
                </div>
                @if ($availableOnboardingTasks->isNotEmpty())
                    <div class="modal fade profile-modal" id="addOnboardingTaskModal" tabindex="-1"
                        aria-labelledby="addOnboardingTaskModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <form action="{{ route('onboarding.staff.assign', $karyawanstaff) }}" method="POST">
                                    @csrf
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="addOnboardingTaskModalLabel">Tambah Tugas Onboarding</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                    </div>
                                    <div class="modal-body">
                                        <label for="onboarding-task-select" class="form-label">Pilih tugas</label>
                                        <select id="onboarding-task-select" name="onboarding_task_id" class="form-select" required>
                                            <option value="" disabled selected>Pilih tugas onboarding</option>
                                            @foreach ($availableOnboardingTasks as $task)
                                                <option value="{{ $task->id }}" @selected((string) old('onboarding_task_id') === (string) $task->id)>
                                                    {{ $task->nama_task }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-primary">Tambahkan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @endif
                </section>
            @endif

            @if ($offboardingRecord)
                <section class="tab-pane fade" id="panel-offboarding" role="tabpanel"
                    aria-labelledby="tab-offboarding" tabindex="0">
                    <div class="profile-panel">
                        <div class="profile-panel-heading">
                            <div class="profile-panel-icon"><span class="material-symbols-outlined" aria-hidden="true">assignment_return</span></div>
                            <div class="flex-grow-1">
                                <h5 class="profile-panel-title">Offboarding</h5>
                                <p class="profile-panel-description">
                                    {{ $karyawanstaff->status === 'OFFBOARDING'
                                        ? 'Selesaikan checklist sebelum tanggal kerja terakhir dan persetujuan akhir HR.'
                                        : 'Riwayat checklist dan data pengunduran diri karyawan ini.' }}
                                </p>
                            </div>
                            @if ($karyawanstaff->status === 'OFFBOARDING' && $availableOffboardingTasks->isNotEmpty())
                                <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#addOffboardingTaskModal">
                                    Tambah Tugas
                                </button>
                            @endif
                            @if ($karyawanstaff->status === 'OFFBOARDING')
                                <a href="{{ route('offboarding.index') }}" class="btn btn-outline-primary btn-sm">Kelola offboarding</a>
                            @endif
                        </div>
                        <div class="profile-panel-content">
                            @if ($offboardingRecord)
                                <div class="row g-3 mb-4">
                                    <div class="col-sm-6 col-lg-4">
                                        <div class="personal-summary-item">
                                            <div class="personal-summary-label">Tanggal Pengajuan</div>
                                            <p class="personal-summary-value">{{ $offboardingRecord->tanggal_pengajuan->format('d M Y') }}</p>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-lg-4">
                                        <div class="personal-summary-item">
                                            <div class="personal-summary-label">Hari Kerja Terakhir</div>
                                            <p class="personal-summary-value">{{ $lastWorkingDay?->format('d M Y') ?: 'Belum diisi' }}</p>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-lg-4">
                                        <div class="personal-summary-item">
                                            <div class="personal-summary-label">Catatan HR</div>
                                            <p class="personal-summary-value">{{ $offboardingRecord->catatan ?: 'Tidak ada catatan' }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if ($totalOffboardingTasks > 0)
                                @php
                                    $offboardingProgress = (int) round(
                                        ($completedOffboardingTasks / $totalOffboardingTasks) * 100
                                    );
                                @endphp
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between small text-muted mb-1">
                                        <span>{{ $completedOffboardingTasks }} dari {{ $totalOffboardingTasks }} tugas selesai</span>
                                        <span>{{ $offboardingProgress }}%</span>
                                    </div>
                                    <div class="progress" style="height:8px" role="progressbar"
                                        aria-label="Progress offboarding"
                                        aria-valuenow="{{ $offboardingProgress }}" aria-valuemin="0" aria-valuemax="100">
                                        <div class="progress-bar" style="width:{{ $offboardingProgress }}%"></div>
                                    </div>
                                </div>
                            @endif

                            @if ($karyawanstaff->status === 'OFFBOARDING')
                                <form id="offboardingStatusesForm"
                                    action="{{ route('offboarding.staff.statuses', $karyawanstaff) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                            @endif
                            <div class="table-responsive">
                                @php($canUpdateOffboarding = $karyawanstaff->status === 'OFFBOARDING')
                                    <table class="table table-hover profile-table">
                                        <thead>
                                            <tr>
                                                <th>Tugas</th>
                                                <th>Status</th>
                                                @if ($canUpdateOffboarding)
                                                    <th>Perbarui Status</th>
                                                @endif
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($karyawanstaff->offboardingAssignments as $assignment)
                                                <tr>
                                                    <td class="fw-semibold">{{ $assignment->offboardingTask->nama_task }}</td>
                                                    <td>
                                                        <span class="item-status {{ $assignment->status === 'selesai' ? 'is-ready' : 'is-info' }}">
                                                            {{ ucfirst($assignment->status) }}
                                                        </span>
                                                    </td>
                                                    @if ($canUpdateOffboarding)
                                                        <td>
                                                            <select name="statuses[{{ $assignment->id }}]" class="form-select form-select-sm"
                                                                aria-label="Status tugas {{ $assignment->offboardingTask->nama_task }}">
                                                                <option value="belum selesai" @selected($assignment->status === 'belum selesai')>Belum selesai</option>
                                                                <option value="selesai" @selected($assignment->status === 'selesai')>Selesai</option>
                                                            </select>
                                                        </td>
                                                    @endif
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="{{ $canUpdateOffboarding ? 3 : 2 }}">
                                                        <div class="profile-empty-state">
                                                            <span class="material-symbols-outlined" aria-hidden="true">assignment_return</span>
                                                            <span>Belum ada tugas Offboarding untuk karyawan ini.</span>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                            </div>
                            @if ($karyawanstaff->status === 'OFFBOARDING')
                            </form>
                            @endif

                            @if ($karyawanstaff->status === 'OFFBOARDING' && $totalOffboardingTasks > 0)
                                <div class="d-flex justify-content-end mt-3">
                                    <button type="submit" form="offboardingStatusesForm" class="btn btn-outline-primary">
                                        Simpan Perubahan
                                    </button>
                                </div>
                                <p class="form-text text-end mt-2 mb-0">
                                    Simpan checklist di sini. Persetujuan akhir dilakukan HR dari halaman Offboarding.
                                </p>
                                @if (! $lastWorkingDay)
                                    <p class="form-text text-end mt-2 mb-0">
                                        Lengkapi tanggal kontrak berakhir pada profil karyawan sebelum HR menyetujui offboarding.
                                    </p>
                                @elseif ($lastWorkingDay->isFuture())
                                    <p class="form-text text-end mt-2 mb-0">
                                        Persetujuan HR tersedia mulai {{ $lastWorkingDay->format('d M Y') }}.
                                    </p>
                                @endif
                            @endif
                        </div>
                    </div>
                    @if ($karyawanstaff->status === 'OFFBOARDING' && $availableOffboardingTasks->isNotEmpty())
                        <div class="modal fade profile-modal" id="addOffboardingTaskModal" tabindex="-1"
                            aria-labelledby="addOffboardingTaskModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <form action="{{ route('offboarding.staff.assign', $karyawanstaff) }}" method="POST">
                                        @csrf
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="addOffboardingTaskModalLabel">Tambah Tugas Offboarding</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                        </div>
                                        <div class="modal-body">
                                            <label for="offboarding-task-select" class="form-label">Pilih tugas</label>
                                            <select id="offboarding-task-select" name="offboarding_task_id" class="form-select" required>
                                                <option value="" disabled selected>Pilih tugas Offboarding</option>
                                                @foreach ($availableOffboardingTasks as $task)
                                                    <option value="{{ $task->id }}">{{ $task->nama_task }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary">Tambahkan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endif
                </section>
            @endif

            <section class="tab-pane fade" id="panel-training" role="tabpanel"
                aria-labelledby="tab-training" tabindex="0">
                <div class="profile-panel">
                    <div class="profile-panel-heading">
                        <div class="profile-panel-icon"><span class="material-symbols-outlined" aria-hidden="true">school</span></div>
                        <div>
                            <h5 class="profile-panel-title">Pelatihan</h5>
                            <p class="profile-panel-description">Daftar pelatihan dan hasil yang diperoleh karyawan.</p>
                        </div>
                        @unless ($isInactiveEmployee)
                            <button type="button" class="btn btn-outline-primary btn-sm ms-auto"
                                data-training-result-open
                                data-bs-toggle="modal" data-bs-target="#trainingResultModal"
                                @disabled($karyawanstaff->trainingParticipants->isEmpty())>
                                Isi Hasil Pelatihan
                            </button>
                        @endunless
                    </div>
                    <div class="profile-panel-content">
                        <div class="table-responsive">
                            <table class="table table-hover profile-table">
                                <thead>
                                    <tr>
                                        <th>Pelatihan</th>
                                        <th>Pre-test</th>
                                        <th>Post-test</th>
                                        <th>Hasil Pelatihan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($karyawanstaff->trainingParticipants as $participant)
                                        <tr>
                                            <td>
                                                <a class="fw-semibold text-decoration-none"
                                                    href="{{ route('training.show', $participant->training) }}">
                                                    {{ $participant->training->nama_pelatihan }}
                                                </a>
                                                <div class="text-muted small">
                                                    {{ $participant->training->tanggal_aktual->format('d M Y') }}
                                                </div>
                                            </td>
                                            <td>{{ \App\Models\TrainingParticipant::formatScore($participant->nilai_pre_test) }}</td>
                                            <td>{{ \App\Models\TrainingParticipant::formatScore($participant->nilai_post_test) }}</td>
                                            <td>{{ $participant->hasil_training }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4">
                                                <div class="profile-empty-state">
                                                    <span class="material-symbols-outlined" aria-hidden="true">school</span>
                                                    <span>Belum ada pelatihan yang ditugaskan kepada karyawan ini.</span>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <p class="form-text mt-3 mb-0">
                            Nilai menggunakan rentang 0–100. Data boleh dikosongkan jika belum tersedia.
                        </p>
                        @if ($isInactiveEmployee && $karyawanstaff->trainingParticipants->isNotEmpty())
                            <p class="form-text mt-2 mb-0">Karyawan tidak aktif. Hasil pelatihan hanya dapat dilihat.</p>
                        @endif
                    </div>
                </div>

            </section>

        </div>

        @if ($karyawanstaff->status === 'AKTIF')
            <div class="modal fade profile-modal" id="startOffboardingModal" tabindex="-1"
                aria-labelledby="startOffboardingModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <form action="{{ route('offboarding.staff.start', $karyawanstaff) }}" method="POST">
                            @csrf
                            <input type="hidden" name="_form" value="start-offboarding">
                            <div class="modal-header">
                                <h5 class="modal-title" id="startOffboardingModalLabel">Mulai Offboarding</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                            </div>
                            <div class="modal-body">
                                <p class="text-muted small">
                                    Catat pengunduran diri yang sudah diterima HR. Tugas aktif akan dibuat sebagai checklist karyawan.
                                </p>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="offboardingRequestDate" class="form-label">Tanggal pengajuan <span class="text-danger">*</span></label>
                                        <input id="offboardingRequestDate" type="date" name="tanggal_pengajuan"
                                            class="form-control @error('tanggal_pengajuan') is-invalid @enderror"
                                            value="{{ old('tanggal_pengajuan', now()->toDateString()) }}"
                                            max="{{ now()->toDateString() }}" required>
                                        @error('tanggal_pengajuan')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    @if ($lastWorkingDay)
                                        <div class="col-md-6">
                                            <div class="form-label mb-1">Hari kerja terakhir</div>
                                            <div class="fw-semibold">{{ $lastWorkingDay->format('d M Y') }}</div>
                                            <div class="form-text">Mengikuti tanggal kontrak berakhir.</div>
                                        </div>
                                    @else
                                        <div class="col-12">
                                            <div class="alert alert-warning mb-0" role="alert">
                                                Tanggal kontrak berakhir belum diisi.
                                                <a href="{{ route('staff.edit', $karyawanstaff->id) }}">Lengkapi profil karyawan</a>
                                                sebelum memulai offboarding.
                                            </div>
                                        </div>
                                    @endif
                                    @error('kontrak_berakhir')
                                        <div class="col-12">
                                            <div class="text-danger small" role="alert">{{ $message }}</div>
                                        </div>
                                    @enderror
                                    <div class="col-12">
                                        <label for="offboardingNotes" class="form-label">Catatan HR</label>
                                        <textarea id="offboardingNotes" name="catatan" rows="3"
                                            class="form-control @error('catatan') is-invalid @enderror"
                                            maxlength="2000">{{ old('catatan') }}</textarea>
                                        @error('catatan')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="form-text">Contoh: tanggal surat diterima atau catatan masa pemberitahuan.</div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-danger" @disabled(! $lastWorkingDay)>
                                    Mulai Offboarding
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif

        <div class="modal fade profile-modal" id="addFacilityModal" tabindex="-1"
            aria-labelledby="addFacilityModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form action="{{ route('staff.facilities.store', $karyawanstaff) }}" method="POST">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title" id="addFacilityModalLabel">Pilih Fasilitas</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="facility-asset" class="form-label">Aset</label>
                                <select id="facility-asset" name="asset_id" class="form-select" required>
                                    <option value="">Pilih asset</option>
                                    @foreach ($assets as $asset)
                                        <option value="{{ $asset->id }}" @selected((string) old('asset_id') === (string) $asset->id)>
                                            {{ $asset->name }} ({{ $asset->code }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('asset_id')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                @if ($assets->isEmpty())
                                    <div class="form-text">Belum ada aset. Tambahkan aset terlebih dahulu di halaman Aset.</div>
                                @endif
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="facility-issued-date" class="form-label">Tanggal pemberian</label>
                                    <input id="facility-issued-date" type="date" name="tanggal_pemberian"
                                        class="form-control" value="{{ old('tanggal_pemberian') }}">
                                    @error('tanggal_pemberian')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="facility-condition" class="form-label">Kondisi</label>
                                    <input id="facility-condition" type="text" name="kondisi" maxlength="50"
                                        class="form-control" value="{{ old('kondisi') }}">
                                    @error('kondisi')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="facility-return-date" class="form-label">Tanggal pengembalian</label>
                                    <input id="facility-return-date" type="date" name="tanggal_pengembalian"
                                        class="form-control" value="{{ old('tanggal_pengembalian') }}">
                                    @error('tanggal_pengembalian')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12">
                                    <label for="facility-notes" class="form-label">Keterangan</label>
                                    <textarea id="facility-notes" name="keterangan" rows="3" maxlength="2000"
                                        class="form-control">{{ old('keterangan') }}</textarea>
                                    @error('keterangan')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary" @disabled($assets->isEmpty())>Simpan Fasilitas</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        @unless ($isInactiveEmployee)
        <div class="modal fade profile-modal" id="trainingResultModal" tabindex="-1"
            aria-labelledby="trainingResultModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form id="trainingResultForm" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" id="trainingParticipantId" name="training_participant_id">
                        <div class="modal-header">
                            <div>
                                <h5 class="modal-title" id="trainingResultModalLabel">Hasil Pelatihan</h5>
                                <div class="text-muted small" id="trainingResultName"></div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="trainingResultParticipant" class="form-label">
                                    Pelatihan <span class="text-danger" aria-hidden="true">*</span>
                                </label>
                                <select id="trainingResultParticipant" class="form-select" required>
                                    <option value="">Pilih pelatihan</option>
                                    @foreach ($karyawanstaff->trainingParticipants as $participant)
                                        <option value="{{ $participant->id }}"
                                            data-url="{{ route('staff.training-participants.update', [$karyawanstaff, $participant]) }}"
                                            data-name="{{ $participant->training->nama_pelatihan }}"
                                            data-pre-test="{{ \App\Models\TrainingParticipant::formatScore($participant->nilai_pre_test) }}"
                                            data-post-test="{{ \App\Models\TrainingParticipant::formatScore($participant->nilai_post_test) }}"
                                            data-result="{{ $participant->hasil_training }}">
                                            {{ $participant->training->nama_pelatihan }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="row g-3">
                                <div class="col-6">
                                    <label for="trainingResultPreTest" class="form-label">
                                        Nilai Pre-test <span class="text-danger" aria-hidden="true">*</span>
                                    </label>
                                    <input id="trainingResultPreTest" type="number" name="nilai_pre_test"
                                        min="0" max="100" step="0.01" class="form-control" required>
                                </div>
                                <div class="col-6">
                                    <label for="trainingResultPostTest" class="form-label">
                                        Nilai Post-test <span class="text-danger" aria-hidden="true">*</span>
                                    </label>
                                    <input id="trainingResultPostTest" type="number" name="nilai_post_test"
                                        min="0" max="100" step="0.01" class="form-control" required>
                                </div>
                                <div class="col-12">
                                    <label for="trainingResultText" class="form-label">
                                        Hasil Pelatihan <span class="text-danger" aria-hidden="true">*</span>
                                    </label>
                                    <textarea id="trainingResultText" name="hasil_training" rows="4"
                                        maxlength="5000" class="form-control" required
                                        placeholder="Tuliskan hal yang didapat dari pelatihan"></textarea>
                                </div>
                            </div>
                            <div class="form-text mt-2">Semua kolom wajib diisi.</div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endunless
    </div>
    <script>
        @if ($errors->has('asset_id') || $errors->has('tanggal_pemberian') || $errors->has('kondisi') || $errors->has('tanggal_pengembalian') || $errors->has('keterangan'))
            document.addEventListener('DOMContentLoaded', function () {
                bootstrap.Modal.getOrCreateInstance(document.getElementById('addFacilityModal')).show();
            });
        @endif
        @if ($errors->any() && old('_form') === 'start-offboarding')
            document.addEventListener('DOMContentLoaded', function () {
                bootstrap.Modal.getOrCreateInstance(document.getElementById('startOffboardingModal')).show();
            });
        @endif

        const onboardingFacilityShortcut = document.getElementById('onboardingFacilityShortcut');
        if (onboardingFacilityShortcut) {
            onboardingFacilityShortcut.addEventListener('click', function () {
                const employeeTab = document.getElementById('tab-employee');
                const facilitySection = document.getElementById('employee-facilities');
                const focusFacilitySection = function () {
                    facilitySection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    facilitySection.focus({ preventScroll: true });
                };

                if (employeeTab.classList.contains('active')) {
                    focusFacilitySection();
                    return;
                }

                employeeTab.addEventListener('shown.bs.tab', focusFacilitySection, { once: true });
                bootstrap.Tab.getOrCreateInstance(employeeTab).show();
            });
        }

        @unless ($isInactiveEmployee)
        const trainingResultModal = document.getElementById('trainingResultModal');
        const trainingResultForm = document.getElementById('trainingResultForm');
        const trainingResultParticipant = document.getElementById('trainingResultParticipant');

        function fillTrainingResultForm(option) {
            if (!option || !option.value) {
                trainingResultForm.removeAttribute('action');
                document.getElementById('trainingParticipantId').value = '';
                document.getElementById('trainingResultName').textContent = '';
                document.getElementById('trainingResultPreTest').value = '';
                document.getElementById('trainingResultPostTest').value = '';
                document.getElementById('trainingResultText').value = '';
                return;
            }

            trainingResultForm.action = option.dataset.url;
            document.getElementById('trainingParticipantId').value = option.value;
            document.getElementById('trainingResultName').textContent = option.dataset.name;
            document.getElementById('trainingResultPreTest').value = option.dataset.preTest || '';
            document.getElementById('trainingResultPostTest').value = option.dataset.postTest || '';
            document.getElementById('trainingResultText').value = option.dataset.result || '';
        }

        trainingResultParticipant.addEventListener('change', function () {
            fillTrainingResultForm(trainingResultParticipant.selectedOptions[0]);
        });

        document.querySelectorAll('[data-training-result-open]').forEach(function (button) {
            button.addEventListener('click', function () {
                trainingResultParticipant.value = '';
                fillTrainingResultForm(null);
            });
        });

        @if ($errors->any() && old('training_participant_id'))
            document.addEventListener('DOMContentLoaded', function () {
                const participantId = @json((string) old('training_participant_id'));
                const option = Array.from(trainingResultParticipant.options)
                    .find(function (item) {
                        return item.value === participantId;
                    });
                if (option) {
                    trainingResultParticipant.value = participantId;
                    fillTrainingResultForm(option);
                    document.getElementById('trainingResultPreTest').value = @json(old('nilai_pre_test', ''));
                    document.getElementById('trainingResultPostTest').value = @json(old('nilai_post_test', ''));
                    document.getElementById('trainingResultText').value = @json(old('hasil_training', ''));
                    bootstrap.Modal.getOrCreateInstance(trainingResultModal).show();
                }
            });
        @endif
        @endunless
    </script>
@endsection
