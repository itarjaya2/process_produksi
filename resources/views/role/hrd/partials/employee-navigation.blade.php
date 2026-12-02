<style>
    .hrd-employee-navigation {
        overflow: hidden;
        border: 1px solid #e8e9ed;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 2px 8px rgba(50, 50, 93, .04);
    }

    .hrd-employee-primary-nav {
        display: flex;
        flex-wrap: nowrap;
        gap: 4px;
        overflow-x: auto;
        padding: 8px 12px;
        scrollbar-width: thin;
        scrollbar-color: #c9cbd3 transparent;
    }

    .hrd-employee-primary-nav .nav-item + .nav-item {
        position: relative;
        margin-left: 6px;
        padding-left: 10px;
    }

    .hrd-employee-primary-nav .nav-item + .nav-item::before {
        position: absolute;
        top: 50%;
        left: 0;
        width: 1px;
        height: 22px;
        background: #e8e9ed;
        content: "";
        transform: translateY(-50%);
    }

    .hrd-employee-primary-nav .nav-link {
        display: inline-flex;
        min-height: 40px;
        align-items: center;
        gap: 8px;
        padding: 8px 12px;
        border: 0;
        border-radius: 8px;
        color: #697a8d;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
        transition: background-color .15s ease, color .15s ease;
    }

    .hrd-employee-primary-nav .nav-link i {
        font-size: 18px;
    }

    .hrd-employee-primary-nav .nav-link:hover {
        background: #f6f6ff;
        color: #696cff;
    }

    .hrd-employee-primary-nav .nav-link.active {
        background: #f1f1ff;
        color: #696cff;
    }

    .hrd-employee-subnav {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        border-top: 1px solid #f0f0f3;
        background: #fbfbfd;
    }

    .hrd-employee-subnav-label {
        margin-right: 4px;
        color: #a1acb8;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .45px;
        text-transform: uppercase;
    }

    .hrd-employee-subnav .nav-link {
        display: inline-flex;
        min-height: 34px;
        align-items: center;
        gap: 7px;
        padding: 6px 11px;
        border: 1px solid transparent;
        border-radius: 7px;
        color: #697a8d;
        font-size: 12px;
        font-weight: 600;
        transition: background-color .15s ease, color .15s ease, border-color .15s ease;
    }

    .hrd-employee-subnav .nav-link:hover {
        border-color: #e7e8ff;
        background: #fff;
        color: #696cff;
    }

    .hrd-employee-subnav .nav-link.active {
        border-color: #e7e8ff;
        background: #fff;
        color: #696cff;
        box-shadow: 0 1px 3px rgba(50, 50, 93, .06);
    }

    .hrd-employee-subnav .nav-link i {
        font-size: 16px;
    }

    @media (max-width: 575.98px) {
        .hrd-employee-primary-nav {
            padding: 7px 8px;
        }

        .hrd-employee-primary-nav .nav-link {
            padding: 7px 9px;
            font-size: 12px;
        }

        .hrd-employee-subnav {
            gap: 6px;
            padding: 9px 10px;
        }

        .hrd-employee-subnav-label {
            width: 100%;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .hrd-employee-primary-nav .nav-link,
        .hrd-employee-subnav .nav-link {
            transition: none;
        }
    }
</style>

<div class="hrd-employee-navigation mb-4">
    <nav aria-label="Navigasi data karyawan">
        <ul class="nav hrd-employee-primary-nav">
            <li class="nav-item">
                <a class="nav-link {{ $activeSection === 'employees' ? 'active' : '' }}"
                    href="{{ route('staff.index') }}"
                    @if ($activeSection === 'employees') aria-current="page" @endif>
                    <i class="bx bx-group" aria-hidden="true"></i>
                    <span>List Karyawan</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $activeSection === 'departments' ? 'active' : '' }}"
                    href="{{ route('departemen.index') }}"
                    @if ($activeSection === 'departments') aria-current="page" @endif>
                    <i class="bx bx-buildings" aria-hidden="true"></i>
                    <span>Departemen</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $activeSection === 'assets' ? 'active' : '' }}"
                    href="{{ route('asset.index') }}"
                    @if ($activeSection === 'assets') aria-current="page" @endif>
                    <i class="bx bx-package" aria-hidden="true"></i>
                    <span>Asset</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $activeSection === 'training' ? 'active' : '' }}"
                    href="{{ route('training.index') }}"
                    @if ($activeSection === 'training') aria-current="page" @endif>
                    <i class="bx bx-book-open" aria-hidden="true"></i>
                    <span>Training</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $activeSection === 'onboarding' ? 'active' : '' }}"
                    href="{{ route('onboarding.index') }}"
                    @if ($activeSection === 'onboarding') aria-current="page" @endif>
                    <i class="bx bx-user-plus" aria-hidden="true"></i>
                    <span>Onboarding</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $activeSection === 'offboarding' ? 'active' : '' }}"
                    href="{{ route('offboarding.index') }}"
                    @if ($activeSection === 'offboarding') aria-current="page" @endif>
                    <i class="bx bx-user-minus" aria-hidden="true"></i>
                    <span>Offboarding</span>
                </a>
            </li>
        </ul>
    </nav>

    @if ($activeSection === 'employees')
        <nav class="hrd-employee-subnav" aria-label="Jenis karyawan">
            <span class="hrd-employee-subnav-label">Jenis karyawan</span>
            <ul class="nav gap-1">
                <li class="nav-item">
                    <a class="nav-link {{ $activeEmployeeType === 'staff' ? 'active' : '' }}"
                        href="{{ route('staff.index') }}"
                        @if ($activeEmployeeType === 'staff') aria-current="page" @endif>
                        <i class="bx bx-user" aria-hidden="true"></i>
                        Karyawan Staff
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $activeEmployeeType === 'nonstaff' ? 'active' : '' }}"
                        href="{{ route('karyawan.index') }}"
                        @if ($activeEmployeeType === 'nonstaff') aria-current="page" @endif>
                        <i class="bx bx-id-card" aria-hidden="true"></i>
                        Karyawan Non Staff
                    </a>
                </li>
            </ul>
        </nav>
    @endif
</div>
