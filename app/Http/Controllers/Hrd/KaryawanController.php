<?php

namespace App\Http\Controllers\Hrd;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\Departemen;
use App\Models\Karyawan;
use App\Models\OnboardingTask;
use App\Models\TrainingParticipant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use RuntimeException;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class KaryawanController extends Controller
{
    // Alur: hitung ringkasan status, terapkan pencarian/filter/urutan, lalu tampilkan daftar berhalaman.
    public function index(Request $request)
    {
        $totalKaryawan = Karyawan::count();
        $totalKaryawanAktif = Karyawan::where('status', 'AKTIF')->count();
        $totalKaryawanOnboarding = Karyawan::where('status', 'ONBOARDING')->count();
        $totalKaryawanOffboarding = Karyawan::where('status', 'OFFBOARDING')->count();
        $totalKaryawanNonaktif = Karyawan::whereIn('status', ['TIDAK AKTIF', 'TIDAKAKTIF'])->count();

        $query = Karyawan::query()->withCount([
            'onboardingAssignments as onboarding_tasks_count',
            'onboardingAssignments as onboarding_tasks_completed_count' => fn ($query) => $query->where('status', 'selesai'),
            'offboardingAssignments as offboarding_tasks_count',
            'offboardingAssignments as offboarding_tasks_completed_count' => fn ($query) => $query->where('status', 'selesai'),
        ]);
        if ($request->filled('search')) {
            $searchValue = trim($request->input('search'));
            $query->where(function ($query) use ($searchValue) {
                $query->where('id', $searchValue)
                    ->orWhere('nama', 'like', '%'.$searchValue.'%')
                    ->orWhere('npk', 'like', '%'.$searchValue.'%')
                    ->orWhere('departement', 'like', '%'.$searchValue.'%')
                    ->orWhere('jabatan', 'like', '%'.$searchValue.'%')
                    ->orWhere('golonganjabatan', 'like', '%'.$searchValue.'%')
                    ->orWhere('bagian', 'like', '%'.$searchValue.'%');
            });
        }

        $status = $request->input('status');
        if (in_array($status, ['TIDAK AKTIF', 'TIDAKAKTIF'], true)) {
            $query->whereIn('status', ['TIDAK AKTIF', 'TIDAKAKTIF']);
        } elseif (in_array($status, ['AKTIF', 'ONBOARDING', 'OFFBOARDING'], true)) {
            $query->where('status', $status);
        }

        if ($request->filled('departement')) {
            $query->where('departement', $request->input('departement'));
        }

        $contractSortApplied = $this->applyContractFilter($query, $request);
        if (! $contractSortApplied) {
            switch ($request->input('sort_by')) {
                case 'asc':
                    $query->orderBy('id');
                    break;
                case 'desc':
                    $query->orderByDesc('id');
                    break;
                case 'descnama':
                    $query->orderByDesc('nama');
                    break;
                case 'ascnama':
                    $query->orderBy('nama');
                    break;
                case 'ascmasuk':
                    $query->orderBy('tglmasuk')->orderBy('id');
                    break;
                case 'descmasuk':
                    $query->orderByDesc('tglmasuk')->orderByDesc('id');
                    break;
                default:
                    $query->orderByDesc('id');
                    break;
            }
        }

        $karyawans = $query->paginate(15)->withQueryString();
        $departements = Departemen::query()->orderBy('nama_departemen')->pluck('nama_departemen');

        return view('role.hrd.karyawan.karyawandept.listkaryawan', compact(
            'karyawans',
            'totalKaryawan',
            'totalKaryawanAktif',
            'totalKaryawanOnboarding',
            'totalKaryawanOffboarding',
            'totalKaryawanNonaktif',
            'departements'
        ));
    }

    // Alur: terapkan filter daftar yang sama, tulis semua hasil ke Excel, lalu unduh file.
    public function export(Request $request)
    {
        $query = Karyawan::query();
        if ($request->filled('search')) {
            $searchValue = trim($request->input('search'));
            $query->where(function ($query) use ($searchValue) {
                $query->where('id', $searchValue)
                    ->orWhere('nama', 'like', '%'.$searchValue.'%')
                    ->orWhere('npk', 'like', '%'.$searchValue.'%')
                    ->orWhere('departement', 'like', '%'.$searchValue.'%')
                    ->orWhere('jabatan', 'like', '%'.$searchValue.'%')
                    ->orWhere('golonganjabatan', 'like', '%'.$searchValue.'%')
                    ->orWhere('bagian', 'like', '%'.$searchValue.'%');
            });
        }

        $status = $request->input('status');
        if (in_array($status, ['TIDAK AKTIF', 'TIDAKAKTIF'], true)) {
            $query->whereIn('status', ['TIDAK AKTIF', 'TIDAKAKTIF']);
        } elseif (in_array($status, ['AKTIF', 'ONBOARDING', 'OFFBOARDING'], true)) {
            $query->where('status', $status);
        }

        if ($request->filled('departement')) {
            $query->where('departement', $request->input('departement'));
        }

        $this->applyContractFilter($query, $request);

        switch ($request->input('sort_by')) {
            case 'asc':
                $query->orderBy('id');
                break;
            case 'desc':
                $query->orderByDesc('id');
                break;
            case 'descnama':
                $query->orderByDesc('nama');
                break;
            case 'ascnama':
                $query->orderBy('nama');
                break;
            case 'ascmasuk':
                $query->orderBy('tglmasuk')->orderBy('id');
                break;
            case 'descmasuk':
                $query->orderByDesc('tglmasuk')->orderByDesc('id');
                break;
            default:
                $query->orderByDesc('id');
                break;
        }

        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Karyawan Non-Staff');
        $sheet->fromArray([
            'ID', 'NAMA', 'NPK', 'DEPARTEMEN', 'JABATAN', 'GOLONGAN JABATAN',
            'BAGIAN', 'MULAI KONTRAK', 'KONTRAK BERAKHIR', 'SISA KONTRAK', 'STATUS',
        ], null, 'A1');
        $sheet->getStyle('A1:K1')->getFont()->setBold(true);
        $sheet->getStyle('A1:K1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A1:K1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('A1:K1')->getAlignment()->setWrapText(true);
        $sheet->getStyle('A1:K1')->getFill()->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setRGB('E9EFF7');
        $sheet->getRowDimension(1)->setRowHeight(30);

        $row = 2;
        $query->chunk(500, function ($karyawans) use ($sheet, &$row): void {
            foreach ($karyawans as $karyawan) {
                $contractEndDate = $karyawan->kontrak_berakhir
                    ? \Illuminate\Support\Carbon::parse($karyawan->kontrak_berakhir)->startOfDay()
                    : null;
                $contractDaysRemaining = $contractEndDate
                    ? today()->diffInDays($contractEndDate, false)
                    : null;
                $remainingContract = match (true) {
                    $contractDaysRemaining === null => 'Tidak ditentukan',
                    $contractDaysRemaining < 0 => 'Kontrak Berakhir',
                    $contractDaysRemaining == 0 => 'Berakhir hari ini',
                    default => ((int) $contractDaysRemaining).' hari',
                };
                $values = [
                    'B' => (string) $karyawan->nama,
                    'C' => (string) ($karyawan->npk ?? ''),
                    'D' => (string) ($karyawan->departement ?? ''),
                    'E' => (string) ($karyawan->jabatan ?? ''),
                    'F' => (string) ($karyawan->golonganjabatan ?? ''),
                    'G' => (string) ($karyawan->bagian ?? ''),
                    'H' => $karyawan->tglmasuk
                        ? \Illuminate\Support\Carbon::parse($karyawan->tglmasuk)->format('d-m-Y')
                        : '',
                    'I' => $karyawan->kontrak_berakhir
                        ? $contractEndDate->format('d-m-Y')
                        : '',
                    'J' => $remainingContract,
                    'K' => (string) ($karyawan->status ?? ''),
                ];
                $sheet->fromArray([
                    $karyawan->id,
                    $values['B'],
                    $values['C'],
                    $values['D'],
                    $values['E'],
                    $values['F'],
                    $values['G'],
                    $values['H'],
                    $values['I'],
                    $values['J'],
                    $values['K'],
                ], null, 'A'.$row);
                foreach ($values as $column => $value) {
                    $sheet->setCellValueExplicit($column.$row, $value, DataType::TYPE_STRING);
                }
                $row++;
            }
        });

        $sheet->freezePane('A2');
        foreach (range('A', 'K') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'karyawan-non-staff-'.now()->format('Ymd-His').'.xlsx';

        return response()->streamDownload(
            static fn () => $writer->save('php://output'),
            $filename,
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']
        );
    }

    // Terapkan filter jatuh tempo atau urutan sisa kontrak berdasarkan tanggal kontrak berakhir.
    private function applyContractFilter(Builder $query, Request $request): bool
    {
        // Ambil pilihan filter dari form daftar atau parameter export.
        $filter = $request->input('contract_filter');
        $sortByRemainingDays = in_array($filter, ['remaining_asc', 'remaining_desc'], true);

        // Jika filter kontrak tidak dipilih, biarkan pengurutan daftar yang biasa berjalan.
        if (! in_array($filter, ['ending_soon', 'expired'], true) && ! $sortByRemainingDays) {
            return false;
        }

        // Pilih rumus selisih hari sesuai database yang sedang digunakan.
        $driver = DB::connection()->getDriverName();
        if ($driver === 'sqlite') {
            $remainingDaysSql = 'CAST(julianday(kontrak_berakhir) - julianday(?) AS INTEGER)';
        } elseif ($driver === 'mysql') {
            $remainingDaysSql = 'DATEDIFF(kontrak_berakhir, ?)';
        } else {
            throw new RuntimeException('Penghitungan sisa kontrak tidak didukung untuk driver database ini.');
        }

        $today = today()->toDateString();

        if ($filter === 'ending_soon') {
            // Ambil kontrak dengan sisa hari nonnegatif dan kurang dari 30 hari.
            $query->whereNotNull('kontrak_berakhir')
                ->whereRaw('('.$remainingDaysSql.') >= 0 AND ('.$remainingDaysSql.') < 30', [$today, $today])
                // Urutkan hasil mulai dari sisa hari paling sedikit.
                ->orderByRaw($remainingDaysSql.' ASC', [$today])
                ->orderBy('id');

            return true;
        }

        if ($filter === 'expired') {
            // Tampilkan hanya kontrak yang tanggal akhirnya sudah lewat; hari ini belum termasuk.
            $query->whereNotNull('kontrak_berakhir')
                ->whereRaw($remainingDaysSql.' < 0', [$today])
                ->orderByRaw($remainingDaysSql.' ASC', [$today])
                ->orderBy('id');

            return true;
        }

        if ($filter === 'remaining_asc') {
            // Jangan masukkan kontrak yang sudah lewat; tanggal akhir hari ini tetap ikut.
            // Kontrak tanpa tanggal akhir tetap ditampilkan di urutan paling bawah.
            $query->where(function ($contractQuery) use ($remainingDaysSql, $today) {
                $contractQuery->whereNull('kontrak_berakhir')
                    ->orWhereRaw($remainingDaysSql.' >= 0', [$today]);
            });
        }

        // Letakkan kontrak tanpa tanggal akhir di bawah, lalu urutkan sisa hari sesuai pilihan.
        $query->orderByRaw('CASE WHEN kontrak_berakhir IS NULL THEN 1 ELSE 0 END');
        $direction = $filter === 'remaining_asc' ? 'ASC' : 'DESC';
        $query->orderByRaw($remainingDaysSql.' '.$direction, [$today])->orderBy('id');

        return true;
    }

    // Alur: validasi data, simpan karyawan beserta task onboarding aktif, lalu buka halaman detail.
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'npk' => [
                'required',
                'string',
                'max:100',
                Rule::unique('karyawans', 'npk'),
                Rule::unique('karyawanstaffs', 'npk'),
            ],
            'departement' => ['required', 'string', 'exists:departemens,nama_departemen'],
            'jabatan' => ['required', 'string', 'max:255'],
            'golonganjabatan' => ['required', 'string', 'max:255'],
            'bagian' => ['required', 'string', 'max:255'],
            'tglmasuk' => ['required', 'date'],
            'kontrak_berakhir' => ['nullable', 'date', 'after_or_equal:tglmasuk'],
            'dokumen_kontrak' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ]);

        $documentPath = null;
        try {
            $karyawan = DB::transaction(function () use ($validated, &$documentPath): Karyawan {
                $karyawan = new Karyawan;
                $karyawan->nama = $validated['nama'];
                $karyawan->npk = $validated['npk'];
                $karyawan->departement = $validated['departement'];
                $karyawan->jabatan = $validated['jabatan'];
                $karyawan->golonganjabatan = $validated['golonganjabatan'];
                $karyawan->bagian = $validated['bagian'];
                $karyawan->tglmasuk = $validated['tglmasuk'];
                $karyawan->kontrak_berakhir = $validated['kontrak_berakhir'] ?? null;
                $karyawan->status = 'ONBOARDING';
                $karyawan->save();

                if (isset($validated['dokumen_kontrak'])) {
                    $documentPath = $validated['dokumen_kontrak']
                        ->store("employee-contracts/karyawan/{$karyawan->id}", 'local');
                    if (! is_string($documentPath)) {
                        throw new RuntimeException('Dokumen kontrak gagal disimpan.');
                    }
                    $karyawan->dokumen_kontrak = $documentPath;
                    $karyawan->save();
                }

                $assignments = OnboardingTask::query()
                    ->where('is_active', true)
                    ->get(['id'])
                    ->map(fn (OnboardingTask $task) => [
                        'onboarding_task_id' => $task->id,
                        'status' => 'belum selesai',
                    ])
                    ->all();
                $karyawan->onboardingAssignments()->createMany($assignments);

                return $karyawan;
            });
        } catch (\Throwable $exception) {
            if ($documentPath && Storage::disk('local')->exists($documentPath)
                && ! Storage::disk('local')->delete($documentPath)) {
                throw new RuntimeException('Dokumen kontrak gagal dibersihkan setelah pembuatan dibatalkan.', 0, $exception);
            }

            throw $exception;
        }

        return redirect()->route('karyawan.show', $karyawan)
            ->with('success', 'Karyawan berhasil dibuat beserta task onboarding aktif.');
    }

    // Alur: cari karyawan, muat relasi dan pilihan task yang belum diberikan, lalu tampilkan detail.
    public function show($id)
    {
        $karyawan = Karyawan::with([
            'personal',
            'facilities.asset',
            'onboardingAssignments.onboardingTask',
            'offboardingAssignments.offboardingTask',
            'offboardingRecord',
            'trainingParticipants.training',
        ])->findOrFail($id);
        $assets = Asset::query()->orderBy('name')->get(['id', 'name', 'code']);
        $availableOnboardingTasks = OnboardingTask::query()
            ->where('is_active', true)
            ->whereDoesntHave('assignments', fn ($query) => $query->where('karyawan_id', $karyawan->id))
            ->orderBy('nama_task')
            ->get();
        $availableOffboardingTasks = \App\Models\OffboardingTask::query()
            ->where('is_active', true)
            ->whereDoesntHave('assignments', fn ($query) => $query->where('karyawan_id', $karyawan->id))
            ->orderBy('nama_task')
            ->get();

        return view('role.hrd.karyawan.karyawandept.detailkaryawan', compact(
            'karyawan',
            'assets',
            'availableOnboardingTasks',
            'availableOffboardingTasks'
        ));
    }

    // Alur: pastikan path dokumen berada di folder karyawan ini dan file tersedia, lalu kirim file kontrak.
    public function contractDocument(Karyawan $karyawan)
    {
        $directory = "employee-contracts/karyawan/{$karyawan->id}";
        $path = $karyawan->dokumen_kontrak;
        $filename = is_string($path) ? substr($path, strlen($directory.'/')) : '';
        abort_unless(
            is_string($path)
                && str_starts_with($path, $directory.'/')
                && $filename !== ''
                && ! str_contains($filename, '/')
                && ! str_contains($filename, '\\')
                && Storage::disk('local')->exists($path),
            404
        );

        return response()->file(Storage::disk('local')->path($path));
    }

    // Alur: cari karyawan dan siapkan data departemen serta aset untuk formulir edit.
    public function edit($id)
    {
        $karyawan = Karyawan::with(['personal', 'facilities.asset'])->findOrFail($id);
        $departements = Departemen::query()->orderBy('nama_departemen')->pluck('nama_departemen');
        $assets = Asset::query()->orderBy('name')->get(['id', 'name', 'code']);

        return view('role.hrd.karyawan.karyawandept.editkaryawan', compact(
            'karyawan',
            'departements',
            'assets'
        ));
    }

    // Alur: validasi data, simpan dokumen baru bila ada, perbarui profil dalam transaksi,
    // lalu bersihkan dokumen lama setelah perubahan berhasil.
    public function update(Request $request, $id)
    {
        $karyawan = Karyawan::findOrFail($id);
        $editableStatuses = match ($karyawan->status) {
            'OFFBOARDING' => ['OFFBOARDING'],
            'AKTIF' => ['AKTIF', 'TIDAK AKTIF', 'TIDAKAKTIF'],
            'ONBOARDING' => ['ONBOARDING', 'TIDAK AKTIF', 'TIDAKAKTIF'],
            default => ['ONBOARDING', 'AKTIF', 'TIDAK AKTIF', 'TIDAKAKTIF'],
        };

        $validator = Validator::make($request->all(), [
            'nama' => ['required', 'string', 'max:255'],
            'npk' => ['required', 'string', 'max:100'],
            'departement' => ['required', 'string', 'exists:departemens,nama_departemen'],
            'jabatan' => ['required', 'string', 'max:255'],
            'golonganjabatan' => ['required', 'string', 'max:255'],
            'bagian' => ['required', 'string', 'max:255'],
            'tglmasuk' => ['required', 'date'],
            'kontrak_berakhir' => [
                'nullable',
                Rule::requiredIf($karyawan->status === 'OFFBOARDING'),
                'date',
                'after_or_equal:tglmasuk',
            ],
            'dokumen_kontrak' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'status' => ['required', Rule::in($editableStatuses)],
            'profile' => ['nullable', 'array'],
            'profile.personal' => ['nullable', 'array'],
            'profile.personal.nik' => ['nullable', 'string', 'max:100'],
            'profile.personal.birth_place' => ['nullable', 'string', 'max:100'],
            'profile.personal.birth_date' => ['nullable', 'date'],
            'profile.personal.gender' => ['nullable', 'string', 'max:50'],
            'profile.personal.marital_status' => ['nullable', 'string', 'max:30'],
            'profile.personal.religion' => ['nullable', 'string', 'max:50'],
            'profile.personal.blood_type' => ['nullable', 'string', 'max:5'],
            'profile.personal.phone' => ['nullable', 'string', 'max:20'],
            'profile.personal.email' => ['nullable', 'email', 'max:255'],
            'profile.personal.address' => ['nullable', 'string', 'max:2000'],
            'profile.personal.ktp_address' => ['nullable', 'string', 'max:2000'],
            'profile.personal.emergency_name' => ['nullable', 'string', 'max:255'],
            'profile.personal.emergency_relationship' => ['nullable', 'string', 'max:100'],
            'profile.personal.emergency_phone' => ['nullable', 'string', 'max:50'],
            'profile.personal.bank_name' => ['nullable', 'string', 'max:100'],
            'profile.personal.bank_branch' => ['nullable', 'string', 'max:100'],
            'profile.personal.bank_account_number' => ['nullable', 'string', 'max:50'],
            'profile.personal.bank_account_name' => ['nullable', 'string', 'max:255'],
            'profile.personal.education' => ['nullable', 'string', 'max:255'],
            'profile.personal.experience' => ['nullable', 'string', 'max:255'],
            'profile.personal.additional_information' => ['nullable', 'string', 'max:255'],
            'profile.facilities' => ['nullable', 'array', 'max:50'],
            'profile.facilities.*' => ['array'],
            'profile.facilities.*.id' => [
                'nullable',
                'integer',
                Rule::exists('facilities', 'id')->where('karyawan_id', $karyawan->id),
            ],
            'profile.facilities.*.asset_id' => ['nullable', 'integer', 'exists:assets,id'],
            'profile.facilities.*.tanggal' => ['nullable', 'date'],
            'profile.facilities.*.kondisi' => ['nullable', 'string', 'max:50'],
            'profile.facilities.*.tanggal_pengembalian' => ['nullable', 'date'],
            'profile.facilities.*.catatan' => ['nullable', 'string', 'max:2000'],
        ]);

        $validator->after(function ($validator) use ($request): void {
            foreach ($request->input('profile.facilities', []) as $index => $facility) {
                if (! is_array($facility)) {
                    continue;
                }

                $hasOtherValue = collect($facility)->except('id', 'asset_id')->contains(fn ($value) => filled($value));
                if ($hasOtherValue && blank($facility['asset_id'] ?? null)) {
                    $validator->errors()->add(
                        "profile.facilities.{$index}.asset_id",
                        'Pilih asset jika data serah terima lainnya diisi.'
                    );
                }
            }
        });
        $validated = $validator->validate();

        $documentDirectory = "employee-contracts/karyawan/{$karyawan->id}";
        $previousDocumentPath = $karyawan->dokumen_kontrak;
        $newDocumentPath = null;
        if ($request->hasFile('dokumen_kontrak')) {
            $newDocumentPath = $request->file('dokumen_kontrak')->store($documentDirectory, 'local');
            if (! is_string($newDocumentPath)) {
                throw new RuntimeException('Dokumen kontrak gagal disimpan.');
            }
            $karyawan->dokumen_kontrak = $newDocumentPath;
        }

        $karyawan->nama = $validated['nama'];
        $karyawan->npk = $validated['npk'];
        $karyawan->departement = $validated['departement'];
        $karyawan->jabatan = $validated['jabatan'];
        $karyawan->golonganjabatan = $validated['golonganjabatan'];
        $karyawan->bagian = $validated['bagian'];
        $karyawan->tglmasuk = $validated['tglmasuk'];
        $karyawan->kontrak_berakhir = $validated['kontrak_berakhir'] ?? null;
        $karyawan->status = $validated['status'] === 'TIDAKAKTIF' ? 'TIDAK AKTIF' : $validated['status'];

        try {
            DB::transaction(function () use ($karyawan, $validated): void {
                $karyawan->save();

                if ($karyawan->status === 'OFFBOARDING') {
                    $karyawan->offboardingRecord()->update([
                        'tanggal_kerja_terakhir' => $karyawan->kontrak_berakhir,
                    ]);
                }

                if (array_key_exists('personal', $validated['profile'] ?? [])) {
                    $personal = $validated['profile']['personal'];
                    $karyawan->personal()->updateOrCreate([], [
                        'nik' => $personal['nik'] ?? null,
                        'tempat_lahir' => $personal['birth_place'] ?? null,
                        'tanggal_lahir' => $personal['birth_date'] ?? null,
                        'jenis_kelamin' => $personal['gender'] ?? null,
                        'status_pernikahan' => $personal['marital_status'] ?? null,
                        'agama' => $personal['religion'] ?? null,
                        'golongan_darah' => $personal['blood_type'] ?? null,
                        'no_telepon' => $personal['phone'] ?? null,
                        'email_pribadi' => $personal['email'] ?? null,
                        'alamat' => $personal['address'] ?? null,
                        'alamat_ktp' => $personal['ktp_address'] ?? null,
                        'nama_kontak_darurat' => $personal['emergency_name'] ?? null,
                        'hubungan_kontak_darurat' => $personal['emergency_relationship'] ?? null,
                        'telepon_kontak_darurat' => $personal['emergency_phone'] ?? null,
                        'nama_bank' => $personal['bank_name'] ?? null,
                        'cabang_bank' => $personal['bank_branch'] ?? null,
                        'nomor_rekening' => $personal['bank_account_number'] ?? null,
                        'nama_pemilik_rekening' => $personal['bank_account_name'] ?? null,
                        'pendidikan' => $personal['education'] ?? null,
                        'pengalaman_kerja' => $personal['experience'] ?? null,
                        'informasi_tambahan' => $personal['additional_information'] ?? null,
                    ]);
                }

                if (array_key_exists('facilities', $validated['profile'] ?? [])) {
                    $facilityRows = array_values(array_filter(
                        $validated['profile']['facilities'],
                        fn ($row) => collect($row)->except('id', 'asset_id')->contains(fn ($value) => filled($value))
                            || filled($row['asset_id'] ?? null)
                    ));
                    $submittedFacilityIds = collect($facilityRows)->pluck('id')->filter()->all();
                    $facilitiesToDelete = $karyawan->facilities();
                    if ($submittedFacilityIds) {
                        $facilitiesToDelete->whereNotIn('id', $submittedFacilityIds);
                    }
                    $facilitiesToDelete->delete();

                    foreach ($facilityRows as $facility) {
                        $attributes = [
                            'asset_id' => $facility['asset_id'] ?? null,
                            'tanggal_pemberian' => $facility['tanggal'] ?? null,
                            'kondisi' => $facility['kondisi'] ?? null,
                            'tanggal_pengembalian' => $facility['tanggal_pengembalian'] ?? null,
                            'keterangan' => $facility['catatan'] ?? null,
                        ];

                        if (! empty($facility['id'])) {
                            $karyawan->facilities()->whereKey($facility['id'])->update($attributes);
                        } else {
                            $karyawan->facilities()->create($attributes);
                        }
                    }
                }
            });
        } catch (\Throwable $exception) {
            if ($newDocumentPath && Storage::disk('local')->exists($newDocumentPath)
                && ! Storage::disk('local')->delete($newDocumentPath)) {
                throw new RuntimeException('Dokumen kontrak baru gagal dibersihkan setelah perubahan dibatalkan.', 0, $exception);
            }

            throw $exception;
        }

        if ($newDocumentPath && $previousDocumentPath && $previousDocumentPath !== $newDocumentPath) {
            $this->deleteContractDocument($previousDocumentPath, $documentDirectory);
        }

        return redirect()->route('karyawan.show', $karyawan)
            ->with('success', 'Profil karyawan berhasil diperbarui.');
    }

    // Hapus dokumen lama hanya jika path berada di folder kontrak karyawan yang diharapkan.
    private function deleteContractDocument(string $path, string $directory): void
    {
        $prefix = $directory.'/';
        $filename = substr($path, strlen($prefix));
        if (! str_starts_with($path, $prefix) || $filename === ''
            || str_contains($filename, '/') || str_contains($filename, '\\')) {
            throw new RuntimeException('Path dokumen kontrak lama tidak valid.');
        }

        if (Storage::disk('local')->exists($path) && ! Storage::disk('local')->delete($path)) {
            throw new RuntimeException('Dokumen kontrak lama gagal dihapus.');
        }
    }

    // Alur: validasi data aset, tautkan aset ke karyawan, lalu kembali ke halaman detail.
    public function storeFacility(Request $request, Karyawan $karyawan)
    {
        $validated = $request->validate([
            'asset_id' => ['required', 'integer', 'exists:assets,id'],
            'tanggal_pemberian' => ['nullable', 'date'],
            'kondisi' => ['nullable', 'string', 'max:50'],
            'tanggal_pengembalian' => ['nullable', 'date', 'after_or_equal:tanggal_pemberian'],
            'keterangan' => ['nullable', 'string', 'max:2000'],
        ]);

        $karyawan->facilities()->create($validated);

        return redirect()->route('karyawan.show', $karyawan)
            ->with('success', 'Asset berhasil ditautkan ke karyawan.');
    }

    // Alur: pastikan data training milik karyawan, cek status, validasi hasil, lalu simpan.
    public function updateTrainingParticipant(
        Request $request,
        Karyawan $karyawan,
        TrainingParticipant $trainingParticipant
    ) {
        abort_unless($trainingParticipant->karyawan_id === $karyawan->id, 404);

        if (in_array($karyawan->status, ['TIDAK AKTIF', 'TIDAKAKTIF'], true)) {
            return redirect()->back()
                ->withErrors(['training' => 'Hasil training tidak dapat diubah karena karyawan sudah tidak aktif.']);
        }

        $validated = $request->validate([
            'nilai_pre_test' => ['required', 'numeric', 'between:0,100'],
            'nilai_post_test' => ['required', 'numeric', 'between:0,100'],
            'hasil_training' => ['required', 'string', 'max:5000'],
        ]);

        $trainingParticipant->update($validated);

        return redirect()->route('karyawan.show', $karyawan)
            ->with('success', 'Isian training karyawan berhasil diperbarui.');
    }
}
