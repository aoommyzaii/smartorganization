<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">
        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-light navbar-light">
            <!-- Left navbar links -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
                </li>
                <li class="nav-item d-none d-sm-inline-block">
                    <a href="<?= site_url('user'); ?>" class="nav-link">Home</a>
                </li>
                <li class="nav-item d-none d-sm-inline-block">
                    <a href="#" class="nav-link">Contact</a>
                </li>
            </ul>
        </nav>
        <!-- /.navbar -->
        <!-- Main Sidebar Container -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <!-- Brand Logo -->
            <a href="<?= site_url('user'); ?>" class="brand-link">
                <img src="<?php echo base_url(); ?>asset/dist/img/logo_smo.jpg" alt="Smart Organization Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
                <span class="brand-text font-weight-light"><b>Smart Organization</b></span>
            </a>

            <!-- Sidebar -->
            <div class="sidebar">
                <!-- Sidebar user panel (optional) -->

                <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                    <div class="image">

                        <img src="<?php echo base_url(); ?>asset/dist/img/user.png" class="img-circle elevation-2" alt="User Image">

                    </div>
                    <div class="info">
                        <a href="#" class="d-block"><?= $userdata->person_name.' '.$userdata->person_lastname; ?></a>
                    </div>
                </div>

                <!-- SidebarSearch Form -->
                <div class="form-inline">
                    <div class="input-group" data-widget="sidebar-search">
                        <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
                        <div class="input-group-append">
                            <button class="btn btn-sidebar">
                                <i class="fas fa-search fa-fw"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Sidebar Menu -->
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                        <!-- Add icons to the links using the .nav-icon class
           with font-awesome or any other icon font library -->

                        <li class="nav-item menu">
                            <a href="<?= site_url('user'); ?>" class="nav-link">
                                <i class="nav-icon fas fa-home"></i>
                                <p class="b">
                                    หน้าหลัก

                                </p>
                            </a>
                        </li>
                        <li class="nav-item menu">
                            <a href="<?php echo base_url() ?>user/profile_main/<?= $userdata->id_person; ?>" class="nav-link">
                                <i class="nav-icon fas fa-user-tie"></i>
                                <p class="b">
                                    ข้อมูลส่วนตัว
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= site_url('login/logout'); ?>" class="nav-link" onclick="return confirm('do you want to logout ?');">
                                <i class="nav-icon fas fa-sign-out-alt"></i>
                                <p class="b">
                                    ออกจากระบบ

                                </p>
                            </a>
                        </li>
                    </ul>
                </nav>
                <!-- /.sidebar-menu -->
            </div>
            <!-- /.sidebar -->
        </aside>