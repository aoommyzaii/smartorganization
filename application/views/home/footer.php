<!-- Control Sidebar -->
<aside class="control-sidebar control-sidebar-dark">
  <!-- Control sidebar content goes here -->
</aside>
<!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<!-- jQuery -->
<script src="<?php echo base_url(); ?>asset/plugins/jquery/jquery.min.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="<?php echo base_url(); ?>asset/plugins/jquery-ui/jquery-ui.min.js"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
  $.widget.bridge('uibutton', $.ui.button)
</script>
<!-- Bootstrap 4 -->
<script src="<?php echo base_url(); ?>asset/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- ChartJS -->
<script src="<?php echo base_url(); ?>asset/plugins/chart.js/Chart.min.js"></script>
<!-- Sparkline -->
<script src="<?php echo base_url(); ?>asset/plugins/sparklines/sparkline.js"></script>
<!-- JQVMap -->
<script src="<?php echo base_url(); ?>asset/plugins/jqvmap/jquery.vmap.min.js"></script>
<script src="<?php echo base_url(); ?>asset/plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
<!-- jQuery Knob Chart -->
<script src="<?php echo base_url(); ?>asset/plugins/jquery-knob/jquery.knob.min.js"></script>
<!-- daterangepicker -->
<script src="<?php echo base_url(); ?>asset/plugins/moment/moment.min.js"></script>
<script src="<?php echo base_url(); ?>asset/plugins/daterangepicker/daterangepicker.js"></script>
<!-- Select2 -->
<script src="<?php echo base_url(); ?>asset/plugins/select2/js/select2.full.min.js"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="<?php echo base_url(); ?>asset/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- Summernote -->
<script src="<?php echo base_url(); ?>asset/plugins/summernote/summernote-bs4.min.js"></script>
<!-- overlayScrollbars -->
<script src="<?php echo base_url(); ?>asset/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<!-- AdminLTE App -->
<script src="<?php echo base_url(); ?>asset/dist/js/adminlte.js"></script>
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script src="<?php echo base_url(); ?>asset/dist/js/pages/dashboard.js"></script>
<!-- DataTables  & Plugins -->
<script src="<?php echo base_url(); ?>asset/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo base_url(); ?>asset/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="<?php echo base_url(); ?>asset/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?php echo base_url(); ?>asset/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="<?php echo base_url(); ?>asset/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="<?php echo base_url(); ?>asset/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="<?php echo base_url(); ?>asset/plugins/jszip/jszip.min.js"></script>
<script src="<?php echo base_url(); ?>asset/plugins/pdfmake/pdfmake.min.js"></script>
<script src="<?php echo base_url(); ?>asset/plugins/pdfmake/vfs_fonts.js"></script>
<script src="<?php echo base_url(); ?>asset/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="<?php echo base_url(); ?>asset/plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="<?php echo base_url(); ?>asset/plugins/datatables-buttons/js/buttons.colVis.min.js"></script><!-- Bootstrap4 Duallistbox -->
<script src="<?php echo base_url(); ?>asset/plugins/bootstrap4-duallistbox/jquery.bootstrap-duallistbox.min.js"></script>
<!-- InputMask -->
<script src="<?php echo base_url(); ?>asset/plugins/moment/moment.min.js"></script>
<script src="<?php echo base_url(); ?>asset/plugins/inputmask/jquery.inputmask.min.js"></script>
<!-- date-range-picker -->
<script src="<?php echo base_url(); ?>asset/plugins/daterangepicker/daterangepicker.js"></script>
<!-- bootstrap color picker -->
<script src="<?php echo base_url(); ?>asset/plugins/bootstrap-colorpicker/js/bootstrap-colorpicker.min.js"></script>
<!-- Bootstrap Switch -->
<script src="<?php echo base_url(); ?>asset/plugins/bootstrap-switch/js/bootstrap-switch.min.js"></script>
<!-- BS-Stepper -->
<script src="<?php echo base_url(); ?>asset/plugins/bs-stepper/js/bs-stepper.min.js"></script>
<!-- dropzonejs -->
<script src="<?php echo base_url(); ?>asset/plugins/dropzone/min/dropzone.min.js"></script>
<!-- bs-custom-file-input -->
<script src="<?php echo base_url(); ?>asset/plugins/bs-custom-file-input/bs-custom-file-input.min.js"></script>

