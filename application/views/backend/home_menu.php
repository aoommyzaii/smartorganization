
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="a">หน้าหลัก</h1>

        </div>
        <!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a>หน้าหลัก</a></li>
          </ol>
        </div><!-- /.col -->
      </div><!-- /.row -->
    </div><!-- /.container-fluid -->
  </div>
  <!-- /.content-header -->

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <!-- Small boxes (Stat box) -->
      <div class="card">
        <div class="card-header">
          <div class="card card-cyan">
            <div class="card-header">
              <h3 class="card-title">เมนูผู้ใช้งานทั่วไป</h3>

              <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                  <i class="fas fa-minus"></i>
                </button>
                <button type="button" class="btn btn-tool" data-card-widget="remove">
                  <i class="fas fa-times"></i>
                </button>
              </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
              <div class="row">
                 <?php if($usermenu->menu_1 == 1){?>
                  <div class="col-sm-6 col-6">
                        <a class="description-block bg-light shadow" href="<?= site_url('person');?>">
                          <br>
                          <span class="description-percentage text-success"><i class="nav-icon fas fa-users" style="font-size:48px;"></i></span>
                          <h5 class="description-header"><br></h5>
                          <span class="description-text" style="color: #000000;"><br>บุคลากร</span>
                        </a>
                        <!-- /.description-block -->
                      </div>
                    <!-- /.col -->
                  <?php } ?>
                    <!-- <div class="col-sm-3 col-6">
                        <a class="description-block bg-light shadow" href="<?= site_url('inventory/add_equipment');?>">
                          <br>
                          <span class="description-percentage text-success"><i class="nav-icon fas fa-shopping-cart" style="font-size:48px;"></i></span>
                          <h5 class="description-header"><br></h5>
                          <span class="description-text" style="color: #000000;"><br>เพิ่ม รายการครุภัณฑ์</span>
                        </a>
                      </div> -->
                  <?php if($usermenu->menu_2 == 1){?>
                     <div class="col-sm-6 col-6">
                        <a class="description-block bg-light shadow" href="<?= site_url('inventory');?>">
                          <br>
                          <span class="description-percentage text-orange"><i class="fas fa-cubes" style="font-size:48px;"></i></span>
                          <h5 class="description-header"><br></h5>
                          <span class="description-text" style="color: #000000;"><br>พัสดุ</span>
                        </a>
                        <!-- /.description-block -->
                      </div>
                    <!-- /.col -->
                   <?php } ?>
              </div>
              <!-- /.row -->
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
        </div>
        <?php if ($userdata->status == 2){ ?>
        <div class="card-header">
          <div class="card card-danger">
            <div class="card-header">
              <h3 class="card-title">เมนูตั้งค่าต่างๆ</h3>

              <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                  <i class="fas fa-minus"></i>
                </button>
                <button type="button" class="btn btn-tool" data-card-widget="remove">
                  <i class="fas fa-times"></i>
                </button>
              </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
              <div class="row">
                <?php if($usermenu->menu_1 == 1){?>
                      <div class="col-sm-3 col-6">
                        <a class="description-block bg-light shadow" href="<?= site_url('person/setting_person');?>">
                          <br>
                          <span class="description-percentage text-danger"><i class="nav-icon fas fa-cogs" style="font-size:48px;"></i></span>
                          <h5 class="description-header"><br></h5>
                          <span class="description-text" style="color: #000000;"><br>ตั้งค่า บุคลากร</span>
                        </a>
                        <!-- /.description-block -->
                      </div>
                    <!-- /.col -->
                <?php } ?>
                <?php if($usermenu->menu_2 == 1){?>
                      <div class="col-sm-3 col-6">
                        <a class="description-block bg-light shadow" href="<?= site_url('supply_setting/supply_setting_list');?>">
                          <br>
                          <span class="description-percentage text-danger"><i class="nav-icon fas fa-cogs" style="font-size:48px;"></i></span>
                          <h5 class="description-header"><br></h5>
                          <span class="description-text" style="color: #000000;"><br>ตั้งค่า พัสดุ</span>
                        </a>
                        <!-- /.description-block -->
                      </div>
                    <!-- /.col -->
                <?php } ?>
              </div>
              <!-- /.row -->
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
        </div><?php } ?>
        
      </div><!-- /.container-fluid -->
  </section>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->