
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>บัญชี เลขพัสดุ</h1>
          </div>
            <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="<?php echo base_url() ?>inventory">หน้าหลัก พัสดุ</a></li>
                    <!-- <li class="breadcrumb-item ">ทะเบียน พ.3105</li> -->
                    </ol>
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
                <h2 class="card-title"><a href="<?php  echo site_url('inventory/add_equipment_num'); ?>" class="btn btn-primary btn-lg"><i class="fas fa-plus-circle"></i> เพิ่มรายการ</a>
                </h2>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                    <tr>
                        <th style="text-align: center; width: 4%;">ลำดับ</th>
                        <th style="text-align: center; width: 15%">หมายเลข</th>
                        <th style="text-align: center; width: 30%;">รายละเอียด</th>
                        <th style="text-align: center; width: 5%;">จัดการ</th>  
                    </tr>
                  </thead>
                    <tbody>
                        <?php $i = 1; foreach ($query as $rs) { ?>
                            <tr>
                                <td align="center"><?php echo $i; $i++;?></td>
                                <td align="center"><?= $rs->equipment_num;?></td>
                                <td><?= $rs->equipment_name;?></td>
                                <td align="center">
                    <button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                      จัดการ
                    </button>
                    <div class="dropdown-menu">
                      <a class="dropdown-item" href="<?php echo site_url('inventory/edit_equipment_num/'.$rs->equipment_id); ?>">แก้ไข</a>
                      <!-- <a class="dropdown-item" href="<?php echo site_url('inventory/equipment_sub_group/'.$rs->equipment_num); ?>">รายการครุภัณฑ์ย่อย</a> -->
                      <!-- <a class="dropdown-item" href="<?php echo site_url('inventory/equipment_p3105/'.$rs->equipment_num); ?>">รับ</a>
                      <a class="dropdown-item" href="<?php echo site_url('inventory/withdraw_equipment/' . $rs->equipment_id.'/'.$rs->equipment_num); ?>">เบิก</a>
                      <a class="dropdown-item" href="<?php echo site_url('inventory/return_equipment/' . $rs->equipment_id.'/'.$rs->equipment_num); ?>">คืน</a> -->
                      <a class="dropdown-item" href="<?php echo site_url('inventory/controlled_account_equipment/'.$rs->equipment_num); ?>">บัญชีคุมพัสดุ</a>
                      <a class="dropdown-item" href="<?php echo site_url('inventory/equipment_sub_group/'.$rs->equipment_num); ?>">บัญชีคุมเลขลำดับครุภัณฑ์</a>
                      <a class="dropdown-item" href="<?php echo site_url('inventory/get_print_equipment_depart_account/'.$rs->equipment_num); ?>" target="_blank">บัญชีคุมครุภัณฑ์จ่ายให้หน่วย</a>
                    </div>
                  <!-- /btn-group --></td>
                            </tr>
                        <?php  } ?>
                    </tbody>

                  
                </table>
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