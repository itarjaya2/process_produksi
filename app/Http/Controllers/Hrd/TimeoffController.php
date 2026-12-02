<?php

namespace App\Http\Controllers\Hrd;

use App\Http\Controllers\Controller;
use App\Models\Karyawan;
use App\Models\Karyawanstaff;
use App\Models\TimeOff;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class TimeOffController extends Controller
{
    /**
     * Menampilkan daftar pengajuan izin beserta filter dan pilihan karyawan.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $isHrd = $this->isHrd($user);
        $status = $request->input('status');

        $timeOffs = $this->filteredTimeOffQuery($request, $user, $isHrd)
            ->latest()
            ->paginate(15);

        // Daftar departemen untuk dropdown filter (gabungan dua tabel, tanpa duplikat)
        $depts = Karyawan::select('departement')
            ->union(Karyawanstaff::select('departement'))
            ->orderBy('departement')
            ->pluck('departement');


        $employeeQuery = Karyawan::query();
        $employeeStaffQuery = Karyawanstaff::query();
        if (!$isHrd) {
            if ($user && $user->departement) {
                $employeeQuery->where('departement', $user->departement);
                $employeeStaffQuery->where('departement', $user->departement);
            } else {
                $employeeQuery->whereRaw('1 = 0');
                $employeeStaffQuery->whereRaw('1 = 0');
            }
        }

        $employeeOptions = $employeeQuery
            ->get(['npk', 'nama', 'departement', 'jabatan'])
            ->map(fn (Karyawan $employee) => (object) [
                'npk' => (string) $employee->npk,
                'nama' => $employee->nama,
                'departement' => $employee->departement,
                'jabatan' => $employee->jabatan,
                'employee_type' => 'karyawan',
            ])
            ->concat(
                $employeeStaffQuery
                    ->get(['npk', 'nama', 'departement', 'jabatan'])
                    ->map(fn (Karyawanstaff $employee) => (object) [
                        'npk' => (string) $employee->npk,
                        'nama' => $employee->nama,
                        'departement' => $employee->departement,
                        'jabatan' => $employee->jabatan,
                        'employee_type' => 'karyawanstaff',
                    ])
            )
            ->sortBy('nama')
            ->values();

        return view('role.hrd.timeoff.index', [
            'timeOffs'  => $timeOffs,
            'depts'     => $depts,
            'employeeOptions' => $employeeOptions,
            'requester' => $this->matchedEmployee($user),
            'currentUser' => $user,
            'isHrd' => $isHrd,
            'isKadept' => $this->isKadept($user),
            'isRequester' => $this->isRequester($user),
        ]);
    }

    /**
     * Mengekspor data Time Off yang sesuai hak akses dan filter aktif.
     */
    public function export(Request $request)
    {
        $user = auth()->user();
        $isHrd = $this->isHrd($user);

        // if (!$isHrd && !$this->isKadept($user)) {
        //     return $this->denyAccess('Hanya HRD dan Kadept yang dapat mengekspor data izin.');
        // }

        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Pengajuan Izin');
        $sheet->fromArray([
            'ID', 'NAMA KARYAWAN', 'NPK', 'DEPARTEMEN', 'JENIS IZIN', 'STATUS',
            'TANGGAL MULAI', 'TANGGAL BERAKHIR', 'DURASI (HARI)', 'KETERANGAN', 'TANGGAL PENGAJUAN',
            'DIBUAT OLEH',
        ], null, 'A1');
        $sheet->getStyle('A1:L1')->getFont()->setBold(true);
        $sheet->getStyle('A1:L1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A1:L1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('A1:L1')->getAlignment()->setWrapText(true);
        $sheet->getStyle('A1:L1')->getFill()->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setRGB('E9EFF7');
        $sheet->getRowDimension(1)->setRowHeight(30);

        $row = 2;
        $this->filteredTimeOffQuery($request, $user, $isHrd)
            ->latest('id')
            ->chunk(500, function ($timeOffs) use ($sheet, &$row) {
                foreach ($timeOffs as $timeOff) {
                    $employee = $timeOff->pemohon;
                    $textValues = [
                        'B' => (string) ($employee->nama ?? '—'),
                        'C' => (string) ($employee->npk ?? ''),
                        'D' => (string) ($employee->departement ?? '—'),
                        'E' => (string) $timeOff->jenis,
                        'F' => (string) ($timeOff->status ?: 'Waiting'),
                        'I' => ($timeOff->tanggal_mulai->diffInDays($timeOff->tanggal_berakhir) + 1).' hari',
                        'J' => (string) $timeOff->keterangan,
                        'K' => $timeOff->created_at?->format('d-m-Y H:i') ?? '—',
                        'L' => (string) ($timeOff->createdBy->name ?? '—'),
                    ];
                    $sheet->fromArray([
                        $timeOff->id,
                        $textValues['B'],
                        $textValues['C'],
                        $textValues['D'],
                        $textValues['E'],
                        $textValues['F'],
                        $timeOff->tanggal_mulai->format('d-m-Y'),
                        $timeOff->tanggal_berakhir->format('d-m-Y'),
                        $textValues['I'],
                        $textValues['J'],
                        $textValues['K'],
                        $textValues['L'],
                    ], null, 'A'.$row);
                    foreach ($textValues as $column => $value) {
                        $sheet->setCellValueExplicit($column.$row, $value, DataType::TYPE_STRING);
                    }
                    $row++;
                }
            });

        $sheet->freezePane('A2');
        foreach (range('A', 'L') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'pengajuan-izin-'.now()->format('Ymd-His').'.xlsx';

        return response()->streamDownload(
            static fn () => $writer->save('php://output'),
            $filename,
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']
        );
    }

    /**
     * Memvalidasi dan menyimpan pengajuan izin baru.
     */
    public function store(Request $request)
    {
        $data = $this->validated($request);
        $this->validateDepartmentScope($data);

        // Upload file bukti ke storage/app/public/time-offs (kalau ada)
        if ($request->hasFile('file_bukti')) {
            $data['file_bukti'] = $request->file('file_bukti')->store('time-offs', 'public');
        }

        $data['created_by'] = auth()->id();
        $data['status'] = ($this->isKadept() || $this->isHrd()) ? 'Waiting List' : 'Waiting';
        TimeOff::create($data);

        return redirect()->route('timeoff.index')->with('success', 'Pengajuan izin berhasil dikirim.');
    }

    /**
     * Memeriksa hak akses lalu menyimpan perubahan pengajuan izin.
     */
    public function update(Request $request, TimeOff $timeoff)
    {
        if ($response = $this->authorizeEdit($timeoff)) {
            return $response;
        }

        $data = $this->validated($request);

        $this->validateDepartmentScope($data);

        // status setelah revisi berdasarkan user/role
        $currentStatus = $this->currentStatus($timeoff);
        if ($this->isRequester() && $currentStatus === 'Revisi') {
            $data['status'] = 'Waiting';
        } elseif (($this->isKadept() || auth()->user()?->roles === 'manager') && $currentStatus === 'Revisi') {
            $data['status'] = 'Waiting List';
        }

        // Kalau upload file baru: hapus file lama, lalu simpan yang baru.
        // Kalau tidak upload, file_bukti lama tidak diubah.
        if ($request->hasFile('file_bukti')) {
            if ($timeoff->file_bukti) {
                Storage::disk('public')->delete($timeoff->file_bukti);
            }
            $data['file_bukti'] = $request->file('file_bukti')->store('time-offs', 'public');
        }

        $timeoff->update($data);

        return redirect()->route('timeoff.index')->with('success', 'Data izin berhasil diperbarui.');
    }

    /**
     * Menampilkan file bukti pengajuan setelah memeriksa hak akses.
     */
    public function proof(TimeOff $timeoff)
    {
        $user = auth()->user();
        if (!$this->isHrd($user) && !$this->belongsToDepartment($timeoff, $user)) {
            return $this->denyAccess('Anda tidak diizinkan melihat bukti pengajuan ini.');
        }

        $path = $timeoff->file_bukti;
        if (!$path || !str_starts_with($path, 'time-offs/') || !Storage::disk('public')->exists($path)) {
            abort(404);
        }

        return response()->file(Storage::disk('public')->path($path));
    }

    /**
     * Menampilkan formulir izin yang siap dicetak.
     */
    public function print(TimeOff $timeoff)
    {
        $user = auth()->user();
        if (!$this->isHrd($user) && !$this->belongsToDepartment($timeoff, $user)) {
            return $this->denyAccess('Anda tidak diizinkan mencetak pengajuan ini.');
        }

        $timeoff->load(['karyawan', 'karyawanstaff']);

        return view('role.hrd.timeoff.print', [
            'timeOff' => $timeoff,
            'employee' => $timeoff->pemohon,
        ]);
    }

    /**
     * Memeriksa alur persetujuan lalu memperbarui status pengajuan.
     */
    public function updateStatus(Request $request, TimeOff $timeoff): RedirectResponse
    {
        $data = $request->validate([
            'newStatus' => ['required', 'in:Waiting,Waiting List,Approve,Revisi,Declined'],
        ]);
        $user = auth()->user();
        $currentStatus = $this->currentStatus($timeoff);

        if ($this->isKadept($user)) {
            if ($currentStatus !== 'Waiting') {
                return $this->denyAccess('Kadept hanya dapat memproses pengajuan berstatus Waiting.');
            }

            if (!$this->belongsToDepartment($timeoff, $user)) {
                return $this->denyAccess('Pengajuan ini bukan milik departemen Anda.');
            }

            if (!in_array($data['newStatus'], ['Waiting List', 'Revisi', 'Declined'], true)) {
                return $this->denyAccess('Kadept hanya dapat meneruskan pengajuan ke HRD atau menolaknya.');
            }
        } elseif ($this->isHrd($user)) {
            if ($currentStatus !== 'Waiting List') {
                return $this->denyAccess('HRD hanya dapat memproses pengajuan berstatus Waiting List.');
            }

            if (!in_array($data['newStatus'], ['Approve', 'Revisi', 'Declined'], true)) {
                return $this->denyAccess('Status tidak valid untuk HRD.');
            }
        } else {
            return $this->denyAccess('Anda tidak diizinkan mengubah status pengajuan.');
        }

        $timeoff->update(['status' => $data['newStatus']]);

        return redirect()->back()->with('success', 'Status pengajuan berhasil diperbarui.');
    }

    /**
     * Memproses beberapa pengajuan pada tahap persetujuan pengguna sekaligus.
     */
    public function bulkApprove(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'time_off_ids' => ['required', 'array', 'min:1', 'max:15'],
            'time_off_ids.*' => ['required', 'integer', 'distinct', 'exists:time_offs,id'],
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
            $timeOffs = TimeOff::query()
                ->with(['karyawan', 'karyawanstaff'])
                ->whereIn('id', $data['time_off_ids'])
                ->lockForUpdate()
                ->get();

            if ($timeOffs->count() !== count($data['time_off_ids'])) {
                return 0;
            }

            foreach ($timeOffs as $timeOff) {
                if ($this->currentStatus($timeOff) !== $expectedStatus) {
                    return 0;
                }

                if ($isKadept && !$this->belongsToDepartment($timeOff, $user)) {
                    return 0;
                }
            }

            foreach ($timeOffs as $timeOff) {
                $timeOff->update(['status' => $nextStatus]);
            }

            return $timeOffs->count();
        });

        if ($updatedCount === 0) {
            return $this->denyAccess('Sebagian pilihan sudah berubah atau bukan wewenang Anda. Tidak ada status yang diubah.');
        }

        return redirect()->route('timeoff.index')
            ->with('success', "{$updatedCount} pengajuan berhasil diproses menjadi {$nextStatus}.");
    }

    // ------------------------------------------------------------------
    // Helper (private, hanya dipakai di controller ini)
    // ------------------------------------------------------------------

    /**
     * Memakai cakupan akses dan filter yang sama untuk index dan export.
     */
    private function filteredTimeOffQuery(Request $request, ?User $user, bool $isHrd): Builder
    {
        $status = $request->input('status');

        return TimeOff::with(['karyawan', 'karyawanstaff', 'createdBy'])
            ->when(!$isHrd, function ($query) use ($user) {
                if (!$user || !$user->departement) {
                    $query->whereRaw('1 = 0');

                    return;
                }

                $query->where(function ($query) use ($user) {
                    $query->whereHas('karyawan', fn ($employee) => $employee->where('departement', $user->departement))
                        ->orWhereHas('karyawanstaff', fn ($employee) => $employee->where('departement', $user->departement));
                });
            })
            ->when($isHrd, fn ($query) => $query->whereNotNull('status')->where('status', '!=', 'Waiting'))
            ->when($request->search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $matches = fn ($employee) => $employee
                        ->where('nama', 'like', "%{$search}%")
                        ->orWhere('npk', 'like', "%{$search}%")
                        ->orWhere('departement', 'like', "%{$search}%");
                    $query->whereHas('karyawan', $matches)->orWhereHas('karyawanstaff', $matches);
                });
            })
            ->when($isHrd && $request->filled('dept'), function ($query) use ($request) {
                $department = $request->input('dept');
                $query->where(function ($query) use ($department) {
                    $query->whereHas('karyawan', fn ($employee) => $employee->where('departement', $department))
                        ->orWhereHas('karyawanstaff', fn ($employee) => $employee->where('departement', $department));
                });
            })
            ->when($request->jenis, fn ($query, $jenis) => $query->where('jenis', $jenis))
            ->when(
                is_string($status) && array_key_exists($status, TimeOff::STATUS),
                function ($query) use ($status) {
                    if ($status === 'Waiting') {
                        $query->where(function ($query) {
                            $query->where('status', 'Waiting')->orWhereNull('status');
                        });
                    } else {
                        $query->where('status', $status);
                    }
                }
            )
            ->when($request->from, fn ($query, $date) => $query->whereDate('tanggal_mulai', '>=', $date))
            ->when($request->to, fn ($query, $date) => $query->whereDate('tanggal_mulai', '<=', $date));
    }

    /**
     * Memvalidasi data pengajuan dan mencocokkan NPK dengan data karyawan.
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'npk'              => ['required', 'string', 'max:255'],
            'employee_type'    => ['required', 'in:karyawan,karyawanstaff'],
            'jenis'            => ['required', 'in:' . implode(',', array_keys(TimeOff::JENIS))],
            'half_day_type'    => ['nullable', 'required_if:jenis,IK', 'in:before_break,after_break'],
            'tanggal_mulai'    => ['required', 'date'],
            'tanggal_berakhir' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'file_bukti'       => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
            'keterangan'       => ['required', 'string'],
        ]);

        $karyawan = Karyawan::query()
            ->where('npk', $data['npk'])
            ->get(['id']);

        $karyawanstaff = Karyawanstaff::query()
            ->where('npk', $data['npk'])
            ->get(['id']);

        // NPK harus cocok dengan tepat satu record di kedua tabel.
        if (($karyawan->count() + $karyawanstaff->count()) !== 1) {
            throw ValidationException::withMessages([
                'npk' => 'NPK tidak ditemukan atau cocok dengan lebih dari satu data karyawan.',
            ]);
        }

        if ($data['employee_type'] === 'karyawan' && $karyawan->count() === 1) {
            $data['karyawan_id'] = $karyawan->first()->id;
            $data['karyawanstaff_id'] = null;
        } elseif ($data['employee_type'] === 'karyawanstaff' && $karyawanstaff->count() === 1) {
            $data['karyawan_id'] = null;
            $data['karyawanstaff_id'] = $karyawanstaff->first()->id;
        } else {
            throw ValidationException::withMessages([
                'npk' => 'NPK tidak sesuai dengan jenis data karyawan yang dipilih.',
            ]);
        }

        if ($data['jenis'] === 'IK') {
            $data['tanggal_berakhir'] = $data['tanggal_mulai'];
        } else {
            $data['half_day_type'] = null;
        }

        if ($data['jenis'] === 'TELAT') {
            $data['tanggal_berakhir'] = $data['tanggal_mulai'];
        }

        unset($data['npk'], $data['employee_type'], $data['file_bukti']);

        return $data;
    }

    /**
     * Menentukan apakah pengguna boleh mengubah pengajuan ini.
     */
    private function authorizeEdit(TimeOff $timeoff): ?RedirectResponse
    {
        $user = auth()->user();
        $status = $this->currentStatus($timeoff);

        if ($this->isHrd($user)) {
            return null;
        }

        if ($this->isRequester($user)
            && in_array($status, ['Waiting', 'Revisi'], true)
            && (int) $timeoff->created_by === (int) $user->id) {
            return null;
        }

        if ($this->isKadept($user)
            && in_array($status, ['Waiting', 'Waiting List', 'Revisi'], true)
            && $this->belongsToDepartment($timeoff, $user)) {
            return null;
        }

        return $this->denyAccess('Anda tidak diizinkan mengubah pengajuan pada status ini.');
    }

    /**
     * Mengarahkan pengguna kembali dengan pesan akses ditolak.
     */
    private function denyAccess(string $message): RedirectResponse
    {
        return redirect()->route('timeoff.index')->with('access_denied_message', $message);
    }

    /**
     * Memeriksa apakah pengguna memiliki peran HRD atau manager.
     */
    private function isHrd(?User $user = null): bool
    {
        $user = $user ?: auth()->user();

        return $user !== null
            && (
                strtoupper(trim((string) $user->departement)) === 'HRGA'
                || $user->roles === 'manager'
            );
    }

    /**
     * Memeriksa apakah pengguna adalah kepala departemen.
     */
    private function isKadept(?User $user = null): bool
    {
        $user = $user ?: auth()->user();

        return $user !== null && $user->roles === 'kadept' && !$this->isHrd($user);
    }

    /**
     * Memeriksa apakah pengguna berperan sebagai pengaju izin.
     */
    private function isRequester(?User $user = null): bool
    {
        $user = $user ?: auth()->user();

        return $user !== null && in_array($user->roles, ['user', 'dept'], true);
    }

    /**
     * Mengambil status pengajuan, atau Waiting jika status belum tersedia.
     */
    private function currentStatus(TimeOff $timeoff): string
    {
        return $timeoff->status ?: 'Waiting';
    }

    /**
     * Memeriksa apakah pengajuan berasal dari departemen pengguna.
     */
    private function belongsToDepartment(TimeOff $timeoff, User $user): bool
    {
        if (!$user->departement) {
            return false;
        }

        $targetDepartment = strtoupper(trim((string) $user->departement));
        $employeeDepartment = $timeoff->pemohon?->departement;

        return strtoupper(trim((string) $employeeDepartment)) === $targetDepartment;
    }

    /**
     * Mengambil nama departemen karyawan dari data pengajuan yang divalidasi.
     */
    private function employeeDepartment(array $data): ?string
    {
        if ($data['karyawan_id'] !== null) {
            return Karyawan::query()->whereKey($data['karyawan_id'])->value('departement');
        }

        return Karyawanstaff::query()->whereKey($data['karyawanstaff_id'])->value('departement');
    }

    /**
     * Memastikan pengajuan non-HRD hanya untuk karyawan di departemennya.
     */
    private function validateDepartmentScope(array $data): void
    {
        if ($this->isHrd()) {
            return;
        }

        $user = auth()->user();
        $targetDepartment = $this->employeeDepartment($data);
        if (!$user || !$user->departement
            || strtoupper(trim((string) $targetDepartment)) !== strtoupper(trim((string) $user->departement))) {
            throw ValidationException::withMessages([
                'npk' => 'Anda hanya dapat mengajukan atau mengubah izin untuk karyawan di departemen Anda.',
            ]);
        }
    }

    /**
     * Mencari data karyawan yang cocok dengan nama dan departemen pengguna.
     */
    private function matchedEmployee(User $user): Karyawan|Karyawanstaff|null
    {
        $matches = collect([
            Karyawan::query()
                ->where('nama', $user->name)
                ->where('departement', $user->departement)
                ->first(),
            Karyawanstaff::query()
                ->where('nama', $user->name)
                ->where('departement', $user->departement)
                ->first(),
        ])->filter();

        return $matches->count() === 1 ? $matches->first() : null;
    }
}