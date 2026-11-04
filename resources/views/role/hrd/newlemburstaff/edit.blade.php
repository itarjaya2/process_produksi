@extends('layouts.main')

@section('main-content')
    @php
        $statusLabels = [
            'Waiting' => 'Menunggu',
            'Waiting List' => 'Menunggu persetujuan',
            'Approve' => 'Disetujui',
            'Revisi' => 'Perlu revisi',
            'Declined' => 'Ditolak',
        ];
        $names = old('namakaryawan', json_decode($lembur->namakaryawan, true) ?: []);
        $npks = old('npk', json_decode($lembur->npk, true) ?: []);
        $positions = old('jabatan', json_decode($lembur->jabatan, true) ?: []);
        $departments = old('departement', json_decode($lembur->departement, true) ?: []);
        $starts = old('mulai', json_decode($lembur->mulai, true) ?: []);
        $rests = old('istirahat', json_decode($lembur->istirahat, true) ?: []);
        $ends = old('berakhir', json_decode($lembur->berakhir, true) ?: []);
        $jobs = old('pekerjaan', json_decode($lembur->pekerjaan, true) ?: []);
        $results = old('hasillembur', json_decode($lembur->hasillembur, true) ?: []);
        $units = old('unit', json_decode($lembur->unit, true) ?: []);
        $notes = old('keteranganpekerjaan', json_decode($lembur->keteranganpekerjaan, true) ?: []);
        $rowCount = max(1, is_array($names) ? count($names) : 1);
        $toInput = function ($value) {
            if (!$value) {
                return '';
            }

            try {
                return \Carbon\Carbon::parse($value)->format('Y-m-d\TH:i');
            } catch (\Throwable $e) {
                return '';
            }
        };

        // HRD bebas memilih tanggal; selain HRD minimal H-1 (kemarin).
        $isHrd = auth()->user() && strtoupper(trim((string) auth()->user()->departement)) === 'HRGA';
        // HRD melihat semua karyawan; user lain hanya melihat karyawan satu departemen.
        $employeeOptions = collect($karyawans ?? []);
        if (!$isHrd) {
            $userDepartment = trim((string) (auth()->user()->departement ?? ''));
            $employeeOptions = $employeeOptions->filter(fn ($employee) => $userDepartment !== ''
                && strcasecmp(trim((string) $employee->departement), $userDepartment) === 0);
        }
    @endphp

    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
            <div>
                <h4 class="fw-bold mb-1">Edit Lembur Staff</h4>
                <small class="text-muted">
                    Pengajuan #{{ $lembur->id }}
                    <span class="badge bg-label-secondary ms-1">
                        {{ $statusLabels[$lembur->status] ?? ($lembur->status ?: 'Belum ada status') }}
                    </span>
                </small>
            </div>
            <a href="{{ route('newlemburstaff.index') }}" class="btn btn-label-secondary">
                <i class="bx bx-arrow-back me-1" aria-hidden="true"></i>Kembali
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert lembur-flash-error" role="alert">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <i class="bx bx-error-circle" aria-hidden="true"></i>
                    <strong>Periksa kembali data</strong>
                </div>
                @foreach ($errors->all() as $error)
                    <div class="ps-4">{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="card lembur-form-card">
            <div class="card-body p-3">
                <form method="POST" action="{{ route('newlemburstaff.update', $lembur->id) }}" id="lemburFormElement" novalidate>
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="{{ old('status', $lembur->status ?? 'Waiting') }}">

                    <div class="lembur-info mb-4">
                        <div class="row g-2">
                            <div class="col-12 col-md-4 col-xl-4">
                                <label for="tgllembur" class="form-label">
                                    Tanggal Lembur <span class="text-danger">*</span>
                                </label>
                                <input id="tgllembur" type="date"
                                    class="form-control @error('tgllembur') is-invalid @enderror"
                                    value="{{ $lembur->tgllembur ? \Carbon\Carbon::parse($lembur->tgllembur)->format('Y-m-d') : '' }}"
                                    disabled>
                                <input type="hidden" name="tgllembur"
                                    value="{{ $lembur->tgllembur ? \Carbon\Carbon::parse($lembur->tgllembur)->format('Y-m-d') : '' }}">
                                @error('tgllembur')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Tanggal lembur tidak dapat diubah</div>
                            </div>
                            <div class="col-12 col-md-8 col-xl-6">
                                <label for="pemberiperintah" class="form-label">
                                    Pemberi Perintah <span class="text-danger">*</span>
                                </label>
                                <input id="pemberiperintah" type="text" name="pemberiperintah"
                                    class="form-control @error('pemberiperintah') is-invalid @enderror"
                                    value="{{ $lembur->pemberiperintah ?? '' }}" maxlength="255" readonly>
                                @error('pemberiperintah')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Pemberi perintah tidak dapat diubah</div>
                            </div>
                            <div class="col-12 col-xl-2 d-flex align-items-center pt-xl-4">
                                <div class="form-check">
                                    <input id="is_hari_besar" type="checkbox" name="is_hari_besar" value="1"
                                        class="form-check-input" @checked(old('is_hari_besar', $lembur->is_hari_besar))>
                                    <label class="form-check-label" for="is_hari_besar">Libur Hari Besar</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <datalist id="employee-options">
                        @foreach ($employeeOptions as $employee)
                            <option value="{{ $employee->nama }}"
                                label="NPK: {{ $employee->npk ?: 'Belum tersedia' }}"
                                data-npk="{{ $employee->npk }}"
                                data-departemen="{{ $employee->departement }}" data-jabatan="{{ $employee->jabatan }}"></option>
                        @endforeach
                    </datalist>
                    <datalist id="unit-options">
                        <option value="PCS"></option>
                        <option value="UNIT"></option>
                        <option value="SET"></option>
                        <option value="BOX"></option>
                        <option value="ROLL"></option>
                    </datalist>

                    <div id="employee-rows" class="d-flex flex-column gap-2">
                        @for ($index = 0; $index < $rowCount; $index++)
                            <div class="employee-row lembur-row {{ $index === 0 ? 'is-open' : '' }}">
                                <div class="lembur-row-head" data-toggle-row role="button" tabindex="0"
                                    aria-expanded="{{ $index === 0 ? 'true' : 'false' }}">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="lembur-step lm-step">{{ $index + 1 }}</span>
                                        <span class="row-title fw-semibold">Karyawan {{ $index + 1 }}</span>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="bx bx-chevron-down lembur-chevron" aria-hidden="true"></i>
                                        <button type="button" class="btn btn-sm btn-icon remove-row"
                                            aria-label="Hapus karyawan {{ $index + 1 }}" title="Hapus karyawan"
                                            {{ $rowCount === 1 ? 'hidden' : '' }}>
                                            <i class="bx bx-trash" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="lembur-row-body">
                                    <div class="row g-2">
                                        <div class="col-12 col-md-6 col-xl-2">
                                            <label for="nama-{{ $index }}" class="form-label">
                                                Nama Karyawan <span class="text-danger">*</span>
                                            </label>
                                        <input id="nama-{{ $index }}" type="text" name="namakaryawan[]"
                                            list="employee-options"
                                            class="form-control employee-name @error('namakaryawan.'.$index) is-invalid @enderror"
                                            value="{{ $names[$index] ?? '' }}" placeholder="Cari nama karyawan"
                                            autocomplete="off" required>
                                            @error('namakaryawan.'.$index)
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-6 col-md-3 col-xl-2">
                                            <label for="departement-{{ $index }}" class="form-label">Departemen</label>
                                            <input id="departement-{{ $index }}" type="text" name="departement[]"
                                                class="form-control employee-department lembur-readonly" data-auto="1"
                                                value="{{ $departments[$index] ?? '' }}" placeholder="Otomatis dari nama" readonly>
                                        </div>
                                        <div class="col-6 col-md-3 col-xl-2">
                                            <label for="jabatan-{{ $index }}" class="form-label">Jabatan</label>
                                            <input id="jabatan-{{ $index }}" type="text" name="jabatan[]"
                                                class="form-control employee-position lembur-readonly" data-auto="1"
                                                value="{{ $positions[$index] ?? '' }}" placeholder="Otomatis dari nama" readonly>
                                        </div>
                                        <div class="col-6 col-md-3 col-xl-2">
                                            <label for="npk-{{ $index }}" class="form-label">NPK</label>
                                            <input id="npk-{{ $index }}" type="text" name="npk[]"
                                                class="form-control employee-npk lembur-readonly @error('npk.'.$index) is-invalid @enderror"
                                                value="{{ $npks[$index] ?? '' }}" placeholder="Otomatis dari nama" readonly>
                                            @error('npk.'.$index)
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-6 col-md-3 col-xl-2">
                                            <label for="mulai-{{ $index }}" class="form-label">
                                                Mulai <span class="text-danger">*</span>
                                            </label>
                                            <input id="mulai-{{ $index }}" type="datetime-local" name="mulai[]"
                                                class="form-control employee-start @error('mulai.'.$index) is-invalid @enderror"
                                                value="{{ $toInput($starts[$index] ?? null) }}" required>
                                            @error('mulai.'.$index)
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-6 col-md-3 col-xl-2">
                                            <label for="berakhir-{{ $index }}" class="form-label">
                                                Berakhir <span class="text-danger">*</span>
                                            </label>
                                            <input id="berakhir-{{ $index }}" type="datetime-local" name="berakhir[]"
                                                class="form-control employee-end @error('berakhir.'.$index) is-invalid @enderror"
                                                value="{{ $toInput($ends[$index] ?? null) }}" required>
                                            @error('berakhir.'.$index)
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-6 col-md-3 col-xl-2">
                                            <label for="istirahat-{{ $index }}" class="form-label">Istirahat (menit)</label>
                                            <input id="istirahat-{{ $index }}" type="number" name="istirahat[]"
                                                class="form-control employee-break @error('istirahat.'.$index) is-invalid @enderror"
                                                min="0" max="1440" step="5" value="{{ $rests[$index] ?? 0 }}">
                                            @error('istirahat.'.$index)
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-6 col-md-3 col-xl-2">
                                            <span class="form-label">Total Jam</span>
                                            <div class="lembur-total-box" aria-live="polite">
                                                <i class="bx bx-time-five" aria-hidden="true"></i>
                                                <span data-total>00:00</span>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6 col-xl-2">
                                            <label for="pekerjaan-{{ $index }}" class="form-label">Pekerjaan</label>
                                            <input id="pekerjaan-{{ $index }}" type="text" name="pekerjaan[]"
                                                class="form-control" value="{{ $jobs[$index] ?? '' }}"
                                                placeholder="Contoh: Perbaikan mesin line 2">
                                        </div>
                                        <div class="col-12 col-md-6 col-xl-2">
                                            <label for="hasil-{{ $index }}" class="form-label">Hasil Lembur</label>
                                            <input id="hasil-{{ $index }}" type="text" name="hasillembur[]"
                                                class="form-control" value="{{ $results[$index] ?? '' }}"
                                                placeholder="Hasil yang dicapai">
                                        </div>
                                        <div class="col-12 col-md-4 col-xl-2">
                                            <label for="unit-{{ $index }}" class="form-label">Unit</label>
                                            <input id="unit-{{ $index }}" type="text" name="unit[]"
                                                list="unit-options" class="form-control" value="{{ $units[$index] ?? '' }}"
                                                placeholder="PCS">
                                        </div>
                                        <div class="col-12 col-md-8 col-xl-2">
                                            <label for="keterangan-{{ $index }}" class="form-label">Keterangan Pekerjaan</label>
                                            <textarea id="keterangan-{{ $index }}" name="keteranganpekerjaan[]" rows="2"
                                                class="form-control" placeholder="Catatan tambahan">{{ $notes[$index] ?? '' }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endfor
                    </div>
                    <button type="button" class="lembur-add-row" id="add-row">
                        <i class="bx bx-plus-circle" aria-hidden="true"></i>
                        Tambah Karyawan
                    </button>

                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <a href="{{ route('newlemburstaff.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary" id="submit-lembur">
                            <i class="bx bx-save me-1" aria-hidden="true"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        .lembur-form-card { border: 1px solid #e8e9ed; border-radius: 1rem; box-shadow: 0 2px 8px rgba(50, 50, 93, .04); }
        .lembur-form-card .form-label { font-size: 12px; font-weight: 600; color: #5d5f6e; margin-bottom: 4px; }
        .lembur-form-card .form-control, .lembur-form-card .form-select { border-radius: .6rem; }
        .lembur-form-card .form-control[readonly] { background-color: #f8f8fb; color: #5d5f6e; }
        .lembur-info { background: #f8f8fb; border: 1px solid #e9eaee; border-radius: .875rem; padding: .75rem; }
        .lembur-row { background: #fff; border: 1px solid #e8e9ed; border-radius: .875rem; padding: .75rem; box-shadow: 0 2px 8px rgba(50, 50, 93, .03); transition: border-color .15s ease, box-shadow .15s ease; }
        .lembur-row:hover { border-color: #d7dbf0; }
        .lembur-row:focus-within { border-color: #696cff; box-shadow: 0 0 0 3px rgba(105, 108, 255, .08); }
        .lembur-row-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding-bottom: .5rem; margin-bottom: .65rem; border-bottom: 1px dashed #e9eaee; cursor: pointer; user-select: none; }
        .lembur-chevron { color: #a1acb8; font-size: 1.1rem; transition: transform .2s ease; }
        .lembur-row.is-open .lembur-chevron { transform: rotate(180deg); }
        .lembur-row-body { display: none; }
        .lembur-row.is-open .lembur-row-body { display: block; }
        .lembur-step { display: inline-flex; align-items: center; justify-content: center; width: 24px; height: 24px; border-radius: .5rem; background: #f1f1ff; color: #696cff; font-size: .75rem; font-weight: 700; }
        .lembur-total-box { display: flex; align-items: center; gap: 8px; min-height: 38px; padding: .5rem .8rem; border: 1px solid #e8e9ed; border-radius: .6rem; background: #f8f8fb; color: #5d5fef; font-weight: 700; font-size: .875rem; font-variant-numeric: tabular-nums; }
        .lembur-total-box i { font-size: 1.05rem; }
        .lembur-row .remove-row { color: #c2414e; }
        .lembur-row .remove-row:hover { background: #fdecef; color: #c2414e; }
        .lembur-add-row { display: flex; align-items: center; justify-content: center; gap: 8px; width: 100%; margin-top: 1rem; padding: .65rem; border: 1px dashed #c8cde6; border-radius: .75rem; background: #fbfbff; color: #696cff; font-size: .875rem; font-weight: 600; transition: background-color .15s ease, border-color .15s ease; }
        .lembur-add-row:hover { background: #f1f1ff; border-color: #696cff; }
        .lembur-add-row i { font-size: 1.15rem; }
        .lembur-flash-error { border: 1px solid #f1d5d7; background: #fff7f7; color: #a9444d; }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const $ = (selector, root = document) => root.querySelector(selector);
            const $$ = (selector, root = document) => Array.from(root.querySelectorAll(selector));
            const rowsContainer = $('#employee-rows');
            const addRowButton = $('#add-row');
            const formElement = $('#lemburFormElement');
            const rows = () => (rowsContainer ? $$('.employee-row', rowsContainer) : []);

            function computeRow(row) {
                const start = $('.employee-start', row);
                const end = $('.employee-end', row);
                const rest = $('.employee-break', row);
                let minutes = 0;
                if (start && end && start.value && end.value) {
                    const diff = (new Date(end.value) - new Date(start.value)) / 60000;
                    const restMinutes = parseInt(rest && rest.value ? rest.value : 0, 10) || 0;
                    if (diff > 0) { minutes = Math.max(0, Math.round(diff) - restMinutes); }
                }
                const label = String(Math.floor(minutes / 60)).padStart(2, '0') + ':' +
                    String(minutes % 60).padStart(2, '0');
                $$('[data-total]', row).forEach((element) => { element.textContent = label; });
            }

            function updateRowTitle(row, number) {
                const title = $('.row-title', row);
                const name = $('.employee-name', row);
                if (title) { title.textContent = name && name.value.trim() ? name.value.trim() : 'Karyawan ' + number; }
            }

            function setRowOpen(row, open) {
                row.classList.toggle('is-open', open);
                const head = $('.lembur-row-head', row);
                if (head) { head.setAttribute('aria-expanded', open ? 'true' : 'false'); }
            }

            function reindexRows() {
                rows().forEach((row, index) => {
                    const number = index + 1;
                    const step = $('.lm-step', row);
                    const removeButton = $('.remove-row', row);
                    if (step) { step.textContent = number; }
                    updateRowTitle(row, number);
                    if (removeButton) {
                        removeButton.hidden = rows().length === 1;
                        removeButton.setAttribute('aria-label', 'Hapus karyawan ' + number);
                    }
                    $$('[id]', row).forEach((element) => {
                        element.id = element.id.replace(/-\d+$/, '') + '-' + index;
                    });
                    $$('label[for]', row).forEach((label) => {
                        label.setAttribute('for', label.getAttribute('for').replace(/-\d+$/, '') + '-' + index);
                    });
                });
            }

            function fillFromDirectory(input) {
                const row = input.closest('.employee-row');
                const list = document.getElementById('employee-options');
                if (!row || !list) { return; }
                const keyword = input.value.trim().toLowerCase();
                const match = Array.from(list.options)
                    .find((option) => option.value.trim().toLowerCase() === keyword);
                const npk = $('.employee-npk', row);
                if (!match) {
                    if (npk) { npk.value = ''; }
                    return;
                }
                const department = $('.employee-department', row);
                const position = $('.employee-position', row);
                if (npk) { npk.value = match.dataset.npk || ''; }
                if (department && (!department.value || department.dataset.auto === '1')) {
                    department.value = match.dataset.departemen || '';
                    department.dataset.auto = '1';
                }
                if (position && (!position.value || position.dataset.auto === '1')) {
                    position.value = match.dataset.jabatan || '';
                    position.dataset.auto = '1';
                }
            }

            if (rowsContainer) {
                rowsContainer.addEventListener('input', (event) => {
                    if (event.target.classList.contains('employee-name')) {
                        fillFromDirectory(event.target);
                        const row = event.target.closest('.employee-row');
                        if (row) { updateRowTitle(row, rows().indexOf(row) + 1); }
                    }
                });
                rowsContainer.addEventListener('change', (event) => {
                    if (event.target.matches('.employee-start, .employee-end, .employee-break')) {
                        computeRow(event.target.closest('.employee-row'));
                    }
                });
                rowsContainer.addEventListener('click', (event) => {
                    const removeButton = event.target.closest('.remove-row');
                    if (removeButton) {
                        if (rows().length === 1) { return; }
                        removeButton.closest('.employee-row').remove();
                        reindexRows();
                        return;
                    }
                    const toggle = event.target.closest('[data-toggle-row]');
                    if (toggle) {
                        const row = toggle.closest('.employee-row');
                        setRowOpen(row, !row.classList.contains('is-open'));
                    }
                });
                rowsContainer.addEventListener('keydown', (event) => {
                    if (!event.target.closest('[data-toggle-row]')) { return; }
                    if (event.key === 'Enter' || event.key === ' ') {
                        event.preventDefault();
                        const row = event.target.closest('.employee-row');
                        setRowOpen(row, !row.classList.contains('is-open'));
                    }
                });
            }

            if (addRowButton && rowsContainer) {
                addRowButton.addEventListener('click', () => {
                    const template = $('.employee-row', rowsContainer);
                    if (!template) { return; }
                    const clone = template.cloneNode(true);
                    $$('input, textarea', clone).forEach((field) => {
                        field.value = field.classList.contains('employee-break') ? 0 : '';
                        field.classList.remove('is-invalid');
                        delete field.dataset.auto;
                    });
                    $$('.invalid-feedback', clone).forEach((feedback) => feedback.remove());
                    $$('[data-total]', clone).forEach((element) => { element.textContent = '00:00'; });
                    const start = $('.employee-start', template)?.value || '';
                    const end = $('.employee-end', template)?.value || '';
                    const rest = $('.employee-break', template)?.value || 0;
                    $('.employee-start', clone).value = start;
                    $('.employee-end', clone).value = end;
                    $('.employee-break', clone).value = rest;
                    rows().forEach((row) => setRowOpen(row, false));
                    setRowOpen(clone, true);
                    rowsContainer.appendChild(clone);
                    reindexRows();
                    computeRow(clone);
                    $('.employee-name', clone).focus();
                });
            }

            if (formElement) {
                formElement.addEventListener('submit', () => {
                    const submitButton = $('#submit-lembur');
                    if (!submitButton) { return; }
                    submitButton.disabled = true;
                    submitButton.innerHTML =
                        '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Menyimpan...';
                });
            }
            reindexRows();
            rows().forEach(computeRow);
        });
    </script>
@endsection
