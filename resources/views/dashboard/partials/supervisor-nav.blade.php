<li class="nav-item me-2">
    <a class="nav-link {{ request()->routeIs('supervisor.dashboard', 'supervisor.batches.show') ? 'active fw-semibold text-nipro' : 'text-dark' }}"
       href="{{ route('supervisor.dashboard') }}"
       @if (request()->routeIs('supervisor.dashboard', 'supervisor.batches.show')) aria-current="page" @endif>
        <i class="bi bi-graph-up-arrow me-1"></i> Monitoring &amp; Traceability
    </a>
</li>
<li class="nav-item me-2">
    <a class="nav-link {{ request()->routeIs('supervisor.products.*') ? 'active fw-semibold text-nipro' : 'text-dark' }}"
       href="{{ route('supervisor.products.index') }}"
       @if (request()->routeIs('supervisor.products.*')) aria-current="page" @endif>
        <i class="bi bi-box-seam me-1"></i> Master Produk
    </a>
</li>
<li class="nav-item me-2">
    <a class="nav-link {{ request()->routeIs('supervisor.operators.*') ? 'active fw-semibold text-nipro' : 'text-dark' }}"
       href="{{ route('supervisor.operators.index') }}"
       @if (request()->routeIs('supervisor.operators.*')) aria-current="page" @endif>
        <i class="bi bi-people me-1"></i> Master Pengguna
    </a>
</li>
