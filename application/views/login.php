<!DOCTYPE html>
<html lang="en">

<head>
    <title><?= $title ?> | <?= $pengaturan['nama'] ?></title>
	<!-- Meta -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="author" content="DexignZone">
	<meta name="robots" content="index, follow">
   
	<meta name="keywords" content="dana desa, matakoding, mata kreasi nusantara">
	<meta name="description" content="Sistem Surat">
   
	<meta property="og:title" content="<?= $title ?> | <?= $pengaturan['nama'] ?>">
	<meta property="og:description" content="Sistem Surat">
	<meta property="og:image" content="<?= base_url() ?>public/image/<?= $pengaturan['logo'] ?>">
	<meta name="format-detection" content="telephone=no">
   
	<meta name="twitter:title" content="<?= $title ?> | <?= $pengaturan['nama'] ?>">
	<meta name="twitter:description" content="Sistem Surat">
	<meta name="twitter:image" content="<?= base_url() ?>public/image/<?= $pengaturan['logo'] ?>">
	<meta name="twitter:card" content="summary_large_image">

	<!-- MOBILE SPECIFIC -->
	<meta name="viewport" content="width=device-width, initial-scale=1">
	
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="<?= base_url() ?>public/image/<?= $pengaturan['logo'] ?>">
    <link href="<?= base_url() ?>public/tixia/vendor/bootstrap-select/dist/css/bootstrap-select.min.css" rel="stylesheet">
    <link href="<?= base_url() ?>public/tixia/vendor/sweetalert2/sweetalert2.min.css" rel="stylesheet">
   <link class="main-css" href="<?= base_url() ?>public/tixia/css/style.css" rel="stylesheet">

</head>

<body>
    <div class="fix-wrapper">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-6">
                    <div class="card mb-0 h-auto">
                        <div class="card-body">
                            <div class="text-center mb-3">
                                <a href=""><img class="logo-auth" src="<?= base_url() ?>public/image/<?= $pengaturan['logo'] ?>" width="75px;" alt=""></a>
                            </div>
                            <h4 class="text-center mb-4">Tama iha ita-boot nia konta</h4>
                            <form action="<?= base_url()?>login/login" method="post">
                                <div class="form-group mb-4">
                                    <label class="form-label" for="username">Naran Uzuáriu</label>
                                    <input type="text" class="form-control" placeholder="Enter Username" name="username">
                                </div>

                                <div class="form-group mb-3 mb-sm-4">
									<label class="form-label">Liafuan-xave sira</label>
									<div class="position-relative">
										<input type="password" id="dz-password" name="password" class="form-control" placeholder="Enter Password" value="">
										<span class="show-pass eye" onclick="checkFluency()" id="fluency">
											<i class="fa fa-eye-slash" id="mata"></i>
											<i class="fa fa-circle" id="bola"></i>
										</span>

									</div>
									<input type="hidden" id="tanda" value="tutup">
								</div>

                                <div class="form-row d-flex flex-wrap justify-content-between align-items-baseline mb-2">

                                </div>
                                <div class="text-center">
                                    <button type="submit" class="btn btn-primary btn-block">Login</button>
                                </div>
                            </form>
                            <div class="new-account mt-3">
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!--**********************************
        Scripts
    ***********************************-->
    <!-- Required vendors -->
    <script src="<?= base_url() ?>public/tixia/vendor/global/global.min.js"></script>
	<script src="<?= base_url() ?>public/tixia/vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
    <script src="<?= base_url() ?>public/tixia/js/custom.min.js"></script>
    <script src="<?= base_url() ?>public/tixia/js/deznav-init.js"></script>
    <script src="<?= base_url() ?>public/tixia/js/demo.js"></script>
    <script src="<?= base_url() ?>public/tixia/vendor/sweetalert2/sweetalert2.min.js"></script>
    <script src="<?= base_url() ?>public/tixia/js/plugins-init/sweetalert.init.js"></script>

    <script>
		

		<?php if ($this->session->flashdata('success')) { ?>
			toastr.success("<?= $this->session->flashdata('success') ?>", "", {
				timeOut: 5e3,
				closeButton: !0,
				debug: !1,
				newestOnTop: !0,
				progressBar: !0,
				preventDuplicates: !0,
				onclick: null,
				showDuration: "300",
				hideDuration: "1000",
				extendedTimeOut: "1000",
				showEasing: "swing",
				hideEasing: "linear",
				showMethod: "fadeIn",
				hideMethod: "fadeOut",
				tapToDismiss: !1
			});
		<?php } ?>

		<?php if ($this->session->flashdata('error')) { ?>
			toastr.error("<?= $this->session->flashdata('error') ?>", "", {
				timeOut: 5e3,
				closeButton: !0,
				debug: !1,
				newestOnTop: !0,
				progressBar: !0,
				preventDuplicates: !0,
				onclick: null,
				showDuration: "300",
				hideDuration: "1000",
				extendedTimeOut: "1000",
				showEasing: "swing",
				hideEasing: "linear",
				showMethod: "fadeIn",
				hideMethod: "fadeOut",
				tapToDismiss: !1
			});
		<?php } ?>
	</script>

    <script>
		$(document).ready(function (){
			$("#bola").hide();
		});
		function checkFluency(){
			var tanda = $("#tanda").val();
			if(tanda == 'tutup'){
				$("#dz-password").attr('type','text');
				$("#tanda").val('buka');
				$("#mata").hide();
				$("#bola").show();
			}else{
				$("#dz-password").attr('type','password');
				$("#tanda").val('tutup');
				$("#mata").show();
				$("#bola").hide();
			}
		};
	</script>
</body>

</html>