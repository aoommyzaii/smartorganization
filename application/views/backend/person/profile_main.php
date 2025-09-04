<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>ข้อมูลส่นตัว</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item">หน้าหลัก</a></li>
              <li class="breadcrumb-item active">ข้อมูลส่นตัว</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-3">

            <!-- Profile Image -->
            <div class="card card-primary card-outline">
              <div class="card-body box-profile">
                <div class="text-center">
                  <img class="profile-user-img img-fluid img-circle"
                       src="<?php echo base_url(); ?>asset/dist/img/user.png"
                       alt="User profile picture">
                </div>

                <h5 class="text-center"><?= $userdata->person_prefix_name.$userdata->person_name.' '.$userdata->person_lastname; ?></h5>

                <p class="text-muted text-center"><?= $userdata->person_position_name; ?></p>

                <ul class="list-group list-group-unbordered mb-3">
                  <li class="list-group-item">
                    <b>Username</b> <a class="float-right"><?= $userdata->username; ?></a>
                  </li>
                  <li class="list-group-item">
                    <b>หน่วยงาน</b> <a class="float-right"><?= $userdata->department_sub_name; ?></a>
                  </li>
                  <li class="list-group-item">
                    <b>เบอร์ติดต่อภายใน</b> <a class="float-right"><?= $userdata->department_sub_phone; ?></a>
                  </li>
                </ul>

                <!-- <a href="#" class="btn btn-primary btn-block"><b>Follow</b></a> -->
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
          <div class="col-md-9">
            <div class="card">
              <div class="card-header p-2">
                <ul class="nav nav-pills">
                  <!-- <li class="nav-item"><a class="nav-link" href="#activity" data-toggle="tab">Activity</a></li> -->
                  <li class="nav-item"><a class="nav-link active" href="#changPrf" data-toggle="tab">ข้อมูลส่นตัว</a></li>
                  <li class="nav-item"><a class="nav-link" href="#changPwd" data-toggle="tab">เปลี่ยนรหัสผ่าน</a></li>
                </ul>
              </div><!-- /.card-header -->
              <div class="card-body">
                <div class="tab-content">

                  <div class=" tab-pane" id="changPwd">
                    <form class="form-horizontal" id="registrationForm" action="<?= site_url('user/save_changPwd'); ?>" method="post">
                      <div class="form-group row">
                        <label for="inputPassword" class="col-sm-2 col-form-label">Email</label>
                        <div class="col-sm-8">
                          <input type="password" id="password" class="form-control" name="password" required minlength="6" placeholder="รหัสผ่าน">
                          <!-- <input type="password" id="password" name="password" required minlength="6"> -->
                          <div class="error-message" id="passwordError">รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร</div>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="inputPassword" class="col-sm-2 col-form-label">Email</label>
                        <div class="col-sm-8">
                          <input type="password" id="confirm_password" class="form-control"  name="confirm_password" required placeholder="ยืนยันรหัสผ่าน">
                          <!-- <input type="password" id="confirm_password" name="confirm_password" required> -->
                          <div class="error-message" id="confirmPasswordError">รหัสผ่านไม่ตรงกัน</div>
                        </div>
                      </div>
                      <div class="form-group row">
                        <div class="offset-sm-2 col-sm-10">
                          <button type="submit" id="submitPass" class="btn btn-success">บันทึกข้อมูล</button>
                        </div>
                      </div>
                    </form>
                  </div>
                  <!-- /.tab-pane -->

                  <div class="active tab-pane" id="changPrf">
                    <form class="form-horizontal" action="<?= site_url('user/save_changProf'); ?>" method="post">
                      <div class="form-group row">
                        <label for="inputPfix" class="col-sm-1 col-form-label">คำนำหน้า</label>
                        <div class="col-sm-2">
                          <select type="text" name="person_prefix" class="form-control select2" required  style="width: 100%;">
                            <option selected="selected" value="<?= $userdata->person_prefix; ?>"><?= $userdata->person_prefix_name; ?></option>
                            <?php foreach ($person_prefix as $row) { ?>
                            <option value="<?php echo $row['person_prefix_id'] ?>"><?php echo $row['person_prefix_name'] ?></option><?php } ?>
                        </select>
                        </div>
                        <label for="inputFname" class="col-sm-1 col-form-label">ชื่อ</label>
                        <div class="col-sm-3">
                          <input type="text" name="person_name" class="form-control" value="<?= $userdata->person_name; ?>" id="inputName" placeholder="Name">
                        </div>
                        <label for="inputLname" class="col-sm-1 col-form-label">นามสกุล</label>
                        <div class="col-sm-4">
                          <input type="text" name="person_lastname" class="form-control" value="<?= $userdata->person_lastname; ?>" id="inputName" placeholder="Name">
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="inputSex" class="col-sm-2 col-form-label">เพศ</label>
                        <div class="col-sm-4">
                          <select type="text" name="person_sex" class="form-control select2" required  style="width: 100%;">
                        <option selected="selected" value="<?= $userdata->person_sex; ?>"><?= $userdata->person_sex_name; ?></option>
                        <?php foreach ($person_sex as $row) { ?>
                          <option value="<?php echo $row['person_sex_id'] ?>"><?php echo $row['person_sex_name'] ?></option><?php } ?>
                      </select>
                        </div>
                         <label for="inputPo" class="col-sm-2 col-form-label">ตำแหน่ง</label>
                        <div class="col-sm-4">
                          <select type="text" name="person_position" class="form-control select2" required  style="width: 100%;">
                        <option selected="selected" value="<?= $userdata->person_position; ?>"><?= $userdata->person_position_name; ?></option>
                        <?php foreach ($person_position as $row) { ?>
                          <option value="<?php echo $row['person_position_id'] ?>"><?php echo $row['person_position_name'] ?></option><?php } ?>
                      </select>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="inputDepart" class="col-sm-2 col-form-label">หน่วยงาน</label>
                        <div class="col-sm-4">
                          <select type="text" name="department_sub" class="form-control select2" required style="width: 100%;">
                        <option selected="selected" value="<?= $userdata->department_sub; ?>"><?= $userdata->department_sub_name; ?></option>
                        <?php foreach ($department_sub as $row) { ?>
                          <option value="<?php echo $row['department_sub_id'] ?>"><?php echo $row['department_sub_name'] ?></option><?php } ?>
                      </select>
                        </div>
                        <label for="inputNumphone" class="col-sm-2 col-form-label">เบอร์ติดต่อภายใน</label>
                        <div class="col-sm-4">
                          <input type="text" name="department_sub_phone" class="form-control" value="<?= $userdata->department_sub_phone; ?>" placeholder="เบอร์ติดต่อภายใน">
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="inputEmail" class="col-sm-2 col-form-label">Email</label>
                        <div class="col-sm-8">
                          <input type="email" name="person_email" class="form-control" value="<?= $userdata->person_email; ?>" placeholder="Email">
                        </div>
                      </div>
                      <div class="form-group row">
                        <div class="offset-sm-2 col-sm-10">
                          <button type="submit" class="btn btn-success">บันทึกข้อมูล</button>
                        </div>
                      </div>
                    </form>
                  </div>
                  <!-- /.tab-pane -->

                </div>
                <!-- /.tab-content -->
              </div><!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->