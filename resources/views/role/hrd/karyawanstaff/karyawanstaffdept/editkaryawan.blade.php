@extends('layouts.main')

@section('page-title', 'Edit Profil Karyawan')

@section('main-content')
    <style>
        .employee-edit-page {
            --edit-accent: #696cff;
            --edit-accent-soft: #f1f1ff;
            --edit-text: #434455;
            --edit-muted: #8590a0;
            --edit-border: #e9eaf2;
        }

        .employee-edit-hero {
            position: relative;
            overflow: hidden;
            border: 1px solid #dfe3e8;
            background: #fff;
        }

        .employee-edit-hero::after {
            position: absolute;
            top: -90px;
            right: -35px;
            width: 240px;
            height: 240px;
            border-radius: 50%;
            background: rgba(105, 108, 255, .04);
            content: "";
            pointer-events: none;
        }

        .employee-edit-hero-content {
            position: relative;
            z-index: 1;
        }

        .employee-edit-avatar {
            display: flex;
            width: 54px;
            height: 54px;
            flex: 0 0 54px;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            background: var(--edit-accent);
            color: #fff;
            font-size: 24px;
        }

        .employee-edit-name {
            color: var(--edit-text);
            font-size: clamp(24px, 3.5vw, 32px);
            font-weight: 700;
            line-height: 1.15;
            overflow-wrap: anywhere;
        }

        .employee-edit-identity {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 10px;
            border: 0;
            border-radius: 7px;
            background: #f1f1ff;
            color: #696cff;
            font-size: 11px;
            font-weight: 600;
            line-height: 1.2;
        }

        .employee-edit-help {
            color: #697a8d;
        }

        .personal-form-section {
            padding-top: 20px;
            border-top: 1px solid #e9eaf2;
        }

        .personal-form-section-title {
            margin: 0 0 14px;
            color: #434455;
            font-size: 13px;
            font-weight: 700;
        }

        .profile-editor-accordion {
            --bs-accordion-border-color: var(--edit-border);
            --bs-accordion-border-radius: 12px;
            --bs-accordion-btn-focus-box-shadow: 0 0 0 .2rem rgba(105, 108, 255, .15);
            --bs-accordion-active-bg: #fff;
            --bs-accordion-active-color: var(--edit-text);
        }

        .profile-editor-accordion .accordion-item {
            overflow: hidden;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 2px 8px rgba(67, 68, 85, .035);
        }

        .profile-editor-accordion .accordion-item + .accordion-item {
            margin-top: 14px;
        }

        .profile-editor-accordion .accordion-button {
            min-height: 72px;
            padding: 16px 20px;
            font-weight: 600;
        }

        .profile-editor-accordion .accordion-button:not(.collapsed) {
            box-shadow: inset 0 -1px 0 var(--edit-border);
        }

        .profile-editor-accordion .accordion-button::after {
            width: 16px;
            height: 16px;
            background-size: 16px;
        }

        .edit-section-icon {
            display: inline-flex;
            width: 38px;
            height: 38px;
            flex: 0 0 38px;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            border-radius: 10px;
            background: var(--edit-accent-soft);
            color: var(--edit-accent);
            font-size: 19px;
        }

        .edit-section-title {
            display: block;
            color: var(--edit-text);
            font-size: 14px;
            font-weight: 700;
        }

        .edit-section-description {
            display: block;
            margin-top: 3px;
            color: var(--edit-muted);
            font-size: 12px;
            font-weight: 400;
        }

        .profile-editor-accordion .accordion-body {
            padding: 24px;
            background-color: #fff;
        }

        .employee-edit-page .form-label {
            margin-bottom: 7px;
            color: #555968;
            font-size: 12px;
            font-weight: 600;
        }

        .employee-edit-page .form-control,
        .employee-edit-page .form-select {
            min-height: 42px;
            border-color: #d9dee3;
            border-radius: 8px;
            color: var(--edit-text);
            background-color: #fff;
            font-size: 13px;
            transition: border-color .15s ease, box-shadow .15s ease;
        }

        .employee-edit-page textarea.form-control {
            min-height: auto;
        }

        .employee-edit-page .form-control:focus,
        .employee-edit-page .form-select:focus {
            border-color: var(--edit-accent);
            box-shadow: 0 0 0 .2rem rgba(105, 108, 255, .12);
        }

        .employee-edit-page .form-control:disabled {
            background-color: #f7f8fa;
            color: #737887;
        }

        .facility-entry {
            padding: 18px;
            border: 1px solid #e4e6e8;
            border-radius: 10px;
            background: #fff;
        }

        .edit-actionbar {
            position: sticky;
            z-index: 5;
            bottom: 1rem;
            padding: 12px 16px;
            border: 1px solid rgba(223, 225, 232, .9);
            border-radius: 12px;
            background: rgba(255, 255, 255, .96);
            box-shadow: 0 6px 22px rgba(67, 68, 85, .1);
            backdrop-filter: blur(8px);
        }

        @media (max-width: 575.98px) {
            .profile-editor-accordion .accordion-body {
                padding: 16px;
            }

            .profile-editor-accordion .accordion-button {
                padding: 14px;
            }

            .employee-edit-avatar {
                width: 46px;
                height: 46px;
                flex-basis: 46px;
                border-radius: 12px;
            }

            .edit-actionbar {
                bottom: .5rem;
            }

            .edit-actionbar .btn {
                flex: 1 1 auto;
            }
        }
    </style>

    @php
        $profile = old('profile', []);
        $personalRecord = $karyawanstaff->personal;
        $personalData = old('profile.personal', [
            'nik' => $personalRecord?->nik,
            'birth_place' => $personalRecord?->tempat_lahir,
            'birth_date' => $personalRecord?->tanggal_lahir?->format('Y-m-d'),
            'gender' => $personalRecord?->jenis_kelamin,
            'marital_status' => $personalRecord?->status_pernikahan,
            'religion' => $personalRecord?->agama,
            'blood_type' => $personalRecord?->golongan_darah,
            'phone' => $personalRecord?->no_telepon,
            'email' => $personalRecord?->email_pribadi,
            'bank_name' => $personalRecord?->nama_bank,
            'bank_branch' => $personalRecord?->cabang_bank,
            'bank_account_number' => $personalRecord?->nomor_rekening,
            'bank_account_name' => $personalRecord?->nama_pemilik_rekening,
            'education' => $personalRecord?->pendidikan,
            'experience' => $personalRecord?->pengalaman_kerja,
            'additional_information' => $personalRecord?->informasi_tambahan,
            'address' => $personalRecord?->alamat,
            'ktp_address' => $personalRecord?->alamat_ktp,
            'emergency_name' => $personalRecord?->nama_kontak_darurat,
            'emergency_relationship' => $personalRecord?->hubungan_kontak_darurat,
            'emergency_phone' => $personalRecord?->telepon_kontak_darurat,
        ]);
        $profile['facilities'] = old('profile.facilities', $karyawanstaff->facilities
            ->map(fn ($facility) => [
                'id' => $facility->id,
                'asset_id' => $facility->asset_id,
                'tanggal' => $facility->tanggal_pemberian?->format('Y-m-d'),
                'kondisi' => $facility->kondisi,
                'tanggal_pengembalian' => $facility->tanggal_pengembalian?->format('Y-m-d'),
                'catatan' => $facility->keterangan,
            ])
            ->all() ?: [[]]);
        $openSection = 'main';
        if ($errors->any()) {
            $firstErrorKey = array_key_first($errors->messages());
            $errorSection = explode('.', $firstErrorKey)[1] ?? '';
            $openSection = match ($errorSection) {
                'personal', 'facilities' => $errorSection,
                default => 'main',
            };
        }
        $repeaters = [
            'facilities' => [
                ['name' => '', 'key' => 'id', 'type' => 'hidden'],
                ['name' => 'Asset', 'key' => 'asset_id', 'type' => 'select'],
                ['name' => 'Tanggal', 'key' => 'tanggal', 'type' => 'date'],
                ['name' => 'Kondisi', 'key' => 'kondisi', 'type' => 'text'],
                ['name' => 'Tanggal pengembalian', 'key' => 'tanggal_pengembalian', 'type' => 'date'],
                ['name' => 'Keterangan', 'key' => 'catatan', 'type' => 'text'],
            ],
        ];
    @endphp

    <div class="container-xxl flex-grow-1 container-p-y employee-edit-page">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
            <div>
                <div class="small text-muted mb-1">HRD <span class="mx-1">/</span> Karyawan &amp; Departemen</div>
                <h4 class="fw-bold mb-0">Edit Profil Karyawan</h4>
            </div>
            <a href="{{ route('staff.show', $karyawanstaff->id) }}" class="btn btn-outline-secondary btn-sm">
                <i class="bx bx-arrow-back me-1" aria-hidden="true"></i>Kembali ke profil
            </a>
        </div>

        <div class="card employee-edit-hero mb-4">
            <div class="card-body employee-edit-hero-content p-4 p-md-5">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="employee-edit-avatar" aria-hidden="true">
                            <i class="bx bx-user"></i>
                        </div>
                        <div>
                            <h1 class="employee-edit-name mb-1">{{ $karyawanstaff->nama }}</h1>
                            <div>
                                <span class="employee-edit-identity"><i class="bx bx-id-card" aria-hidden="true"></i>NPK {{ $karyawanstaff->npk }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <p class="employee-edit-help small mb-0 mt-4">Pilih bagian yang ingin diperbarui. Bagian lain dapat dibuka kapan saja.</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <div class="fw-semibold mb-1">Periksa kembali data yang dimasukkan.</div>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('staff.update', $karyawanstaff->id) }}">
            @csrf
            @method('PUT')

            <div class="accordion profile-editor-accordion mb-4" id="profileEditorAccordion">
            <section class="accordion-item">
                <h2 class="accordion-header" id="heading-main">
                    <button class="accordion-button {{ $openSection === 'main' ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapse-main" aria-expanded="{{ $openSection === 'main' ? 'true' : 'false' }}" aria-controls="collapse-main">
                        <span class="edit-section-icon"><i class="bx bx-briefcase-alt-2" aria-hidden="true"></i></span>
                        <span><span class="edit-section-title">Data utama karyawan</span><span class="edit-section-description">Informasi pekerjaan dan identitas dasar</span></span>
                    </button>
                </h2>
                <div id="collapse-main" class="accordion-collapse collapse {{ $openSection === 'main' ? 'show' : '' }}" aria-labelledby="heading-main"
                    data-bs-parent="#profileEditorAccordion">
                <div class="accordion-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="nama" class="form-label">Nama lengkap</label>
                            <input id="nama" name="nama" class="form-control" value="{{ old('nama', $karyawanstaff->nama) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label for="npk" class="form-label">NPK</label>
                            <input id="npk" name="npk" class="form-control" value="{{ old('npk', $karyawanstaff->npk) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label for="departement" class="form-label">Departemen</label>
                            <select id="departement" name="departement" class="form-select" required>
                                <option value="">Pilih departemen</option>
                                @foreach ($departements as $departement)
                                    <option value="{{ $departement }}"
                                        {{ old('departement', $karyawanstaff->departement) === $departement ? 'selected' : '' }}>
                                        {{ $departement }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="jabatan" class="form-label">Jabatan</label>
                            <input id="jabatan" name="jabatan" class="form-control" value="{{ old('jabatan', $karyawanstaff->jabatan) }}" required>
                        </div>
                        <div class="col-md-3">
                            <label for="tmk" class="form-label">Tanggal mulai kerja</label>
                            <input id="tmk" type="date" name="tmk" class="form-control" value="{{ old('tmk', $karyawanstaff->tmk) }}" required>
                        </div>
                        <div class="col-md-3">
                            <label for="status" class="form-label">Status karyawan</label>
                            @php
                                $editableStatuses = match ($karyawanstaff->status) {
                                    'AKTIF' => ['AKTIF' => 'Aktif'],
                                    'OFFBOARDING' => ['OFFBOARDING' => 'Offboarding'],
                                    'ONBOARDING' => ['ONBOARDING' => 'Onboarding', 'TIDAK AKTIF' => 'Tidak aktif'],
                                    default => ['ONBOARDING' => 'Onboarding', 'AKTIF' => 'Aktif', 'TIDAK AKTIF' => 'Tidak aktif'],
                                };
                            @endphp
                            <select id="status" name="status" class="form-select" required>
                                @foreach ($editableStatuses as $value => $label)
                                    <option value="{{ $value }}" @selected(old('status', in_array($karyawanstaff->status, ['TIDAK AKTIF', 'TIDAKAKTIF'], true) ? 'TIDAK AKTIF' : $karyawanstaff->status) === $value)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @if ($karyawanstaff->status === 'AKTIF')
                                <div class="form-text">Gunakan Mulai Offboarding untuk mencatat proses pengunduran diri.</div>
                            @endif
                        </div>
                    </div>
                </div>
                </div>
            </section>

            <section class="accordion-item">
                <h2 class="accordion-header" id="heading-personal">
                    <button class="accordion-button {{ $openSection === 'personal' ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapse-personal" aria-expanded="{{ $openSection === 'personal' ? 'true' : 'false' }}" aria-controls="collapse-personal">
                        <span class="edit-section-icon"><i class="bx bx-id-card" aria-hidden="true"></i></span>
                        <span><span class="edit-section-title">Data personal</span><span class="edit-section-description">Identitas, kontak, rekening, dan kontak darurat</span></span>
                    </button>
                </h2>
                <div id="collapse-personal" class="accordion-collapse collapse {{ $openSection === 'personal' ? 'show' : '' }}" aria-labelledby="heading-personal"
                    data-bs-parent="#profileEditorAccordion">
                <div class="accordion-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <h3 class="personal-form-section-title">Identitas diri</h3>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="personal-name">Nama sesuai identitas</label>
                                    <input id="personal-name" class="form-control" value="{{ old('nama', $karyawanstaff->nama) }}" disabled>
                                    <div class="form-text">Ubah nama melalui bagian Data utama karyawan.</div>
                                </div>
                                @foreach ([
                                    'nik' => ['NIK', 'text'],
                                    'birth_place' => ['Tempat lahir', 'text'],
                                    'birth_date' => ['Tanggal lahir', 'date'],
                                    'gender' => ['Jenis kelamin', 'text'],
                                    'marital_status' => ['Status perkawinan', 'text'],
                                    'religion' => ['Agama', 'text'],
                                    'blood_type' => ['Golongan darah', 'text'],
                                ] as $key => [$label, $type])
                                    <div class="col-md-6">
                                        <label for="personal-{{ $key }}" class="form-label">{{ $label }}</label>
                                        <input id="personal-{{ $key }}" type="{{ $type }}" name="profile[personal][{{ $key }}]"
                                            class="form-control" value="{{ data_get($personalData, $key) }}">
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="col-12 personal-form-section">
                            <h3 class="personal-form-section-title">Kontak dan alamat</h3>
                            <div class="row g-3">
                                @foreach ([
                                    'phone' => ['Nomor telepon', 'tel'],
                                    'email' => ['Email pribadi', 'email'],
                                ] as $key => [$label, $type])
                                    <div class="col-md-6">
                                        <label for="personal-{{ $key }}" class="form-label">{{ $label }}</label>
                                        <input id="personal-{{ $key }}" type="{{ $type }}" name="profile[personal][{{ $key }}]"
                                            class="form-control" value="{{ data_get($personalData, $key) }}">
                                    </div>
                                @endforeach
                                <div class="col-12">
                                    <label for="personal-address" class="form-label">Alamat domisili</label>
                                    <textarea id="personal-address" name="profile[personal][address]" class="form-control" rows="2">{{ data_get($personalData, 'address') }}</textarea>
                                </div>
                                <div class="col-12">
                                    <label for="personal-ktp-address" class="form-label">Alamat KTP</label>
                                    <textarea id="personal-ktp-address" name="profile[personal][ktp_address]" class="form-control" rows="2">{{ data_get($personalData, 'ktp_address') }}</textarea>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 personal-form-section">
                            <h3 class="personal-form-section-title">Informasi rekening bank</h3>
                            <div class="row g-3">
                                @foreach ([
                                    'bank_name' => 'Nama bank',
                                    'bank_branch' => 'Cabang bank',
                                    'bank_account_number' => 'Nomor rekening',
                                    'bank_account_name' => 'Nama pemilik rekening',
                                ] as $key => $label)
                                    <div class="col-md-6">
                                        <label for="personal-{{ $key }}" class="form-label">{{ $label }}</label>
                                        <input id="personal-{{ $key }}" name="profile[personal][{{ $key }}]" class="form-control"
                                            value="{{ data_get($personalData, $key) }}">
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="col-12 personal-form-section">
                            <h3 class="personal-form-section-title">Pendidikan dan pengalaman</h3>
                            <div class="row g-3">
                                @foreach ([
                                    'education' => 'Pendidikan',
                                    'experience' => 'Pengalaman kerja',
                                    'additional_information' => 'Informasi tambahan',
                                ] as $key => $label)
                                    <div class="col-md-6">
                                        <label for="personal-{{ $key }}" class="form-label">{{ $label }}</label>
                                        <input id="personal-{{ $key }}" name="profile[personal][{{ $key }}]" class="form-control"
                                            value="{{ data_get($personalData, $key) }}">
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="col-12 personal-form-section">
                            <h3 class="personal-form-section-title">Kontak darurat</h3>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label for="emergency-name" class="form-label">Nama kontak darurat</label>
                                    <input id="emergency-name" name="profile[personal][emergency_name]" class="form-control"
                                        value="{{ data_get($personalData, 'emergency_name') }}">
                                </div>
                                <div class="col-md-4">
                                    <label for="emergency-relationship" class="form-label">Hubungan</label>
                                    <input id="emergency-relationship" name="profile[personal][emergency_relationship]" class="form-control"
                                        value="{{ data_get($personalData, 'emergency_relationship') }}">
                                </div>
                                <div class="col-md-4">
                                    <label for="emergency-phone" class="form-label">Telepon kontak darurat</label>
                                    <input id="emergency-phone" name="profile[personal][emergency_phone]" class="form-control"
                                        value="{{ data_get($personalData, 'emergency_phone') }}">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                </div>
            </section>




            @foreach (['facilities' => 'Fasilitas'] as $list => $title)
                @php $rows = data_get($profile, $list, [[]]); @endphp
                <section class="accordion-item" data-repeater="{{ $list }}">
                    <h2 class="accordion-header" id="heading-{{ $list }}">
                        <button class="accordion-button {{ $openSection === $list ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapse-{{ $list }}" aria-expanded="{{ $openSection === $list ? 'true' : 'false' }}" aria-controls="collapse-{{ $list }}">
                            <span class="edit-section-icon"><i class="bx bx-package" aria-hidden="true"></i></span>
                            <span><span class="edit-section-title">{{ $title }}</span><span class="edit-section-description">Perlengkapan yang diberikan kepada karyawan</span></span>
                        </button>
                    </h2>
                    <div id="collapse-{{ $list }}" class="accordion-collapse collapse {{ $openSection === $list ? 'show' : '' }}" aria-labelledby="heading-{{ $list }}"
                        data-bs-parent="#profileEditorAccordion">
                    <div class="accordion-body">
                        <div class="d-flex justify-content-end mb-3">
                            <button type="button" class="btn btn-sm btn-outline-primary" data-add-row="{{ $list }}">Tambah baris</button>
                        </div>
                        <div class="row g-2" data-rows="{{ $list }}" data-next-index="{{ count($rows) }}">
                            @foreach ($rows as $index => $row)
                                <div class="col-12 facility-entry" data-row>
                                    <div class="row g-2">
                                        @foreach ($repeaters[$list] as $field)
                                            @if ($field['type'] === 'hidden')
                                                <input type="hidden"
                                                    name="profile[{{ $list }}][{{ $index }}][{{ $field['key'] }}]"
                                                    value="{{ old('profile.'.$list.'.'.$index.'.'.$field['key'], data_get($row, $field['key'])) }}">
                                            @else
                                                <div class="col-md-{{ $field['key'] === 'catatan' ? '12' : '4' }}">
                                                    <label class="form-label">{{ $field['name'] }}</label>
                                                    @if ($field['type'] === 'select')
                                                        <select class="form-select"
                                                            name="profile[{{ $list }}][{{ $index }}][{{ $field['key'] }}]">
                                                            <option value="">Pilih asset</option>
                                                            @foreach ($assets as $asset)
                                                                <option value="{{ $asset->id }}"
                                                                    {{ (string) old('profile.'.$list.'.'.$index.'.'.$field['key'], data_get($row, $field['key'])) === (string) $asset->id ? 'selected' : '' }}>
                                                                    {{ $asset->name }} ({{ $asset->code }})
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    @else
                                                        <input type="{{ $field['type'] }}" class="form-control"
                                                            name="profile[{{ $list }}][{{ $index }}][{{ $field['key'] }}]"
                                                            value="{{ old('profile.'.$list.'.'.$index.'.'.$field['key'], data_get($row, $field['key'])) }}">
                                                    @endif
                                                </div>
                                            @endif
                                        @endforeach
                                        <div class="col-12 text-end">
                                            <button type="button" class="btn btn-sm btn-outline-danger" data-remove-row>Hapus baris</button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <template data-row-template="{{ $list }}">
                            <div class="col-12 facility-entry" data-row>
                                <div class="row g-2">
                                    @foreach ($repeaters[$list] as $field)
                                        @if ($field['type'] === 'hidden')
                                            <input type="hidden"
                                                name="profile[{{ $list }}][__INDEX__][{{ $field['key'] }}]">
                                        @else
                                            <div class="col-md-{{ $field['key'] === 'catatan' ? '12' : '4' }}">
                                                <label class="form-label">{{ $field['name'] }}</label>
                                                @if ($field['type'] === 'select')
                                                    <select class="form-select"
                                                        name="profile[{{ $list }}][__INDEX__][{{ $field['key'] }}]">
                                                        <option value="">Pilih asset</option>
                                                        @foreach ($assets as $asset)
                                                            <option value="{{ $asset->id }}">{{ $asset->name }} ({{ $asset->code }})</option>
                                                        @endforeach
                                                    </select>
                                                @else
                                                    <input type="{{ $field['type'] }}" class="form-control"
                                                        name="profile[{{ $list }}][__INDEX__][{{ $field['key'] }}]">
                                                @endif
                                            </div>
                                        @endif
                                    @endforeach
                                    <div class="col-12 text-end">
                                        <button type="button" class="btn btn-sm btn-outline-danger" data-remove-row>Hapus baris</button>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                    </div>
                </section>
            @endforeach

            </div>

            <div class="edit-actionbar d-flex justify-content-between align-items-center gap-2 mb-4">
                <span class="d-none d-sm-inline small text-muted"><i class="bx bx-info-circle me-1" aria-hidden="true"></i>Periksa kembali perubahan sebelum disimpan.</span>
                <div class="d-flex gap-2 ms-auto">
                    <a href="{{ route('staff.show', $karyawanstaff->id) }}" class="btn btn-label-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-check me-1" aria-hidden="true"></i>Simpan perubahan
                    </button>
                </div>
            </div>
        </form>
    </div>

    <script>
        document.querySelectorAll('[data-add-row]').forEach((button) => {
            button.addEventListener('click', () => {
                const list = button.dataset.addRow;
                const container = document.querySelector(`[data-rows="${list}"]`);
                const template = document.querySelector(`[data-row-template="${list}"]`);
                const index = Number(container.dataset.nextIndex);
                container.dataset.nextIndex = index + 1;
                const html = template.innerHTML.replace(/__INDEX__/g, index);
                container.insertAdjacentHTML('beforeend', html);
            });
        });

        document.addEventListener('click', (event) => {
            const button = event.target.closest('[data-remove-row]');
            if (button) {
                button.closest('[data-row]').remove();
            }
        });
    </script>
@endsection
