<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>แก้ไข หน่วยงาน / แผนก</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?php echo base_url() ?>person/setting_person">ตั้งค่า บุคลากร</a></li>
                        <!-- <li class="breadcrumb-item"></li> -->
                        <li class="breadcrumb-item"><a href="<?php echo base_url() ?>person/department_sub_list">ตั้งค่า หน่วยงาน / แผนก</a></li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-md-6">
         <form action="<?= site_url('person/save_edit_department_sub'); ?>" method="post" enctype="multipart/form-data">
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
                <label for="inputName">หน่วยงาน / แผนก</label>
                <input type="text" name="department_sub_id" class="form-control" value="<?=$query->department_sub_id;?>" readonly hidden>
                <input type="text" name="department_sub_name" class="form-control" value="<?=$query->department_sub_name;?>" required>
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
          <a href="<?php echo site_url('person/department_sub_list'); ?>" class="btn btn-danger">ยกเลิก</a>
          <input type="submit" value="บันทึก" class="btn btn-primary float-right">
        </div>
      </div>
      </form>
      <br>
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->