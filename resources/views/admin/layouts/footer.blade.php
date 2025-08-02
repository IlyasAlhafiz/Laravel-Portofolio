<style>
footer.footer {
  border-top: 1px solid #f1f1f1;
}

footer.footer p {
  color: #777;
  font-size: 0.9rem;
}

footer.footer strong {
  color: #00bfff;
}
</style>


<footer class="footer bg-white shadow-sm py-3 mt-auto">
  <div class="container d-flex flex-column align-items-center justify-content-center text-center">
    <p class="mb-0 text-muted small">
      &copy; {{ date('Y') }} <strong>WorkFolio</strong>. Semua hak dilindungi undang-undang.
    </p>
  </div>
</footer>

    <script src="{{ asset('/admin/assets/vendor/libs/jquery/jquery.js')}}"></script>

    <script src="{{ asset('/admin/assets/vendor/libs/popper/popper.js')}}"></script>
    <script src="{{ asset('/admin/assets/vendor/js/bootstrap.js')}}"></script>

    <script src="{{ asset('/admin/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js')}}"></script>

    <script src="{{ asset('/admin/assets/vendor/js/menu.js')}}"></script>

    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="{{ asset('/admin/assets/vendor/libs/apex-charts/apexcharts.js')}}"></script>

    <!-- Main JS -->

    <script src="{{ asset('/admin/assets/js/main.js')}}"></script>

    <!-- Page JS -->
    <script src="{{ asset('/admin/assets/js/dashboards-analytics.js')}}"></script>

    <!-- Place this tag before closing body tag for github widget button. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    @stack('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
  </body>
</html>