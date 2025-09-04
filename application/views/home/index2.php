  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>ลงทะเบียน จองโต๊ะ <?= $rsedit->id_table; ?></h1>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- SELECT2 EXAMPLE -->
        <div class="card card-default">          
          <!-- /.card-header -->
           <form action="<?= site_url('Home/save'); ?>" method="post" enctype="multipart/form-data">
          <div class="card-body">
            <h3><b><span class="badge bg-success">- ข้อมูลส่วนตัว -</span></b></h3>
            <div class="row">
              <div class="col-12 col-sm-3">
                <div class="form-group">
                   <label for="exampleInputFile">ชื่อ - นามสกุล ของนักเรียน</label>
                   <input type="text"  name="id_table" class="form-control" hidden value="<?= $rsedit->id_table; ?>">
                   <input type="text"  name="status" class="form-control" hidden value="1">
                   <span class="fr" hidden><?= form_error('id_table'); ?></span>
                   <input type="text" name="student_name"  class="form-control" required>
                </div>
                <!-- /.form-group -->
              </div>
              <!-- /.col -->
              <div class="col-12 col-sm-3">
                <div class="form-group">
                   <label for="exampleInputFile">ชั้นเรียน</label>
                   <input type="text" name="level_room"  class="form-control" required>
                </div>
                <!-- /.form-group -->
              </div>
              <!-- /.col -->
              <div class="col-12 col-sm-3">
                <div class="form-group">
                   <label for="exampleInputFile">เบอร์โทรศัพท์</label>
                   <input type="number" name="num_phone"  class="form-control" required>
                </div>
                <!-- /.form-group -->
              </div>
              <!-- /.col -->
            </div>
            <!-- /.row -->
              <div class="card-footer">
                  <input type="submit" class="btn btn-primary" value="ลงทะเบียน" >
            </div>
              </form>
            <!-- /.row -->
          </div>
          <!-- /.card-body -->
        </div>
      </div>
      <!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>