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
      <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
          <div class="info-box">
            <span class="info-box-icon bg-success elevation-1"><i class="fas fa-warehouse"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">ครุภัณฑ์ทั้งหมด</span>
              <span class="info-box-number">
                <?= number_format($allequipment_sub->all_equipment_sub); ?>
                <small>รายการ</small>
              </span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>
        <!-- /.col -->
        <div class="col-12 col-sm-6 col-md-3">
          <div class="info-box mb-3">
            <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-caret-down"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">ครุภัณฑ์ ต่ำกว่า 10,000-</span>
              <span class="info-box-number">
                <?= number_format($equipment_sub_low->equipment_sub_low); ?>
                <small>รายการ</small>
              </span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>
        <!-- /.col -->

        <!-- fix for small devices only -->
        <div class="clearfix hidden-md-up"></div>

        <div class="col-12 col-sm-6 col-md-3">
          <div class="info-box mb-3">
            <span class="info-box-icon bg-success elevation-1"><i class="fas fa-caret-up"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">ครุภัณฑ์ สูงกว่า 10,000-</span>
              <span class="info-box-number">
                <?= number_format($equipment_sub_high->equipment_sub_high); ?>
                <small>รายการ</small>
              </span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>
        <!-- /.col -->
        <div class="col-12 col-sm-6 col-md-3">
          <div class="info-box mb-3">
            <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-dollar-sign"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">มูลค่ารวมทั้งหมด</span>
              <span class="info-box-number"> <?= number_format($sum_equipment_sub->sum_equipment_sub, 2); ?>
                <small>บาท</small>
              </span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->

      <div class="row">
        <div class="col-md-12">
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
                <div class="col-sm-6 col-6">
                  <a class="description-block bg-light shadow-lg" href="<?= site_url('inventory/equipment_num_list'); ?>">
                    <br>
                    <span class="description-percentage text-primary"><i class="fas fa-list-ol" style="font-size:48px;"></i></span>
                    <h5 class="description-header"><br></h5>
                    <span class="description-text" style="color: #000000;"><br>บัญชี เลขพัสดุ</span>
                  </a>
                  <!-- /.description-block -->
                </div>
                <!-- /.col -->
                <div class="col-sm-6 col-6">
                  <a class="description-block bg-light shadow-lg" href="<?= site_url('inventory/equipment_sub_list'); ?>">
                    <br>
                    <span class="description-percentage text-success"><i class="fas fa-warehouse" style="font-size:48px;"></i></span>
                    <h5 class="description-header"><br></h5>
                    <span class="description-text" style="color: #000000;"><br>บัญชี รายการครุภัณฑ์</span>
                  </a>
                  <!-- /.description-block -->
                </div>
                <!-- /.col -->
              </div>
              <!-- /.row -->
              <div class="row">
                <div class="col-sm-12 col-12">
                  <a class="description-block bg-light shadow-lg" href="<?= site_url('inventory_p3105/p3105_list'); ?>">
                    <br>
                    <span class="description-percentage text-navy"><i class="fas fa-folder-open" style="font-size:48px;"></i></span>
                    <h5 class="description-header"><br></h5>
                    <span class="description-text" style="color: #000000;"><br>ทะเบียนเอกสาร-ครุภัณฑ์ (แบบ พ.3105)</span>
                  </a>
                  <!-- /.description-block -->
                </div>
                <!-- /.col -->
              </div>
              <!-- /.row -->
              <div class="row">
                <div class="col-sm-3 col-3">
                  <a class="description-block bg-light shadow" href="<?= site_url('inventory_p3105/p3105_receive_step1'); ?>">
                    <br>
                    <span class="description-percentage text-success"><i class="fas fa-download" style="font-size:48px;"></i></span>
                    <h5 class="description-header"><br></h5>
                    <span class="description-text" style="color: #000000;"><br>ลงทะเบียนรับ</span>
                  </a>
                  <!-- /.description-block -->
                </div>
                <!-- /.col -->
                <div class="col-sm-3 col-3">
                  <a class="description-block bg-light shadow" href="<?= site_url('inventory_p3105/p3105_withdraw_step1'); ?>">
                    <br>
                    <span class="description-percentage text-warning"><i class="fas fa-upload" style="font-size:48px;"></i></span>
                    <h5 class="description-header"><br></h5>
                    <span class="description-text" style="color: #000000;"><br>ลงทะเบียนเบิก</span>
                  </a>
                  <!-- /.description-block -->
                </div>
                <!-- /.col -->
                <div class="col-sm-3 col-3">
                  <a class="description-block bg-light shadow" href="<?= site_url('inventory_p3105/return_equipment_step1'); ?>">
                    <br>
                    <span class="description-percentage text-danger"><i class="fas fa-undo-alt" style="font-size:48px;"></i></span>
                    <h5 class="description-header"><br></h5>
                    <span class="description-text" style="color: #000000;"><br>ลงทะเบียนคืน</span>
                  </a>
                  <!-- /.description-block -->
                </div>
                <!-- /.col -->
                <div class="col-sm-3 col-3">
                  <a class="description-block bg-light shadow" href="<?= site_url('inventory_p3105/transfer_equipment_step1'); ?>">
                    <br>
                    <span class="description-percentage text-primary"><i class="fas fa-random" style="font-size:48px;"></i></span>
                    <h5 class="description-header"><br></h5>
                    <span class="description-text" style="color: #000000;"><br>ลงทะเบียนโอนออก</span>
                  </a>
                  <!-- /.description-block -->
                </div>
                <!-- /.col -->
              </div>
              <!-- /.row -->
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
        </div>
      </div><!-- /.container-fluid -->
  </section>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->