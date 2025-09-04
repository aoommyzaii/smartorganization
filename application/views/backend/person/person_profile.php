<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Project Edit</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?php echo base_url() ?>person">บุคลากร</a></li>
            <!-- <li class="breadcrumb-item"></li> -->
            <li class="breadcrumb-item">แก้ไข บุคลากร</li>
          </ol>
        </div>
      </div>
    </div><!-- /.container-fluid -->
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-4">
          <form action="<?= site_url('person/save_edit_profile'); ?>" method="post" enctype="multipart/form-data">
            <!-- Profile Image -->
            <div class="card card-primary card-outline">
              <div class="card-body box-profile">
                <div class="text-center">
                  <img class="profile-user-img img-fluid img-circle"
                    src="../../dist/img/user4-128x128.jpg"
                    alt="User profile picture">
                </div>

                <h3 class="profile-username text-center"><?= $userdata_edit->person_prefix_name . $userdata_edit->person_name . ' ' . $userdata_edit->person_lastname; ?></h3>

                <p class="text-muted text-center"><?= $userdata_edit->person_position_name; ?></p>

                <ul class="list-group list-group-unbordered mb-3">
                  <li class="list-group-item">
                    <b></b>Username<a class="float-right"><?= $userdata_edit->username; ?></a>
                  </li>
                  <!-- <li class="list-group-item">
                                    <b></b> <a class="float-right"></a>
                                </li>
                                <li class="list-group-item">
                                    <b></b> <a class="float-right"></a>
                                </li> -->
                </ul>

                <a href="#" class="btn btn-primary btn-block"><b>Follow</b></a>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col -->
        <div class="col-md-4">
          <div class="card card-primary">
            <div class="card-header">
              <h3 class="card-title">ข้อมูลส่วนตัว</h3>
              <input type="text" name="id_person" class="form-control" value="<?= $userdata_edit->id_person; ?>" readonly hidden>
              <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                  <i class="fas fa-minus"></i>
                </button>
              </div>
            </div>
            <div class="card-body">
              <div class="form-group">
                <label for="inputName">คำนำหน้า</label>
                <select type="text" name="person_prefix" class="form-control select2" required style="width: 100%;">
                  <option selected="selected" value="<?= $userdata_edit->person_prefix; ?>"><?= $userdata_edit->person_prefix_name; ?></option>
                  <?php foreach ($person_prefix as $row) { ?>
                    <option value="<?php echo $row['person_prefix_id'] ?>"><?php echo $row['person_prefix_name'] ?></option><?php } ?>
                </select>
              </div>
              <div class="form-group">
                <label for="inputName">ชื่อ</label>
                <input type="text" name="person_name" class="form-control" value="<?= $userdata_edit->person_name; ?>" required>
              </div>
              <div class="form-group">
                <label for="inputName">สกุล</label>
                <input type="text" name="person_lastname" class="form-control" value="<?= $userdata_edit->person_lastname; ?>" required>
              </div>
              <div class="form-group">
                <label for="inputName">เพศ</label>
                <select type="text" name="person_sex" class="form-control select2" required style="width: 100%;">
                  <option selected="selected" value="<?= $userdata_edit->person_sex; ?>"><?= $userdata_edit->person_sex_name; ?></option>
                  <?php foreach ($person_sex as $row) { ?>
                    <option value="<?php echo $row['person_sex_id'] ?>"><?php echo $row['person_sex_name'] ?></option><?php } ?>
                </select>
              </div>
              <div class="form-group">
                <label for="inputName">ตำแหน่ง</label>
                <select type="text" name="person_position" class="form-control select2" required style="width: 100%;">
                  <option selected="selected" value="<?= $userdata_edit->person_position; ?>"><?= $userdata_edit->person_position_name; ?></option>
                  <?php foreach ($person_position as $row) { ?>
                    <option value="<?php echo $row['person_position_id'] ?>"><?php echo $row['person_position_name'] ?></option><?php } ?>
                </select>
              </div>
              <div class="form-group">
                <label for="inputName">หน่วยงาน</label>
                <select type="text" name="department_sub" class="form-control select2" required style="width: 100%;">
                  <option selected="selected" value="<?= $userdata_edit->department_sub; ?>"><?= $userdata_edit->department_sub_name; ?></option>
                  <?php foreach ($department_sub as $row) { ?>
                    <option value="<?php echo $row['department_sub_id'] ?>"><?php echo $row['department_sub_name'] ?></option><?php } ?>
                </select>
              </div>
              <div class="form-group">
                <label for="inputName">เบอร์ติดต่อภายใน</label>
                <input type="text" name="department_sub_phone" class="form-control" value="<?= $userdata_edit->department_sub_phone; ?>" required>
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
                <select type="text" name="status" class="form-control select2" required style="width: 100%;">
                  <?php if ($userdata_edit->status == 1) { ?>
                    <option value="2">เปิดการใช้งาน</option>
                    <option selected value="1">ปิดการใช้งาน</option>
                </select>
              <?php } else { ?>
                <option selected value="2">เปิดการใช้งาน</option>
                <option value="1">ปิดการใช้งาน</option>
                </select>
              <?php } ?>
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
                <select type="text" name="menu_1" class="form-control select2" required style="width: 100%;">
                  <?php if ($usermenu_edit->menu_1 == 0) { ?>
                    <option value="1">เปิด</option>
                    <option selected value="0">ปิด</option>
                </select>
              <?php } else { ?>
                <option selected value="1">เปิด</option>
                <option value="0">ปิด</option>
                </select>
              <?php } ?>
              </div>
              <div class="form-group">
                <label for="inputName">พัสดุ</label>
                <select type="text" name="menu_2" class="form-control select2" required style="width: 100%;">
                  <?php if ($usermenu_edit->menu_2 == 0) { ?>
                    <option value="1">เปิด</option>
                    <option selected value="0">ปิด</option>
                </select>
              <?php } else { ?>
                <option selected value="1">เปิด</option>
                <option value="0">ปิด</option>
                </select>
              <?php } ?>
              </div>
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
        </div>
      </div>
      <!-- /.row -->
    </div><!-- /.container-fluid -->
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