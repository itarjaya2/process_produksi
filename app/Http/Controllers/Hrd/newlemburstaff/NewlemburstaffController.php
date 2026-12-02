<?php

namespace App\Http\Controllers\Hrd\Newlemburstaff;

use App\Http\Controllers\Controller;
use App\Models\Karyawanstaff;
use App\Models\NewLemburStaff;
use App\Models\NewLemburStaffDetail;
use App\Models\User;
use App\Services\LemburKategoriService;
use App\Services\LemburActivityLogger;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class NewlemburstaffController extends Controller
{
    // =====================================================================
    // SERVICE KATEGORI LEMBUR (L1 / L2 / LM / S4)
    // =====================================================================

    public LemburKategoriService $lemburKategori;
    private LemburActivityLogger $activityLogger;

    // Simpan service yang dipakai untuk menghitung kategori lembur.
    public function __construct(LemburKategoriService $lemburKategori, LemburActivityLogger $activityLogger)
    {
        $this->lemburKategori = $lemburKategori;
        $this->activityLogger = $activityLogger;
    }

    // =====================================================================
    // 1. HALAMAN DAFTAR LEMBUR (index)
    // =====================================================================
    // Tampilkan daftar dan statistik; applyFilters() menyaring header,
    // applyDetailFilters() menyaring statistik, dan detailsToJson() menyiapkan detail.
    public function index(Request $request)
    {
        // 1a. Mulai query dari tabel header "new_lemburstaff" beserta relasi detailnya.
        $query = NewLemburStaff::query()->with(['details', 'creator']);

        // 1b. Terapkan filter (cari, status, departemen, rentang tanggal)
        //     sekaligus batasi data sesuai departemen user yang login.
        $query = $this->applyFilters($request, $query);

        // 1c. Data karyawan non-staff untuk dropdown & autofill form.
        $karyawans = Karyawanstaff::query()->orderBy('nama')->get();

        // 1d. Hitung angka ringkasan untuk kartu statistik di atas tabel.
        $base = (clone $query)->reorder()->select('new_lemburstaff.id');

        $statDetailQuery = DB::table('new_lemburstaff_details as detail')
            ->joinSub($base, 'filtered', fn ($join) => $join->on('detail.new_lemburstaff_id', '=', 'filtered.id'))
            ->selectRaw('count(*) as karyawan')
            ->selectRaw("sum(case when detail.status = 'Approve' then 1 else 0 end) as approve")
            ->selectRaw("sum(case when detail.status in ('Waiting', 'Waiting List') then 1 else 0 end) as waiting")
            ->selectRaw("sum(case when detail.status = 'Revisi' then 1 else 0 end) as revisi")
            ->selectRaw("sum(case when detail.status = 'Declined' then 1 else 0 end) as declined");

        $user = auth()->user();
        $this->applyDetailFilters($statDetailQuery, $request, $user);
        $statDetail = $statDetailQuery->first();

        $stats = [
            'pengajuan' => (int) (clone $base)->count(),
            'karyawan' => (int) ($statDetail->karyawan ?? 0),
            'waiting' => (int) ($statDetail->waiting ?? 0),
            'approve' => (int) ($statDetail->approve ?? 0),
            'revisi' => (int) ($statDetail->revisi ?? 0),
            'declined' => (int) ($statDetail->declined ?? 0),
        ];

        // 1e. Ambil 10 pengajuan terbaru (pagination).
        $lemburs = $query->latest('id')->paginate(10)->withQueryString();

        // 1f. Ubah tiap header: detail dijadikan array JSON agar view mudah
        //     memakainya. Kategori lembur juga dihitung ulang di sini.
        $lemburs->getCollection()->transform(function (NewLemburStaff $header) use ($request) {
            return $this->detailsToJson($header, true, $request);
        });

        return view('role.hrd.newlemburstaff.index', compact('lemburs', 'karyawans', 'stats'));
    }

    // =====================================================================
    // 2. HALAMAN FORM TAMBAH (create)
    // =====================================================================
    // Siapkan data karyawan staff untuk form pengajuan baru.
    public function create()
    {
        $karyawans = Karyawanstaff::query()->orderBy('nama')->get();

        return view('role.hrd.newlemburstaff.create', compact('karyawans'));
    }

    // =====================================================================
    // 3. SIMPAN PENGAJUAN BARU (store)
    // =====================================================================
    // Panggil validateInput() dan checkDuplicateEmployees(), lalu simpan header
    // serta detail melalui saveDetails() dalam satu transaksi.
    public function store(Request $request)
    {
        // 3a. Validasi seluruh input form (aturan lengkap di method validateInput).
        $data = $this->validateInput($request);

        // 3b. Pastikan jumlah baris tiap field karyawan sama.
        $rowCount = count($data['namakaryawan']);

        foreach (['departement', 'jabatan', 'mulai', 'istirahat', 'berakhir'] as $field) {
            if (count($data[$field]) !== $rowCount) {
                abort(422, 'Data setiap karyawan harus lengkap.');
            }
        }

        // 3c. Tolak karyawan yang sama (duplikat) pada tanggal yang sama.
        $this->checkDuplicateEmployees($data);

        // 3d. Tentukan status awal dari siapa yang membuat pengajuan:
        //     - Kadept & HRD -> langsung "Waiting List" (sudah lolos tahap kadept).
        //     - Pengaju/dept -> "Waiting" (menunggu persetujuan kadept dulu).
        $data['status'] = ($this->isKadept() || $this->isHrd()) ? 'Waiting List' : 'Waiting';

        // 3e. Simpan header + semua baris detail dalam satu transaksi (all-or-nothing).
        DB::transaction(function () use ($data) {
            $header = NewLemburStaff::create([
                'tgllembur' => $data['tgllembur'],
                'is_hari_besar' => $data['is_hari_besar'],
                'created_by' => auth()->id(), // siapa pembuatnya (untuk batasan edit).
                'pemberiperintah' => $data['pemberiperintah'],
            ]);

            $this->saveDetails($header, $data);
            
        });

        return redirect()->route('newlemburstaff.index')
            ->with('success', 'Pengajuan lembur berhasil disimpan.');
    }

    // =====================================================================
    // 4. DETAIL PENGAJUAN (show) -> dialihkan ke halaman edit
    // =====================================================================
    // Arahkan permintaan halaman detail ke form edit pengajuan.
    public function show(string $id)
    {
        return redirect()->route('newlemburstaff.edit', $id);
    }

    // =====================================================================
    // 5. HALAMAN FORM EDIT (edit)
    // =====================================================================
    // Periksa akses dengan authorizeEdit(), lalu siapkan data form melalui detailsToJson().
    public function edit(string $id)
    {
        $header = NewLemburStaff::with('details')->findOrFail($id);

        // Hanya pihak yang berhak (sesuai status pengajuan) yang boleh membuka form ini.
        if ($response = $this->authorizeEdit($header)) {
            return $response;
        }

        // Kadept hanya mengedit baris departemennya yang masih bisa diproses.
        $editableDetails = $this->isKadept()
            ? $this->kadeptEditableDetails($header)
            : null;
        $lembur = $this->detailsToJson($header, false, null, $editableDetails);
        $karyawans = Karyawanstaff::query()->orderBy('nama')->get();

        return view('role.hrd.newlemburstaff.edit', compact('lembur', 'karyawans'));
    }

    // =====================================================================
    // 6. PERBARUI DATA PENGAJUAN (update)
    // =====================================================================
    // Panggil validateInput(), authorizeEdit(), dan checkDuplicateEmployees()
    // sebelum memperbarui header serta mengganti detail melalui saveDetails().
    public function update(Request $request, string $id)
    {
        $header = NewLemburStaff::with('details')->findOrFail($id);

        // Hanya pihak yang berhak boleh mengubah pengajuan.
        if ($response = $this->authorizeEdit($header)) {
            return $response;
        }

        $isKadept = $this->isKadept();
        $editableDetails = $isKadept ? $this->kadeptEditableDetails($header) : null;

        // Kunci tanggal dan pemberi perintah agar nilai request tidak mengubah header.
        $request->merge([
            'tgllembur' => $header->tgllembur
                ? Carbon::parse($header->tgllembur)->format('Y-m-d')
                : null,
            'pemberiperintah' => $header->pemberiperintah,
        ]);

        // Validasi detail; tanggal dan pemberi perintah tetap memakai nilai header.
        $data = $this->validateInput($request, false);

        // Pastikan jumlah baris tiap field karyawan sama.
        $rowCount = count($data['namakaryawan']);

        foreach (['departement', 'jabatan', 'mulai', 'istirahat', 'berakhir'] as $field) {
            if (count($data[$field]) !== $rowCount) {
                abort(422, 'Data setiap karyawan harus lengkap.');
            }
        }

        // Kadept tidak boleh mengirim baris dari departemen lain.
        if ($isKadept) {
            $userDepartment = strtoupper(trim((string) auth()->user()->departement));
            foreach ($data['departement'] as $index => $department) {
                if (strtoupper(trim((string) $department)) !== $userDepartment) {
                    throw ValidationException::withMessages([
                        'departement.'.$index => 'Kadept hanya dapat mengubah karyawan departemennya sendiri.',
                    ]);
                }
            }
        }

        // Tolak duplikat karyawan di tanggal sama (kecuali header ini sendiri).
        $effectiveDate = $data['tgllembur'] ?? $header->tgllembur;
        $this->checkDuplicateEmployees(
            $data,
            $isKadept ? null : $header->id,
            $effectiveDate,
            $editableDetails?->modelKeys() ?? []
        );

        // 6e. Status TIDAK boleh diubah bebas (mencegah self-approve).
        //     - Pengaju memperbaiki pengajuan "Revisi" -> kembali ke "Waiting".
        //     - Selain itu status dipertahankan apa adanya.
        $currentStatus = $isKadept
            ? ($editableDetails->first()->status ?? 'Waiting')
            : ($header->details->first()->status ?? 'Waiting');
        $data['status'] = ($this->isRequester() && $currentStatus === 'Revisi')
            ? 'Waiting'
            : $currentStatus;

        $oldDetails = ($editableDetails ?? $header->details)->values();
        $oldHoliday = (bool) $header->is_hari_besar;

        // Perbarui detail saja; tanggal dan pemberi perintah tetap seperti semula.
        DB::transaction(function () use ($data, $header, $isKadept, $editableDetails, $oldDetails, $oldHoliday) {
            if (!$isKadept) {
                $header->is_hari_besar = $data['is_hari_besar'];
            }
            $header->save();
            $this->saveDetails($header, $data, $editableDetails?->modelKeys());
            $activityData = $data;
            if ($isKadept) {
                $activityData['is_hari_besar'] = $oldHoliday;
            }
            $this->activityLogger->updated('staff', $header, $oldDetails, $activityData, $oldHoliday);
        });

        return redirect()->route('newlemburstaff.index')
            ->with('success', 'Data lembur berhasil diperbarui.');
    }

    // =====================================================================
    // 7. UBAH STATUS / ALUR APPROVAL (updateStatus)
    // =====================================================================
    // Alur approval:
    //   1. Pengaju/dept submit  -> "Waiting"      (menunggu kadept).
    //   2. Kadept setuju        -> "Waiting List" (diteruskan ke HRD).
    //   3. HRD setuju           -> "Approve"      (final, tampil hijau).
    // Kadept & HRD boleh menolak dengan "Revisi" atau "Declined".
    // =====================================================================
    // Gunakan isKadept() dan isHrd() untuk memeriksa approver,
    // lalu ubah status hanya pada detail yang dipilih.
    public function updateStatus(Request $request, string $id)
    {
        // Kadept meneruskan Waiting menjadi Waiting List; HRD yang menentukan status akhir.
        $data = $request->validate([
            'newStatus' => ['required', 'in:Waiting,Waiting List,Approve,Revisi,Declined'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $detail = NewLemburStaffDetail::with('header')->findOrFail($id);
        $header = $detail->header;
        $currentStatus = $detail->status ?? 'Waiting';
        $user = auth()->user();

        if ($this->isKadept($user)) {
            // Kadept hanya memproses pengajuan "Waiting" milik departemennya,
            // dan hanya boleh meneruskan (Waiting List) atau menolak.
            if ($currentStatus !== 'Waiting') {
                return $this->denyAccess('Kadept hanya dapat memproses pengajuan berstatus Waiting.');
            }

            if (strtoupper(trim((string) $detail->departement)) !== strtoupper(trim((string) $user->departement))) {
                return $this->denyAccess('Pengajuan ini bukan milik departemen Anda.');
            }

            if (!in_array($data['newStatus'], ['Waiting List', 'Revisi', 'Declined'], true)) {
                return $this->denyAccess('Kadept hanya dapat meneruskan ke HRD atau menolak pengajuan.');
            }
        } elseif ($this->isHrd($user)) {
            // HRD memproses pengajuan "Waiting List", dan hanya boleh
            // menyetujui (Approve) atau menolak (Revisi/Declined).
            if ($currentStatus !== 'Waiting List') {
                return $this->denyAccess('HRD hanya dapat memproses pengajuan berstatus Waiting List.');
            }

            if (!in_array($data['newStatus'], ['Approve', 'Revisi', 'Declined'], true)) {
                return $this->denyAccess('Status tidak valid untuk HRD.');
            }
        } else {
            // Pengaju & role lain tidak diizinkan mengubah status.
            return $this->denyAccess('Anda tidak diizinkan mengubah status pengajuan.');
        }

        // Status approval berlaku untuk baris karyawan yang dipilih, bukan seluruh header.
        $oldStatus = $currentStatus;
        $oldNote = $detail->note;
        DB::transaction(function () use ($detail, $data, $header, $oldStatus, $oldNote) {
            $detail->status = $data['newStatus'];
            $detail->note = $data['note'] ?? null;
            $detail->save();
            $this->activityLogger->statusChanged('staff', $header->id, $detail, $oldStatus, $detail->status, $oldNote);
        });

        return redirect()->back()->with('success', 'Status pengajuan berhasil diperbarui.');
    }

    // Bulk approve: Kadept meneruskan Waiting ke Waiting List, HRD menyetujui Waiting List.
    public function bulkApprove(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'detail_ids' => ['required', 'array', 'min:1', 'max:500'],
            'detail_ids.*' => ['required', 'integer', 'distinct', 'exists:new_lemburstaff_details,id'],
        ]);

        $user = auth()->user();
        $isKadept = $this->isKadept($user);
        $isHrd = $this->isHrd($user);

        if (!$isKadept && !$isHrd) {
            return $this->denyAccess('Anda tidak diizinkan melakukan bulk approve.');
        }

        $expectedStatus = $isKadept ? 'Waiting' : 'Waiting List';
        $nextStatus = $isKadept ? 'Waiting List' : 'Approve';
        $updatedCount = DB::transaction(function () use ($data, $user, $isKadept, $expectedStatus, $nextStatus) {
            $details = NewLemburStaffDetail::whereIn('id', $data['detail_ids'])
                ->lockForUpdate()
                ->get();

            if ($details->count() !== count($data['detail_ids'])) {
                return 0;
            }

            foreach ($details as $detail) {
                if (($detail->status ?? 'Waiting') !== $expectedStatus) {
                    return 0;
                }

                if ($isKadept && (
                    trim((string) $user->departement) === ''
                    || strtoupper(trim((string) $detail->departement)) !== strtoupper(trim((string) $user->departement))
                )) {
                    return 0;
                }
            }

            foreach ($details as $detail) {
                $oldStatus = $detail->status ?? 'Waiting';
                $detail->status = $nextStatus;
                $detail->save();
                $this->activityLogger->statusChanged(
                    'staff',
                    (int) $detail->new_lemburstaff_id,
                    $detail,
                    $oldStatus,
                    $nextStatus,
                    $detail->note
                );
            }

            return $details->count();
        });

        if ($updatedCount === 0) {
            return $this->denyAccess('Sebagian pilihan sudah berubah atau bukan wewenang Anda. Tidak ada status yang diubah.');
        }

        return redirect()->route('newlemburstaff.index')
            ->with('success', "{$updatedCount} pengajuan berhasil diproses menjadi {$nextStatus}.");
    }

    // =====================================================================
    // 8. EXPORT KE EXCEL (export) -> HRD dan Kadept
    // =====================================================================
    // Gunakan isHrd() untuk membatasi akses, applyFilters() untuk menyaring header,
    // filterDetails() untuk menyaring baris, dan service kategori untuk hitung jam.
    public function export(Request $request)
    {
        // HRD dan Kadept boleh export; filter tetap membatasi data Kadept ke departemennya.
        $user = auth()->user();

        // if (!$this->isHrd($user) && !$this->isKadept($user)) {
        //     return $this->denyAccess('Hanya HRD dan Kadept yang dapat mengekspor data lembur.');
        // }

        // 9b. Terapkan filter yang sama dengan halaman daftar.
        $query = NewLemburStaff::query()->with('details');
        $query = $this->applyFilters($request, $query);

        // 9c. Bangun spreadsheet.
        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Lembur Staff');

        $sheet->fromArray([
            'TANGGAL', 'ID HEADER / GROUP', 'STATUS', 'NAMA KARYAWAN', 'NPK', 'DEPARTEMEN',
            'JABATAN', 'MULAI', 'BERAKHIR', 'ISTIRAHAT (MENIT)', 'TOTAL JAM',
        ], null, 'A1');
        $sheet->setCellValue('L1', 'LEMBUR');
        $sheet->fromArray(LemburKategoriService::EXPORT_CATEGORY_CODES, null, 'L2');
        $sheet->fromArray([
            'PEKERJAAN', 'HASIL LEMBUR', 'UNIT', 'KETERANGAN', 'PEMBERI PERINTAH',
        ], null, 'Q1');

        foreach (['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'Q', 'R', 'S', 'T', 'U'] as $column) {
            $sheet->mergeCells($column.'1:'.$column.'2');
        }
        $sheet->mergeCells('L1:P1');
        $sheet->getStyle('A1:U2')->getFont()->setBold(true);
        $sheet->getStyle('A1:U2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A1:U2')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('A1:U2')->getAlignment()->setWrapText(true);
        $sheet->getStyle('A1:U2')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('E9EFF7');
        $sheet->getRowDimension(1)->setRowHeight(22);
        $sheet->getRowDimension(2)->setRowHeight(20);

        $row = 3;

        $query->latest('id')->chunk(500, function ($headers) use ($sheet, &$row, $request) {
            foreach ($headers as $header) {
                foreach ($this->filterDetails($header->details, $request, true) as $detail) {
                    // Hitung total jam dan alokasi setiap kategori dari waktu aktual.
                    $totalJam = null;
                    $categoryExportValues = $this->lemburKategori->exportValuesByCategory([]);
                    if ($detail->mulai && $detail->berakhir) {
                        $hasil = $this->lemburKategori->determine(
                            Carbon::parse($detail->mulai),
                            Carbon::parse($detail->berakhir),
                            (int) $detail->istirahat,
                            LemburKategoriService::GOLONGAN_STAFF,
                            $detail->namakaryawan,
                            (bool) $header->is_hari_besar
                        );
                        $categoryExportValues = $this->lemburKategori->exportValuesByCategory($hasil['segments']);
                        $totalJam = round($hasil['total_menit'] / 60, 2);
                    }

                    $sheet->setCellValue('A'.$row, $header->tgllembur ? Carbon::parse($header->tgllembur)->format('d-m-Y') : '-');
                    $sheet->setCellValue('B'.$row, $header->id);
                    $sheet->setCellValue('C'.$row, $detail->status ?? '-');
                    $sheet->setCellValue('D'.$row, $detail->namakaryawan ?? '-');
                    $sheet->setCellValue('E'.$row, $detail->npk ?? '-');
                    $sheet->setCellValue('F'.$row, $detail->departement ?? '-');
                    $sheet->setCellValue('G'.$row, $detail->jabatan ?? '-');
                    $sheet->setCellValue('H'.$row, $detail->mulai ? Carbon::parse($detail->mulai)->format('d-m-Y H:i') : '-');
                    $sheet->setCellValue('I'.$row, $detail->berakhir ? Carbon::parse($detail->berakhir)->format('d-m-Y H:i') : '-');
                    $sheet->setCellValue('J'.$row, (int) $detail->istirahat);
                    $sheet->setCellValue('K'.$row, $totalJam ?? '-');
                    foreach (LemburKategoriService::EXPORT_CATEGORY_CODES as $index => $category) {
                        $column = Coordinate::stringFromColumnIndex(12 + $index);
                        $sheet->setCellValue($column.$row, $categoryExportValues[$category]);
                    }
                    $sheet->setCellValue('Q'.$row, $detail->pekerjaan ?? '-');
                    $sheet->setCellValue('R'.$row, $detail->hasillembur ?? '-');
                    $sheet->setCellValue('S'.$row, $detail->unit ?? '-');
                    $sheet->setCellValue('T'.$row, $detail->keteranganpekerjaan ?? '-');
                    $sheet->setCellValue('U'.$row, $header->pemberiperintah ?? '-');

                    $row++;
                }
            }
        });

        if ($row > 3) {
            $lastDataRow = $row - 1;
            $sheet->getStyle('K3:K'.$lastDataRow)->getNumberFormat()->setFormatCode('0.00');
            $sheet->getStyle('L3:M'.$lastDataRow)->getNumberFormat()->setFormatCode('0.00');
            $sheet->getStyle('N3:P'.$lastDataRow)->getNumberFormat()->setFormatCode('0');
        }

        // 9d. Lebarkan kolom agar mudah dibaca.
        foreach (range('A', 'U') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        // 9e. Kirim file Excel ke browser (tanpa teks tambahan yang merusak file).
        $writer = new Xlsx($spreadsheet);

        if (ob_get_contents()) {
            ob_end_clean();
        }

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="lembur_staff_'.date('Ymd_His').'.xlsx"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }

    // =====================================================================
    // ================== BAGIAN PEMBANTU (HELPER) ==========================
    // =====================================================================

    // ---------------------------------------------------------------------
    // Terapkan filter daftar untuk index dan export; isHrd() menentukan
    // apakah data dibatasi ke departemen user.
    // ---------------------------------------------------------------------
    public function applyFilters(Request $request, $query)
    {
        // Batasi departemen: HRD melihat semua, selain HRD hanya departemennya.
        $user = auth()->user();

        $query->whereHas('details', function ($details) use ($user, $request) {
            $this->applyRoleStatusVisibility($details, $user);

            if ($user && !$this->isHrd($user)) {
                if ($user->departement) {
                    $details->where('departement', $user->departement);
                } else {
                    $details->whereRaw('1 = 0');
                }
            }

            if ($request->filled('search')) {
                $search = $request->input('search');
                $details->where(function ($matches) use ($search) {
                    $matches->where('namakaryawan', 'like', '%'.$search.'%')
                        ->orWhere('departement', 'like', '%'.$search.'%')
                        ->orWhere('npk', 'like', '%'.$search.'%');
                });
            }

            if ($request->filled('status')) {
                $details->where('status', $request->input('status'));
            }

            if ((!$user || $this->isHrd($user))
                && $request->filled('departement')
                && $request->input('departement') !== 'ALL') {
                $details->where('departement', $request->input('departement'));
            }
        });

        // Rentang tanggal mulai.
        if ($request->filled('tgl_mulai')) {
            $query->whereDate('tgllembur', '>=', $request->input('tgl_mulai'));
        }

        // Rentang tanggal akhir.
        if ($request->filled('tgl_akhir')) {
            $query->whereDate('tgllembur', '<=', $request->input('tgl_akhir'));
        }

        return $query;
    }

    // ---------------------------------------------------------------------
    // Validasi input store/update; isHrd() menentukan aturan tanggal,
    // lalu NPK diambil dari master karyawan staff.
    // ---------------------------------------------------------------------
    public function validateInput(Request $request, bool $dateRequired = true): array
    {
        // Setiap karyawan dikirim sebagai array sejajar (index sama antar field).
        $rules = [
            'namakaryawan' => ['required', 'array', 'min:1'],
            'namakaryawan.*' => ['required', 'string', 'max:255'],
            'departement' => ['required', 'array', 'min:1'],
            'departement.*' => ['required', 'string', 'max:255'],
            'jabatan' => ['required', 'array', 'min:1'],
            'jabatan.*' => ['required', 'string', 'max:255'],
            'mulai' => ['required', 'array', 'min:1'],
            'mulai.*' => ['required', 'date'],
            'istirahat' => ['required', 'array', 'min:1'],
            'istirahat.*' => ['required', 'integer', 'min:0', 'max:1440'],
            'berakhir' => ['required', 'array', 'min:1'],
            'berakhir.*' => ['required', 'date'],
            'pemberiperintah' => [$dateRequired ? 'required' : 'nullable', 'string', 'max:255'],
            'is_hari_besar' => ['sometimes', 'boolean'],
            'pekerjaan' => ['nullable', 'array'],
            'pekerjaan.*' => ['nullable', 'string', 'max:255'],
            'hasillembur' => ['nullable', 'array'],
            'hasillembur.*' => ['nullable', 'string', 'max:255'],
            'unit' => ['nullable', 'array'],
            'unit.*' => ['nullable', 'string', 'max:255'],
            'keteranganpekerjaan' => ['nullable', 'array'],
            'keteranganpekerjaan.*' => ['nullable', 'string'],
        ];

        // Tanggal wajib saat store, opsional saat update.
        if ($dateRequired) {
            $rules['tgllembur'] = ['required', 'date'];
        } else {
            $rules['tgllembur'] = ['sometimes', 'nullable', 'date'];
        }

        $validated = $request->validate($rules);
        $validated['is_hari_besar'] = $request->boolean('is_hari_besar');

        // Ambil NPK dari master karyawan agar tidak bergantung pada nilai dari browser.
        $npkByName = Karyawanstaff::query()
            ->whereIn('nama', $validated['namakaryawan'])
            ->pluck('npk', 'nama');
        $validated['npk'] = array_map(
            fn ($name) => $npkByName->get($name),
            $validated['namakaryawan']
        );
        $request->merge(['npk' => $validated['npk']]);

        // Tolak pengajuan jika NPK karyawan belum tersedia di master.
        foreach ($validated['npk'] as $index => $npk) {
            if (trim((string) $npk) === '') {
                $name = $validated['namakaryawan'][$index];
                throw ValidationException::withMessages([
                    'npk.'.$index => 'NPK untuk '.$name.' belum terdaftar. Lengkapi NPK pada master karyawan terlebih dahulu.',
                ]);
            }
        }

        // Validasi tambahan 1: non-HRD boleh memilih H-1 atau tanggal setelahnya.
        // Tanggal lebih lama dari H-1 hanya boleh dipilih HRD.
        if (!empty($validated['tgllembur']) && !$this->isHrd()) {
            $limitDate = Carbon::today()->subDay()->format('Y-m-d');
            $inputDate = Carbon::parse($validated['tgllembur'])->format('Y-m-d');

            if ($inputDate < $limitDate) {
                throw ValidationException::withMessages([
                    'tgllembur' => 'Tanggal lembur tidak boleh sebelum H-1 ('.$limitDate.'). Backdate lebih lama hanya bisa dilakukan HRD.',
                ]);
            }
        }

        // Untuk lembur lewat tengah malam, tanggal berakhir harus diisi keesokan hari.
        foreach ($validated['berakhir'] as $index => $end) {
            $start = $validated['mulai'][$index] ?? null;
            if ($start && $end) {
                $startAt = Carbon::parse($start);
                $endAt = Carbon::parse($end);

                if ($endAt->lessThan($startAt)) {
                    throw ValidationException::withMessages([
                        'berakhir.'.$index => 'Jam berakhir harus setelah jam mulai. Untuk lembur lewat tengah malam, pilih tanggal berikutnya.',
                    ]);
                }
            }
        }

        // Validasi tambahan 3: tanggal mulai harus sama dengan tanggal lembur.
        // Berakhir boleh lewat tengah malam ke hari berikutnya, jadi tidak dicek.
        if (!empty($validated['tgllembur'])) {
            $lemburDate = Carbon::parse($validated['tgllembur'])->format('Y-m-d');

            foreach ($validated['mulai'] as $index => $start) {
                if ($start && Carbon::parse($start)->format('Y-m-d') !== $lemburDate) {
                    throw ValidationException::withMessages([
                        'mulai.'.$index => 'Jam mulai harus berada pada tanggal lembur ('.$lemburDate.').',
                    ]);
                }
            }
        }

        return $validated;
    }

    // ---------------------------------------------------------------------
    // Cegah jadwal lembur yang sama untuk karyawan yang sama pada tanggal yang sama.
    // Karyawan boleh muncul lagi jika jam mulai atau berakhirnya berbeda.
    // ---------------------------------------------------------------------
    public function checkDuplicateEmployees(
        array $data,
        ?int $excludeHeaderId = null,
        ?string $lemburDate = null,
        array $excludeDetailIds = []
    ): void
    {
        $lemburDate = $lemburDate ?: ($data['tgllembur'] ?? null);

        // Baris karyawan yang sama harus berurutan; jadwal baru mulai setelah jadwal sebelumnya selesai.
        $lastEndByNpk = [];

        foreach ($data['npk'] as $index => $npk) {
            $npkKey = strtolower(trim((string) $npk));
            $start = Carbon::parse($data['mulai'][$index]);
            $end = Carbon::parse($data['berakhir'][$index]);
            $name = $data['namakaryawan'][$index] ?? $npk;

               if ($npkKey !== '' && isset($lastEndByNpk[$npkKey]) && $start->lessThanOrEqualTo($lastEndByNpk[$npkKey])) {
                    throw ValidationException::withMessages([
                        'mulai.'.$index => 'Jam mulai '.$name.' harus setelah jam berakhir pada baris sebelumnya.',
                    ]);
                }

            if ($npkKey !== '') {
                $lastEndByNpk[$npkKey] = $end;
            }
        }

        // Cek jadwal di pengajuan lain pada tanggal sama agar jam lembur tidak tumpang tindih.
        foreach ($data['npk'] as $index => $npk) {
                $name = $data['namakaryawan'][$index] ?? $npk;
                $query = NewLemburStaffDetail::query()
                    ->where('npk', $npk);

            // Saat update, abaikan baris yang sedang diperbarui.
            if ($excludeHeaderId !== null) {
                $query->where('new_lemburstaff_id', '!=', $excludeHeaderId);
            }
            if ($excludeDetailIds !== []) {
                $query->whereNotIn('id', $excludeDetailIds);
            }

            // Bandingkan pada tanggal lembur yang sama.
            if ($lemburDate) {
                $query->whereHas('header', function ($q) use ($lemburDate) {
                    $q->whereDate('tgllembur', $lemburDate);
                });
            }

            $start = Carbon::parse($data['mulai'][$index]);
            $end = Carbon::parse($data['berakhir'][$index]);
            $scheduleOverlaps = $query->get(['mulai', 'berakhir'])->contains(
                fn ($detail) => $detail->mulai
                    && $detail->berakhir
                    && $start->lessThanOrEqualTo(Carbon::parse($detail->berakhir))
                    && $end->greaterThanOrEqualTo(Carbon::parse($detail->mulai))
            );

            if ($scheduleOverlaps) {
                throw ValidationException::withMessages([
                    'mulai.'.$index => 'Jadwal lembur '.$name.' bertumpang tindih dengan jadwal lain pada tanggal '.$lemburDate.'.',
                ]);
            }
        }
    }

    // ---------------------------------------------------------------------
    // Simpan ulang detail; edit Kadept hanya mengganti baris yang diizinkan.
    // Total jam tidak disimpan; nilainya selalu diturunkan dari waktu mulai/selesai dan istirahat.
    // ---------------------------------------------------------------------
    public function saveDetails(NewLemburStaff $header, array $data, ?array $replaceDetailIds = null): void
    {
        // Saat edit Kadept, ganti hanya baris yang memang boleh diedit.
        if ($replaceDetailIds === null) {
            $header->details()->delete();
        } elseif ($replaceDetailIds !== []) {
            $header->details()->whereIn('id', $replaceDetailIds)->delete();
        }

        foreach ($data['namakaryawan'] as $index => $name) {
            NewLemburStaffDetail::create([
                'new_lemburstaff_id' => $header->id,
                'npk' => $data['npk'][$index] ?? null,
                'departement' => $data['departement'][$index],
                'namakaryawan' => $name,
                'jabatan' => $data['jabatan'][$index],
                'mulai' => $data['mulai'][$index],
                'istirahat' => $data['istirahat'][$index],
                'berakhir' => $data['berakhir'][$index],
                'pekerjaan' => $data['pekerjaan'][$index] ?? null,
                'keteranganpekerjaan' => $data['keteranganpekerjaan'][$index] ?? null,
                'hasillembur' => $data['hasillembur'][$index] ?? null,
                'unit' => $data['unit'][$index] ?? null,
                'status' => $data['status'],
            ]);
        }
    }

    // ---------------------------------------------------------------------
    // Ubah detail menjadi array JSON untuk view; filterDetails() memilih baris
    // yang sesuai, lalu service kategori menghitung kategori dan total jam.
    // ---------------------------------------------------------------------
    public function detailsToJson(
        NewLemburStaff $header,
        bool $scopeByDepartment = false,
        ?Request $request = null,
        ?Collection $detailsOverride = null
    ): NewLemburStaff
    {
        $allDetails = $header->details;
        $header->setAttribute('edit_status', $allDetails->first()?->status ?? 'Waiting');
        $details = $detailsOverride ?? (($scopeByDepartment || $request)
            ? $this->filterDetails($allDetails, $request ?? new Request, $scopeByDepartment)
            : $allDetails);

        // Pasang tiap kolom detail sebagai array JSON (sejajar antar field).
        $header->setAttribute('detail_ids', $details->pluck('id')->values()->toJson());
        $header->setAttribute('statuses', $details->pluck('status')->values()->toJson());
        $header->setAttribute('namakaryawan', $details->pluck('namakaryawan')->values()->toJson());
        $header->setAttribute('npk', $details->pluck('npk')->values()->toJson());
        $header->setAttribute('departement', $details->pluck('departement')->values()->toJson());
        $header->setAttribute('jabatan', $details->pluck('jabatan')->values()->toJson());
        $header->setAttribute('mulai', $details->pluck('mulai')->values()->toJson());
        $header->setAttribute('istirahat', $details->pluck('istirahat')->values()->toJson());
        $header->setAttribute('berakhir', $details->pluck('berakhir')->values()->toJson());
        $header->setAttribute('pekerjaan', $details->pluck('pekerjaan')->values()->toJson());
        $header->setAttribute('keteranganpekerjaan', $details->pluck('keteranganpekerjaan')->values()->toJson());
        $header->setAttribute('hasillembur', $details->pluck('hasillembur')->values()->toJson());
        $header->setAttribute('unit', $details->pluck('unit')->values()->toJson());

        // Hitung kategori otomatis untuk tiap baris.
        $kategoris = [];
        $totalJams = [];

        foreach ($details as $detail) {
            if ($detail->mulai && $detail->berakhir) {
                $hasil = $this->lemburKategori->determine(
                    Carbon::parse($detail->mulai),
                    Carbon::parse($detail->berakhir),
                    (int) $detail->istirahat,
                    LemburKategoriService::GOLONGAN_STAFF,
                    $detail->namakaryawan,
                    (bool) $header->is_hari_besar
                );

                $kategoris[] = $hasil['kategori'];
                $totalJams[] = sprintf('%02d:%02d', intdiv($hasil['total_menit'], 60), $hasil['total_menit'] % 60);
            } else {
                $kategoris[] = '';
                $totalJams[] = '';
            }
        }

        $header->setAttribute('kategori', json_encode($kategoris));
        $header->setAttribute('totaljam', json_encode($totalJams));

        // Status dan catatan diambil dari detail pertama.
        $header->setAttribute('status', $details->first()?->status);
        $header->setAttribute('note', $details->first()?->note);

        return $header;
    }

    // Menyaring query database untuk statistik; isHrd() menentukan batas departemen.
    private function applyDetailFilters($query, Request $request, ?User $user): void
    {
        $this->applyRoleStatusVisibility($query, $user, 'detail.status');

        if ($user && !$this->isHrd($user)) {
            if ($user->departement) {
                $query->where('detail.departement', $user->departement);
            } else {
                $query->whereRaw('1 = 0');
            }
        } elseif ($request->filled('departement') && $request->input('departement') !== 'ALL') {
            $query->where('detail.departement', $request->input('departement'));
        }

        if ($request->filled('status')) {
            $query->where('detail.status', $request->input('status'));
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($details) use ($search) {
                $details->where('detail.namakaryawan', 'like', '%'.$search.'%')
                    ->orWhere('detail.departement', 'like', '%'.$search.'%')
                    ->orWhere('detail.npk', 'like', '%'.$search.'%');
            });
        }
    }

    // Menyaring detail yang sudah dimuat untuk tabel/ekspor; isHrd() menentukan
    // apakah filter departemen profil user perlu diterapkan.
    private function filterDetails(Collection $details, Request $request, bool $scopeByDepartment): Collection
    {
        $user = auth()->user();
        $hiddenStatus = $this->hiddenPendingStatus($user);

        if ($hiddenStatus !== null) {
            $details = $details->filter(
                fn ($detail) => ($detail->status ?? 'Waiting') !== $hiddenStatus
            );
        }

        if ($scopeByDepartment && $user && !$this->isHrd($user)) {
            if (!$user->departement) {
                return collect();
            }

            $details = $details->filter(fn ($detail) => $detail->departement === $user->departement);
        } elseif ($this->isHrd($user)
            && $request->filled('departement')
            && $request->input('departement') !== 'ALL') {
            $department = $request->input('departement');
            $details = $details->filter(fn ($detail) => $detail->departement === $department);
        }

        if ($request->filled('status')) {
            $status = $request->input('status');
            $details = $details->filter(fn ($detail) => $detail->status === $status);
        }

        if ($request->filled('search')) {
            $search = mb_strtolower($request->input('search'));
            $details = $details->filter(fn ($detail) => str_contains(mb_strtolower((string) $detail->namakaryawan), $search)
                || str_contains(mb_strtolower((string) $detail->departement), $search)
                || str_contains(mb_strtolower((string) $detail->npk), $search));
        }

        return $details->values();
    }

    // HRD tidak melihat Waiting; Kadept dapat melihat Waiting dan Waiting List.
    private function hiddenPendingStatus(?User $user): ?string
    {
        // Hanya baris Waiting yang disembunyikan dari HRD.
        return $this->isHrd($user) ? 'Waiting' : null;
    }

    // Terapkan batas status yang sama pada query tabel dan statistik.
    private function applyRoleStatusVisibility($query, ?User $user, string $column = 'status'): void
    {
        $hiddenStatus = $this->hiddenPendingStatus($user);

        if ($hiddenStatus === null) {
            return;
        }

        if ($hiddenStatus === 'Waiting') {
            $query->whereNotNull($column)->where($column, '!=', $hiddenStatus);

            return;
        }

        $query->where(function ($statuses) use ($column, $hiddenStatus) {
            $statuses->whereNull($column)->orWhere($column, '!=', $hiddenStatus);
        });
    }

    // ---------------------------------------------------------------------
    // Cek izin edit berdasarkan status dan departemen pengguna.
    // Aturan siapa yang boleh MENGEDIT data pengajuan berdasarkan statusnya:
    //   - "Waiting"      : pengaju boleh edit miliknya; HRD boleh edit.
    //   - "Waiting" dan "Waiting List" : kadept hanya untuk baris departemennya.
    //   - "Revisi"       : pengaju boleh edit (memperbaiki); HRD boleh edit.
    //   - "Approve"      : hanya HRD.
    //   - "Declined"     : hanya HRD.
    // ---------------------------------------------------------------------
    public function authorizeEdit(NewLemburStaff $header): ?RedirectResponse
    {
        $user = auth()->user();
        $status = $header->details->first()->status ?? 'Waiting';

        // HRD boleh edit semua pengajuan.
        if ($this->isHrd($user)) {
            return null;
        }

        // Pengaju hanya boleh edit miliknya saat Waiting atau Revisi.
        if ($this->isRequester($user) && in_array($status, ['Waiting', 'Revisi'], true)) {
            if ((int) $header->created_by !== (int) $user->id) {
                return $this->denyAccess('Anda hanya dapat mengubah pengajuan yang Anda buat sendiri.');
            }

            return null;
        }

        // Kadept boleh edit Waiting dan Waiting List milik departemennya.
        if ($this->isKadept($user) && $this->kadeptEditableDetails($header, $user)->isNotEmpty()) {
            return null;
        }

        return $this->denyAccess('Anda tidak diizinkan mengubah pengajuan pada status ini.');
    }

    private function denyAccess(string $message): RedirectResponse
    {
        return redirect()->route('newlemburstaff.index')
            ->with('access_denied_message', $message);
    }

    // ---------------------------------------------------------------------
    // Cek role user (pembantu kecil, dipakai di banyak tempat).
    // ---------------------------------------------------------------------

    // HRD = user dengan departemen "HRGA" (bukan role tertentu).
    // tambah manager
    public function isHrd(?User $user = null): bool
    {
        $user = $user ?: auth()->user();

        return $user !== null
            && (
        strtoupper(trim((string) $user->departement)) === 'HRGA'
        || $user->roles === 'manager'
    );
    }

    // Kadept = role "kadept" yang bukan bagian HRGA; isHrd() mengecualikan HRGA.
    public function isKadept(?User $user = null): bool
    {
        $user = $user ?: auth()->user();

        return $user !== null
            && $user->roles === 'kadept'
            && !$this->isHrd($user);
    }

    // Pengaju = role "user" atau "dept" (keduanya setara).
    public function isRequester(?User $user = null): bool
    {
        $user = $user ?: auth()->user();

        return $user !== null && in_array($user->roles, ['user', 'dept'], true);
    }

    // Apakah pengajuan berisi karyawan dari departemen user? (untuk kadept).
    public function belongsToDepartment(NewLemburStaff $header, ?User $user = null): bool
    {
        $user = $user ?: auth()->user();

        if (!$user || !$user->departement) {
            return false;
        }

        $targetDept = strtoupper(trim((string) $user->departement));

        return $header->details->contains(
            fn ($detail) => strtoupper(trim((string) $detail->departement)) === $targetDept
        );
    }

    // Ambil baris departemen Kadept yang statusnya masih boleh diedit.
    private function kadeptEditableDetails(NewLemburStaff $header, ?User $user = null): Collection
    {
        $user = $user ?: auth()->user();
        if (!$user || !$user->departement) {
            return collect();
        }

        $targetDepartment = strtoupper(trim((string) $user->departement));

        return $header->details->filter(fn ($detail) =>
            strtoupper(trim((string) $detail->departement)) === $targetDepartment
            && in_array($detail->status ?? 'Waiting', ['Waiting', 'Waiting List'], true)
        )->values();
    }
}
