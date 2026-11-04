@extends('layouts.main')

@section('page-title', 'Manajemen Asset')

@section('main-content')
    <style>
        .asset-card {
            border: 1px solid #e4e6e8;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(50, 50, 93, .04);
        }

        .asset-page-heading {
            color: #697a8d;
            font-size: 12px;
        }

        .asset-toolbar {
            padding: 18px 20px;
            background: #fff;
        }

        .asset-toolbar-icon {
            display: inline-flex;
            width: 42px;
            height: 42px;
            flex: 0 0 42px;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: #f1f1ff;
            color: #696cff;
            font-size: 21px;
        }

        .asset-toolbar-title {
            color: #434455;
            font-size: 16px;
            font-weight: 700;
            line-height: 1.25;
        }

        .asset-count {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 8px;
            border: 1px solid #e7e8ff;
            border-radius: 5px;
            background: #f1f1ff;
            color: #696cff;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .asset-search {
            max-width: 360px;
        }

        .asset-toolbar .form-control:focus,
        .asset-form .form-control:focus {
            border-color: #696cff;
            box-shadow: 0 0 0 .2rem rgba(105, 108, 255, .12);
        }

        .asset-table > thead > tr > th {
            position: sticky;
            top: 0;
            z-index: 1;
            padding: 12px 16px;
            border-bottom: 1px solid #e9eaee;
            background: #f8f8fb;
            color: #a1acb8;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .65px;
            text-transform: uppercase;
            white-space: nowrap;
            vertical-align: middle;
        }

        .asset-table-scroll {
            max-height: min(60vh, 480px);
            overflow-y: auto;
        }

        .asset-table > tbody > tr > td {
            padding: 14px 16px;
            border-bottom: 1px solid #f2f3f5;
            color: #5d5f6e;
            font-size: 13px;
            vertical-align: middle;
        }

        .asset-table > tbody > tr {
            transition: background .12s ease;
        }

        .asset-table > tbody > tr:hover {
            background: #f8f8fc;
        }

        .asset-table > tbody > tr:last-child > td {
            border-bottom: 0;
        }

        .asset-action-btn {
            display: inline-flex;
            width: 36px;
            height: 36px;
            align-items: center;
            justify-content: center;
            padding: 0;
        }

        .asset-code {
            display: inline-block;
            padding: 4px 9px;
            border: 1px solid #e7e8ff;
            border-radius: 6px;
            background: #f8f8ff;
            color: #565b69;
            font-family: monospace;
            font-size: 12px;
        }

        .asset-empty-icon {
            display: inline-flex;
            width: 52px;
            height: 52px;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
            border-radius: 14px;
            background: #f1f1ff;
            color: #696cff;
            font-size: 25px;
        }

        .hrd-success-alert {
            border: 1px solid #c3e6cb;
            background: #f0faf4;
            color: #218838;
        }

        .hrd-error-alert {
            border: 1px solid #f1c1c5;
            background: #fff5f5;
            color: #a9323e;
        }

        @media (max-width: 575.98px) {
            .asset-toolbar {
                align-items: stretch !important;
                padding: 16px;
            }

            .asset-search {
                max-width: none;
            }

            .asset-action-btn {
                width: 40px;
                height: 40px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .asset-table > tbody > tr {
                transition: none;
            }
        }
    </style>

    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
            <div>
                <div class="asset-page-heading mb-1">HRD <span class="mx-1">/</span> Asset</div>
                <h4 class="fw-bold mb-1">Manajemen Asset</h4>
                <p class="text-muted mb-0">Kelola nama dan kode asset.</p>
            </div>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#assetModal">
                <i class="bx bx-plus me-1" aria-hidden="true"></i>Tambah Asset
            </button>
        </div>

        @if (session('success'))
            <div class="alert hrd-success-alert alert-dismissible d-flex align-items-center gap-2" role="status" aria-live="polite">
                <i class="bx bx-check-circle" aria-hidden="true"></i>
                <span>{{ session('success') }}</span>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif
        @if ($errors->any() && !old('_form'))
            <div class="alert hrd-error-alert" role="alert">
                <p class="fw-semibold mb-1">Data belum dapat diproses.</p>
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (request()->filled('search'))
            <div class="d-flex align-items-center gap-2 flex-wrap mb-3">
                <span class="small text-muted">Hasil pencarian:</span>
                <span class="badge bg-label-primary">{{ request('search') }}</span>
                <a href="{{ route('asset.index') }}" class="btn btn-sm btn-label-secondary">
                    <i class="bx bx-x me-1" aria-hidden="true"></i>Hapus pencarian
                </a>
            </div>
        @endif

        <div class="card asset-card overflow-hidden">
            <div class="card-header asset-toolbar d-flex align-items-center justify-content-between flex-wrap gap-3 border-bottom">
                <div class="d-flex align-items-center gap-3">
                    <span class="asset-toolbar-icon" aria-hidden="true"><i class="bx bx-package"></i></span>
                    <div>
                        <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                            <h5 class="asset-toolbar-title mb-0">Daftar Asset</h5>
                            <span class="asset-count">
                                <i class="bx bx-layer" aria-hidden="true"></i>{{ $assets->total() }} total
                            </span>
                        </div>
                        <small class="text-muted">Cari dan kelola data asset.</small>
                    </div>
                </div>
                <form action="{{ route('asset.index') }}" method="GET" class="asset-search w-100">
                    <label for="asset-search" class="visually-hidden">Cari asset</label>
                    <div class="input-group">
                        <input id="asset-search" type="search" name="search" value="{{ request('search') }}"
                            class="form-control" placeholder="Cari nama atau kode asset..." autocomplete="off">
                        <button type="submit" class="btn btn-outline-primary" aria-label="Cari asset">
                            <i class="bx bx-search" aria-hidden="true"></i>
                        </button>
                        @if (request()->filled('search'))
                            <a href="{{ route('asset.index') }}" class="btn btn-outline-secondary"
                                aria-label="Hapus kata pencarian">
                                <i class="bx bx-x" aria-hidden="true"></i>
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="table-responsive asset-table-scroll" role="region" aria-label="Daftar asset" tabindex="0">
                <table class="table asset-table mb-0">
                    <caption class="visually-hidden">Daftar nama dan kode asset</caption>
                    <thead>
                        <tr>
                            <th style="width:64px">#</th>
                            <th>Nama Asset</th>
                            <th>Kode Asset</th>
                            <th class="text-end" style="width:100px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($assets as $asset)
                            <tr>
                                <td class="text-muted">{{ $assets->firstItem() + $loop->index }}</td>
                                <td class="fw-semibold">{{ $asset->name }}</td>
                                <td><span class="asset-code">{{ $asset->code }}</span></td>
                                <td class="text-end">
                                    <button type="button" class="btn btn-sm btn-outline-primary asset-action-btn js-edit-asset"
                                        data-bs-toggle="modal" data-bs-target="#assetModal"
                                        data-url="{{ route('asset.update', array_merge(['asset' => $asset->id], request()->query())) }}"
                                        data-id="{{ $asset->id }}" data-name="{{ $asset->name }}"
                                        data-code="{{ $asset->code }}" title="Ubah asset"
                                        aria-label="Ubah {{ $asset->name }}">
                                        <i class="bx bx-edit-alt" aria-hidden="true"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-5 text-center">
                                    <span class="asset-empty-icon" aria-hidden="true"><i class="bx bx-package"></i></span>
                                    <h6 class="fw-semibold mb-1">
                                        {{ request()->filled('search') ? 'Asset tidak ditemukan' : 'Belum ada data asset' }}
                                    </h6>
                                    <p class="text-muted mb-3">
                                        {{ request()->filled('search') ? 'Coba kata kunci lain.' : 'Tambahkan asset pertama.' }}
                                    </p>
                                    @if (request()->filled('search'))
                                        <a href="{{ route('asset.index') }}" class="btn btn-sm btn-outline-secondary">
                                            Hapus pencarian
                                        </a>
                                    @else
                                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                            data-bs-target="#assetModal">Tambah Asset</button>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($assets->total() > 0)
                <div class="px-4 py-3 border-top d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <small class="text-muted">
                        Menampilkan {{ $assets->firstItem() }}–{{ $assets->lastItem() }} dari {{ $assets->total() }} asset
                    </small>
                    @if ($assets->hasPages())
                        {{ $assets->links('pagination::bootstrap-5') }}
                    @endif
                </div>
            @endif
        </div>

        @php
            $editingAssetId = old('_form') === 'edit_asset' ? old('asset_id') : null;
        @endphp
        <div class="modal fade" id="assetModal" tabindex="-1" aria-labelledby="assetModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form id="assetForm" method="POST"
                        action="{{ $editingAssetId ? route('asset.update', array_merge(['asset' => $editingAssetId], request()->query())) : route('asset.store', request()->query()) }}">
                        @csrf
                        <input id="assetMethod" type="hidden" @if ($editingAssetId) name="_method" @endif
                            value="{{ $editingAssetId ? 'PUT' : '' }}">
                        <input id="assetFormMode" type="hidden" name="_form"
                            value="{{ $editingAssetId ? 'edit_asset' : 'create_asset' }}">
                        <input id="assetId" type="hidden" name="asset_id" value="{{ $editingAssetId }}">

                        <div class="modal-header border-bottom">
                            <div>
                                <h5 class="modal-title fw-semibold mb-0" id="assetModalLabel">
                                    {{ $editingAssetId ? 'Ubah Asset' : 'Tambah Asset' }}
                                </h5>
                                <small class="text-muted">Lengkapi nama dan kode asset untuk menyimpan data.</small>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body">
                            @if ($errors->any() && old('_form'))
                                <div class="alert hrd-error-alert" role="alert" aria-live="assertive">
                                    <p class="fw-semibold mb-1">Periksa kembali data berikut:</p>
                                    <ul class="mb-0 ps-3">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            <div class="asset-form mb-3">
                                <label for="assetName" class="form-label">Nama Asset <span class="text-danger">*</span></label>
                                <input id="assetName" type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name') }}" maxlength="255" required placeholder="Contoh: Laptop"
                                    autocomplete="off" @if ($errors->has('name')) aria-invalid="true" aria-describedby="assetNameError" @endif>
                                @error('name')
                                    <div id="assetNameError" class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="asset-form">
                                <label for="assetCode" class="form-label">Kode Asset <span class="text-danger">*</span></label>
                                <input id="assetCode" type="text" name="code" class="form-control @error('code') is-invalid @enderror"
                                    value="{{ old('code') }}" maxlength="100" required placeholder="Contoh: AST-001"
                                    autocomplete="off" @if ($errors->has('code')) aria-invalid="true" aria-describedby="assetCodeError" @endif>
                                @error('code')
                                    <div id="assetCodeError" class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="modal-footer border-top">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                            <button id="assetSubmitButton" type="submit" class="btn btn-primary">
                                <i class="bx bx-save me-1" aria-hidden="true"></i>
                                <span id="assetSubmitLabel">{{ $editingAssetId ? 'Simpan perubahan' : 'Tambahkan asset' }}</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        const assetForm = document.getElementById('assetForm');
        const assetModalLabel = document.getElementById('assetModalLabel');
        const assetModal = document.getElementById('assetModal');
        const assetSubmitLabel = document.getElementById('assetSubmitLabel');

        document.querySelectorAll('[data-bs-target="#assetModal"]:not(.js-edit-asset)').forEach(function (button) {
            button.addEventListener('click', function () {
                assetForm.reset();
                assetForm.action = @json(route('asset.store', request()->query()));
                document.getElementById('assetMethod').removeAttribute('name');
                document.getElementById('assetMethod').value = '';
                document.getElementById('assetFormMode').value = 'create_asset';
                document.getElementById('assetId').value = '';
                assetModalLabel.textContent = 'Tambah Asset';
                assetSubmitLabel.textContent = 'Tambahkan asset';
            });
        });

        document.querySelectorAll('.js-edit-asset').forEach(function (button) {
            button.addEventListener('click', function () {
                assetForm.action = button.dataset.url;
                document.getElementById('assetMethod').setAttribute('name', '_method');
                document.getElementById('assetMethod').value = 'PUT';
                document.getElementById('assetFormMode').value = 'edit_asset';
                document.getElementById('assetId').value = button.dataset.id;
                document.getElementById('assetName').value = button.dataset.name;
                document.getElementById('assetCode').value = button.dataset.code;
                assetModalLabel.textContent = 'Ubah Asset';
                assetSubmitLabel.textContent = 'Simpan perubahan';
            });
        });

        assetModal.addEventListener('shown.bs.modal', function () {
            document.getElementById('assetName').focus();
        });

        @if ($errors->any() && old('_form'))
            document.addEventListener('DOMContentLoaded', function () {
                @if (old('_form') === 'edit_asset')
                    const editButton = document.querySelector('.js-edit-asset[data-id="{{ old('asset_id') }}"]');
                    if (editButton) {
                        editButton.click();
                        document.getElementById('assetName').value = @json(old('name', ''));
                        document.getElementById('assetCode').value = @json(old('code', ''));
                    }
                @endif
                bootstrap.Modal.getOrCreateInstance(assetModal).show();
            });
        @endif
    </script>
@endsection