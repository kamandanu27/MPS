<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title><?= $judul ?> | SIKASIR V.1.0.0</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- AdminLTE -->
  <link rel="stylesheet" href="<?= base_url('assets/adminlte/plugins/fontawesome-free/css/all.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/adminlte/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/adminlte/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') ?>">

  <!-- DataTables Buttons CSS -->
  <link rel="stylesheet" href="<?= base_url('assets/adminlte/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') ?>">

  <link rel="stylesheet" href="<?= base_url('assets/adminlte/plugins/sweetalert2/sweetalert2.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/adminlte/plugins/daterangepicker/daterangepicker.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/adminlte/css/adminlte.min.css') ?>">
  <!-- Custom -->
   <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
   <link rel="stylesheet" href="<?= base_url('assets/adminlte/plugins/select2/css/select2.min.css') ?>">
   <link rel="stylesheet" href="<?= base_url('assets/adminlte/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') ?>">
  <style>
    .swal2-popup { font-size: 1.1rem !important; }
  </style>
  <style>
  .dt-buttons {
    margin-bottom: 1rem;
  }
  .dt-buttons .btn {
      margin-right: 5px;
      border-radius: 4px !important;
      font-size: 13px !important;
      padding: 5px 12px !important;
      border: none !important;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
      transition: all 0.2s;
  }
  .dt-buttons .btn:hover {
      transform: translateY(-1px);
      box-shadow: 0 4px 8px rgba(0,0,0,0.15);
  }
  .dt-body-right {
    text-align: right;
  }

  .select2-container {
    width: 100% !important;
}

.select2-container .select2-selection--single {
    height: 34px !important;
    border-left: 0 !important;
}

.select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 32px !important;
    padding-left: 0px !important;
}

.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 32px !important;
}

</style>
</head>
<body class="hold-transition skin-blue sidebar-collapse sidebar-mini">
<div class="wrapper">
<?php $this->load->view('layouts/navbar'); ?>
