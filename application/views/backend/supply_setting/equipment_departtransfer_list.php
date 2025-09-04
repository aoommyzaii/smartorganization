<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>ตั้งค่า หน่วยงานที่รับโอน</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?php echo base_url() ?>supply_setting/supply_setting_list">ตั้งค่า พัสดุ</a></li>
                        <li class="breadcrumb-item"></li>
                        <!-- <li class="breadcrumb-item"><a href="<?php echo base_url() ?>inventory_p3105/p3105_list">รายการ พ.3105</a></li> -->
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
                       
                        <div class="card-body">
                           <h3><a href="<?php  echo site_url('supply_setting/add_equipment_depart_transfer'); ?>" class="btn btn-primary btn-md"><i class="fas fa-plus-circle"></i> เพิ่มรายการ</a></h3>
                            <table id="example3" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th style="text-align: center;">ลำดับ</th>
                                        <th style="text-align: center;">หน่วยงานที่รับโอน</th>
                                        <th style="text-align: center;">สถานะ</th>
                                        <th style="text-align: center;">จัดการ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i = 1;
                                    foreach ($query as $rs) { ?>
                                        <tr>
                                            <td><?php echo $i++; ?></td>
                                            <td><?=$rs->equipment_depart_transfer_name;?></td>
                                            <?php if($rs->status == 'ON'){?>
                                            <td><span class="badge bg-success">เปิดการใช้งาน</span></td>
                                            <?php } else { ?>
                                            <td><span class="badge bg-danger">ปิดการใช้งาน</span></td>
                                            <?php } ?>
                                            <td align="center"><a class="btn btn-md btn-primary" href="<?php echo site_url('supply_setting/edit_equipment_depart_transfer/'.$rs->equipment_depart_transfer_id); ?>">แก้ไข</a></td>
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