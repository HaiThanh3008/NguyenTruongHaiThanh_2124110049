 <footer class="main-footer">
    <div class="float-right d-none d-sm-block">
      <b>Version</b> 3.2.0
    </div>
    <strong>Copyright &copy; 2014-2021 <a href="https://adminlte.io">AdminLTE.io</a>.</strong> All rights reserved.
  </footer>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<!-- jQuery -->
<script src="<?php ECHO PATH_TO_ADMIN_ASSETS ?>plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="<?php ECHO PATH_TO_ADMIN_ASSETS ?>plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- DataTables  & Plugins -->
<script src="<?php ECHO PATH_TO_ADMIN_ASSETS ?>plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php ECHO PATH_TO_ADMIN_ASSETS ?>plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="<?php ECHO PATH_TO_ADMIN_ASSETS ?>plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?php ECHO PATH_TO_ADMIN_ASSETS ?>plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="<?php ECHO PATH_TO_ADMIN_ASSETS ?>plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="<?php ECHO PATH_TO_ADMIN_ASSETS ?>plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="<?php ECHO PATH_TO_ADMIN_ASSETS ?>plugins/jszip/jszip.min.js"></script>
<script src="<?php ECHO PATH_TO_ADMIN_ASSETS ?>plugins/pdfmake/pdfmake.min.js"></script>
<script src="<?php ECHO PATH_TO_ADMIN_ASSETS ?>plugins/pdfmake/vfs_fonts.js"></script>
<script src="<?php ECHO PATH_TO_ADMIN_ASSETS ?>plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="<?php ECHO PATH_TO_ADMIN_ASSETS ?>plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="<?php ECHO PATH_TO_ADMIN_ASSETS ?>plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
<!-- AdminLTE App -->
<script src="<?php ECHO PATH_TO_ADMIN_ASSETS ?>dist/js/adminlte.min.js"></script>
<!-- Page specific script -->
<script>
  $(function () {
    $("#example1").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
    });
  });
</script>
<!-- Include the Quill library -->
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>

<!-- Initialize Quill editor -->
<script>
  const quill = new Quill('#editor', {
    theme: 'snow'
  });
</script>
</body>
</html>
