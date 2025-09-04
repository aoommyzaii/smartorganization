<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>แก้ไขบัญชี เลขครุภัณฑ์</h1>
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

            <!-- Timelime example  -->
            <div class="row">
                <div class="col-md-12">
                    <!-- The time line -->
                    <form action="<?= site_url('inventory/update_equipment_num'); ?>" method="post" enctype="multipart/form-data">
                        <div class="timeline">
                            <!-- timeline item -->
                            <div>
                                <i class="fas fa-file-invoice bg-yellow"></i>
                                <div class="timeline-item">
                                    <h3 class="timeline-header"><a>ข้อมูล ครุภัณฑ์</a></h3>
                                    <div class="timeline-body">
                                        <div class="row">
                                            <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">กำหนดเลขครุภัณฑ์</label>
                                                    <input type="text" name="equipment_id" class="form-control" readonly hidden value="<?= $dataequipment->equipment_id; ?>">
                                                    <input type="text" name="equipment_num" class="form-control" maxlength="13" value="<?= $dataequipment->equipment_num; ?>" readonly>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-5">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">ชื่อครุภัณฑ์</label>
                                                    <input type="text" name="equipment_name" class="form-control" value="<?= $dataequipment->equipment_name; ?>" readonly>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-4">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">ลักษณะ</label>
                                                    <textarea name=" equipment_style" class=" form-control" readonly><?= $dataequipment->equipment_style; ?></textarea>
                                                    <!-- <input type="text" name="equipment_style" class="form-control" value="<?= $dataequipment->equipment_style; ?>" readonly> -->
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                        </div>
                                        <!-- /.row -->
                                        <div class="row">
                                            <div class="col-12 col-sm-8">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">รายละเอียด</label>
                                                    <textarea name="equipment_detail" class="form-control" readonly><?= $dataequipment->equipment_detail; ?></textarea>
                                                    <!-- <input type="text" name="equipment_detail" class="form-control" value="<?= $dataequipment->equipment_detail; ?>" readonly> -->
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-2">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">หมวดพัสดุ</label>
                                                    <input type="text" name="equipment_group" class="form-control" value="<?= $dataequipment->equipment_group_name; ?>" readonly>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-2">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">ประเภทพัสดุ</label>
                                                    <input type="text" name="equipment_type" class="form-control" value="<?= $dataequipment->equipment_type_name; ?>" readonly>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                        </div>
                                        <!-- /.row -->
                                        <div class="row">
                                            <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">หน่วยย่อย</label>
                                                    <input type="text" name="equipment_subunit" class="form-control" value="<?= $dataequipment->equipment_subunit_name; ?>" readonly>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">หน่วยบรรจุ</label>
                                                    <input type="text" name="equipment_packingunit" class="form-control" value="<?= $dataequipment->equipment_packingunit_name; ?>" readonly>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-4">
                                                <?php if ($dataequipment->equipment_imag == null) { ?>
                                                    <img src="<?php echo base_url(); ?>asset/dist/img/gallery.png" id="equipment-imag" width="350" height="350">
                                                <?php } else { ?>
                                                    <img src="<?= base_url('asset/uploads/file_imag_equipment/' . $dataequipment->equipment_imag); ?>" id="equipment-imag" width="350" height="350">
                                                <?php } ?>
                                            </div>
                                            <!-- /.col -->
                                        </div>
                                        <!-- /.row -->
                                    </div>
                                </div>
                            </div>
                            <div>
                                <i class="fas fa-file-invoice bg-yellow"></i>
                                <div class="timeline-item">
                                    <h3 class="timeline-header">
                                        <!-- <a href="<?php echo site_url('inventory/add_equipment_sub/' . $dataequipment->equipment_num); ?>" class="btn btn-primary btn-md"><i class="fas fa-plus-circle"></i> เพิ่มรายการ</a> -->
                                        <a href="<?php echo site_url('inventory/get_print/' . $dataequipment->equipment_num); ?>" target="_blank" class="btn btn-primary btn-md"><i class="fas fa-plus-circle"></i> ปริ้นสติ๊กเกอร์</a>
                                        <a href="<?php echo site_url('inventory/get_print_equipment_control_account/' . $dataequipment->equipment_num); ?>" target="_blank" class="btn btn-primary btn-md"><i class="fas fa-file-invoice"></i> บัญชีคุมเลขลำดับครุภัณฑ์</a>
                                    </h3>
                                    <div class="timeline-body">
                                        <table id="example1" class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th style="text-align: center; width: 4%;">ลำดับ</th>
                                                    <th style="text-align: center; width: 15%;">เลขครุภัณฑ์</th>
                                                    <th style="text-align: center; width: 15%;">ชื่อครุภัณฑ์</th>
                                                    <th style="text-align: center; width: 15%;">หน่วยงาน/แผนก</th>
                                                    <th style="text-align: center; width: 10%">งบประมาณที่ใช้</th>
                                                    <th style="text-align: center; width: 5%;">การจัดชื้อ</th>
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
                                                        <td><?= $rs->equipment_typemoney_name; ?></td>
                                                        <td><?= $rs->equipment_typebuy_name; ?></td>
                                                        <td><?= $rs->equipment_status_name; ?></td>
                                                        <td align="center">
                                                            <button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                                จัดการ
                                                            </button>
                                                            <div class="dropdown-menu">
                                                                <a class="dropdown-item" href="<?php echo site_url('inventory/edit_equipment_sub/' . $rs->equipment_sub_id); ?>">แก้ไข</a>
                                                                <a class="dropdown-item" href="<?php echo site_url('inventory/equipment_sub_list/' . $rs->equipment_num); ?>">รายการครุภัณฑ์ย่อย</a>
                                                            </div>
                                                            <!-- /btn-group -->
                                                        </td>
                                                    </tr>
                                                <?php  } ?>
                                            </tbody>


                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <i class="fas fa-check bg-green"></i>
                                <div class="timeline-item">
                                </div>
                            </div>
                    </form>
                </div>
                <!-- /.col -->
            </div>
        </div>
        <!-- /.timeline -->

    </section>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->
<script>
    let equipment_imag = document.getElementById("equipment-imag");
    let inputFile = document.getElementById("input-File");

    inputFile.onchange = function() {
        equipment_imag.src = URL.createObjectURL(inputFile.files[0]);
    }
</script>