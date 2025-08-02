<style>
#layout-menu {
  background: #fff;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
  border-radius: 16px;
  transition: all 0.3s ease;
  overflow: hidden;
}

.menu-link {
  transition: all 0.3s ease;
  color: #333;
  font-weight: 500;
  border-radius: 10px;
  position: relative;
}

.menu-link:hover {
  background-color: #e5f7ff;
  color: #00bfff;
  transform: translateX(4px);
}

.menu-link:hover .menu-icon {
  color: #00bfff;
  transform: scale(1.1);
}

.menu-item.active > .menu-link {
  background-color: rgba(0, 191, 255, 0.1);
  color: #00bfff;
  font-weight: 600;
  border-left: 4px solid #00bfff;
  box-shadow: inset 4px 0 0 #00bfff;
}

.menu-item.active > .menu-link .menu-icon {
  color: #00bfff;
}

.menu-icon {
  color: #00bfff;
  transition: all 0.3s ease;
  font-size: 1.25rem;
}

.app-brand {
  border-bottom: 1px solid #f1f1f1;
  padding: 16px;
}

.fixed-profile {
  background: linear-gradient(135deg, #e5f7ff, #fff);
  border-radius: 14px;
  padding: 15px;
  text-align: center;
  box-shadow: 0 4px 12px rgba(0, 191, 255, 0.2);
}

.fixed-profile h6 {
  color: #00bfff;
  font-weight: 700;
}

.fixed-profile small {
  color: #555;
  font-size: 0.85rem;
}

.sidebar-user {
  background: #f5faff;
  border-radius: 12px;
  padding: 15px;
  margin: 15px;
  box-shadow: 0 4px 8px rgba(0, 191, 255, 0.1);
  text-align: center;
}

.sidebar-user .user-avatar {
  width: 60px;
  height: 60px;
  border-radius: 50%;
  background: #e0f7ff;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.8rem;
  color: #00bfff;
  margin: 0 auto 10px;
}

.sidebar-user h6 {
  font-size: 1rem;
  font-weight: 600;
  color: #333;
  margin-bottom: 4px;
}

.sidebar-user small {
  color: #777;
  font-size: 0.85rem;
}

.sidebar-user .btn-logout {
  margin-top: 10px;
  padding: 5px 10px;
  font-size: 0.85rem;
  background: #fff;
  border: 1px solid #00bfff;
  color: #00bfff;
  border-radius: 8px;
  transition: all 0.3s ease;
}

.sidebar-user .btn-logout:hover {
  background: #00bfff;
  color: #fff;
}

</style>

<aside id="layout-menu" class="layout-menu menu-vertical menu bg-white shadow-sm">
  <div class="app-brand d-flex align-items-center justify-content-between">
    <a class="navbar-brand d-flex align-items-center" href="/">
      <img src="{{ asset('image/WorkFolio.png') }}" alt="WorkFolio Logo" width="155" height="55">
    </a>
    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large">
      <i class="bx bx-chevron-left d-block d-xl-none fs-3"></i>
    </a>
  </div>

  <div class="menu-inner py-3">
    <ul class="menu-inner list-unstyled">
      <li class="menu-header small text-uppercase text-muted fw-semibold mb-2 ps-3">Menu Utama</li>

      <li class="menu-item {{ request()->routeIs('admin.beranda.index') ? 'active' : '' }}">
        <a href="{{ route('admin.beranda.index')}}" class="menu-link d-flex align-items-center px-3 py-2">
          <i class="menu-icon tf-icons bx bx-home me-2"></i>
          <span>Beranda</span>
        </a>
      </li>
      <li class="menu-item {{ request()->routeIs('admin.karya.index') ? 'active' : '' }}">
        <a href="{{ route('admin.karya.index')}}" class="menu-link d-flex align-items-center px-3 py-2">
          <i class="menu-icon tf-icons bx bx-book me-2"></i>
          <span>Karya</span>
        </a>
      </li>
      <li class="menu-item {{ request()->routeIs('admin.prestasi.index') ? 'active' : '' }}">
        <a href="{{ route('admin.prestasi.index')}}" class="menu-link d-flex align-items-center px-3 py-2">
          <i class="menu-icon tf-icons bx bx-trophy me-2"></i>
          <span>Prestasi</span>
        </a>
      </li>
      <li class="menu-item {{ request()->routeIs('admin.user.index') ? 'active' : '' }}">
        <a href="{{ route('admin.user.index')}}" class="menu-link d-flex align-items-center px-3 py-2">
          <i class="menu-icon tf-icons bx bx-user me-2"></i>
          <span>User</span>
        </a>
      </li>
      <li class="menu-item {{ request()->routeIs('admin.verifikasi.index') ? 'active' : '' }}">
        <a href="{{ route('admin.verifikasi.index')}}" class="menu-link d-flex align-items-center px-3 py-2">
          <i class="menu-icon tf-icons bx bx-check me-2"></i>
          <span>Verifikasi</span>
        </a>
      </li>
    </ul>
  </div>

<div class="sidebar-user">
    <div class="user-avatar">
      {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
    </div>
  <h6>{{ Auth::user()->name }}</h6>
  <small>{{ Auth::user()->jenjang }}</small>
  <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
  </form>
  <button class="btn-logout"
          onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
    <i class="bx bx-power-off"></i> Logout
  </button>
</div>

</aside>

<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
  @csrf
</form>
