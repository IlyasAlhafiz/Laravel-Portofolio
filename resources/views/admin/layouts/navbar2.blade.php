<style>
#layout-navbar {
  background-color: #ffffff;
  box-shadow: 0 4px 20px rgba(0, 191, 255, 0.08);
  border-radius: 12px;
  padding: 0.75rem 1.25rem;
  transition: all 0.3s ease;
}

#layout-navbar input[type="text"] {
  border-radius: 8px;
  background-color: #f1f9ff;
  transition: all 0.3s ease;
  font-size: 0.95rem;
}

#layout-navbar input[type="text"]:focus {
  background-color: #fff;
  box-shadow: 0 0 0 3px rgba(0, 191, 255, 0.2);
  border-color: #00bfff;
}

#layout-navbar .bx-search {
  color: #00bfff;
  font-size: 1.3rem;
  margin-right: 8px;
}

.navbar-nav .dropdown-toggle {
  display: flex;
  align-items: center;
  padding: 6px 12px;
  border-radius: 10px;
  background-color: #f0fbff;
  color: #333;
  transition: all 0.3s ease;
}

.navbar-nav .dropdown-toggle:hover {
  background-color: #dff6ff;
  color: #00bfff;
}

.navbar-nav .user-avatar {
  width: 36px;
  height: 36px;
  border-radius: 50%;
  background-color: #00bfff;
  color: #fff;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 600;
  margin-right: 8px;
}

.dropdown-menu {
  border-radius: 10px;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
  animation: fadeIn 0.3s ease-in-out;
}

.dropdown-menu .dropdown-item {
  padding: 10px 14px;
  font-weight: 500;
  color: #333;
  transition: all 0.2s ease;
}

.dropdown-menu .dropdown-item:hover {
  background-color: #e5f7ff;
  color: #00bfff;
}

.dropdown-menu .bx-power-off {
  color: #dc3545;
}

@keyframes fadeIn {
  from {opacity: 0; transform: translateY(-5px);}
  to {opacity: 1; transform: translateY(0);}
}
</style>

<nav class="layout-navbar container-xxl navbar-detached navbar navbar-expand-xl align-items-center bg-navbar-theme" id="layout-navbar">
  <div class="layout-menu-toggle navbar-nav align-items-xl-center me-4 me-xl-0 d-xl-none">
    <a class="nav-item nav-link px-0 me-xl-6" href="javascript:void(0)">
      <i class="icon-base bx bx-menu icon-md"></i>
    </a>
  </div>

  <div class="navbar-nav-right d-flex align-items-center justify-content-end w-100" id="navbar-collapse">
    <form class="navbar-nav align-items-center me-auto" method="GET" action="#">
      <div class="nav-item d-flex align-items-center">
        <i class="icon-base bx bx-search icon-md"></i>
        <input
          type="text"
          name="q"
          class="form-control border-0 shadow-none ps-2 d-md-block d-none"
          placeholder="Search..."
          aria-label="Search..." />
      </div>
    </form>

    <ul class="navbar-nav flex-row align-items-center ms-md-auto">
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" role="button" aria-expanded="false">
          <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
          <span class="fw-semibold text-dark">{{ Auth::user()->name }}</span>
        </a>
        <ul class="dropdown-menu dropdown-menu-end">
          <li>
            <a class="dropdown-item" href="{{ route('logout') }}"
              onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
              <i class="bx bx-power-off me-2"></i> Logout
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
              @csrf
            </form>
          </li>
        </ul>
      </li>
    </ul>
  </div>
</nav>
