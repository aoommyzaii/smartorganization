<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>ทะเบียน Admin</h1>
        </div>
      </div>
    </div><!-- /.container-fluid -->
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <!-- <h3 class="card-title">Purchase Order</h3> -->
            </div>
            <!-- /.card-header -->
            <div class="card-body">
              <input type="text" name="admin_status" class="form-control" hidden value="1">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>หมายเลขโต๊ะ</th>
                    <th>ชื่อ - สกุล นักเรียน</th>
                    <th>ชั้นเรียน</th>
                    <th>เบอร์โทรศัพท์</th>
                    <th>วันที่ลงทะเบียน</th>
                    <th>เวลาที่ลงทะเบียน</th>
                    <th>สถานะ</th>
                    <th>วันที่อัพเดตล่าสุด</th>
                    <th>จัดการ</th>

                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($query as $rs) { ?>
                    <tr>
                      <td><?= $rs->id_table; ?></td>
                      <td><?= $rs->student_name; ?></td>
                      <td><?= $rs->level_room; ?></td>
                      <td><?= $rs->num_phone; ?></td>
                      <td><?= $rs->date_reserve; ?></td>
                      <td><?= $rs->time_reserve; ?></td>
                      <?php if ($rs->status == 1) { ?>
                        <td align="center">
                          <h5><span class="badge bg-warning">รอชำระเงิน</span></h5>
                        </td>
                      <?php } else if ($rs->status == 2) { ?>
                        <td align="center">
                          <h5><span class="badge bg-success">ชำระเรียบร้อย</span></h5>
                        </td>
                      <?php } else if ($rs->status == 0) { ?>
                        <td align="center">
                          <h5><span class="badge bg-info">ว่าง</span></h5>
                        </td>
                      <?php } ?>
                      <td><?= $rs->date_confirm; ?></td>
                      <?php if ($rs->status == 1) { ?>
                        <td align="center"><a href="<?php echo site_url('admin/update_reserve/' . $rs->id_table . '/' . $admin_status = 1); ?>" class="btn-sm btn-danger ">จัดการ</a></td>
                      <?php } else if ($rs->status == 2) { ?>
                        <td align="center"><a href="<?php echo site_url('admin/update_reserve/' . $rs->id_table . '/' . $admin_status = 1); ?>" class="btn-sm btn-danger ">จัดการ</a></td>
                      <?php } else if ($rs->status == 0) { ?>
                        <td align="center"></td>
                      <?php } ?>
                    </tr>
                  <?php  } ?>
                </tbody>


              </table>
              <div id="myModal" class="modal">
              <span class="close">&times;</span>
              <img class="modal-content" id="img01">
              <div id="caption"></div>
            </div>
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
          <!-- /.card -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </div>
    <!-- /.container-fluid -->
  </section>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->