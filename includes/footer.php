  <!-- Main Footer -->
  <footer class="main-footer text-sm">
    <div class="float-right d-none d-sm-inline">
      Arduino + PHP + MySQL • Capstone Project
    </div>
    <strong>Automatic Waste Segregation System &copy; 2026.</strong> Built with AdminLTE 3.
  </footer>
</div>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Bootstrap 4 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<!-- ChartJS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<!-- DataTables & Plugins -->
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap4.min.js"></script>

<script>
  $(function () {
    $('.datatable-init').DataTable({
      "responsive": true,
      "autoWidth": false,
      "pageLength": 10,
      "order": [[0, "desc"]]
    });
  });
</script>
</body>
</html>
