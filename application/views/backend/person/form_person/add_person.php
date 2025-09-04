<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>เพิ่ม บุคลากร</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?php echo base_url() ?>person">บุคลากร</a></li>
            <!-- <li class="breadcrumb-item"></li> -->
            <li class="breadcrumb-item">เพิ่ม บุคลากร</li>
          </ol>
        </div>
      </div>
    </div><!-- /.container-fluid -->
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-8">
          <form id="registrationForm" action="<?= site_url('person/save_add_person'); ?>" method="post" enctype="multipart/form-data">
            <div class="card card-primary">

              <div class="card-header">
                <h3 class="card-title">ข้อมูลส่วนตัว</h3>
                <!-- <input type="text" name="id_person" class="form-control" value="<?= $userdata_edit->id_person; ?>" readonly hidden> -->
                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>
              </div>

              <div class="card-body">

                <div class="row">
                  <div class="col-md-4">
                    <div class="form-group">
                      <label for="inputName">Email</label>
                      <input type="email" name="person_email" class="form-control" placeholder="Email" required>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-group">
                      <label for="inputName">รหัสผ่าน</label>
                      <input type="text" name="password" id="password" class="form-control" placeholder="รหัสผ่าน" required minlength="6">
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-group">
                      <label for="inputName">คำนำหน้า</label>
                      <select type="text" name="person_prefix" class="form-control select2" required style="width: 100%;">
                        <option selected="selected" value=""></option>
                        <?php foreach ($person_prefix as $row) { ?>
                          <option value="<?php echo $row['person_prefix_id'] ?>"><?php echo $row['person_prefix_name'] ?></option><?php } ?>
                      </select>
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-4">
                    <div class="form-group">
                      <label for="inputName">ชื่อ</label>
                      <input type="text" name="person_name" class="form-control" placeholder="ชื่อ" required>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-group">
                      <label for="inputName">สกุล</label>
                      <input type="text" name="person_lastname" class="form-control" placeholder="สกุล" required>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-group">
                      <label for="inputName">เพศ</label>
                      <select type="text" name="person_sex" class="form-control select2" required style="width: 100%;">
                        <option selected="selected" value=""></option>
                        <?php foreach ($person_sex as $row) { ?>
                          <option value="<?php echo $row['person_sex_id'] ?>"><?php echo $row['person_sex_name'] ?></option><?php } ?>
                      </select>
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-4">
                    <div class="form-group">
                      <label for="inputName">ตำแหน่ง</label>
                      <select type="text" name="person_position" class="form-control select2" required style="width: 100%;">
                        <option selected="selected" value=""></option>
                        <?php foreach ($person_position as $row) { ?>
                          <option value="<?php echo $row['person_position_id'] ?>"><?php echo $row['person_position_name'] ?></option><?php } ?>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-group">
                      <label for="inputName">หน่วยงาน</label>
                      <select type="text" name="department_sub" class="form-control select2" required style="width: 100%;">
                        <option selected="selected" value=""></option>
                        <?php foreach ($department_sub as $row) { ?>
                          <option value="<?php echo $row['department_sub_id'] ?>"><?php echo $row['department_sub_name'] ?></option><?php } ?>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-group">
                      <label for="inputName">เบอร์ติดต่อภายใน</label>
                      <input type="text" name="department_sub_phone" id="department_sub_phone" class="form-control" placeholder="เบอร์ติดต่อภายใน" required>
                    </div>
                  </div>
                </div>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
        </div>

        <div class="col-md-4">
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
                <label for="inputName">สถานะ</label>
                <select type="text" name="status" class="form-control select2" style="width: 100%;">
                  <option selected value="2">เปิดการใช้งาน</option>
                  <option value="1">ปิดการใช้งาน</option>
                </select>
              </div>
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->

          <div class="card card-info">
            <div class="card-header">
              <h3 class="card-title">เมนูการใช้งาน</h3>

              <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                  <i class="fas fa-minus"></i>
                </button>
              </div>
            </div>
            <div class="card-body">
              <div class="form-group">
                <label for="inputName">บุคลากร</label>
                <select type="text" name="menu_1" class="form-control select2" style="width: 100%;">
                  <option value="1">เปิด</option>
                  <option selected value="0">ปิด</option>
                </select>
              </div>
              <div class="form-group">
                <label for="inputName">พัสดุ</label>
                <select type="text" name="menu_2" class="form-control select2" style="width: 100%;">
                  <option value="1">เปิด</option>
                  <option selected value="0">ปิด</option>
                </select>
              </div>
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->

        </div>

      </div>
      <!-- /.row -->
    </div>
    <!-- /.container-fluid -->

    <div class="row">
      <div class="col-12">
        <a href="<?php echo site_url('person'); ?>" class="btn btn-danger">ยกเลิก</a>
        <input type="submit" id="submitRegist" value="บันทึก" class="btn btn-primary float-right">
      </div>
    </div>

    </form>
    <br>
  </section>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->