<?php

namespace App\Services;

use App\Models\LemburActivityLog;
use Illuminate\Support\Collection;

class LemburActivityLogger
{
    private const DETAIL_FIELDS = [
        'name' => 'Nama karyawan',
        'npk' => 'NPK',
        'position' => 'Jabatan',
        'start' => 'Mulai',
        'break' => 'Istirahat',
        'end' => 'Berakhir',
        'job' => 'Pekerjaan',
        'result' => 'Hasil lembur',
        'unit' => 'Unit',
        'note' => 'Keterangan',
        'status' => 'Status',
    ];

    // Catat saat pengajuan pertama kali dibuat.
    public function created(string $module, $header, array $data): void
    {
        foreach ($data['namakaryawan'] as $index => $name) {
            $row = $this->inputRow($data, $index);
            $changes = [
                'Tanggal lembur' => ['old' => null, 'new' => $this->dateValue($header->tgllembur)],
                'Hari besar' => ['old' => null, 'new' => $header->is_hari_besar ? 'Ya' : 'Tidak'],
                'Pemberi perintah' => ['old' => null, 'new' => $header->pemberiperintah ?: '—'],
            ];

            foreach (self::DETAIL_FIELDS as $field => $label) {
                $changes[$label] = ['old' => null, 'new' => $this->displayValue($field, $row[$field] ?? null)];
            }

            $this->write($module, $header->id, $row['department'], $row['name'] ?: $name, 'created', $changes);
        }
    }

    // Catat hanya baris dan nilai yang benar-benar berubah.
    public function updated(
        string $module,
        $header,
        Collection $oldDetails,
        array $data,
        bool $oldHoliday
    ): void {
        $oldByDepartment = $oldDetails->groupBy(fn ($detail) => trim((string) $detail->departement));
        $newByDepartment = collect($data['namakaryawan'])
            ->map(fn ($name, $index) => $this->inputRow($data, $index))
            ->groupBy(fn ($row) => trim((string) $row['department']));
        $departments = $oldByDepartment->keys()->merge($newByDepartment->keys())->unique();
        $holidayChanged = $oldHoliday !== (bool) ($data['is_hari_besar'] ?? false);

        foreach ($departments as $department) {
            $oldRows = $oldByDepartment->get($department, collect())->values();
            $newRows = $newByDepartment->get($department, collect())->values();
            $usedOldRows = [];

            foreach ($newRows as $newRow) {
                $oldIndex = $this->findMatchingRow($oldRows, $newRow, $usedOldRows);
                $oldRow = $oldIndex === null ? null : $oldRows[$oldIndex];
                if ($oldIndex !== null) {
                    $usedOldRows[$oldIndex] = true;
                }

                $changes = [];
                foreach (self::DETAIL_FIELDS as $field => $label) {
                    $oldValue = $oldRow?->{$this->modelField($field)};
                    $newValue = $newRow[$field] ?? null;

                    if ($this->compareValue($field, $oldValue) !== $this->compareValue($field, $newValue)) {
                        $changes[$label] = [
                            'old' => $this->displayValue($field, $oldValue),
                            'new' => $this->displayValue($field, $newValue),
                        ];
                    }
                }

                if ($oldRow === null) {
                    $changes = ['Karyawan' => ['old' => '—', 'new' => $newRow['name'] ?: '—']];
                    foreach (self::DETAIL_FIELDS as $field => $label) {
                        if ($field !== 'name') {
                            $changes[$label] = ['old' => '—', 'new' => $this->displayValue($field, $newRow[$field] ?? null)];
                        }
                    }
                }

                if ($changes !== []) {
                    $this->write($module, $header->id, $department, $newRow['name'], 'updated', $changes);
                }
            }

            foreach ($oldRows as $index => $oldRow) {
                if (isset($usedOldRows[$index])) {
                    continue;
                }

                $this->write($module, $header->id, $department, $oldRow->namakaryawan, 'updated', [
                    'Karyawan' => ['old' => $oldRow->namakaryawan ?: '—', 'new' => 'Tidak lagi diajukan'],
                ]);
            }

            if ($holidayChanged && ($oldRows->isNotEmpty() || $newRows->isNotEmpty())) {
                $this->write($module, $header->id, $department, '—', 'updated', [
                    'Hari besar' => ['old' => $oldHoliday ? 'Ya' : 'Tidak', 'new' => $data['is_hari_besar'] ? 'Ya' : 'Tidak'],
                ]);
            }
        }
    }