<script>
  $(function() {
    $("#example1").DataTable({
      "responsive": true,
      "lengthChange": true,
      "autoWidth": false,
      "ordering": false,
      "paging": true,
      "buttons": ["excel", "print"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    $('#example2').DataTable({
      "paging": false,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
    });
    $('#example3').DataTable({
      "paging": false,
      "lengthChange": false,
      "searching": true,
      "ordering": false,
      "info": true,
      "paging": true,
      "autoWidth": false,
      "responsive": true,
    });
  });
</script>
<script>
  $(function() {
    //Initialize Select2 Elements
    $('.select2').select2()

    //Initialize Select2 Elements
    $('.select2bs4').select2({
      theme: 'bootstrap4'
    })

    //Datemask dd/mm/yyyy
    $('#datemask').inputmask('dd/mm/yyyy', {
      'placeholder': 'dd/mm/yyyy'
    })
    //Datemask2 mm/dd/yyyy
    $('#datemask2').inputmask('mm/dd/yyyy', {
      'placeholder': 'mm/dd/yyyy'
    })
    //Money Euro
    $('[data-mask]').inputmask()

    //Date picker
    $('#reservationdate').datetimepicker({
      format: 'L'
    });

    //Date and time picker
    $('#reservationdatetime').datetimepicker({
      icons: {
        time: 'far fa-clock'
      }
    });

    //Date range picker
    $('#reservation').daterangepicker()
    //Date range picker with time picker
    $('#reservationtime').daterangepicker({
      timePicker: true,
      timePickerIncrement: 30,
      locale: {
        format: 'MM/DD/YYYY hh:mm A'
      }
    })
    //Date range as a button
    $('#daterange-btn').daterangepicker({
        ranges: {
          'Today': [moment(), moment()],
          'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
          'Last 7 Days': [moment().subtract(6, 'days'), moment()],
          'Last 30 Days': [moment().subtract(29, 'days'), moment()],
          'This Month': [moment().startOf('month'), moment().endOf('month')],
          'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
        },
        startDate: moment().subtract(29, 'days'),
        endDate: moment()
      },
      function(start, end) {
        $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'))
      }
    )

    //Timepicker
    $('#timepicker').datetimepicker({
      format: 'LT'
    })

    //Bootstrap Duallistbox
    $('.duallistbox').bootstrapDualListbox()

    //Colorpicker
    $('.my-colorpicker1').colorpicker()
    //color picker with addon
    $('.my-colorpicker2').colorpicker()

    $('.my-colorpicker2').on('colorpickerChange', function(event) {
      $('.my-colorpicker2 .fa-square').css('color', event.color.toString());
    })

    $("input[data-bootstrap-switch]").each(function() {
      $(this).bootstrapSwitch('state', $(this).prop('checked'));
    })

  })
  // BS-Stepper Init
  document.addEventListener('DOMContentLoaded', function() {
    window.stepper = new Stepper(document.querySelector('.bs-stepper'))
  })
</script>
<script type="text/javascript">
  <?php if ($this->session->flashdata('save_success')): ?>
    swal("", "บันทึกข้อมูลเรียบร้อยแล้ว", "success");
  <?php endif; ?>
  <?php if ($this->session->flashdata('register_success')): ?>
    swal("", "สำเร็จ สมัครสมาชิกเรียบร้อย", "success");
  <?php endif; ?>
  <?php if ($this->session->flashdata('check_duplicate')): ?>
    swal("", "E-mail ซ้ำในระบบ ไม่สามารถสมัครสมาชิกได้ กรุณาลองใหม่อีกครั้ง", "warning");
  <?php endif; ?>
  <?php if ($this->session->flashdata('check_duplicate_equipment_num')): ?>
    swal("", "เลขครุภัณฑ์ ซ้ำในระบบ ไม่สามารถบันทึกได้ กรุณาลองใหม่อีกครั้ง", "warning");
  <?php endif; ?>
  <?php if ($this->session->flashdata('login_error')): ?>
    swal("", "Username Password หรือ สิทธิการเข้าถึง ไม่ถูกต้อง", "warning");
  <?php endif; ?>
  <?php if ($this->session->flashdata('logout_success')): ?>
    swal("", "คุณออกจากระบบเรียบร้อยแล้ว", "success");
  <?php endif; ?>
  <?php if ($this->session->flashdata('error')): ?>
    swal("", "จองโต๊ะไม่สำเร็จ กรุณาลองใหม่อีกครั้ง", "warning");
  <?php endif; ?>
  <?php if ($this->session->flashdata('password_error')): ?>
    swal("", "ข้อมูลไม่ถูกต้อง โปรดลองใหม่อีกครั้ง", "warning");
  <?php endif; ?>
  <?php if ($this->session->flashdata('logout_error')): ?>
    swal("", "คุณไม่ใช่ Admin", "warning");
  <?php endif; ?>
</script>
<script>
  $(function() {
    bsCustomFileInput.init();
  });
</script>

<script>
  $(document).ready(function() {
    $('#num1').inputmask();
  });

  function formatNumberWithCommas(number) {
    const parts = number.toString().split('.');
    const integerPart = parts[0];
    const decimalPart = parts[1] ? '.' + parts[1] : '';
    const formattedIntegerPart = integerPart.replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    return formattedIntegerPart + decimalPart;
  }

  function multiplyAutomatically() {
    const num1Str = $('#num1').val();
    const num2Val = $('#num2').val();
    const resultInput = $('#result');

    // Inputmask จะจัดการรูปแบบ Input แรกให้มีทศนิยม 2 ตำแหน่งและจุลภาค
    // เราต้องลบจุลภาคออกก่อนแปลงเป็นตัวเลข
    const number1 = parseFloat(num1Str.replace(/,/g, ''));
    const number2 = parseFloat(num2Val);

    if (isNaN(number1) || isNaN(number2)) {
      resultInput.val("กรุณาป้อนตัวเลขที่ถูกต้อง");
    } else {
      const product = number1 * number2;
      const formattedProduct = formatNumberWithCommas(product.toFixed(2));
      resultInput.val(formattedProduct);
    }
  }
</script>
<script>
  const passwordInput = document.getElementById('password');
  const confirmPasswordInput = document.getElementById('confirm_password');
  const confirmPasswordError = document.getElementById('confirmPasswordError');
  const submitButton = document.getElementById('submitPass');
  const registrationForm = document.getElementById('registrationForm');

  // ฟังก์ชันสำหรับตรวจสอบความตรงกันของรหัสผ่าน
  function validatePasswords() {
    const password = passwordInput.value;
    const confirmPassword = confirmPasswordInput.value;

    if (password === confirmPassword && password !== '') {
      // รหัสผ่านตรงกันและไม่ว่างเปล่า
      confirmPasswordInput.setCustomValidity(''); // ล้างข้อความ error เดิม (ถ้ามี)
      confirmPasswordError.style.display = 'none'; // ซ่อนข้อความ error
      return true;
    } else if (confirmPassword !== '') {
      // รหัสผ่านไม่ตรงกัน แต่ confirm_password ไม่ว่างเปล่า
      confirmPasswordInput.setCustomValidity('Passwords do not match'); // ตั้งค่าข้อความ error
      confirmPasswordError.style.display = 'block'; // แสดงข้อความ error
      return false;
    } else {
      // confirm_password ว่างเปล่า (หรือ password ว่างเปล่า)
      confirmPasswordInput.setCustomValidity('Please confirm your password');
      confirmPasswordError.style.display = 'none'; // ซ่อน error หากยังไม่ได้กรอก
      return false;
    }
  }

  // ฟังก์ชันสำหรับอัปเดตสถานะปุ่มบันทึก
  function updateSubmitButtonState() {
    // ตรวจสอบว่าฟอร์มโดยรวมถูกต้องตาม HTML5 validation (required, minlength)
    // และรหัสผ่านทั้งสองตรงกัน
    if (registrationForm.checkValidity() && validatePasswords() && passwordInput.value !== '') {
      submitButton.disabled = false; // เปิดใช้งานปุ่ม
    } else {
      submitButton.disabled = true; // ปิดใช้งานปุ่ม
    }
  }

  // ตรวจสอบเมื่อมีการพิมพ์ในช่องรหัสผ่าน
  passwordInput.addEventListener('input', function() {
    validatePasswords(); // ตรวจสอบความตรงกัน
    updateSubmitButtonState(); // อัปเดตสถานะปุ่ม
  });

  // ตรวจสอบเมื่อมีการพิมพ์ในช่องยืนยันรหัสผ่าน
  confirmPasswordInput.addEventListener('input', function() {
    validatePasswords(); // ตรวจสอบความตรงกัน
    updateSubmitButtonState(); // อัปเดตสถานะปุ่ม
  });

  // ตรวจสอบเมื่อมีการเปลี่ยนโฟกัส (blur) เพื่อให้ error แสดงขึ้นเมื่อออกจากช่อง
  confirmPasswordInput.addEventListener('blur', function() {
    validatePasswords();
  });

  // จัดการเมื่อฟอร์มถูก Submit (สามารถส่งข้อมูลไปประมวลผลต่อได้)
  registrationForm.addEventListener('submit', function(event) {
    // ป้องกันการ submit ค่าถ้ายังไม่ถูกต้อง
    if (!validatePasswords() || !registrationForm.checkValidity()) {
      event.preventDefault(); // หยุดการส่งฟอร์ม
      alert('โปรดตรวจสอบข้อมูลให้ถูกต้องก่อนบันทึก!');
    }
  });

  // เรียกใช้งานครั้งแรกเพื่อตั้งค่าสถานะเริ่มต้นของปุ่ม
  updateSubmitButtonState();
</script>
</body>

</html>