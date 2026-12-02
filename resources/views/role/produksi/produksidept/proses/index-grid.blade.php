@extends('layouts.main')

@php
    if (!function_exists('_prosesLabel')) {
        function _prosesLabel($namaProses)
        {
            $p = strtolower(trim((string) $namaProses));
            $map = [
                'lem' => 'GLUED',
                'lem setengah jadi' => 'HALF GLUE',
                'sortir lem' => 'SORTIR GLUE',
            ];
            return $map[$p] ?? $namaProses;
        }
    }
@endphp

@section('main-content')
<div class="container-xxl flex-grow-1 container-p-y produksi-modern">

    {{-- Page Header --}}
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4 ppx-header">
        <div>
            <h4 class="fw-bold mb-1">Proses Produksi</h4>
            <p class="text-muted mb-0 small">Semua baris ditampilkan sekaligus (scroll) &amp; tetap bisa diedit</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('spreadsheet.index') }}" class="btn btn-sm btn-primary d-flex align-items-center gap-1 shadow-sm">
                <i class="bx bx-plus fs-5"></i> Add Data
            </a>
            <a href="{{ route('activity-logs.index') }}" class="btn btn-sm btn-outline-primary d-flex align-items-center gap-1">
                <i class="bx bx-history fs-5"></i> Activity Log
            </a>
            <a href="{{ route('export.production-mutasi') }}" class="btn btn-sm btn-outline-warning d-flex align-items-center gap-1">
                <i class="bx bx-download fs-5"></i> Export Mutation
            </a>
            <a href="{{ route('export.production-summary') }}" class="btn btn-sm btn-outline-warning d-flex align-items-center gap-1">
                <i class="bx bx-download fs-5"></i> Export Summary
            </a>
            <a href="{{ route('export.production-array') }}" class="btn btn-sm btn-outline-warning d-flex align-items-center gap-1">
                <i class="bx bx-download fs-5"></i> Export Spreadsheet
            </a>
            <a href="{{ route('export.production-filter', request()->query()) }}" class="btn btn-sm btn-outline-warning d-flex align-items-center gap-1">
                <i class="bx bx-download fs-5"></i> Export Filter
            </a>
        </div>
    </div>

    {{-- Flash Messages --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible d-flex align-items-center gap-2 mb-4 ppx-alert" role="alert">
            <i class="bx bx-check-circle fs-5"></i>
            <span>{{ session('success') }}</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible d-flex align-items-center gap-2 mb-4 ppx-alert" role="alert">
            <i class="bx bx-error-circle fs-5"></i>
            <span>{{ session('error') }}</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Filter Card --}}
    <div class="card mb-4 border-0 ppx-card ppx-filter-card">
        <div class="card-header bg-transparent d-flex align-items-center justify-content-between ppx-filter-header"
            data-bs-toggle="collapse" data-bs-target="#ppxFilterBody" role="button" aria-expanded="true" aria-controls="ppxFilterBody">
            <div class="d-flex align-items-center gap-2">
                <span class="ppx-icon-badge"><i class="bx bx-slider-alt"></i></span>
                <span class="fw-semibold">Filter Data</span>
                @if (request()->filled('job') || request()->filled('designno') || request()->filled('product') ||
                        request()->filled('proses') || request()->filled('mesin') || request()->filled('shift') ||
                        request()->filled('start_date') || request()->filled('end_date'))
                    <span class="badge ppx-badge-count">Aktif</span>
                @endif
            </div>
            <i class="bx bx-chevron-down ppx-collapse-caret"></i>
        </div>

        <div class="collapse show" id="ppxFilterBody">
            <div class="card-body pt-4 pb-4">
                <form action="{{ route('proses-produksi.grid') }}" method="GET">
                    <div class="row g-3">
                        <div class="col">
                            <label class="ppx-field-label"><i class="bx bx-briefcase"></i>Job</label>
                            <div class="position-relative">
                                <div id="jobSearchWrapper" class="ppx-chip-input">
                                    <div id="scrollableContainer" class="ppx-chip-scroll">
                                        <div id="selectedJobsContainer" class="ppx-chip-list"></div>
                                        <input type="text" id="searchJob" class="ppx-chip-native-input" placeholder="No Job" autocomplete="off">
                                    </div>
                                </div>
                                <input type="hidden" id="searchJobsHidden" name="job" value="{{ request('job') }}">
                                <div id="jobSuggestions" class="list-group ppx-suggestions position-absolute w-100 d-none"></div>
                            </div>
                        </div>

                        <div class="col">
                            <label class="ppx-field-label"><i class="bx bx-barcode"></i>Docket</label>
                            <div class="position-relative">
                                <div id="docketSearchWrapper" class="ppx-chip-input">
                                    <div id="docketScrollableContainer" class="ppx-chip-scroll">
                                        <div id="selectedDocketsContainer" class="ppx-chip-list"></div>
                                        <input type="text" id="searchDocket" class="ppx-chip-native-input" placeholder="Docket" autocomplete="off">
                                    </div>
                                </div>
                                <input type="hidden" id="searchDocketsHidden" name="designno" value="{{ request('designno') }}">
                                <div id="docketSuggestions" class="list-group ppx-suggestions position-absolute w-100 d-none"></div>
                            </div>
                        </div>

                        <div class="col">
                            <label class="ppx-field-label"><i class="bx bx-box"></i>Produk</label>
                            <div class="position-relative">
                                <div id="productSearchWrapper" class="ppx-chip-input">
                                    <div id="productScrollableContainer" class="ppx-chip-scroll">
                                        <div id="selectedProductsContainer" class="ppx-chip-list"></div>
                                        <input type="text" id="searchProduct" class="ppx-chip-native-input" placeholder="Produk" autocomplete="off">
                                    </div>
                                </div>
                                <input type="hidden" id="searchProductsHidden" name="product" value="{{ request('product') }}">
                                <div id="productSuggestions" class="list-group ppx-suggestions position-absolute w-100 d-none"></div>
                            </div>
                        </div>

                        <div class="col">
                            <label class="ppx-field-label"><i class="bx bx-cog"></i>Proses</label>
                            <select name="proses" class="form-select ppx-input">
                                <option value="">Semua Proses</option>
                                @foreach ($daftarProses as $prosesName)
                                    <option value="{{ $prosesName }}" {{ request('proses') == $prosesName ? 'selected' : '' }}>
                                        {{ _prosesLabel($prosesName) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col">
                            <label class="ppx-field-label"><i class="bx bx-chip"></i>Mesin</label>
                            <select name="mesin" class="form-select ppx-input">
                                <option value="">Semua Mesin</option>
                                @foreach ($daftarMesin as $mesinName)
                                    <option value="{{ $mesinName }}" {{ request('mesin') == $mesinName ? 'selected' : '' }}>
                                        {{ $mesinName }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col">
                            <label class="ppx-field-label"><i class="bx bx-time"></i>Shift</label>
                            <select name="shift" class="form-select ppx-input">
                                <option value="">Semua Shift</option>
                                @foreach ($daftarShift as $shiftName)
                                    <option value="{{ $shiftName }}" {{ request('shift') == $shiftName ? 'selected' : '' }}>
                                        {{ $shiftName }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col">
                            <label class="ppx-field-label"><i class="bx bx-calendar"></i>Rentang Tanggal</label>
                            <div class="ppx-date-range">
                                <input type="date" name="start_date" value="{{ request('start_date') }}" class="form-control ppx-input">
                                <span class="ppx-date-sep">s/d</span>
                                <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-control ppx-input">
                            </div>
                        </div>

                        <div class="col d-flex align-items-end">
                            <button type="submit" class="btn btn-primary ppx-btn-apply">
                                <i class="bx bx-filter-alt me-1"></i>Filter
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- filter active --}}
    @php
        $activeFilters = [];
        if (request()->filled('job')) { $activeFilters['Job'] = request('job'); }
        if (request()->filled('designno')) { $activeFilters['Docket'] = request('designno'); }
        if (request()->filled('product')) { $activeFilters['Product'] = request('product'); }
        if (request()->filled('proses')) { $activeFilters['Proses'] = _prosesLabel(request('proses')); }
        if (request()->filled('mesin')) { $activeFilters['Mesin'] = request('mesin'); }
        if (request()->filled('shift')) { $activeFilters['Shift'] = request('shift'); }
        if (request()->filled('start_date') || request()->filled('end_date')) {
            $dateStr = '';
            $dateStr .= request()->filled('start_date') ? \Carbon\Carbon::parse(request('start_date'))->format('d-m-Y') : 'Awal';
            $dateStr .= ' s/d ';
            $dateStr .= request()->filled('end_date') ? \Carbon\Carbon::parse(request('end_date'))->format('d-m-Y') : 'Akhir';
            $activeFilters['Tanggal'] = $dateStr;
        }
    @endphp
    @if (count($activeFilters) > 0)
        <div class="ppx-active-filters mb-4 d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <span class="text-muted small fw-semibold"><i class="bx bx-info-circle me-1"></i>Filter Aktif:</span>
                @foreach ($activeFilters as $key => $val)
                    <span class="ppx-chip-filter"><strong>{{ $key }}</strong><span class="ppx-chip-filter-val">{{ $val }}</span></span>
                @endforeach
            </div>
            <a href="{{ route('proses-produksi.grid') }}" class="btn btn-sm ppx-btn-clear d-flex align-items-center gap-1">
                <i class="bx bx-trash-alt"></i> Bersihkan Semua
            </a>
        </div>
    @endif

    {{-- Main Table Card --}}
    <div class="card mb-4 border-0 ppx-card" id="mainTableCard">
        <div class="card-body p-0">
            <div class="xls-wrap" id="xlsWrap">
                <div class="xls-loading" id="xlsLoading" style="display:flex">
                    <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>
                    <small class="text-muted">Memuat data...</small>
                </div>
                <div class="xls-scroll" id="xlsScroll">
                    <table class="table mb-0 xls" id="tblProduksi">
                        <thead>
                            <tr class="xls-labels">
                                <th class="xls-rownum xls-corner" data-sort="job">Job <i class="bx bx-chevron-down sort-icon" data-sort-icon="job"></i></th>
                                <th class="xls-freeze-product" data-sort="product">Produk <i class="bx bx-chevron-down sort-icon" data-sort-icon="product"></i></th>
                                <th data-sort="docket">Docket <i class="bx bx-chevron-down sort-icon" data-sort-icon="docket"></i></th>
                                <th data-sort="proses">Proses <i class="bx bx-chevron-down sort-icon" data-sort-icon="proses"></i></th>
                                <th class="text-center">Qty Order</th>
                                <th data-sort="mesin">Mesin <i class="bx bx-chevron-down sort-icon" data-sort-icon="mesin"></i></th>
                                <th class="text-center">Shift</th>
                                <th class="text-center" data-sort="operator">Operator <i class="bx bx-chevron-down sort-icon" data-sort-icon="operator"></i></th>
                                <th data-sort="tanggal">Tanggal <i class="bx bx-chevron-down sort-icon" data-sort-icon="tanggal"></i></th>
                                <th class="text-center">Set</th>
                                <th class="text-center">Run</th>
                                <th class="text-center">Finish</th>
                                <th class="text-center">Upspk</th>
                                <th class="text-center">Input</th>
                                <th class="text-center">Jtdrik</th>
                                <th class="text-center">Jtpcs</th>
                                <th class="text-center">OutPCS</th>
                                <th class="text-center">OutDrik</th>
                                <th class="text-center">Created</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="xlsBody">
                            {{-- diisi lewat JS (virtual scroll) --}}
                        </tbody>
                        <tfoot>
                            <tr>
                                <td class="rownum" colspan="13" style="text-align:center">GRAND TOTAL</td>
                                <td class="text-center" id="totInput">0</td>
                                <td class="text-center" id="totJtdrik">0</td>
                                <td class="text-center" id="totJtpcs">0</td>
                                <td class="text-center" id="totOutpcs">0</td>
                                <td class="text-center" id="totOutdrik">0</td>
                                <td colspan="2"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="xls-footer d-flex align-items-center justify-content-between">
                <span id="xlsRowCount">Menampilkan 0 baris</span>
                <span class="text-muted">Klik 2x pada sel untuk edit &middot; Grand Total mengikuti seluruh baris hasil filter</span>
            </div>
        </div>
    </div>

    <datalist id="datalistMesinInline">
        <option value="CX"></option>
        <option value="SM-03"></option>
        <option value="SAKURAI"></option>
        <option value="KOMORI"></option>
        <option value="LAMINATING"></option>
        <option value="LAMINASI"></option>
        <option value="WATERBASE"></option>
        <option value="HOCK"></option>
        <option value="HMC-01"></option>
        <option value="HMC-02"></option>
        <option value="HMC-03"></option>
        <option value="HMC-04"></option>
        <option value="LABEL"></option>
        <option value="MANUAL SONGSONG"></option>
        <option value="MANUAL MONDO"></option>
        <option value="LEM AB"></option>
        <option value="LEM G2"></option>
        <option value="LEM G3"></option>
        <option value="LEM G4"></option>
        <option value="CUTTING"></option>
        <option value="MESIN PRETEL"></option>
        <option value="MANUAL PRETEL"></option>
        <option value="POLAR 115"></option>
        <option value="POLAR 137"></option>
        <option value="DIECUT MANUAL"></option>
        <option value="KAWAL BORONGAN"></option>
        <option value="SORTIR TURUN PALET"></option>
    </datalist>

    <!-- Toast container for notifications -->
    <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 99999 !important; margin-top: 60px;">
        <div id="liveToast" class="toast align-items-center text-white border-0 ppx-toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body" id="toastMessage"></div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>

    {{-- Modal Detail --}}
    <div class="modal fade ppx-modal" id="modalDetail" tabindex="-1" aria-labelledby="modalDetailLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title d-flex align-items-center gap-3" id="modalDetailLabel">
                        <span class="ppx-icon-badge"><i class="bx bx-layer"></i></span>
                        Detail Proses Produksi
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="modalBody"></div>
            </div>
        </div>
    </div>
    {{-- Modal Rincian JT --}}
    <div class="modal fade ppx-modal" id="modalJt" tabindex="-1" aria-labelledby="modalJtLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title d-flex align-items-center gap-3" id="modalJtLabel">
                        <span class="ppx-icon-badge"><i class="bx bx-error-circle"></i></span>
                        Rincian JT
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="modalJtBody"></div>
            </div>
        </div>
    </div>
    {{-- Modal Activity Log --}}
    <div class="modal fade" id="modalActivityLog" tabindex="-1" aria-labelledby="modalActivityLogLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title d-flex align-items-center gap-3 mb-4" id="modalActivityLogLabel">
                        <i class="bx bx-history text-warning fs-4"></i>
                        <span>Riwayat Perubahan</span>
                        <span class="badge bg-label-warning" id="alBadgeCount" style="font-size:.68rem; border-radius:8px">&ndash;</span>
                        <span class="text-muted fw-normal" id="alSubtitle" style="font-size: .8rem;">&ndash;</span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0" id="alModalBody">
                    <div class="d-flex align-items-center justify-content-center py-5 text-muted">
                        <div class="spinner-border spinner-border-sm me-2" role="status"></div>
                        <small>Memuat riwayat log&hellip;</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- css --}}
    <style>
        .produksi-modern {
            --ppx-primary: #696cff;
            --ppx-primary-rgb: 105, 108, 255;
            --ppx-primary-dark: #5f61e6;
            --ppx-ink: #2b2c40;
            --ppx-muted: #8a8d99;
            --ppx-border: #e7e7f0;
            --ppx-surface: #ffffff;
            --ppx-surface-soft: #f8f8fc;
            --ppx-radius-lg: 16px;
            --ppx-radius-md: 12px;
            --ppx-radius-sm: 8px;
            --ppx-shadow-sm: 0 1px 2px rgba(43, 44, 64, 0.04), 0 1px 1px rgba(43, 44, 64, 0.03);
            --ppx-shadow-md: 0 10px 30px -12px rgba(43, 44, 64, 0.16);
            color: var(--ppx-ink);
        }
        .produksi-modern .ppx-card { border-radius: var(--ppx-radius-lg); box-shadow: var(--ppx-shadow-sm); background: var(--ppx-surface); }
        .produksi-modern .ppx-alert { border-radius: var(--ppx-radius-md); border: none; box-shadow: var(--ppx-shadow-sm); }
        .produksi-modern .ppx-icon-badge { width: 34px; height: 34px; border-radius: 10px; display: inline-flex; align-items: center;
            justify-content: center; background: linear-gradient(135deg, rgba(var(--ppx-primary-rgb), .16), rgba(var(--ppx-primary-rgb), .06));
            color: var(--ppx-primary); font-size: 1.05rem; flex-shrink: 0; }
        .produksi-modern .ppx-filter-card { overflow: visible; }
        .produksi-modern .ppx-filter-header { padding: 1rem 1.25rem; cursor: pointer; border-bottom: 1px solid var(--ppx-border); user-select: none; }
        .produksi-modern .ppx-badge-count { background: rgba(var(--ppx-primary-rgb), .12); color: var(--ppx-primary-dark); font-weight: 600;
            font-size: .68rem; padding: .3em .6em; border-radius: 20px; }
        .produksi-modern .ppx-collapse-caret { transition: transform .25s ease; color: var(--ppx-muted); font-size: 1.2rem; }
        .produksi-modern .ppx-filter-header[aria-expanded="false"] .ppx-collapse-caret { transform: rotate(-90deg); }
        .produksi-modern .ppx-field-label { display: flex; align-items: center; gap: .35rem; font-size: .68rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: .05em; color: var(--ppx-muted); margin-bottom: .4rem; }
        .produksi-modern .ppx-field-label i { font-size: .95rem; color: var(--ppx-primary); }
        .produksi-modern .ppx-input { border: 1px solid var(--ppx-border); border-radius: var(--ppx-radius-sm); font-size: .82rem;
            padding: .5rem .7rem; height: 38px; transition: border-color .15s ease, box-shadow .15s ease; }
        .produksi-modern .ppx-input:focus { border-color: var(--ppx-primary); box-shadow: 0 0 0 3px rgba(var(--ppx-primary-rgb), .12); }
        .produksi-modern .ppx-date-range { display: flex; align-items: center; gap: .5rem; }
        .produksi-modern .ppx-date-sep { font-size: .72rem; color: var(--ppx-muted); font-weight: 600; }
        .produksi-modern .ppx-btn-apply { border-radius: var(--ppx-radius-sm); font-size: .82rem; font-weight: 600; height: 38px;
            padding-inline: 1.1rem; box-shadow: 0 6px 16px -6px rgba(var(--ppx-primary-rgb), .55); }
        .produksi-modern .ppx-chip-input { display: flex; align-items: center; border: 1px solid var(--ppx-border); border-radius: var(--ppx-radius-sm);
            background: var(--ppx-surface); height: 38px; padding-inline: .55rem; transition: border-color .15s ease, box-shadow .15s ease; }
        .produksi-modern .ppx-chip-input:focus-within { border-color: var(--ppx-primary); box-shadow: 0 0 0 3px rgba(var(--ppx-primary-rgb), .12); }
        .produksi-modern .ppx-chip-scroll { display: flex; align-items: center; flex: 1 1 auto; overflow-x: auto; scrollbar-width: none;
            white-space: nowrap; height: 100%; }
        .produksi-modern .ppx-chip-scroll::-webkit-scrollbar, .produksi-modern #scrollableContainer::-webkit-scrollbar { display: none; }
        .produksi-modern .ppx-chip-list { display: flex; align-items: center; gap: .3rem; flex-shrink: 0; }
        .produksi-modern .ppx-chip-native-input { border: none; outline: none; background: transparent; font-size: .8rem; flex: 1 1 auto;
            min-width: 40px; padding-left: .3rem; }
        .produksi-modern .job-badge, .produksi-modern .docket-badge, .produksi-modern .product-badge, .produksi-modern .operator-badge {
            background: rgba(var(--ppx-primary-rgb), .1) !important; color: var(--ppx-primary-dark) !important; font-size: .7rem !important; border-radius: 20px !important; }
        .produksi-modern .ppx-suggestions { position: absolute; left: 0; top: calc(100% + 4px); width: 100%; z-index: 1055; max-height: 200px;
            overflow-y: auto; border-radius: var(--ppx-radius-sm); border: 1px solid var(--ppx-border); box-shadow: var(--ppx-shadow-md); background: #fff; }
        .produksi-modern .ppx-active-filters { background: var(--ppx-surface); border: 1px solid var(--ppx-border); border-radius: var(--ppx-radius-md); padding: .65rem .9rem; }
        .produksi-modern .ppx-chip-filter { display: inline-flex; align-items: center; gap: .35rem; font-size: .72rem; font-weight: 600;
            padding: .32rem .6rem; border-radius: 20px; background: rgba(var(--ppx-primary-rgb), .08); color: var(--ppx-primary-dark); }
        .produksi-modern .ppx-chip-filter-val { font-weight: 500; color: var(--ppx-ink); }
        .produksi-modern .ppx-btn-clear { border-radius: 20px; border: 1px solid #f3d3d6; color: #d9455f; background: #fdf3f4; font-weight: 600; font-size: .74rem; }
        .produksi-modern .ppx-btn-clear:hover { background: #fbe6e8; }
        .produksi-modern .ppx-toast { border-radius: var(--ppx-radius-md); }
        .ppx-modal .modal-content { border-radius: var(--ppx-radius-lg); border: none; box-shadow: var(--ppx-shadow-md); }
        .ppx-modal .ppx-detail-card { border-radius: var(--ppx-radius-md); border: 1px solid var(--ppx-border) !important; background: var(--ppx-surface-soft); }
        .produksi-modern .ppx-toggle-text { cursor: pointer; }
        .produksi-modern .ppx-toggle-text:hover { color: var(--ppx-primary-dark); }
        .produksi-modern .ppx-link { color: var(--ppx-primary-dark); }

        /* ================= EXCEL GRID (compact, sama kepadatannya dgn grid Inventory Summary) ================= */
        .xls-wrap { border: 1px solid #d7dbe0; border-radius: 10px 10px 0 0; position: relative; }
        .xls-scroll { overflow: auto; max-height: 68vh; }
        table.xls { border-collapse: separate; border-spacing: 0; width: 100%; background: #fff;
            font-size: 12px; font-family: ui-monospace, 'Consolas', 'SFMono-Regular', monospace; color: #2d2b3d; table-layout: auto; }
        table.xls th, table.xls td { border-right: 1px solid #eceef1; border-bottom: 1px solid #eceef1;
            padding: 4px 8px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        table.xls thead tr.xls-labels th { position: sticky; top: 0; z-index: 3; background: #eef0f2; color: #3a3a3a;
            font-weight: 700; font-size: 10.5px; text-align: left; padding: 7px 8px; text-transform: uppercase; letter-spacing: .3px;
            font-family: -apple-system, 'Segoe UI', sans-serif; cursor: default; }
        table.xls thead tr.xls-labels th.text-center { text-align: center; }
        table.xls thead tr.xls-labels th[data-sort] { cursor: pointer; user-select: none; }
        table.xls thead tr.xls-labels th[data-sort]:hover { background: #e4e7ea; }
        .sort-icon { font-size: 13px; color: #b9bec4; vertical-align: middle; }
        .sort-icon.active-asc { color: var(--ppx-primary); transform: rotate(180deg); display: inline-block; }
        .sort-icon.active-desc { color: var(--ppx-primary); }
        .xls-rownum { position: sticky; left: 0; z-index: 2; background: #f6f7f8; color: #9aa0a8; text-align: center;
            font-size: 10.5px; font-weight: 600; }
        table.xls thead tr.xls-labels th.xls-corner { position: sticky; left: 0; top: 0; z-index: 4; background: #eef0f2; }

        /* Freeze 2 kolom tambahan: Job & Produk. Offset kiri dihitung
           statis dari lebar colgroup (# = 34px, Job = 90px) — aman karena
           table pakai table-layout:fixed jadi lebar kolom tidak berubah
           mengikuti isi baris. Kalau lebar kolom # atau Job diubah di
           colgroup, angka `left` di sini WAJIB ikut disesuaikan. */
        .xls-freeze-job, .xls-freeze-product { position: sticky; z-index: 2; background: #fff; }
        .xls-freeze-job { left: 34px; }
        .xls-freeze-product { left: 4px; box-shadow: 2px 0 5px -2px rgba(0,0,0,.12); }
        table.xls tbody td.xls-freeze-job,
        table.xls tbody td.xls-freeze-product {left: 50px; background-color: #fbfbfd; }
        table.xls tbody tr:hover td.xls-freeze-job,
        table.xls tbody tr:hover td.xls-freeze-product { background-color: #f2effc !important; }
        table.xls thead tr.xls-labels th.xls-freeze-job,
        table.xls thead tr.xls-labels th.xls-freeze-product { position: sticky; z-index: 4; background: #eef0f2; }
        table.xls thead tr.xls-labels th.xls-freeze-job { left: 10px; }
        table.xls thead tr.xls-labels th.xls-freeze-product { left:50px ; box-shadow: 2px 0 5px -2px rgba(0,0,0,.12); }
        table.xls tbody tr td { background-color: #fbfbfd; }
        table.xls tbody tr td.xls-rownum { background-color: #f3f4f5; }
        table.xls tbody tr:hover td { background-color: #f2effc !important; }
        table.xls tbody tr:hover td.xls-rownum { background-color: #e4defa !important; }
        table.xls tbody tr.xls-row { height: 34px; }
        table.xls tbody tr.xls-row td { vertical-align: middle; overflow: hidden; }
        tr.xls-spacer td { padding: 0 !important; border: none !important; }
        table.xls tfoot td { z-index: 9999; position: sticky; bottom: 0; background: #eef0f2; font-weight: 700; border-top: 2px solid #cfd2d6;
            font-family: -apple-system, 'Segoe UI', sans-serif; font-size: 11px; text-align: center; }
        .xls-loading { position: absolute; inset: 0; background: rgba(255,255,255,.7); align-items: center; justify-content: center; z-index: 10000; }
        .xls-footer { padding: 8px 16px; font-size: 11.5px; color: #757575; border-top: 1px solid #eceef1; background: #fafafa; border-radius: 0 0 10px 10px; }

        .ppx-badge-proses { border-radius: 6px; font-size: 9.5px; font-weight: 700; padding: 2px 7px; white-space: nowrap; }

        /* Sel yang bisa di-double-click untuk edit inline — style dipertahankan sama seperti tampilan lama */
        .inline-edit-cell { cursor: pointer; display: inline-block; min-width: 30px; border-bottom: 1px dashed rgba(var(--ppx-primary-rgb), .5);
            padding: 1px 4px; border-radius: 4px; transition: all .15s ease; }
        .inline-edit-cell:hover { color: var(--ppx-primary-dark); border-bottom-style: solid; background-color: rgba(var(--ppx-primary-rgb), .08); }
        .inline-edit-cell[data-editable="0"] { cursor: not-allowed; color: #b7b9c4; border-bottom: none; }
        .inline-edit-input { min-width: 70px; max-width: 100px; font-size: 11px !important; padding: 1px 4px !important; height: 22px !important; }

        @media (max-width: 767.98px) { .produksi-modern .ppx-header { align-items: flex-start; } }
    </style>

    {{-- js --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        // ============================================================
        // Formatter helpers — disalin verbatim dari tampilan lama supaya
        // format tanggal/jam/label proses persis sama.
        // ============================================================
        function formatTanggalOnly(val) {
            if (!val || val === '-') return '-';
            const d = new Date(val);
            if (isNaN(d.getTime())) return val;
            const months = ['JAN', 'FEB', 'MAR', 'APR', 'MEI', 'JUN', 'JUL', 'AGU', 'SEP', 'OKT', 'NOV', 'DES'];
            const dd = String(d.getDate()).padStart(2, '0');
            const mm = months[d.getMonth()];
            const yy = String(d.getFullYear()).slice(-2);
            return `${dd} ${mm} ${yy}`;
        }

        function formatTimeOnly(val) {
            if (!val || val === '-') return '-';
            const s = String(val).trim().replace('T', ' ');
            const d = new Date(s.includes(' ') ? s : '1970-01-01 ' + s);
            if (isNaN(d.getTime())) return val;
            const hh = String(d.getHours()).padStart(2, '0');
            const mi = String(d.getMinutes()).padStart(2, '0');
            return `${hh}:${mi}`;
        }

        function formatProsesLabel(val) {
            if (!val || val === '-') return '-';
            const p = String(val).trim().toLowerCase();
            const map = { 'lem': 'GLUED', 'lem setengah jadi': 'HALF GLUE', 'sortir lem': 'SORTIR GLUE' };
            return map[p] || val;
        }

        function formatDateTime(val) {
            if (!val || val === '-') return '-';
            const s = String(val).trim().replace('T', ' ');
            const d = new Date(s.includes(' ') ? s : '1970-01-01 ' + s);
            if (isNaN(d.getTime())) return val;
            if (!s.includes('-') && !s.includes('/')) {
                return String(d.getHours()).padStart(2, '0') + ':' + String(d.getMinutes()).padStart(2, '0');
            }
            const dd = String(d.getDate()).padStart(2, '0');
            const mm = String(d.getMonth() + 1).padStart(2, '0');
            const yy = String(d.getFullYear()).slice(-2);
            const hh = String(d.getHours()).padStart(2, '0');
            const mi = String(d.getMinutes()).padStart(2, '0');
            return `${dd}-${mm}-${yy} ${hh}:${mi}`;
        }

        function formatCreatedAt(val) {
            if (!val) return '-';
            const s = String(val).trim().replace('T', ' ');
            const d = new Date(s);
            if (isNaN(d.getTime())) return val;
            const months = ['JAN', 'FEB', 'MAR', 'APR', 'MEI', 'JUN', 'JUL', 'AGU', 'SEP', 'OKT', 'NOV', 'DES'];
            const dd = String(d.getDate()).padStart(2, '0');
            const mm = months[d.getMonth()];
            const yy = String(d.getFullYear()).slice(-2);
            const hh = String(d.getHours()).padStart(2, '0');
            const mi = String(d.getMinutes()).padStart(2, '0');
            return `${dd} ${mm} ${yy} ${hh}:${mi}`;
        }

        function toDatetimeLocalVal(val) {
            if (!val || val === '-') return '';
            const s = String(val).trim();
            if (s.match(/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}/)) return s.substring(0, 16);
            if (s.match(/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}/)) return s.replace(' ', 'T').substring(0, 16);
            const today = new Date().toISOString().substring(0, 10);
            const parts = s.split(':');
            const timeStr = parts.length >= 2 ? parts[0].padStart(2, '0') + ':' + parts[1].padStart(2, '0') : '00:00';
            return today + 'T' + timeStr;
        }

        function escapeHtml(v) {
            return (v ?? '').toString().replace(/[&<>"']/g, function (c) {
                return { '&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;', "'":'&#039;' }[c];
            });
        }

        function showToast(message, type = 'success') {
            const toastEl = document.getElementById('liveToast');
            const toastBody = document.getElementById('toastMessage');
            toastEl.className = 'toast align-items-center text-white border-0 ppx-toast bg-' + (type === 'error' || type === 'danger' ? 'danger' : (type === 'warning' ? 'warning' : 'success'));
            toastBody.textContent = message;
            const toast = new bootstrap.Toast(toastEl, { delay: 2000 });
            toast.show();
        }

        // ============================================================
        // Warna badge Proses — persis sama urutan & palet dgn tampilan lama
        // ============================================================
        const processOrder = ['PRINT','SORTIR CETAK','WATERBASE','HOCK','HOTPRINT','LAMINASI','LAMINATING','EMBOSS',
            'DIECUT','CUTTING','PRETEL','LEM SETENGAH JADI','LEM','SORTIR LEM','SORTIR','PACKING','SORTPACKING'];
        const softPalette = [
            { bg: '#EAEAFE', text: '#5850EC' }, { bg: '#E1F2FB', text: '#0B76B7' }, { bg: '#E1F6ED', text: '#0C8457' },
            { bg: '#FCF1DC', text: '#B4740E' }, { bg: '#FBE7E7', text: '#C1454B' }, { bg: '#F1E7FC', text: '#7C4DCC' },
            { bg: '#E1F3F5', text: '#1080A0' }, { bg: '#FBE6F0', text: '#BD3E7B' }, { bg: '#EEF3DE', text: '#647F1E' },
            { bg: '#E9EBEF', text: '#5A6577' }, { bg: '#FDEAE0', text: '#C2600C' }, { bg: '#F5E6F5', text: '#9C3F9C' },
            { bg: '#E0F5F1', text: '#0F8A72' }, { bg: '#F8EBD9', text: '#A05A10' }, { bg: '#F3E9DE', text: '#8B5E34' },
            { bg: '#E3EAFB', text: '#2D5FCC' }, { bg: '#F1F5DA', text: '#6B8E1E' },
        ];
        function simpleHash(str) {
            let h = 0;
            for (let i = 0; i < str.length; i++) { h = (h * 31 + str.charCodeAt(i)) >>> 0; }
            return h;
        }
        function prosesColor(namaProses) {
            const teks = (namaProses || 'DEFAULT').toUpperCase().trim();
            let idx = processOrder.indexOf(teks);
            if (idx === -1) {
                const fallbackSlots = Math.max(1, softPalette.length - processOrder.length);
                idx = processOrder.length + (simpleHash(teks) % fallbackSlots);
            }
            return softPalette[idx % softPalette.length];
        }

        // ============================================================
        // VIRTUAL SCROLLING — render hanya baris yang kelihatan di layar
        // (+ buffer), supaya walau datanya ribuan baris tetap ringan.
        // Sama persis pendekatannya dengan grid Inventory Summary.
        // ============================================================
        const ROW_HEIGHT = 34; // harus sama dengan CSS table.xls tbody tr.xls-row { height: ... }
        const OVERSCAN = 12;
        let allRows = [];               // seluruh baris hasil filter (didapat dari gridData)
        let sortState = { key: null, dir: 'desc' };

        const RANGKUMAN_URL_TEMPLATE = @json(route('proses-produksi.rangkuman', ['job_id' => '__JOB__']));

        const xlsScroll = document.getElementById('xlsScroll');
        const xlsBody = document.getElementById('xlsBody');
        const xlsLoading = document.getElementById('xlsLoading');
        const rowCountLabel = document.getElementById('xlsRowCount');

        function fmtNum(v) {
            return (v === null || v === undefined || v === '') ? '0' : Number(v).toLocaleString('id-ID', { maximumFractionDigits: 0 });
        }

        // ── Rincian JT: ikon kecil di sebelah angka JT, klik => modal ──
        function jtLinkHtml(r) {
            if (!r.jt_detail || !r.jt_detail.length) return '';
            return ` <a href="#" class="jt-detail-link text-danger" data-id="${r.id}" title="Lihat rincian JT (${r.jt_detail.length} jenis)" style="font-size:.9rem;vertical-align:middle"><i class="bx bx-list-ul"></i></a>`;
        }

        function showJtDetail(id) {
            const r = allRows.find(x => String(x.id) === String(id));
            if (!r) return;
            const unit = (r.jt_unit === 'drik') ? 'Drik' : 'PCS';
            const list = r.jt_detail || [];
            const total = list.reduce((a, x) => a + Number(x.value || 0), 0);

            let html = `
                <div class="mb-3 small text-muted">
                    <div><b>Job:</b> ${escapeHtml(r.job || '-')} &nbsp;|&nbsp; <b>Proses:</b> ${escapeHtml(formatProsesLabel(r.proses || '-'))}</div>
                    <div><b>Produk:</b> ${escapeHtml(r.product || '-')}</div>
                </div>`;

            if (!list.length) {
                html += '<div class="text-center text-muted py-3">Tidak ada rincian JT untuk baris ini.</div>';
            } else {
                html += `<table class="table table-sm align-middle mb-0">
                    <thead><tr><th>Jenis JT</th><th class="text-end">Jumlah (${unit})</th></tr></thead>
                    <tbody>` +
                    list.map(x => `<tr><td>${escapeHtml(x.label)}</td><td class="text-end fw-semibold">${Number(x.value).toLocaleString('id-ID', { maximumFractionDigits: 2 })}</td></tr>`).join('') +
                    `</tbody>
                    <tfoot><tr class="fw-bold"><td>Total</td><td class="text-end">${total.toLocaleString('id-ID', { maximumFractionDigits: 2 })}</td></tr></tfoot>
                </table>`;
            }

            document.getElementById('modalJtBody').innerHTML = html;
            bootstrap.Modal.getOrCreateInstance(document.getElementById('modalJt')).show();
        }

        document.addEventListener('click', function (e) {
            const a = e.target.closest('.jt-detail-link');
            if (!a) return;
            e.preventDefault();
            e.stopPropagation();
            showJtDetail(a.dataset.id);
        });

        function rowHtml(r, rowNumber) {
            const c = prosesColor(r.proses);
            const prosesLbl = formatProsesLabel(r.proses || '-');

            const isLemGroup = ['lem', 'lem setengah jadi', 'sortir lem', 'sortpacking'].includes((r.proses || '').toLowerCase());
            const jtdrikEditable = isLemGroup ? '0' : '1';
            const jtpcsEditable = isLemGroup ? '1' : '0';

            const jobCell = r.job
                ? `<a href="${RANGKUMAN_URL_TEMPLATE.replace('__JOB__', encodeURIComponent(r.job))}" class="fw-semibold text-decoration-none ppx-link">${escapeHtml(r.job)}</a>`
                : `<span class="text-muted">-</span>`;

            const productCell = (r.product && r.product.length > 150)
                ? `<span class="product-toggle ppx-toggle-text" data-full="${escapeHtml(r.product)}" data-short="${escapeHtml(r.product.slice(0,150))}">${escapeHtml(r.product.slice(0,150))}</span>`
                : escapeHtml(r.product || '-');

            const operatorCell = (r.operator && r.operator.length > 100)
                ? `<span class="operator-toggle ppx-toggle-text" data-full="${escapeHtml(r.operator)}" data-short="${escapeHtml(r.operator.slice(0,100))}">${escapeHtml(r.operator.slice(0,100))}</span>`
                : escapeHtml(r.operator || '-');

            return `
                <tr>
                    <td class="xls-rownum">${jobCell}</td>
                    <td class="xls-freeze-product">${productCell}</td>
                    <td>${escapeHtml(r.designno || '-')}</td>
                    <td><span class="badge fw-semibold ppx-badge-proses" style="background-color:${c.bg};color:${c.text}">${escapeHtml(prosesLbl)}</span></td>
                    <td class="text-center fw-semibold"><span data-id="${r.id}" data-field="qty" data-value="${r.qty ?? 0}">${fmtNum(r.qty)}</span></td>
                    <td><span class="inline-edit-cell" data-id="${r.id}" data-field="mesin" data-value="${escapeHtml(r.mesin || '')}">${escapeHtml(r.mesin || '-')}</span></td>
                    <td class="text-center">
                        <span class="inline-edit-cell d-inline-block text-center" data-id="${r.id}" data-field="shift" data-value="${escapeHtml(r.shift || '')}" style="width:26px">${escapeHtml(r.shift || '-')}</span>
                    </td>
                    <td class="text-center">
                        <span class="inline-edit-cell" data-id="${r.id}" data-field="operator" data-value="${escapeHtml(r.operator || '')}">${operatorCell}</span>
                    </td>
                    <td><span class="inline-edit-cell" data-id="${r.id}" data-field="tanggal" data-value="${r.tanggal || ''}">${r.tanggal ? formatTanggalOnly(r.tanggal) : '-'}</span></td>
                    <td class="text-center"><span class="inline-edit-cell" data-id="${r.id}" data-field="set" data-value="${escapeHtml(r.set || '')}">${formatTimeOnly(r.set)}</span></td>
                    <td class="text-center"><span class="inline-edit-cell" data-id="${r.id}" data-field="run" data-value="${escapeHtml(r.run || '')}">${formatTimeOnly(r.run)}</span></td>
                    <td class="text-center"><span class="inline-edit-cell" data-id="${r.id}" data-field="finish" data-value="${escapeHtml(r.finish || '')}">${formatTimeOnly(r.finish)}</span></td>
                    <td class="text-center fw-semibold"><span class="inline-edit-cell" data-id="${r.id}" data-field="upspk" data-value="${r.upspk ?? 0}">${fmtNum(r.upspk)}</span></td>
                    <td class="text-center fw-semibold"><span class="inline-edit-cell" data-id="${r.id}" data-field="input" data-value="${r.input ?? 0}">${fmtNum(r.input)}</span></td>
                    <td class="text-center fw-semibold"><span class="inline-edit-cell" data-id="${r.id}" data-field="jtdrik" data-value="${r.jtdrik ?? 0}" data-editable="${jtdrikEditable}">${fmtNum(r.jtdrik)}</span>${jtLinkHtml(r)}</td>
                    <td class="text-center fw-semibold"><span class="inline-edit-cell" data-id="${r.id}" data-field="jtpcs" data-value="${r.jtpcs ?? 0}" data-editable="${jtpcsEditable}">${fmtNum(r.jtpcs)}</span>${jtLinkHtml(r)}</td>
                    <td class="text-center fw-semibold">${fmtNum(r.outputpcs)}</td>
                    <td class="text-center fw-semibold">${fmtNum(r.outputdrik)}</td>
                    <td class="text-center fw-semibold text-nowrap">${formatCreatedAt(r.created_at)}</td>
                    <td class="text-center">
                        <div class="dropdown">
                            <button type="button" class="btn btn-sm btn-primary dropdown-toggle d-flex align-items-center gap-1 px-2 py-1" data-bs-toggle="dropdown" style="font-size:.68rem">
                                <i class="bx bx-cog" style="font-size:.75rem"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                <li><a class="dropdown-item d-flex align-items-center gap-2" href="#" onclick='showDetail(${JSON.stringify(r).replace(/'/g, "&#39;")})'><i class="bx bx-show text-primary"></i> Detail</a></li>
                                ${(r.jt_detail && r.jt_detail.length) ? `<li><a class="dropdown-item d-flex align-items-center gap-2" href="#" onclick="showJtDetail(${r.id}); return false;"><i class="bx bx-error-circle text-danger"></i> Rincian JT</a></li>` : ''}
                                <li><a class="dropdown-item d-flex align-items-center gap-2" href="#" onclick="showActivityLog(${r.id}, '${(r.job || '-').replace(/'/g, "\\'")}', '${(r.product || '-').replace(/'/g, "\\'")}')"><i class="bx bx-history text-warning"></i> Riwayat</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item d-flex align-items-center gap-2 text-danger" href="#" onclick="confirmDeleteRow(${r.id}, '${(r.job || '-').replace(/'/g, "\\'")}')"><i class="bx bx-trash"></i> Hapus</a></li>
                            </ul>
                        </div>
                    </td>
                </tr>`;
        }

        function renderVirtual() {
            const scrollTop = xlsScroll.scrollTop;
            const viewportHeight = xlsScroll.clientHeight || 500;

            let start = Math.floor(scrollTop / ROW_HEIGHT) - OVERSCAN;
            const visibleCount = Math.ceil(viewportHeight / ROW_HEIGHT) + OVERSCAN * 2;
            start = Math.max(0, start);
            const end = Math.min(allRows.length, start + visibleCount);

            const topSpacer = start * ROW_HEIGHT;
            const bottomSpacer = (allRows.length - end) * ROW_HEIGHT;

            let html = '';
            if (topSpacer > 0) html += `<tr class="xls-spacer" style="height:${topSpacer}px"><td colspan="20"></td></tr>`;
            for (let i = start; i < end; i++) {
                html += rowHtml(allRows[i], i + 1);
            }
            if (bottomSpacer > 0) html += `<tr class="xls-spacer" style="height:${bottomSpacer}px"><td colspan="20"></td></tr>`;

            if (allRows.length === 0) {
                html = `<tr><td colspan="20" class="text-center py-5 text-muted"><i class="bx bx-data fs-1 d-block mb-2 opacity-25"></i>Belum ada data proses produksi yang tersimpan.</td></tr>`;
            }

            xlsBody.innerHTML = html;
        }

        function recomputeFooter() {
            const total = {
                input: 0, jtdrik: 0, jtpcs: 0, outputpcs: 0, outputdrik: 0,
            };
            allRows.forEach(r => {
                total.input += Number(r.input || 0);
                total.jtdrik += Number(r.jtdrik || 0);
                total.jtpcs += Number(r.jtpcs || 0);
                total.outputpcs += Number(r.outputpcs || 0);
                total.outputdrik += Number(r.outputdrik || 0);
            });
            document.getElementById('totInput').textContent = fmtNum(total.input);
            document.getElementById('totJtdrik').textContent = fmtNum(total.jtdrik);
            document.getElementById('totJtpcs').textContent = fmtNum(total.jtpcs);
            document.getElementById('totOutpcs').textContent = fmtNum(total.outputpcs);
            document.getElementById('totOutdrik').textContent = fmtNum(total.outputdrik);
            rowCountLabel.textContent = 'Menampilkan ' + allRows.length + ' baris';
        }

        function refreshAll() {
            renderVirtual();
            recomputeFooter();
        }

        xlsScroll.addEventListener('scroll', function () {
            window.requestAnimationFrame(renderVirtual);
        });

        // ── Sorting (client-side — semua baris sudah ada di memori, jadi
        //    tidak perlu roundtrip ke server tiap klik header) ──
        const sortKeyMap = { job: 'job', docket: 'designno', proses: 'proses', mesin: 'mesin', product: 'product', operator: 'operator', tanggal: 'tanggal' };

        document.querySelectorAll('th[data-sort]').forEach(function (th) {
            th.addEventListener('click', function () {
                const key = th.dataset.sort;
                if (sortState.key === key) {
                    sortState.dir = sortState.dir === 'asc' ? 'desc' : 'asc';
                } else {
                    sortState.key = key;
                    sortState.dir = 'asc';
                }
                applySort();
            });
        });

        function applySort() {
            document.querySelectorAll('.sort-icon').forEach(el => el.classList.remove('active-asc', 'active-desc'));
            if (sortState.key) {
                const field = sortKeyMap[sortState.key];
                allRows.sort(function (a, b) {
                    let va = (a[field] ?? '').toString().toLowerCase();
                    let vb = (b[field] ?? '').toString().toLowerCase();
                    if (va < vb) return sortState.dir === 'asc' ? -1 : 1;
                    if (va > vb) return sortState.dir === 'asc' ? 1 : -1;
                    return 0;
                });
                const icon = document.querySelector(`[data-sort-icon="${sortState.key}"]`);
                if (icon) icon.classList.add(sortState.dir === 'asc' ? 'active-asc' : 'active-desc');
            }
            xlsScroll.scrollTop = 0;
            refreshAll();
        }

        // ── Ambil data awal ──
        function loadGridData() {
            xlsLoading.style.display = 'flex';
            fetch(`{{ route('proses-produksi.grid-data') }}${window.location.search}`, { headers: { 'Accept': 'application/json' } })
                .then(r => r.json())
                .then(json => {
                    allRows = json.rows || [];
                    refreshAll();
                })
                .catch(() => showToast('Gagal memuat data.', 'danger'))
                .finally(() => { xlsLoading.style.display = 'none'; });
        }

        $(function () {
            // ── Reusable Autocomplete & Multi-select filter (disalin verbatim) ──
            function setupAutocompleteFilter(config) {
                const { wrapperId, containerId, placeholderId, inputId, hiddenId, suggestionsId, type, badgeClass, itemKey, icon, allowSpaces } = config;

                function renderBadges() {
                    const val = $(`#${hiddenId}`).val() || '';
                    const selectedItems = val.split(',').map(item => item.trim()).filter(Boolean);
                    const $container = $(`#${containerId}`);
                    const $placeholder = $(`#${placeholderId}`);
                    $container.find(`.${badgeClass}`).remove();
                    if (selectedItems.length) {
                        if ($placeholder.length) $placeholder.hide();
                        selectedItems.forEach(function (item) {
                            $('<span class="badge rounded-pill px-2 py-0.5 d-inline-flex align-items-center gap-1 ' + badgeClass + '" style="font-size: 0.7rem; line-height: 1.2; flex-shrink: 0; white-space: nowrap;">')
                                .append($('<span class="fw-semibold">').text(item))
                                .append($('<i class="bx bx-x cursor-pointer" style="font-size: 11px;"></i>').on('click', function (e) { e.stopPropagation(); removeItem(item); }))
                                .appendTo($container);
                        });
                    } else if ($placeholder.length) { $placeholder.show(); }
                    const container = $container.closest('.ppx-chip-scroll')[0];
                    if (container) setTimeout(() => { container.scrollLeft = container.scrollWidth; }, 50);
                }
                function removeItem(item) {
                    const val = $(`#${hiddenId}`).val() || '';
                    const selectedItems = val.split(',').map(i => i.trim()).filter(i => i && i !== item);
                    $(`#${hiddenId}`).val(selectedItems.join(', '));
                    renderBadges();
                }
                function addItem(item) {
                    const val = $(`#${hiddenId}`).val() || '';
                    const selectedItems = val.split(',').map(i => i.trim()).filter(Boolean);
                    if (!selectedItems.includes(item)) selectedItems.push(item);
                    $(`#${hiddenId}`).val(selectedItems.join(', '));
                    renderBadges();
                }

                renderBadges();

                $(`#${inputId}`).on('keyup', function (e) {
                    if (e.which === 13) return;
                    let keyword = $(this).val().trim();
                    const $suggestions = $(`#${suggestionsId}`);
                    if (keyword.length < 2) { $suggestions.empty().addClass('d-none'); return; }
                    $.ajax({
                        url: "{{ route('proses-produksi.search-suggestions') }}",
                        type: "GET", data: { q: keyword, type: type },
                        success: function (response) {
                            let html = '';
                            if (response.length) {
                                response.forEach(function (item) {
                                    html += `<a href="#" class="list-group-item list-group-item-action border-0 px-3 py-2 d-flex align-items-center gap-2 pilih-${type}" data-value="${item[itemKey]}"><i class="bx ${icon} text-primary" style="font-size: 0.85rem;"></i><span class="fw-semibold" style="font-size: 0.8rem;">${item[itemKey]}</span></a>`;
                                });
                                $suggestions.html(html).removeClass('d-none');
                            } else { $suggestions.empty().addClass('d-none'); }
                        }
                    });
                });

                $(`#${inputId}`).on('keydown', function (e) {
                    const isDelimiter = e.which === 188 || e.which === 186 || (!allowSpaces && e.which === 32);
                    if (isDelimiter) {
                        const val = $(this).val().trim().replace(/[,;]+$/, '');
                        if (val) { e.preventDefault(); addItem(val); $(this).val(''); $(`#${suggestionsId}`).empty().addClass('d-none'); }
                    }
                });

                $(`#${inputId}`).on('paste', function (e) {
                    const clipboardData = e.originalEvent.clipboardData || window.clipboardData;
                    const pastedData = clipboardData.getData('Text');
                    if (pastedData) {
                        const regex = allowSpaces ? /[,;|]+/ : /[\s,;|]+/;
                        const items = pastedData.split(regex).map(s => s.trim()).filter(Boolean);
                        if (items.length > 1) { e.preventDefault(); items.forEach(item => addItem(item)); $(this).val(''); $(`#${suggestionsId}`).empty().addClass('d-none'); }
                    }
                });

                $(document).on('click', `.pilih-${type}`, function (e) {
                    e.preventDefault();
                    const val = $(this).data('value');
                    addItem(val);
                    $(`#${suggestionsId}`).empty().addClass('d-none');
                    $(`#${inputId}`).val('').focus();
                });

                $(document).on('click', function (e) {
                    if (!$(e.target).closest(`#${suggestionsId}, #${wrapperId}`).length) { $(`#${suggestionsId}`).empty().addClass('d-none'); }
                });

                $(`#${inputId}`).on('focus', function () {
                    $(`#${wrapperId}`).css({ 'border-color': 'var(--ppx-primary)', 'box-shadow': '0 0 0 3px rgba(var(--ppx-primary-rgb), .12)' });
                }).on('blur', function () { $(`#${wrapperId}`).css({ 'border-color': '', 'box-shadow': '' }); });

                $(`#${wrapperId}`).on('click', function (e) {
                    if (e.target.id !== inputId && !$(e.target).closest(`.${badgeClass}`).length) { $(`#${inputId}`).focus(); }
                });

                $(`#${wrapperId}`).closest('form').on('submit', function () {
                    const typedVal = $(`#${inputId}`).val() ? $(`#${inputId}`).val().trim() : '';
                    if (typedVal) {
                        const regex = allowSpaces ? /[,;|]+/ : /[\s,;|]+/;
                        const items = typedVal.split(regex).map(s => s.trim()).filter(Boolean);
                        items.forEach(item => addItem(item));
                        $(`#${inputId}`).val('');
                    }
                });
            }

            setupAutocompleteFilter({ wrapperId: 'jobSearchWrapper', containerId: 'selectedJobsContainer', placeholderId: 'selectedJobsPlaceholder', inputId: 'searchJob', hiddenId: 'searchJobsHidden', suggestionsId: 'jobSuggestions', type: 'job', badgeClass: 'job-badge', itemKey: 'job', icon: 'bx-briefcase', allowSpaces: false });
            setupAutocompleteFilter({ wrapperId: 'docketSearchWrapper', containerId: 'selectedDocketsContainer', placeholderId: 'selectedDocketsPlaceholder', inputId: 'searchDocket', hiddenId: 'searchDocketsHidden', suggestionsId: 'docketSuggestions', type: 'designno', badgeClass: 'docket-badge', itemKey: 'designno', icon: 'bx-barcode', allowSpaces: false });
            setupAutocompleteFilter({ wrapperId: 'productSearchWrapper', containerId: 'selectedProductsContainer', placeholderId: 'selectedProductsPlaceholder', inputId: 'searchProduct', hiddenId: 'searchProductsHidden', suggestionsId: 'productSuggestions', type: 'product', badgeClass: 'product-badge', itemKey: 'product', icon: 'bx-box', allowSpaces: true });

            $('#ppxFilterBody').on('shown.bs.collapse hidden.bs.collapse', function () {
                $('.ppx-filter-header').attr('aria-expanded', $(this).hasClass('show'));
            });

            $(document).on('click', '.product-toggle, .operator-toggle', function () {
                const $span = $(this);
                const isFull = $span.data('is-full') === true;
                if (isFull) { $span.text($span.data('short')); $span.data('is-full', false); }
                else { $span.text($span.data('full')); $span.data('is-full', true); }
            });

            // ── Inline edit: dblclick untuk masuk mode edit (persis sama seperti tampilan lama) ──
            let activeCell = null;
            let activeValue = '';

            function cancelInlineEdit() {
                if (activeCell) { $(activeCell).html(activeValue); activeCell = null; activeValue = ''; }
            }

            function findRowById(id) { return allRows.find(r => String(r.id) === String(id)); }

            function saveInlineEdit($input) {
                const id = $input.data('id');
                const field = $input.data('field');
                const value = $input.val();
                const numericFields = ['input', 'jtdrik', 'jtpcs', 'upspk', 'shift', 'qty'];
                const isNumericField = numericFields.includes(field);
                if (isNumericField && ((value === '' && field !== 'shift') || (value !== '' && isNaN(value)))) {
                    showToast('Nilai harus berupa angka.', 'danger');
                    cancelInlineEdit();
                    return;
                }

                $.ajax({
                    url: '{{ route('proses-produksi.inline-update') }}',
                    type: 'POST',
                    data: { _token: '{{ csrf_token() }}', id: id, field: field, value: value },
                    success: function (response) {
                        const values = response.values || {};
                        const row = findRowById(id);
                        if (row) {
                            Object.keys(values).forEach(function (k) {
                                if (k === 'shift' || k === 'operator' || k === 'mesin' || k === 'product' || k === 'tanggal' || k === 'set' || k === 'run' || k === 'finish') {
                                    row[k] = values[k];
                                } else if (values[k] !== null && values[k] !== undefined) {
                                    row[k] = Number(values[k]);
                                }
                            });
                        }

                        // Patch semua sel yang sedang tampil di layar untuk id ini (kalau ada)
                        $(`.inline-edit-cell[data-id="${id}"]`).each(function () {
                            const $span = $(this);
                            const fieldName = $span.data('field');
                            if (fieldName && values[fieldName] !== undefined) {
                                $span.data('value', values[fieldName]);
                                const isSpanNumeric = numericFields.includes(fieldName);
                                const isSpanTime = ['set', 'run', 'finish'].includes(fieldName);
                                const isSpanDate = fieldName === 'tanggal';
                                $span.text((values[fieldName] === null || values[fieldName] === undefined || values[fieldName] === '') ? '-' :
                                    (isSpanNumeric ? parseFloat(values[fieldName]).toLocaleString('id-ID', { maximumFractionDigits: 0 }) :
                                        (isSpanTime ? formatTimeOnly(values[fieldName]) : (isSpanDate ? formatTanggalOnly(values[fieldName]) : values[fieldName]))));
                            }
                        });
                        // Sel non-inline-edit-cell yang tetap butuh update (OutPCS/OutDrik ada di kolom lain,
                        // paling gampang render ulang baris ybs kalau lagi kelihatan)
                        renderVirtual();
                        recomputeFooter();

                        const $modalDetail = $('#modalDetail');
                        const modalId = $modalDetail.find('.inline-edit-cell').first().data('id');
                        if (modalId == id) {
                            $modalDetail.find('.modal-derived-val').each(function () {
                                const $span = $(this);
                                const fieldName = $span.data('field');
                                if (fieldName && values[fieldName] !== undefined) {
                                    const isSpanNumeric = numericFields.includes(fieldName);
                                    const isSpanTime = ['set', 'run', 'finish'].includes(fieldName);
                                    $span.text((values[fieldName] === null || values[fieldName] === undefined || values[fieldName] === '') ? '-' :
                                        (isSpanNumeric ? parseFloat(values[fieldName]).toLocaleString('id-ID', { maximumFractionDigits: 0 }) :
                                            (isSpanTime ? formatDateTime(values[fieldName]) : values[fieldName])));
                                }
                            });
                        }

                        activeCell = null;
                        activeValue = '';
                        if (response.message) showToast(response.message, 'success');
                    },
                    error: function (xhr) {
                        cancelInlineEdit();
                        const msg = xhr.responseJSON?.message || 'Gagal memperbarui data.';
                        showToast(msg, 'danger');
                    }
                });
            }

            $(document).on('dblclick', '.inline-edit-cell', function (e) {
                e.preventDefault();
                e.stopPropagation();
                const cell = $(this);
                const field = cell.data('field');
                const isEditable = cell.data('editable') === 1 || cell.data('editable') === '1';
                if (field === 'jtpcs' && !isEditable) return;

                if (activeCell && activeCell !== this) $(activeCell).html(activeValue);
                activeCell = this;
                activeValue = cell.html();

                const id = cell.data('id');
                const value = cell.data('value') ?? '';
                const isTimeField = ['set', 'run', 'finish'].includes(field);

                if (isTimeField) {
                    cell.html(`<input type="datetime-local" class="form-control form-control-sm inline-edit-input" data-id="${id}" data-field="${field}" value="${toDatetimeLocalVal(value)}" style="min-width:150px" />`);
                } else if (field === 'tanggal') {
                    cell.html(`<input type="date" class="form-control form-control-sm inline-edit-input" data-id="${id}" data-field="${field}" value="${value}" />`);
                } else if (field === 'mesin') {
                    cell.html(`<input type="text" list="datalistMesinInline" class="form-control form-control-sm inline-edit-input" data-id="${id}" data-field="${field}" value="${value}" autocomplete="off" />`);
                } else {
                    cell.html(`<input type="text" class="form-control form-control-sm inline-edit-input" data-id="${id}" data-field="${field}" value="${value}" />`);
                }
                cell.find('input').focus();
            });

            $(document).on('keydown', '.inline-edit-input', function (e) {
                if (e.which === 13) { e.preventDefault(); saveInlineEdit($(this)); }
                if (e.which === 27) { e.preventDefault(); cancelInlineEdit(); }
            });

            $(document).on('focusout', '.inline-edit-input', function () { saveInlineEdit($(this)); });
        });

        let modalBs;
        document.addEventListener('DOMContentLoaded', function () {
            modalBs = new bootstrap.Modal(document.getElementById('modalDetail'));
            loadGridData();
        });
        const modalBody = document.getElementById('modalBody');

        // ── showDetail : verbatim dari tampilan lama (menerima object baris) ──
        function showDetail(d) {
            const sections = [
                { heading: 'Informasi Umum', rows: [
                    { icon: 'bx-cog', label: 'Proses', val: formatProsesLabel(d.proses), badge: true },
                    { icon: 'bx-briefcase', label: 'Job', val: d.job },
                    { icon: 'bx-box', label: 'Produk', val: d.product },
                    { icon: 'bx-barcode', label: 'Docket', val: d.designno },
                    { icon: 'bx-list-ol', label: 'PO', val: d.po },
                    { icon: 'bx-layer', label: 'Qty', val: d.qty, field: 'qty', editable: true },
                ]},
                { heading: 'Jadwal & Plan', rows: [
                    { icon: 'bx-calendar', label: 'Tanggal', val: d.tanggal, field: 'tanggal', editable: true },
                    { icon: 'bx-chip', label: 'Mesin', val: d.mesin, field: 'mesin', editable: true },
                    { icon: 'bx-user', label: 'Operator', val: d.operator, field: 'operator', editable: true },
                    { icon: 'bx-transfer-alt', label: 'Shift', val: d.shift, field: 'shift', editable: true },
                    { icon: 'bx-cog', label: 'Set', val: d.set ?? '-', field: 'set', editable: true },
                    { icon: 'bx-play', label: 'Run', val: d.run ?? '-', field: 'run', editable: true },
                    { icon: 'bx-check-double', label: 'Finish', val: d.finish ?? '-', field: 'finish', editable: true },
                    { icon: 'bx-time', label: 'Total Jam', val: d.totaljam, field: 'totaljam' },
                ]},
                { heading: 'Output & Hasil', rows: [
                    { icon: 'bx-arrow-to-bottom', label: 'Input', val: d.input, field: 'input', editable: true },
                    { icon: 'bx-package', label: 'JT PCS', val: d.jtpcs, field: 'jtpcs', editable: true },
                    { icon: 'bx-package', label: 'JT Drik', val: d.jtdrik, field: 'jtdrik', editable: true },
                    { icon: 'bx-stats', label: 'UPSPK', val: d.upspk, field: 'upspk', editable: true },
                    { icon: 'bx-check-square', label: 'Output PCS', val: d.outputpcs, field: 'outputpcs', highlight: true },
                    { icon: 'bx-check-square', label: 'Output Drik', val: d.outputdrik, field: 'outputdrik', highlight: true },
                    { icon: 'bx-calculator', label: 'Total Pengerjaan Drik', val: d.total_pengerjaan_drik, field: 'total_pengerjaan_drik' },
                    { icon: 'bx-calculator', label: 'Total Pengerjaan PCS', val: d.total_pengerjaan_pcs, field: 'total_pengerjaan_pcs' },
                ]},
            ];

            let html = '<div class="row justify-content-center g-4 p-2">';
            sections.forEach((sec, idx) => {
                let labelWidth = idx === 2 ? '175px' : '100px';
                html += `<div class="col-lg-4 col-md-6"><div class="card h-100 ppx-detail-card"><div class="card-body p-4">
                    <h6 class="text-uppercase fw-bold mb-3" style="font-size: 0.8rem; letter-spacing: 0.05em; color: var(--ppx-primary-dark);">${sec.heading}</h6>
                    <div class="list-group list-group-flush">`;
                sec.rows.forEach(r => {
                    let valHtml = '';
                    if (r.editable) {
                        let isEditableVal = '1';
                        if (r.field === 'jtdrik') {
                            isEditableVal = ['lem', 'lem setengah jadi', 'sortir lem', 'sortpacking'].includes((d.proses || '').toLowerCase()) ? '0' : '1';
                        } else if (r.field === 'jtpcs') {
                            isEditableVal = ['lem', 'lem setengah jadi', 'sortir lem', 'sortpacking'].includes((d.proses || '').toLowerCase()) ? '1' : '0';
                        }
                        const isNumeric = ['input', 'jtdrik', 'jtpcs', 'upspk', 'shift'].includes(r.field);
                        const isTime = ['set', 'run', 'finish'].includes(r.field);
                        const isDate = r.field === 'tanggal';
                        const formattedVal = isNumeric ? parseFloat(r.val || 0).toLocaleString('id-ID', { maximumFractionDigits: 0 }) :
                            (isTime ? formatDateTime(r.val) : (isDate ? formatTanggalOnly(r.val) : r.val));
                        valHtml = `<span class="inline-edit-cell" data-id="${d.id}" data-field="${r.field}" data-value="${r.val}" data-editable="${isEditableVal}">${formattedVal}</span>`;
                    } else {
                        const formattedVal = (r.field && ['outputpcs', 'outputdrik', 'total_pengerjaan_drik', 'total_pengerjaan_pcs'].includes(r.field)) ?
                            parseFloat(r.val || 0).toLocaleString('id-ID', { maximumFractionDigits: 0 }) : r.val;
                        const dataFieldAttr = r.field ? `data-field="${r.field}"` : '';
                        const classAttr = r.field ? 'class="modal-derived-val' + (r.highlight ? ' fw-bold text-primary' : ' text-body-emphasis') + '"' :
                            (r.highlight ? 'class="fw-bold text-primary"' : 'class="text-body-emphasis"');
                        valHtml = r.badge ? `<span class="badge bg-label-primary fw-normal">${formattedVal}</span>` : `<span ${classAttr} ${dataFieldAttr}>${formattedVal}</span>`;
                    }
                    html += `<div class="list-group-item px-0 py-2 d-flex align-items-start gap-3 border-0 border-bottom bg-transparent">
                        <div class="d-flex align-items-center gap-2 text-muted" style="width: ${labelWidth}; flex-shrink: 0;">
                            <span style="width:20px; display:inline-block;"><i class="bx ${r.icon}"></i></span>
                            <span class="small fw-semibold">${r.label}</span>
                        </div>
                        <div class="flex-grow-1 text-wrap text-break">${valHtml}</div>
                    </div>`;
                });
                html += `</div></div></div></div>`;
            });
            html += '</div>';

            modalBody.innerHTML = html;
            modalBs.show();
        }

        // ── showActivityLog : verbatim dari tampilan lama ──
        const AL_FIELD_MAP = {
            job: 'No. Job', proses: 'Proses', product: 'Produk', designno: 'Docket', operator: 'Operator', tanggal: 'Tanggal',
            shift: 'Shift', upspk: 'UP SPK', input: 'Input', jtdrik: 'JT Drik', jtpcs: 'JT PCS', outputpcs: 'Output PCS',
            outputdrik: 'Output Drik', po: 'PO', set: 'Set', run: 'Run', finish: 'Finish', totaljam: 'Total Jam',
            total_pengerjaan_drik: 'Peng. Drik', total_pengerjaan_pcs: 'Peng. PCS',
        };

        function showActivityLog(id, job, product) {
            const alModal = new bootstrap.Modal(document.getElementById('modalActivityLog'));
            const alBody = document.getElementById('alModalBody');
            const alBadge = document.getElementById('alBadgeCount');
            const alSubtitle = document.getElementById('alSubtitle');

            alSubtitle.textContent = 'No. Job: ' + job + ' | Produk: ' + (product || '-');
            alBadge.textContent = '\u2013';
            alBody.innerHTML = `<div class="d-flex align-items-center justify-content-center py-5 text-muted"><div class="spinner-border spinner-border-sm me-2" role="status"></div><small>Memuat riwayat log&hellip;</small></div>`;
            alModal.show();

            fetch(`/activity-logs/proses/${id}`)
                .then(r => r.json())
                .then(res => {
                    const logs = res.data ?? [];
                    alBadge.textContent = logs.length + ' log';
                    if (!logs.length) {
                        alBody.innerHTML = `<div class="text-center py-5 text-muted"><i class="bx bx-folder-open text-center mb-2" style="font-size:2.5rem;opacity:.2"></i><p class="fw-semibold mb-1" style="color:#697a8d">Belum Ada Riwayat Perubahan</p><small>Tidak ada log aktivitas untuk baris ini.</small></div>`;
                        return;
                    }
                    const isNull = v => v === null || v === '' || v === undefined;
                    const rows = logs.map((l, i) => {
                        const niceField = AL_FIELD_MAP[l.field] ?? l.field;
                        const isNumericField = ['input', 'jtdrik', 'jtpcs', 'outputpcs', 'outputdrik', 'total_pengerjaan_drik', 'total_pengerjaan_pcs', 'totaljam', 'upspk'].includes(l.field);
                        const isDateField = ['tanggal', 'set', 'run', 'finish'].includes(l.field);
                        const formatDateVal = (v, fieldName) => {
                            if (!v) return '';
                            try {
                                const s = String(v).trim().replace('T', ' ');
                                const d = new Date(s.includes(' ') ? s : (s.includes('-') || s.includes('/') ? s : '1970-01-01 ' + s));
                                if (isNaN(d.getTime())) return v;
                                const months = ['JAN','FEB','MAR','APR','MEI','JUN','JUL','AGU','SEP','OKT','NOV','DES'];
                                const dd = String(d.getDate()).padStart(2, '0');
                                const mm = months[d.getMonth()];
                                const yy = String(d.getFullYear()).slice(-2);
                                const dateStr = `${dd} ${mm} ${yy}`;
                                if (fieldName === 'tanggal' || !s.includes(':')) return dateStr;
                                const hh = String(d.getHours()).padStart(2, '0');
                                const min = String(d.getMinutes()).padStart(2, '0');
                                return `${dateStr} ${hh}:${min}`;
                            } catch (e) { return v; }
                        };
                        const oldHtml = isNull(l.old) ? (isNumericField ? `<span style="font-size:.9rem;font-weight:600;font-family:monospace;color:#dc3545">0</span>` : `<span style="color:#c4c8d0;font-style:italic;font-size:.74rem">null</span>`) :
                            `<span style="font-size:.9rem;font-weight:600;font-family:monospace;color:#dc3545;white-space:nowrap;">${isDateField ? formatDateVal(l.old, l.field) : l.old}</span>`;
                        const newHtml = isNull(l.new) ? (isNumericField ? `<span style="font-size:.9rem;font-weight:600;font-family:monospace;color:#146c43">0</span>` : `<span style="color:#c4c8d0;font-style:italic;font-size:.74rem">null</span>`) :
                            `<span style="font-size:.9rem;font-weight:600;font-family:monospace;color:#146c43;white-space:nowrap;">${isDateField ? formatDateVal(l.new, l.field) : l.new}</span>`;

                        const parts = (l.waktu || '').trim().split(' ');
                        let logDateStr = l.waktu || '';
                        let logTimeStr = '';
                        if (parts.length >= 4) { logDateStr = `${parts[0]} ${parts[1]} ${parts[2]}`; logTimeStr = parts[3]; }
                        else if (parts.length === 2) { logDateStr = parts[0]; logTimeStr = parts[1]; }

                        return `<tr>
                            <td style="color:#c4c6cc;font-size:.67rem;font-family:monospace;white-space:nowrap;padding:.7rem .9rem">${i + 1}</td>
                            <td style="white-space:nowrap;padding:.7rem .9rem"><div class="ts-d" style="font-weight:600;font-size:.8rem">${logDateStr}</div><div class="ts-t" style="font-size:.68rem;color:#8592a3;font-family:monospace">${logTimeStr}</div></td>
                            <td style="white-space:nowrap;padding:.7rem .9rem"><div class="d-flex align-items-center gap-2"><span style="font-size:.8rem;font-weight:600">${l.user}</span></div></td>
                            <td style="padding:.7rem .9rem"><span style="display:inline-flex;flex-direction:column;padding:.2rem .58rem;border-radius:7px;background:rgba(105,108,255,.09);border:1px solid rgba(105,108,255,.13)"><span style="font-size:.74rem;font-weight:600;color:#696cff;line-height:1.2">${niceField}</span></span></td>
                            <td class="text-center" style="padding:.7rem .9rem">${oldHtml}</td>
                            <td class="text-center" style="padding:.7rem .9rem">${newHtml}</td>
                        </tr>`;
                    }).join('');

                    alBody.innerHTML = `<div style="overflow-x:auto;scrollbar-width:thin;scrollbar-color:rgba(105,108,255,.18) transparent">
                        <table class="table table-sm table-hover mb-0 align-middle" style="min-width:640px">
                            <thead style="background:#f5f5f9"><tr>
                                <th style="font-size:.62rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:#697a8d;padding:.72rem .9rem;border-bottom:2px solid rgba(105,108,255,.1);width:38px">#</th>
                                <th style="font-size:.62rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:#697a8d;padding:.72rem .9rem;border-bottom:2px solid rgba(105,108,255,.1)">Waktu</th>
                                <th style="font-size:.62rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:#697a8d;padding:.72rem .9rem;border-bottom:2px solid rgba(105,108,255,.1)">User</th>
                                <th style="font-size:.62rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:#697a8d;padding:.72rem .9rem;border-bottom:2px solid rgba(105,108,255,.1)">Kolom</th>
                                <th class="text-center" style="font-size:.62rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:#697a8d;padding:.72rem .9rem;border-bottom:2px solid rgba(105,108,255,.1)"><span style="display:inline-flex;align-items:center;gap:4px"><span style="width:7px;height:7px;border-radius:50%;background:#dc3545;display:inline-block"></span>Sebelum</span></th>
                                <th class="text-center" style="font-size:.62rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:#697a8d;padding:.72rem .9rem;border-bottom:2px solid rgba(105,108,255,.1)"><span style="display:inline-flex;align-items:center;gap:4px"><span style="width:7px;height:7px;border-radius:50%;background:#198754;display:inline-block"></span>Sesudah</span></th>
                            </tr></thead>
                            <tbody style="font-size:.81rem">${rows}</tbody>
                        </table></div>`;
                })
                .catch(() => { alBody.innerHTML = `<div class="text-center py-4 text-danger small"><i class="bx bx-error-circle me-1"></i>Gagal memuat riwayat log.</div>`; });
        }

        // ── confirmDeleteRow : diadaptasi — hapus dari data di memori +
        //    render ulang + hitung ulang total, TANPA refetch seluruh halaman ──
        function confirmDeleteRow(id, jobLabel) {
            if (!confirm(`Yakin ingin menghapus data Job "${jobLabel}" ini?\\n\\nData akan tetap tercatat di Activity Log sebagai riwayat.`)) return;

            fetch(`{{ url('proses-produksi') }}/${id}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
            })
                .then(r => r.json())
                .then(res => {
                    if (res.success) {
                        showToast(res.message, 'success');
                        allRows = allRows.filter(r => String(r.id) !== String(id));
                        refreshAll();
                    } else {
                        showToast(res.message || 'Gagal menghapus data.', 'danger');
                    }
                })
                .catch(() => showToast('Gagal menghapus data.', 'danger'));
        }
    </script>
@endsection