<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>แก้ไข หน่วยงานที่รับโอน</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?php echo base_url() ?>supply_setting/supply_setting_list">ตั้งค่า พัสดุ</a></li>
                        <!-- <li class="breadcrumb-item"></li> -->
                        <li class="breadcrumb-item"><a href="<?php echo base_url() ?>supply_setting/equipment_depart_transfer_list">ตั้งค่า หน่วยงานที่รับโอน</a></li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-md-6">
         <form action="<?= site_url('supply_setting/save_edit_equipment_depart_transfer'); ?>" method="post" enctype="multipart/form-data">
          <div class="card card-primary">
            <div class="card-header">
              <h3 class="card-title">ข้อมูล</h3>

              <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                  <i class="fas fa-minus"></i>
                </button>
              </div>
            </div>
            <div class="card-body">
              <div class="form-group">
                <label for="inputName">หน่วยงานที่รับโอน</label>
                <input type="text" name="equipment_depart_transfer_id" class="form-control" value="<?=$query->equipment_depart_transfer_id;?>" readonly hidden>
                <input type="text" name="equipment_depart_transfer_name" class="form-control" value="<?=$query->equipment_depart_transfer_name;?>" required>
              </div>
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
        </div>
        <div class="col-md-6">
          <div class="card card-secondary">
            <div class="card-header">
              <h3 class="card-title">สถานะ</h3>

              <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                  <i class="fas fa-minus"></i>
                </button>
              </div>
            </div>
            <div class="card-body">
              <div class="form-group">
                <label for="inputEstimatedBudget">สถานะ</label>
                <select type="text" name="status" class="form-control select2" required style="width: 100%;">
                <?php if($query->status == 'ON'){?>
                  <option selected value="ON">เปิดการใช้งาน</option>
                  <option value="OFF">ปิดการใช้งาน</option>
                </select>
                  <?php } else { ?>
                  <option value="ON">เปิดการใช้งาน</option>
                  <option selected value="OFF">ปิดการใช้งาน</option>
                </select>
                  <?php } ?>
              </div>
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
        </div>
      </div>
      <div class="row">
        <div class="col-12">
          <a href="<?php echo site_url('supply_setting/equipment_depart_transfer_list'); ?>" class="btn btn-danger">ยกเลิก</a>
          <input type="submit" value="บันทึก" class="btn btn-primary float-right">
        </div>
      </div>
      </form>
      <br>
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->