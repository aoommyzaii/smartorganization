<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>บัญชี เลขครุภัณฑ์ย่อย</h1>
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
                            <form action="<?= site_url('inventory/equipment_sub_where'); ?>" method="post" class="form-horizontal">
                                <div class="card-body">
                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">หน่วยงาน/แผนก</label>
                                        <div class="col-sm-3">
                                            <select type="text" name="department_sub" class="form-control select2" style="width: 100%;">
                                                <option selected="selected" value="null">ทั้งหมด</option>
                                                <?php foreach ($department_sub as $row) { ?>
                                                    <option value="<?php echo $row['department_sub_id'] ?>">
                                                        <?php echo $row['department_sub_name'] ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                        <!-- <a href="<?php echo site_url('inventory/add_equipment_num'); ?>" class="btn btn-primary btn-md"><i class="fas fa-plus-circle"></i> เพิ่มรายการ</a> -->
                                        <input type="submit" class="btn btn-primary" value="ค้นหา">
                                    </div>
                                </div>
                                <!-- /.card-body -->
                            </form>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th style="text-align: center; width: 4%;">ลำดับ</th>
                                        <th style="text-align: center; width: 12%;">เลขครุภัณฑ์</th>
                                        <th style="text-align: center; width: 21%;">ชื่อครุภัณฑ์</th>
                                        <th style="text-align: center; width: 15%;">หน่วยงาน/แผนก</th>
                                        <!-- <th style="text-align: center; width: 10%">งบประมาณที่ใช้</th> -->
                                        <!-- <th style="text-align: center; width: 5%;">การจัดชื้อ</th> -->
                                        <th style="text-align: center; width: 5%;">สถานะการใช้งาน</th>
                                        <th style="text-align: center; width: 5%;">จัดการ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i = 1;
                                    foreach ($query as $rs) { ?>
                                        <tr>
                                            <td align="center"><?php echo $i;
                                                                $i++; ?></td>
                                            <td align="center"><?= $rs->equipment_full_num; ?></td>
                                            <td><?= $rs->equipment_sub_name; ?></td>
                                            <td><?= $rs->department_sub_name; ?></td>
                                            <!-- <td><?= $rs->equipment_typemoney_name; ?></td> -->
                                            <!-- <td><?= $rs->equipment_typebuy_name; ?></td> -->
                                            <td><?= $rs->equipment_status_name; ?></td>
                                            <td align="center">
                                                <button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                    จัดการ
                                                </button>
                                                <div class="dropdown-menu">
                                                    <a class="dropdown-item" href="<?php echo site_url('inventory/edit_equipment_sub/' . $rs->equipment_sub_id); ?>">แก้ไข</a>
                                                    <a class="dropdown-item" href="<?php echo site_url('inventory/add_sub_hist/' . $rs->equipment_full_num); ?>">เพิ่ม ประวัติการซ่อมบำรุง</a>
                                                    <a class="dropdown-item" href="<?php echo site_url('inventory/equipment_sub_hist/' . $rs->equipment_full_num); ?>" target="_blank">บันทึกประวัติการใช้งานครุภัณฑ์</a>

                                                </div>
                                            </td>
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