    // Catat perubahan status dari Kadept atau HRD.
    public function statusChanged(string $module, int $headerId, $detail, string $oldStatus, string $newStatus, ?string $oldNote = null): void
    {
        $changes = ['Status' => ['old' => $oldStatus, 'new' => $newStatus]];
        $newNote = $detail->note;
        if ($oldNote !== $newNote) {
            $changes['Catatan'] = ['old' => $oldNote ?: '—', 'new' => $newNote ?: '—'];
        }

        $this->write($module, $headerId, $detail->departement, $detail->namakaryawan, 'status', $changes);
    }

    private function inputRow(array $data, int $index): array
    {
        return [
            'name' => $data['namakaryawan'][$index] ?? '',
            'npk' => $data['npk'][$index] ?? '',
            'department' => $data['departement'][$index] ?? '',
            'position' => $data['jabatan'][$index] ?? '',
            'start' => $data['mulai'][$index] ?? null,
            'break' => $data['istirahat'][$index] ?? null,
            'end' => $data['berakhir'][$index] ?? null,
            'job' => $data['pekerjaan'][$index] ?? null,
            'result' => $data['hasillembur'][$index] ?? null,
            'unit' => $data['unit'][$index] ?? null,
            'note' => $data['keteranganpekerjaan'][$index] ?? null,
            'status' => $data['status'] ?? null,
        ];
    }

    private function findMatchingRow(Collection $oldRows, array $newRow, array $usedOldRows): ?int
    {
        foreach ($oldRows as $index => $oldRow) {
            if (isset($usedOldRows[$index])) {
                continue;
            }

            $sameNpk = trim((string) $newRow['npk']) !== ''
                && strcasecmp(trim((string) $oldRow->npk), trim((string) $newRow['npk'])) === 0;
            $sameName = strcasecmp(trim((string) $oldRow->namakaryawan), trim((string) $newRow['name'])) === 0;

            if ($sameNpk || $sameName) {
                return $index;
            }
        }

        return null;
    }

    private function modelField(string $field): string
    {
        return [
            'name' => 'namakaryawan',
            'npk' => 'npk',
            'position' => 'jabatan',
            'start' => 'mulai',
            'break' => 'istirahat',
            'end' => 'berakhir',
            'job' => 'pekerjaan',
            'result' => 'hasillembur',
            'unit' => 'unit',
            'note' => 'keteranganpekerjaan',
            'status' => 'status',
        ][$field];
    }

    private function compareValue(string $field, $value): string
    {
        if (in_array($field, ['start', 'end'], true) && $value) {
            return (string) \Carbon\Carbon::parse($value)->format('Y-m-d H:i:s');
        }

        return trim((string) ($value ?? ''));
    }

    private function displayValue(string $field, $value): string
    {
        if ($value === null || trim((string) $value) === '') {
            return '—';
        }

        if (in_array($field, ['start', 'end'], true)) {
            return \Carbon\Carbon::parse($value)->format('d/m/Y H:i');
        }

        return (string) $value;
    }

    private function dateValue($value): string
    {
        return $value ? \Carbon\Carbon::parse($value)->format('d/m/Y') : '—';
    }

    private function write(string $module, int $headerId, ?string $department, ?string $employee, string $event, array $changes): void
    {
        LemburActivityLog::create([
            'module' => $module,
            'header_id' => $headerId,
            'department' => $department,
            'employee_name' => $employee,
            'event_type' => $event,
            'user_id' => auth()->id(),
            'changes' => $changes,
            'created_at' => now(),
        ]);
    }
}
