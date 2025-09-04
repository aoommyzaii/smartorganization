
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <!-- <h1>บัญชีรายการครุภัณฑ์</h1><?= $type;?> -->
            <?php if ($type=='T1') { ?>
                <h1>บัญชีรายการครุภัณฑ์ ต่ำกว่า 10,000-</h1>
            <?php } else if ($type=='T2') { ?>
                <h1>บัญชีรายการครุภัณฑ์ เกิน 10,000-</h1>
            <?php } ?>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?= site_url('user/checkrole');?>">หน้าหลัก</a></li>
              <li class="breadcrumb-item"><a href="<?= site_url('Construction_Plans/Select_Year');?>">Dashboard</a></li>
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
                <!-- <h3 class="card-title">Purchase Order</h3> -->
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                                           <!--  <th>หมายเลข</th>
                                            <th>ประเภท</th>
                                            <th>รายละเอียดข้อมูลใบงาน</th>
                                            <th>ข้อมูลผู้ลงทะเบียน</th>
                                            <th>ไฟล์เอกสาร</th>
                                            <th>สถานะ</th>
                                            <th>จัดการ</th> -->

                                            <th style="text-align: center; width: 4%;">ลำดับ</th>
                                            <th style="text-align: center; width: 15%">หมายเลข</th>
                                            <th style="text-align: center; width: 30%;">รายละเอียด</th>
                                            <!-- <th style="text-align: center; width: 10%;">สถานที่ดำเนินการ</th> -->
                                            <th style="text-align: center; width: 4%;">รูปภาพ</th>
                                            <th style="text-align: center; width: 15%;">ข้อมูลผู้ลงทะเบียน</th>
                                            <th style="text-align: center; width: 5%;">สถานะ</th>
                                            <th style="text-align: center; width: 5%;">จัดการ</th>
                                            
                  </tr>
                  </thead>
                  <tbody>
                                        <?php $i = 1; foreach ($query as $rs) { ?>
                                        <tr>
                                           <td align="center"><?php echo $i; $i++;?></td>
                                           <td align="center"><?= $rs->equipment_num.'/'.$rs->equipment_num_sub;?></td>
                                           <td><b><u>ชื่อครุภัณฑ์</u></b><br><?= $rs->equipment_name;?></td>
                                           <!-- <td><?= $rs->construction_plan_detail;?></td> -->
                                           <!-- <td><?= $rs->equipment_name;?></td> -->
                                           <!-- <td><?= $rs->construction_plan_necessity;?></td> -->
                                           <!-- <td><?= $rs->location_image;?></td> -->
                                           <td align="center"><a class="btn btn-success" href="<?php echo site_url ('asset/uploads/equipment_image/'.$rs->equipment_image);?>" target="_blank" ><i class="fas fa-check-square"></i></a></td>
                                           <td><?= $rs->equipment_name;?></td>
                                           <?php if ($rs->equipment_type=='T1') { ?>
                                            <td align="center"><h5><span class="badge bg-warning">รอตรวจสอบ</span></h5></td> 
                                            <?php } else if ($rs->equipment_type=='T2') { ?>
                                            <td align="center"><h5><span class="badge bg-warning">hhhhh</span></h5></td> 
                                            <?php } ?>
                                            <td align="center"><a href="<?php   echo site_url('construction_plans_admin/detail/'.$rs->id); ?>" class="btn-sm btn-secondary">จัดการ</a></td>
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