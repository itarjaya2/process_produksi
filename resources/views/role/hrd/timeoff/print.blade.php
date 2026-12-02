@php
    $startDate = $timeOff->tanggal_mulai->locale('id');
    $endDate = $timeOff->tanggal_berakhir->locale('id');
    $jenisOptions = \App\Models\TimeOff::JENIS;
    $halfDayLabels = [
        'before_break' => 'Sebelum Istirahat',
        'after_break' => 'Sesudah Istirahat',
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form Izin - {{ $employee->nama ?? 'Karyawan' }}</title>
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/core.css') }}">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            color: #111;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 15px;
            font-weight: 700;
            background: #f3f3f3;
        }
        .print-actions {
            display: flex;
            justify-content: flex-end;
            gap: .5rem;
            max-width: 210mm;
            margin: 10px auto 8px;
        }
        .sheet {
            width: 210mm;
            height: 113.5mm;
            margin: 0 auto 20px;
            overflow: hidden;
            
            background: #fff;
            box-shadow: 0 1px 5px rgb(0 0 0 / 12%);
        }
        .sheet-content {
            display: flex;
            flex-direction: column;
            width: 292mm;
            min-height: 206mm;
            padding: 6mm;
            transform: scale(.72);
            transform-origin: top left;
        }
        .header {
            display: grid;
            grid-template-columns: 18% 52% 30%;
            min-height: 21mm;
            border: 1px solid #222;
        }
        .brand {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 4px 6px;
            border-right: 1px solid #222;
        }
        .brand-logo {
            display: block;
            width: 100%;
            height: 18mm;
            object-fit: cover;
            object-position: center;
        }
        .heading {
            display: flex;
            flex-direction: column;
            justify-content: center;
            text-align: center;
        }
        .heading h1 { margin: 0; font-size: 23px; font-weight: 800; }
        .heading p { margin: 3px 0 0; font-size: 14px; font-weight: 700; }
        .document-info { border-left: 1px solid #222; }
        .document-info div {
            display: grid;
            grid-template-columns: 38% 62%;
            min-height: 7mm;
            border-bottom: 1px solid #aaa;
        }
        .document-info div:last-child { border-bottom: 0; }
        .document-info span { padding: 5px; font-size: 13px; font-weight: 700; }
        .document-info span:first-child { border-right: 1px solid #aaa; }
        .employee-info {
            width: 100%;
            margin-top: 7px;
            border-collapse: collapse;
        }
        .employee-info td { height: 7mm; padding: 0px 5px; }
        .employee-info .field-label { width: 18%; font-size: 12px; font-weight: 700; white-space: nowrap; }
        .employee-info .colon { width: 2%; text-align: center; font-size: 14px; font-weight: 700; }
        .employee-info .field-value { border-bottom: 1px solid #555; font-size: 15px; font-weight: 700; }
        .employee-info .types-row td { height: auto; padding-top: 20px; padding-bottom: 5px; vertical-align: top; }
        .employee-info .security-row td { height: auto; padding-top: 20px; padding-bottom: 5px; }
        .types-title { font-size: 14px; font-weight: 700; }
        .types-hint { margin-top: 4px; font-size: 12px; font-weight: 700; }
        .types-list {
            display: grid;
            grid-template-columns: repeat(3, max-content);
            align-content: start;
            column-gap: 28px;
        }
        .type-option {
            display: flex;
            align-items: flex-start;
            min-height: 7mm;
            gap: 5px;
            padding: 3px 0;
        }
        .type-option span:last-child { font-size: 14px; font-weight: 700; }
        .checkbox {
            display: inline-flex;
            flex: 0 0 12px;
            width: 12px;
            height: 12px;
            margin-top: 2px;
            align-items: center;
            justify-content: center;
            border: 1px solid #222;
            font-size: 11px;
            font-weight: 700;
        }
        .security-details {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            align-items: center;
            gap: 10px;
            font-size: 14px;
            font-weight: 700;
        }
        .approval {
            display: grid;
            grid-template-columns: 35% 32.5% 32.5%;
            min-height: 34mm;
            margin-top: 10mm;
            border: 1px solid #222;
        }
        .approval-cell { display: flex; flex-direction: column; min-height: 34mm; border-right: 1px solid #222; }
        .approval-cell:last-child { border-right: 0; }
        .approval-title {
            min-height: 8mm;
            padding: 5px;
            border-bottom: 1px solid #222;
            text-align: center;
            font-size: 12px;
            font-weight: 800;
        }
        .approval-title.date-title {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            text-align: left;
            white-space: nowrap;
            font-size: 11px;
        }
        .approval-title.date-title > span,
        .approval-date { flex-shrink: 0; white-space: nowrap; }
        .signature-name {
            margin: auto 6px 5px;
            padding-top: 4px;
            /* border-top: 1px solid #555; */
            text-align: center;
            font-size: 12px;
            font-weight: 800;
        }
        .signature-space { flex: 1; min-height: 15mm; }
        .signature-space.requester { min-height: 11mm; }
        @page { size: A4 portrait; margin: 5mm; }
        @media print {
            body { background: #fff; }
            .print-actions { display: none; }
            .sheet {
                width: auto;
                height: auto;
                min-height: 0;
                margin: 0;
                overflow: visible;
                border: 0;
                box-shadow: none;
            }
            .sheet-content {
                width: 100%;
                min-height: 143mm;
                justify-content: flex-start;
                gap: 0;
                padding: 6mm;
                transform: none;
                break-inside: avoid;
                page-break-inside: avoid;
            }
            .approval,
            .approval-cell {
                break-inside: avoid;
                page-break-inside: avoid;
            }
        }
        @media screen and (max-width: 760px) {
            .print-actions,
            .sheet { width: calc(100% - 24px); }
            .sheet { height: auto; overflow: visible; }
            .sheet-content { width: 100%; min-height: 0; padding: 12px; transform: none; }
            .header { grid-template-columns: 20% 45% 35%; }
            .types-list { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .security-details { grid-template-columns: 1fr; gap: 4px; }
            .approval { grid-template-columns: repeat(2, minmax(0, 1fr)); min-height: 34mm; }
        }
    </style>
</head>
<body>
    <div class="print-actions">
        <button class="btn btn-primary" type="button" onclick="window.print()">Cetak Form Izin</button>
        <button class="btn btn-label-secondary" type="button" onclick="window.close()">Tutup</button>
    </div>

    <main class="sheet">
      <div class="sheet-content">
        <header class="header">
            <div class="brand">
                <img class="brand-logo" src="{{ asset('assets/img/logo.jpeg') }}" alt="Logo Arjaya">
            </div>
            <div class="heading">
                <h1>FORM IZIN</h1>
                <p>PT. ARJAYA MUKTI SANTOSA</p>
            </div>
            <div class="document-info">
                <div><span>No. Doc</span><span>FM-HRGA-024</span></div>
                <div><span>Rev</span><span>00</span></div>
                <div><span>Tgl. Efektif</span><span>13-10-2023</span></div>
            </div>
        </header>

        <table class="employee-info">
            <tbody>
                <tr>
                    <td class="field-label">NAMA KARYAWAN</td>
                    <td class="colon">:</td>
                    <td class="field-value">{{ $employee->nama ?? '' }}</td>
                </tr>
                <tr>
                    <td class="field-label">BAGIAN / JABATAN</td>
                    <td class="colon">:</td>
                    <td class="field-value">
                        {{ $employee->departement ?? '' }}
                        @if ($employee && $employee->jabatan)
                            / {{ $employee->jabatan }}
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="field-label">ATASAN / PEMBERI TUGAS</td>
                    <td class="colon">:</td>
                    <td class="field-value"></td>
                </tr>
                <tr>
                    <td class="field-label">TANGGAL IZIN</td>
                    <td class="colon">:</td>
                    <td class="field-value">
                        {{ $startDate->format('d M Y') }}
                        @if (!$timeOff->tanggal_mulai->isSameDay($timeOff->tanggal_berakhir))
                            s/d {{ $endDate->format('d-m-Y') }}
                        @endif
                        @if ($timeOff->half_day_type)
                            (Setengah hari: {{ $halfDayLabels[$timeOff->half_day_type] ?? $timeOff->half_day_type }})
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="field-label">KETERANGAN</td>
                    <td class="colon">:</td>
                    <td class="field-value">{{ $timeOff->keterangan }}</td>
                </tr>
                <tr class="types-row">
                    <td class="field-label">
                        <div class="types-title">JENIS IZIN</div>
                       
                    </td>
                    <td class="colon">:</td>
                    <td class="field-value">
                        <div class="types-list">
                            @foreach ($jenisOptions as $code => $label)
                                <div class="type-option">
                                    <span class="checkbox" aria-label="{{ $timeOff->jenis === $code ? 'Dipilih' : 'Tidak dipilih' }}">
                                        {{ $timeOff->jenis === $code ? 'X' : '' }}
                                    </span>
                                    <span>{{ $label }}</span>
                                </div>
                            @endforeach
                        </div>
                    </td>
                </tr>
                <tr class="security-row">
                    <td class="field-label">PEMERIKSAAN<br>SATPAM</td>
                    <td class="colon">:</td>
                    <td class="field-value">
                        <div class="security-details">
                            <div>Jam masuk: </div>
                            <div>Jam keluar: </div>
                            <div>Paraf: </div>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>

        <section class="approval" aria-label="Tanggal pengajuan dan persetujuan">
            <div class="approval-cell">
                <div class="approval-title date-title">
                    <span>TANGGAL PENGAJUAN,</span>
                    <span class="approval-date">{{ $timeOff->created_at->format('d M Y') }}</span>
                </div>
                <div class="signature-space requester"></div>
                <div class="signature-name">KARYAWAN (TANDA TANGAN & NAMA)</div>
            </div>
            <div class="approval-cell">
                <div class="approval-title">ATASAN LANGSUNG / KADEPT</div>
                <div class="signature-space"></div>
                <div class="signature-name">NAMA, TANDA TANGAN, TANGGAL</div>
            </div>
            <div class="approval-cell">
                <div class="approval-title">HRD</div>
                <div class="signature-space"></div>
                <div class="signature-name">NAMA, TANDA TANGAN, TANGGAL</div>
            </div>
        </section>
      </div>
    </main>
</body>
</html>
