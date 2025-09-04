<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Smart Organization</title>
  <link rel="icon" type="image/x-icon" href="<?php echo base_url(); ?>asset/dist/img/logo_smo.jpg">
  <!-- Google Font: Kanit -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400&display=swap" rel="stylesheet">

  <style type="text/css">
    div {
      font-family: 'Kanit', sans-serif;
    }
  </style>
  <!-- jQuery UI CSS -->
  <link rel="stylesheet" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/smoothness/jquery-ui.css">

  <script src="//ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
  <!-- Font Awesome -->
  <?php echo link_tag('asset/plugins/fontawesome-free/css/all.min.css'); ?>
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- sweetalert -->
  <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
  <!-- Tempusdominus Bootstrap 4 -->
  <?php echo link_tag('asset/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css'); ?>
  <!-- Bootstrap Color Picker -->
  <?php echo link_tag('asset/plugins/bootstrap-colorpicker/css/bootstrap-colorpicker.min.css'); ?>
  <!-- daterange picker -->
  <?php echo link_tag('asset/plugins/daterangepicker/daterangepicker.css'); ?>
  <!-- iCheck for checkboxes and radio inputs -->
  <?php echo link_tag('asset/plugins/icheck-bootstrap/icheck-bootstrap.min.css'); ?>
  <!-- Select2 -->
  <?php echo link_tag('asset/plugins/select2/css/select2.min.css'); ?>
  <?php echo link_tag('asset/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css'); ?>
  <!-- Bootstrap4 Duallistbox -->
  <?php echo link_tag('asset/plugins/bootstrap4-duallistbox/bootstrap-duallistbox.min.css'); ?>
  <!-- BS Stepper -->
  <?php echo link_tag('asset/plugins/bs-stepper/css/bs-stepper.min.css'); ?>
  <!-- dropzonejs -->
  <?php echo link_tag('asset/plugins/dropzone/min/dropzone.min.css'); ?>
  <!-- Theme style -->
  <?php echo link_tag('asset/dist/css/AdminLTE.min.css'); ?>
  <!-- iCheck -->
  <?php echo link_tag('asset/plugins/icheck-bootstrap/icheck-bootstrap.min.css'); ?>
  <!-- JQVMap -->
  <?php echo link_tag('asset/plugins/jqvmap/jqvmap.min.css'); ?>
  <!-- overlayScrollbars -->
  <?php echo link_tag('asset/plugins/overlayScrollbars/css/OverlayScrollbars.min.css'); ?>
  <!-- Daterange picker -->
  <?php echo link_tag('asset/plugins/daterangepicker/daterangepicker.css'); ?>
  <!-- summernote -->
  <?php echo link_tag('asset/plugins/summernote/summernote-bs4.min.css'); ?>
  <!-- DataTables -->
  <?php echo link_tag('asset/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css'); ?>
  <?php echo link_tag('asset/plugins/datatables-responsive/css/responsive.bootstrap4.min.css'); ?>
  <?php echo link_tag('asset/plugins/datatables-buttons/css/buttons.bootstrap4.min.css'); ?>
  <!-- calculator -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.inputmask/5.0.8/jquery.inputmask.min.js"></script>
  <!-- header-->
  <style type="text/css">
    .save-btn {
      font-size: 22px;
      color: #fff;
      border: none;
      background: #29ca8e;
      width: 250px;
      height: 60px;
      cursor: pointer;
      border-radius: 3px;
      display: grid;
      place-content: center;
      transition: 0.2s;

    }

    .loader {
      pointer-events: none;
      width: 30px;
      height: 30px;
      border-radius: 50%;
      border: 3px solid transparent;
      border-top-color: #fff;
      animation: an1 1s ease infinite;
    }

    @keyframes an1 {
      0% {
        transform: rotate(0turn);
      }

      100% {

        transform: rotate(1turn);
      }
    }
  </style>
  <style>
    #myImg {
      border-radius: 5px;
      cursor: pointer;
      transition: 0.3s;
    }

    #myImg:hover {
      opacity: 0.7;
    }

    /* The Modal (background) */
    .modal {
      display: none;
      /* Hidden by default */
      position: fixed;
      /* Stay in place */
      z-index: 1;
      /* Sit on top */
      padding-top: 100px;
      /* Location of the box */
      left: 0;
      top: 0;
      width: 100%;
      /* Full width */
      height: 100%;
      /* Full height */
      overflow: auto;
      /* Enable scroll if needed */
      background-color: rgb(0, 0, 0);
      /* Fallback color */
      background-color: rgba(0, 0, 0, 0.9);
      /* Black w/ opacity */
    }

    /* Modal Content (image) */
    .modal-content {
      margin: auto;
      display: block;
      width: 80%;
      max-width: 700px;
    }

    /* Caption of Modal Image */
    #caption {
      margin: auto;
      display: block;
      width: 80%;
      max-width: 700px;
      text-align: center;
      color: #ccc;
      padding: 10px 0;
      height: 150px;
    }

    /* Add Animation */
    .modal-content,
    #caption {
      -webkit-animation-name: zoom;
      -webkit-animation-duration: 0.6s;
      animation-name: zoom;
      animation-duration: 0.6s;
    }

    @-webkit-keyframes zoom {
      from {
        -webkit-transform: scale(0)
      }

      to {
        -webkit-transform: scale(1)
      }
    }

    @keyframes zoom {
      from {
        transform: scale(0)
      }

      to {
        transform: scale(1)
      }
    }

    /* The Close Button */
    .close {
      position: absolute;
      top: 70px;
      right: 45px;
      color: #f1f1f1;
      font-size: 40px;
      font-weight: bold;
      transition: 0.3s;
    }

    .close:hover,
    .close:focus {
      color: #bbb;
      text-decoration: none;
      cursor: pointer;
    }

    /* 100% Image Width on Smaller Screens */
    @media only screen and (max-width: 700px) {
      .modal-content {
        width: 100%;
      }
    }
  </style>
  <style>
    .error-message {
      color: red;
      font-size: 0.9em;
      margin-top: 5px;
      display: none;
      /* ซ่อนไว้ก่อน */
    }

    input:invalid+.error-message {
      /* แสดงเมื่อ input ไม่ถูกต้อง */
      display: block;
    }

    button {
      padding: 10px 20px;
      background-color: #007bff;
      color: white;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }

    button:disabled {
      background-color: #cccccc;
      cursor: not-allowed;
    }
  </style>
</head>
<!-- Preloader -->
<!-- <div class="preloader flex-column justify-content-center align-items-center">
  <img class="animation__shake" src="<?php echo base_url(); ?>asset/dist/img/logo_smo.png" height="330" width="330">
</div> -->