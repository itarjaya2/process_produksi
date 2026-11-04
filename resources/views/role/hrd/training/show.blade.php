@extends('layouts.main')

@section('page-title', 'Detail Training')

@section('main-content')
    @php
        $preAvg = is_numeric($preTestAverage ?? null) ? (float) $preTestAverage : null;
        $postAvg = is_numeric($postTestAverage ?? null) ? (float) $postTestAverage : null;
        $avgGain = $preAvg !== null && $postAvg !== null ? $postAvg - $preAvg : null;
        $formatDelta = function ($value) {
            $text = \App\Models\TrainingParticipant::formatScore((string) abs($value));
            return ($value > 0 ? '+' : ($value < 0 ? '−' : '')) . $text;
        };
        $deltaClass = fn($value) => $value > 0 ? 'is-up' : ($value < 0 ? 'is-down' : 'is-flat');
    @endphp

    <style>
        .training-detail {
            --td-accent: #696cff;
            --td-accent-soft: #eef0ff;
            --td-border: #eceef2;
            --td-text: #32334a;
            --td-muted: #7c8190;
            --td-success: #28a745;
            --td-danger: #e5484d;
        }

        .training-detail .bx {
            display: inline-block;
            flex: 0 0 auto;
            line-height: 1;
        }

        /* ---------- Hero ---------- */
        .td-hero {
            position: relative;
            overflow: hidden;
            padding: 20px 24px;
            border: 1px solid #dfe3e8;
            border-radius: 8px;
            background: #fff;
        }

        .td-hero::after {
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

        .td-breadcrumb {
            display: flex;
            align-items: center;
            gap: 5px;
            margin-bottom: 2px;
            font-size: 12px;
            color: var(--td-muted);
        }

        .td-breadcrumb a {
            color: #7c8190;
            text-decoration: none;
        }

        .td-breadcrumb a:hover {
            color: var(--td-accent);
        }

        .td-page-header {
            margin-bottom: 16px;
        }

        .td-page-title {
            color: #414352;
            font-size: 22px;
        }

        .td-hero h4 {
            color: var(--td-text);
            font-size: clamp(24px, 3.5vw, 32px);
            line-height: 1.15;
            overflow-wrap: anywhere;
        }

        .td-hero-content {
            position: relative;
            z-index: 1;
            min-width: 0;
        }

        .td-hero-icon {
            display: inline-flex;
            width: 54px;
            height: 54px;
            flex: 0 0 54px;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            background: var(--td-accent);
            color: #fff;
            font-size: 25px;
        }

        .td-section-icon {
            display: inline-flex;
            width: 42px;
            height: 42px;
            flex: 0 0 42px;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: #f1f1ff;
            color: var(--td-accent);
            font-size: 21px;
        }

        .td-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 8px;
        }

        .td-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 9px;
            border: 1px solid #e7e8ff;
            border-radius: 6px;
            background: #f8f8ff;
            color: #565b69;
            font-size: 12px;
            line-height: 1;
        }

        .td-chip .bx {
            font-size: 15px;
            color: var(--td-accent);
        }

        /* ---------- Cards ---------- */
        .td-card {
            overflow: hidden;
            border: 1px solid #e4e6e8;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(50, 50, 93, .04);
            transition: box-shadow .2s ease, transform .2s ease;
        }

        .td-stat:hover {
            box-shadow: 0 8px 24px rgba(50, 50, 93, .09);
            transform: translateY(-2px);
        }

        .td-stat-icon {
            display: flex;
            width: 46px;
            height: 46px;
            flex: 0 0 46px;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: var(--td-accent-soft);
            color: var(--td-accent);
        }

        .td-stat-icon .bx {
            font-size: 23px;
        }

        .td-stat-icon.is-success {
            background: #e8f7ec;
            color: var(--td-success);
        }

        .td-stat-icon.is-warn {
            background: #fff4e0;
            color: #f59f00;
        }

        .td-stat-label {
            color: var(--td-muted);
            font-size: 12.5px;
        }

        .td-stat-value {
            color: var(--td-text);
            font-size: 24px;
            font-weight: 700;
            line-height: 1.2;
        }

        /* ---------- Toolbar ---------- */
        .td-card .card-header {
            padding: 18px 20px;
            border-bottom: 1px solid var(--td-border);
            background: #fff;
        }

        .td-search {
            position: relative;
            width: min(100%, 340px);
        }

        .td-search .bx {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 18px;
            color: #a1a6b5;
            pointer-events: none;
        }

        .td-search input {
            padding-left: 38px;
            border-radius: 6px;
            border-color: var(--td-border);
        }

        .td-search input:focus {
            border-color: var(--td-accent);
            box-shadow: 0 0 0 .2rem rgba(105, 108, 255, .12);
        }

        /* ---------- Table ---------- */
        .td-table {
            margin-bottom: 0;
        }

        .td-table thead th {
            padding: 12px 16px;
            border-bottom: 1px solid var(--td-border);
            background: #f8f8fb;
            color: #8b91a0;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: .55px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .td-table tbody td,
        .td-table tfoot td {
            padding: 14px 16px;
            border-bottom-color: #f0f1f4;
            color: #565b69;
            font-size: 13px;
            vertical-align: middle;
        }

        .td-table tbody tr {
            transition: background .15s ease;
        }

        .td-table tbody tr:hover {
            background: #fafaff;
        }

        .td-table tfoot td {
            border-top: 1px solid var(--td-border);
            border-bottom: 0;
            background: #f8f8fb;
            font-weight: 600;
        }

        .td-avatar {
            display: inline-flex;
            width: 36px;
            height: 36px;
            flex: 0 0 36px;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: var(--td-accent-soft);
            color: var(--td-accent);
            font-size: 12px;
            font-weight: 700;
        }

        .td-name {
            color: var(--td-text);
            font-weight: 600;
            text-decoration: none;
        }

        .td-name:hover {
            color: var(--td-accent);
        }

        .td-npk {
            color: var(--td-muted);
            font-size: 12px;
        }

        .td-dept {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 6px;
            background: #f3f4f7;
            color: #565b69;
            font-size: 12px;
            font-weight: 500;
        }

        .td-score {
            font-weight: 600;
            color: var(--td-text);
            font-variant-numeric: tabular-nums;
        }

        .td-delta {
            display: inline-block;
            margin-left: 6px;
            padding: 2px 7px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
        }

        .td-delta.is-up { background: #e8f7ec; color: var(--td-success); }
        .td-delta.is-down { background: #fdeaea; color: var(--td-danger); }
        .td-delta.is-flat { background: #f3f4f7; color: var(--td-muted); }

        .td-badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
        }

        .td-badge.is-success { background: #e8f7ec; color: var(--td-success); }
        .td-badge.is-danger { background: #fdeaea; color: var(--td-danger); }
        .td-badge.is-neutral { background: #f3f4f7; color: #565b69; }

        .td-average {
            color: var(--td-accent) !important;
            font-size: 14px !important;
            font-weight: 700 !important;
            font-variant-numeric: tabular-nums;
        }

        .td-empty {
            padding: 48px 16px !important;
            text-align: center;
            color: var(--td-muted);
        }

        .td-empty .bx {
            display: block;
            margin-bottom: 8px;
            font-size: 40px;
            color: #c9ccd8;
        }

        .td-no-result {
            display: none;
            padding: 24px 16px;
            border-top: 1px solid #f0f1f4;
            text-align: center;
            color: var(--td-muted);
            font-size: 13px;
        }

        .hrd-success-alert {
            border: 1px solid #c3e6cb;
            background: #f0faf4;
            color: #218838;
        }

        @media (max-width: 767.98px) {
            .td-hero { padding: 18px; }
            .td-card .card-header { padding: 16px; }
            .td-page-title { font-size: 20px; }
            .td-search { width: 100%; }
            .td-search input { min-height: 40px; }
            .td-table tbody td,
            .td-table tfoot td { padding: 12px; }
        }

        @media (max-width: 575.98px) {
            .td-hero {
                padding: 16px;
            }

            .td-hero-icon {
                width: 46px;
                height: 46px;
                flex-basis: 46px;
                font-size: 22px;
            }

            .td-hero h4 { font-size: 23px; }
        }

        @media (prefers-reduced-motion: reduce) {
            .td-card,
            .td-table tbody tr {
                transition: none;
            }

            .td-stat:hover {
                transform: none;
            }
        }
    </style>

    <div class="container-xxl flex-grow-1 container-p-y training-detail">
        @if (session('success'))
            <div class="alert hrd-success-alert d-flex align-items-center gap-2" role="status" aria-live="polite">
                <i class="bx bx-check-circle" aria-hidden="true"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <div class="td-page-header d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <nav class="td-breadcrumb" aria-label="Breadcrumb">
                    <span>HRD</span>
                    <i class="bx bx-chevron-right" aria-hidden="true"></i>
                    <a href="{{ route('training.index') }}">Training</a>
                </nav>
                <h4 class="td-page-title fw-bold mb-0">Detail Training</h4>
            </div>
            <a href="{{ route('training.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bx bx-arrow-back me-1" aria-hidden="true"></i>
                Kembali
            </a>
        </div>

        {{-- Ringkasan training --}}
        <section class="td-hero d-flex align-items-center gap-3 mb-4" aria-label="Ringkasan training">
            <span class="td-hero-icon" aria-hidden="true"><i class="bx bx-book-open"></i></span>
            <div class="td-hero-content">
                <h4 class="fw-bold mb-2">{{ $training->nama_pelatihan }}</h4>
                <div class="td-chips">
                    <span class="td-chip">
                        <i class="bx bx-purchase-tag-alt" aria-hidden="true"></i>
                        {{ $training->tema ?: 'Tanpa tema' }}
                    </span>
                    <span class="td-chip">
                        <i class="bx bx-calendar" aria-hidden="true"></i>
                        {{ $training->tanggal_aktual->format('d M Y') }}
                    </span>
                    @if ($training->lokasi)
                        <span class="td-chip">
                            <i class="bx bx-map" aria-hidden="true"></i>
                            {{ $training->lokasi }}
                        </span>
                    @endif
                </div>
            </div>
        </section>

        @if ($training->silabus)
            <div class="mb-4">
                <a class="btn btn-outline-primary" href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($training->silabus) }}"
                    target="_blank" rel="noopener">
                    <i class="bx bx-file me-1" aria-hidden="true"></i>
                    Lihat Silabus
                </a>
            </div>
        @endif

        {{-- Statistik --}}
        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-3">
                <div class="card td-card td-stat h-100">
                    <div class="card-body d-flex align-items-center gap-3 p-4">
                        <div class="td-stat-icon"><i class="bx bx-group" aria-hidden="true"></i></div>
                        <div>
                            <div class="td-stat-label">Jumlah Peserta</div>
                            <div class="td-stat-value">{{ $training->participants->count() }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card td-card td-stat h-100">
                    <div class="card-body d-flex align-items-center gap-3 p-4">
                        <div class="td-stat-icon is-warn"><i class="bx bx-edit-alt" aria-hidden="true"></i></div>
                        <div>
                            <div class="td-stat-label">Rata-rata Pre-test</div>
                            <div class="td-stat-value">
                                {{ $preTestAverage === null ? '—' : \App\Models\TrainingParticipant::formatScore((string) $preTestAverage) }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card td-card td-stat h-100">
                    <div class="card-body d-flex align-items-center gap-3 p-4">
                        <div class="td-stat-icon is-success"><i class="bx bx-check-circle" aria-hidden="true"></i></div>
                        <div>
                            <div class="td-stat-label">Rata-rata Post-test</div>
                            <div class="td-stat-value">
                                {{ $postTestAverage === null ? '—' : \App\Models\TrainingParticipant::formatScore((string) $postTestAverage) }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card td-card td-stat h-100">
                    <div class="card-body d-flex align-items-center gap-3 p-4">
                        <div class="td-stat-icon"><i class="bx bx-trending-up" aria-hidden="true"></i></div>
                        <div>
                            <div class="td-stat-label">Peningkatan Rata-rata</div>
                            <div class="td-stat-value">
                                @if ($avgGain === null)
                                    —
                                @else
                                    <span class="td-delta {{ $deltaClass($avgGain) }}" style="margin-left:0; font-size:18px; padding:2px 10px">
                                        {{ $formatDelta($avgGain) }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabel peserta --}}
        <div class="card td-card">
            <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div class="d-flex align-items-center gap-3">
                    <span class="td-section-icon" aria-hidden="true"><i class="bx bx-group"></i></span>
                    <div>
                        <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                            <h5 class="fw-semibold mb-0">Peserta Training</h5>
                            <span class="td-chip">
                                <i class="bx bx-user" aria-hidden="true"></i>
                                {{ $training->participants->count() }} peserta
                            </span>
                        </div>
                        <p class="text-muted small mb-0">Lihat nilai dan hasil training setiap karyawan.</p>
                    </div>
                </div>
                @if ($training->participants->isNotEmpty())
                    <div class="td-search">
                        <i class="bx bx-search" aria-hidden="true"></i>
                        <input type="search" id="participantSearch" class="form-control"
                            placeholder="Cari nama, NPK, atau departemen…" aria-label="Cari peserta"
                            aria-controls="participantTable">
                    </div>
                @endif
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle td-table" id="participantTable">
                    <caption class="visually-hidden">Daftar peserta dan hasil training</caption>
                    <thead>
                        <tr>
                            <th scope="col">Karyawan</th>
                            <th scope="col">Departemen</th>
                            <th scope="col">Pre-test</th>
                            <th scope="col">Post-test</th>
                            <th scope="col">Hasil Training</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($training->participants as $participant)
                            @php
                                $nama = $participant->karyawanstaff->nama;
                                $initials = \Illuminate\Support\Str::upper(
                                    collect(preg_split('/\s+/', trim($nama)))
                                        ->filter()
                                        ->take(2)
                                        ->map(fn($w) => mb_substr($w, 0, 1))
                                        ->join(''),
                                );
                                $pre = $participant->nilai_pre_test;
                                $post = $participant->nilai_post_test;
                                $gain = is_numeric($pre) && is_numeric($post) ? (float) $post - (float) $pre : null;

                                $hasil = trim((string) $participant->hasil_training);
                                $hasilLower = mb_strtolower($hasil);
                                $hasilClass = 'is-neutral';
                                if ($hasil !== '') {
                                    if (str_contains($hasilLower, 'tidak') || str_contains($hasilLower, 'gagal')) {
                                        $hasilClass = 'is-danger';
                                    } elseif (str_contains($hasilLower, 'lulus') || str_contains($hasilLower, 'baik')) {
                                        $hasilClass = 'is-success';
                                    }
                                }
                            @endphp
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="td-avatar" aria-hidden="true">{{ $initials }}</span>
                                        <div>
                                            <a href="{{ route('staff.show', $participant->karyawanstaff_id) }}"
                                                class="td-name">{{ $nama }}</a>
                                            <div class="td-npk">NPK {{ $participant->karyawanstaff->npk ?: '—' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if ($participant->karyawanstaff->departement)
                                        <span class="td-dept">{{ $participant->karyawanstaff->departement }}</span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td class="td-score">{{ \App\Models\TrainingParticipant::formatScore($pre) }}</td>
                                <td class="td-score">
                                    {{ \App\Models\TrainingParticipant::formatScore($post) }}
                                    @if ($gain !== null)
                                        <span class="td-delta {{ $deltaClass($gain) }}" title="Selisih dari pre-test">{{ $formatDelta($gain) }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($hasil !== '')
                                        <span class="td-badge {{ $hasilClass }}">{{ $hasil }}</span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="td-empty">
                                    <i class="bx bx-user-x" aria-hidden="true"></i>
                                    Belum ada peserta untuk training ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if ($training->participants->isNotEmpty())
                        <tfoot>
                            <tr>
                                <td colspan="2">Rata-rata Nilai</td>
                                <td class="td-average">
                                    {{ $preTestAverage === null ? '—' : \App\Models\TrainingParticipant::formatScore((string) $preTestAverage) }}
                                </td>
                                <td class="td-average">
                                    {{ $postTestAverage === null ? '—' : \App\Models\TrainingParticipant::formatScore((string) $postTestAverage) }}
                                </td>
                                <td class="text-muted small fw-normal">Nilai kosong tidak dihitung.</td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>

            <div class="td-no-result" id="participantNoResult" role="status" aria-live="polite">
                Tidak ada peserta yang cocok dengan pencarian.
            </div>
        </div>
    </div>

    <script>
        (function () {
            var input = document.getElementById('participantSearch');
            if (!input) return;

            var rows = document.querySelectorAll('#participantTable tbody tr');
            var noResult = document.getElementById('participantNoResult');

            input.addEventListener('input', function () {
                var q = input.value.trim().toLowerCase();
                var visible = 0;

                rows.forEach(function (row) {
                    var match = row.textContent.toLowerCase().indexOf(q) !== -1;
                    row.style.display = match ? '' : 'none';
                    if (match) visible++;
                });

                noResult.style.display = visible === 0 ? 'block' : 'none';
            });
        })();
    </script>
@endsection