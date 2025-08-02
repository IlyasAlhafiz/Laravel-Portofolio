@include('admin.layouts.navbar')
@include('admin.layouts.sidebar')

<div class="layout-page">
  @include('admin.layouts.navbar2')

  <div class="content-wrapper">
    <div class="container-fluid flex-grow-1 container-p-y">

      <div class="card border-0 shadow rounded-4 mb-4">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div>
            <h4 class="fw-bold mb-1">Selamat Datang, Admin 👋</h4>
            <p class="mb-0">Pantau data Karya & Prestasi minggu ini.</p>
          </div>
          <img src="https://cdn-icons-png.flaticon.com/512/2920/2920042.png" height="60" alt="Welcome">
        </div>
      </div>

      <div class="row g-4">
        <div class="col-md-4">
          <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body d-flex align-items-center">
              <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; background-color: #00bfff;">
                <i class="bx bx-paint text-white fs-4"></i>
              </div>
              <div>
                <h6 class="mb-1 text-muted">Total Karya</h6>
                <h4 class="fw-bold mb-0" style="color: #00bfff;">{{ $karyaCount }}</h4>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body d-flex align-items-center">
              <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; background-color: #28a745;">
                <i class="bx bx-trophy text-white fs-4"></i>
              </div>
              <div>
                <h6 class="mb-1 text-muted">Total Prestasi</h6>
                <h4 class="fw-bold mb-0" style="color: #28a745;">{{ $prestasiCount }}</h4>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body d-flex align-items-center">
              <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; background-color: #ffc107;">
                <i class="bx bx-user text-white fs-4"></i>
              </div>
              <div>
                <h6 class="mb-1 text-muted">Total Siswa</h6>
                <h4 class="fw-bold mb-0" style="color: #ffc107;">{{ $userCount }}</h4>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="card mt-4 shadow-sm border-0 rounded-4">
        <div class="card-body">
          <h5 class="fw-bold mb-3 text" style="font-size: 1.25rem; color: #00bfff;">Grafik Karya & Prestasi (Senin - Minggu)</h5>
          <canvas id="weeklyChart" height="130"></canvas>
        </div>
      </div>

    </div>
    @include('admin.layouts.footer')
  </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
    const karyaCounts = {!! json_encode(array_values($karyaWeekly)) !!};
    const prestasiCounts = {!! json_encode(array_values($prestasiWeekly)) !!};

    const ctx = document.getElementById('weeklyChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: days,
            datasets: [
                {
                    label: 'Karya',
                    data: karyaCounts,
                    backgroundColor: 'rgba(0, 191, 255, 0.7)',
                    borderColor: '#00bfff',
                    borderWidth: 1,
                    borderRadius: 8
                },
                {
                    label: 'Prestasi',
                    data: prestasiCounts,
                    backgroundColor: 'rgba(40, 167, 69, 0.7)',
                    borderColor: '#28a745',
                    borderWidth: 1,
                    borderRadius: 8
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                tooltip: { mode: 'index', intersect: false },
                legend: { position: 'top' }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 10 // kelipatan 10
                    }
                }
            }
        }
    });
});
</script>