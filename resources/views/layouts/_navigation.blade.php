<nav class="space-y-1 p-3" aria-label="Navigasi utama">
    <a href="{{ route('dashboard') }}"
       @if (request()->routeIs('dashboard')) aria-current="page" @endif
       class="nav-link">
        <svg aria-hidden="true" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" stroke-linecap="round">
            <path d="M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z"/>
        </svg>
        Dashboard
    </a>

    <a href="{{ route('purchase-requests.index') }}"
       @if (request()->routeIs('purchase-requests.*')) aria-current="page" @endif
       class="nav-link">
        <svg aria-hidden="true" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" stroke-linecap="round">
            <path d="M5 3h10l4 4v14H5zM14 3v5h5M9 12h6m-6 4h4"/>
        </svg>
        Purchase Requisition
    </a>

    <a href="{{ route('rab.index') }}"
       @if (request()->routeIs('rab.*')) aria-current="page" @endif
       class="nav-link">
        <svg aria-hidden="true" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" stroke-linecap="round">
            <path d="M5 2h14v20H5zM8 6h8v3H8zM9 13h.5m5 0h.5M9 17h.5m5 0h.5"/>
        </svg>
        RAB
    </a>

    <a href="{{ route('contracts.index') }}"
       @if (request()->routeIs('contracts.*')) aria-current="page" @endif
       class="nav-link">
        <svg aria-hidden="true" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" stroke-linecap="round">
            <path d="M19 9V3H4v18h8M8 8h6m-6 4h4m2 9 1-4 5-5 2 2-5 6z"/>
        </svg>
        Kontrak
    </a>

    <a href="{{ route('lhstp.index') }}"
       @if (request()->routeIs('lhstp.*')) aria-current="page" @endif
       class="nav-link">
        <svg aria-hidden="true" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" stroke-linecap="round">
            <path d="M9 5H5v16h14V5h-4M9 3h6v4H9zm0 11 2 2 4-5"/>
        </svg>
        LHSTP
    </a>

    <p class="px-3 pt-4 pb-1 text-xs font-semibold uppercase tracking-wide text-muted">Master Data</p>

    <a href="{{ route('master.vendors.index') }}"
       @if (request()->routeIs('master.vendors.*')) aria-current="page" @endif
       class="nav-link">
        <svg aria-hidden="true" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" stroke-linecap="round">
            <path d="M3 10l2-7h14l2 7q-2 4-6 0-3 4-6 0-4 4-6 0zm2 2v9h14v-9M9 21v-6h6v6"/>
        </svg>
        Vendor
    </a>

    <a href="{{ route('master.units.index') }}"
       @if (request()->routeIs('master.units.*')) aria-current="page" @endif
       class="nav-link">
        <svg aria-hidden="true" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" stroke-linecap="round">
            <path d="M3 15 15 3l6 6L9 21zM7 11l2 2m1-5 3 3m0-6 2 2"/>
        </svg>
        Satuan
    </a>

    <a href="{{ route('master.departments.index') }}"
       @if (request()->routeIs('master.departments.*')) aria-current="page" @endif
       class="nav-link">
        <svg aria-hidden="true" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" stroke-linecap="round">
            <path d="M9 3h6v5H9zM3 16h6v5H3zm12 0h6v5h-6zM12 8v4m-6 4v-4h12v4"/>
        </svg>
        Departemen
    </a>

    <p class="px-3 pt-4 pb-1 text-xs font-semibold uppercase tracking-wide text-muted">Lainnya</p>

    <a href="{{ route('recycle-bin.index') }}"
       @if (request()->routeIs('recycle-bin.*')) aria-current="page" @endif
       class="nav-link">
        <svg aria-hidden="true" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" stroke-linecap="round">
            <path d="M3 6h18M9 6V3h6v3M5 6l1 15h12l1-15M10 10v7m4-7v7"/>
        </svg>
        Recycle Bin
    </a>

    <a href="{{ route('activity.index') }}"
       @if (request()->routeIs('activity.*')) aria-current="page" @endif
       class="nav-link">
        <svg aria-hidden="true" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" stroke-linecap="round">
            <path d="M3 11a9 9 0 1 1 2 7M3 5v6h6m3-4v6l4 2"/>
        </svg>
        Riwayat Aktivitas
    </a>
</nav>
