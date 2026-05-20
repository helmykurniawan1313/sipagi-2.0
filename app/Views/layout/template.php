<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8" />
    <title><?= $title; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta content="A fully featured admin theme which can be used to build CRM, CMS, etc." name="description" />
    <meta content="Coderthemes" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <!-- App favicon -->
    <link rel="shortcut icon" href="/assets/images/eis.ico">
<style>
    /* Modern Typography & Colors */
    :root {
        --primary-med: #2c3e50;
        --accent-med: #3498db;
    }

    body { 
        background-color: #f4f7f6 !important; 
        color: #444;
    }

    /* Clean Sidebar */
    .side-menu { 
        background: #ffffff !important; 
        box-shadow: 2px 0 10px rgba(0,0,0,0.05) !important;
    }
    #sidebar-menu > ul > li > a { 
        color: #555 !important; 
        font-weight: 500;
    }
    #sidebar-menu > ul > li > a:hover, #sidebar-menu > ul > li > a.active { 
        color: var(--accent-med) !important; 
        background: #f0f7ff !important;
    }

    /* Topbar Adjustment */
    .topbar-left { 
        background: #ffffff !important; 
        border-bottom: 1px solid #eee;
    }
    .navbar-custom { 
        background: #ffffff !important; 
        box-shadow: 0 2px 5px rgba(0,0,0,0.02);
    }

    /* Card Box Enhancements */
    .card-box {
        border: 1px solid #e9ecef;
        border-radius: 12px !important;
        transition: all 0.3s ease;
    }
    .p-50 { padding: 50px !important; }
    
    /* Better Buttons */
    .btn-rounded { border-radius: 50px; }
</style>
    <!-- Plugins css-->
    <link href="/plugins/bootstrap-tagsinput/css/bootstrap-tagsinput.css" rel="stylesheet" />
    <link href="/plugins/bootstrap-select/css/bootstrap-select.min.css" rel="stylesheet" />
    <link href="/plugins/select2/css/select2.min.css" rel="stylesheet" type="text/css" />
    <link href="/plugins/bootstrap-touchspin/css/jquery.bootstrap-touchspin.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="/plugins/switchery/switchery.min.css">

    <!-- DataTables -->
    <link href="/plugins/datatables/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
    <link href="/plugins/datatables/buttons.bootstrap4.min.css" rel="stylesheet" type="text/css" />
    <!-- Responsive datatable examples -->
    <link href="/plugins/datatables/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css" />

    <!-- App css -->
    <link href="/assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="/assets/css/icons.css" rel="stylesheet" type="text/css" />
    <link href="/assets/css/metismenu.min.css" rel="stylesheet" type="text/css" />
    <link href="/assets/css/style.css" rel="stylesheet" type="text/css" />

    <script src="/assets/js/modernizr.min.js"></script>

</head>



