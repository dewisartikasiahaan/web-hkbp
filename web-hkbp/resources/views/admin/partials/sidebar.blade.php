<div class="sidebar">
    <h5>Menu Admin</h5>

    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>
    <a href="#">
        <i class="bi bi-people-fill"></i> Data Jemaat
    </a>
    <a href="{{ route('jadwal.index') }}" class="{{ request()->routeIs('jadwal.*') ? 'active' : '' }}">
        <i class="bi bi-calendar-event"></i> Jadwal Ibadah
    </a>
    <a href="{{ route('pengumuman.index') }}" class="{{ request()->routeIs('pengumuman.*') ? 'active' : '' }}">
    <i class="bi bi-megaphone"></i> Pengumuman
    </a>
    <a href="#"><i class="bi bi-wallet2"></i> Saldo Gereja</a>
    <a href="#"><i class="bi bi-hand-index-thumb"></i> Pengajuan Bantuan</a>
    <a href="{{ route('logout') }}"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
       <i class="bi bi-box-arrow-right"></i> Logout
    </a>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
</div>
