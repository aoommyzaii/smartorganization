<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">ลงทะเบียนจองโต๊ะ</h1>
        </div><!-- /.col -->
      </div><!-- /.row -->
    </div><!-- /.container-fluid -->
  </div>
  <!-- /.content-header -->

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <!-- Info boxes -->
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <!-- <h3 class="card-title">Purchase Order</h3> -->
            </div>
            <!-- /.card-header -->
            <div class="card-body">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>หมายเลขโต๊ะ</th>
                    <th>ชื่อ - สกุล นักเรียน</th>
                    <th>ชั้นเรียน</th>
                    <th>วันที่ลงทะเบียน</th>
                    <th>เวลาที่ลงทะเบียน</th>
                    <th>สถานะ</th>
                    <th>จัดการ</th>

                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($query as $rs) { ?>
                    <tr>
                    <?php if ($rs->status == 1) { ?>
                        <td align="center">
                          <h5><?= $rs->id_table; ?> <span class="badge bg-warning">รอชำระเงิน</span></h5>
                        </td>
                      <?php } else if ($rs->status == 2) { ?>
                        <td align="center">
                          <h5><?= $rs->id_table; ?> <span class="badge bg-success">ชำระเรียบร้อย</span></h5>
                        </td>
                      <?php } else if ($rs->status == 0) { ?>
                        <td align="center">
                          <h5><?= $rs->id_table; ?> <span class="badge bg-info">ว่าง</span></h5>
                        </td>
                      <?php } ?>
                      <td><?= $rs->student_name; ?></td>
                      <td><?= $rs->level_room; ?></td>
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

                      <?php if ($rs->status == 1) { ?>
                        <td align="center">
                          <h5><a class="btn-sm btn-danger disabled">จองแล้ว เรียบร้อย</a></h5>
                        </td>
                      <?php } else if ($rs->status == 2) { ?>
                        <td align="center">
                          <h5><a class="btn-sm btn-danger disabled">จองแล้ว เรียบร้อย</a></h5>
                        </td>
                      <?php } else if ($rs->status == 0) { ?>
                        <td align="center">
                          <h5><a href="<?php echo site_url('Home/tabel_reserve/' . $rs->id_table); ?>" class="btn-sm btn-info">คลิกเพื่อจองโต๊ะ</a></h5>
                        </td>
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