<body>
    <!-- Begin page -->
    <div id="wrapper">

        <!-- Top Bar Start -->
        <div class="topbar">

            <!-- LOGO -->
            <div class="topbar-left">
                <a href="/Pages/home" class="logo">
                    <span>
                        <img src="<?= base_url('/assets/images/logo_eis.png') ?>" alt="" height="50">
                    </span>
                    <i>
                        <img src="<?= base_url('/assets/images/logo_eis.png') ?>" alt="" height="28">
                    </i>
                </a>
            </div>
            <nav class="navbar-custom">
                <ul class="list-inline menu-left mb-0">
                    <li class="float-left">
                        <button class="button-menu-mobile open-left waves-light waves-effect btn-lg">
                            <i class="mdi mdi-menu"></i>
                        </button>
                    </li>

                    <li class="float-right">

                        <!-- Full width modal -->
                        <button type="button" class="btn button-menu-mobile btn-custom btn-rounded w-md waves-effect waves-light btn-lg" data-toggle="modal" data-target="#login-modal">Login</button>

                    </li>
                </ul>
            </nav>

        </div>
        <!-- Signup modal content -->
        <div id="login-modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="custom-width-modalLabel" aria-hidden="true" style="display: none;">
            <div class="modal-dialog">
                <div class="modal-content">

                    <div class="modal-body">
                        <h2 class="text-uppercase text-center m-b-30">
                            <a href="index.html" class="text-success">
                                <span><img src="<?= base_url('/assets/images/logo_eis.png') ?>" alt="" height="50"></span>
                            </a>
                        </h2>
                        <main class="form-signin">
                            <?php if (!empty(session()->getFlashdata('error'))) : ?>
                                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                    <?php echo session()->getFlashdata('error'); ?>
                                </div>
                            <?php endif; ?>
                            <form class="form-horizontal" method="POST" action="<?= base_url('Login/process'); ?>">
                                <div class="form-group m-b-25">
                                    <div class="col-xs-12">
                                        <label for="username">Username</label>
                                        <input class="form-control" type="text" id="username" name="username" required="" placeholder="Masukkan username">
                                    </div>
                                </div>

                                <div class="form-group m-b-25">
                                    <div class="col-xs-12">
                                        <label for="password">Password</label>
                                        <input class="form-control" type="password" required="" id="password" name="password" placeholder="Masukkan Password">
                                    </div>
                                </div>
                                <div class="form-group account-btn text-center m-t-10">
                                    <div class="col-xs-12">
                                        <button class="btn w-lg btn-rounded btn-lg btn-custom waves-effect waves-light" type="submit">Sign In</button>
                                    </div>
                                </div>

                            </form>

                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- end modal -->
        <!-- Top Bar End -->


        <!-- ========== Left Sidebar Start ========== -->
        <div class="left side-menu">
            <div class="slimscroll-menu" id="remove-scroll">

                <!--- Sidemenu -->
                <div id="sidebar-menu">
                    <!-- Left Menu Start -->
                    <ul class="metismenu" id="side-menu">
                        <li class="menu-title">SIPAGI</li>

                        <li><a href="/Pages/home"><i class="mdi mdi-home"></i> <span>Home</span> </a></li>
                        <li><a href="/Pages/konsul"><i class=" mdi mdi-tooth"></i> <span>Konsultasi</span> </a></li>

                        <li><a href="/Pages/about"><i class="mdi mdi-alert-circle-outline"></i> <span>Tentang</span> </a></li>

                    </ul>

                </div>
                <!-- Sidebar -->
                <div class="clearfix"></div>

            </div>
            <!-- Sidebar -left -->

        </div>



        <!-- Left Sidebar End -->



        <?= $this->renderSection('content'); ?>

        <footer class="footer text-right">
            2021 - 2022 © Sipagi. - Kurniawan H
        </footer>

    </div>

    <!-- jQuery  -->
    <script src="/assets/js/jquery.min.js"></script>
    <script src="/assets/js/popper.min.js"></script><!-- Popper for Bootstrap -->
    <script src="/assets/js/bootstrap.min.js"></script>
    <script src="/assets/js/metisMenu.min.js"></script>
    <script src="/assets/js/waves.js"></script>
    <script src="/assets/js/jquery.slimscroll.js"></script>


    <script src="/plugins/switchery/switchery.min.js"></script>
    <script src="/plugins/bootstrap-tagsinput/js/bootstrap-tagsinput.min.js"></script>
    <script src="/plugins/select2/js/select2.min.js" type="text/javascript"></script>
    <script src="/plugins/bootstrap-select/js/bootstrap-select.js" type="text/javascript"></script>
    <script src="/plugins/bootstrap-filestyle/js/bootstrap-filestyle.min.js" type="text/javascript"></script>
    <script src="/plugins/bootstrap-touchspin/js/jquery.bootstrap-touchspin.min.js" type="text/javascript"></script>
    <script src="/plugins/bootstrap-maxlength/bootstrap-maxlength.min.js" type="text/javascript"></script>

    <script type="text/javascript" src="/plugins/autocomplete/jquery.mockjax.js"></script>
    <script type="text/javascript" src="/plugins/autocomplete/jquery.autocomplete.min.js"></script>
    <script type="text/javascript" src="/plugins/autocomplete/countries.js"></script>
    <script type="text/javascript" src="/assets/pages/jquery.autocomplete.init.js"></script>
    <!-- Init Js file -->
    <script type="text/javascript" src="/assets/pages/jquery.form-advanced.init.js"></script>

    <!-- Modal-Effect -->
    <script src="/plugins/custombox/js/custombox.min.js"></script>
    <script src="/plugins/custombox/js/legacy.min.js"></script>

    <!-- App js -->
    <script src="/assets/js/jquery.core.js"></script>
    <script src="/assets/js/jquery.app.js"></script>

    <!-- Parsley js -->
    <script type="text/javascript" src="/plugins/parsleyjs/parsley.min.js"></script>

    <!-- Required datatable js -->
    <script src="/plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="/plugins/datatables/dataTables.bootstrap4.min.js"></script>

    <!-- Buttons examples -->
    <script src="/plugins/datatables/dataTables.buttons.min.js"></script>
    <script src="/plugins/datatables/buttons.bootstrap4.min.js"></script>
    <script src="/plugins/datatables/jszip.min.js"></script>
    <script src="/plugins/datatables/pdfmake.min.js"></script>
    <script src="/plugins/datatables/vfs_fonts.js"></script>
    <script src="/plugins/datatables/buttons.html5.min.js"></script>
    <script src="/plugins/datatables/buttons.print.min.js"></script>
    <script src="/plugins/datatables/buttons.colVis.min.js"></script>

    <!-- Responsive examples -->
    <script src="/plugins/datatables/dataTables.responsive.min.js"></script>
    <script src="/plugins/datatables/responsive.bootstrap4.min.js"></script>

    <script type="text/javascript">
        $(document).ready(function() {
            $('#datatable').DataTable();

            //Buttons examples
            var table = $('#datatable-buttons').DataTable({
                lengthChange: false,
                buttons: ['copy', 'excel', 'pdf', 'colvis']
            });

            table.buttons().container()
                .appendTo('#datatable-buttons_wrapper .col-md-6:eq(0)');
        });
    </script>

    <script type="text/javascript">
        $(document).ready(function() {
            $('form').parsley();
        });
    </script>

</body>

</html>