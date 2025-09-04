<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>ทะเบียน พ.3105</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <!-- <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Timeline</li> -->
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
                                    <h3 class="timeline-header"><a>ข้อมูล พัสดุ</a></h3>
                                    <div class="timeline-body">
                                        <div class="row">
                                            <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">กำหนดเลขพัสดุ</label>
                                                    <input type="text" name="equipment_id" class="form-control" readonly hidden value="<?= $data_equipment->equipment_id; ?>">
                                                    <input type="text" name="equipment_num" class="form-control" maxlength="13" value="<?= $data_equipment->equipment_num; ?>" readonly>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-5">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">ชื่อพัสดุ</label>
                                                    <input type="text" name="equipment_name" class="form-control" value="<?= $data_equipment->equipment_name; ?>" readonly>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-4">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">ลักษณะ</label>
                                                    <input type="text" name="equipment_style" class="form-control" value="<?= $data_equipment->equipment_style; ?>" readonly>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                        </div>
                                        <!-- /.row -->
                                        <div class="row">
                                            <div class="col-12 col-sm-7">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">รายละเอียด</label>
                                                    <input type="text" name="equipment_detail" class="form-control" value="<?= $data_equipment->equipment_detail; ?>" readonly>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-2">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">หมวดพัสดุ</label>
                                                    <input type="text" name="equipment_group" class="form-control" value="<?= $data_equipment->equipment_group_name; ?>" readonly>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">ประเภทพัสดุ</label>
                                                    <input type="text" name="equipment_type" class="form-control" value="<?= $data_equipment->equipment_type_name; ?>" readonly>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                        </div>
                                        <!-- /.row -->
                                        <div class="row">
                                            <div class="col-12 col-sm-4">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">หน่วยย่อย</label>
                                                    <input type="text" name="equipment_subunit" class="form-control" value="<?= $data_equipment->equipment_subunit_name; ?>" readonly>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-4">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">หน่วยบรรจุ</label>
                                                    <input type="text" name="equipment_packingunit" class="form-control" value="<?= $data_equipment->equipment_packingunit_name; ?>" readonly>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-4">
                                                <?php if ($data_equipment->equipment_imag == null) { ?>
                                                    <img src="<?php echo base_url(); ?>asset/dist/img/gallery.png" id="equipment-imag" width="350" height="350">
                                                <?php } else { ?>
                                                    <img src="<?= base_url('asset/uploads/file_imag_equipment/' . $data_equipment->equipment_imag); ?>" id="equipment-imag" width="350" height="350">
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
                                    <h3 class="timeline-header"><a href="<?php  echo site_url('inventory/equipment_register_p3105/'.$data_equipment->equipment_num); ?>" 
                                    class="btn btn-primary btn-md"><i class="fas fa-plus-circle"></i> ลงทะเบียน พ.3105</a></h3>
                                    <div class="timeline-body">
                                        <table id="example1" class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th style="text-align: center;">ทะเบียนที่</th>
                                                    <!-- <th style="text-align: center;">วันที่ลงทะเบียน</th> -->
                                                    <th style="text-align: center;">เอกสาร</th>
                                                    <th style="text-align: center;">จาก</th>
                                                    <th style="text-align: center;" colspan="2">รายการแรกในเอกสาร</th>
                                                    <!-- <th style="text-align: center; width: 10%"></th> -->
                                                    <th style="text-align: center;">วันที่เก็บเข้าแฟ้ม</th>
                                                    <th style="text-align: center;">เลขที่เอกสารที่เกี่ยวข้อง</th>
                                                    <th style="text-align: center;">จัดการ</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $i = 1;
                                                foreach ($query as $rs) { ?>
                                                    <tr>
                                                        <td align="center"><?= $rs->equipment_record_id."-".$rs->last_two_characters_year;?></td>
                                                        <!-- <td align="center"><?= $rs->equipment_record_date_register; ?></td> -->
                                                        <td align="center"><?= $rs->equipment_record_type_name; ?></td>
                                                        <?php if ($rs->equipment_record_type == '3' OR $rs->equipment_record_type == '7' OR $rs->equipment_record_type == '8')   { ?>
                                                        <td align="center"><?= $rs->department_sub_name; ?></td>
                                                        <?php } else { ?>
                                                        <td align="center"><?= $rs->equipment_dealer_name; ?></td>
                                                        <?php } ?>
                                                        <!-- <td><?= $rs->equipment_dealer_name.$rs->department_sub_name; ?></td> -->
                                                        <td align="center"><?= $rs->equipment_record_name; ?></td>
                                                        <td align="center"><?= $rs->equipment_record_num.'<br>('.$rs->equipment_record_amount.')'; ?></td>
                                                        <td align="center"><?= $rs->equipment_record_date_register; ?></td>
                                                        <td align="center"><?= $rs->equipment_record_num_file_relevant; ?></td>
                                                        <td align="center">
                                                            <button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                                จัดการ
                                                            </button>
                                                            <div class="dropdown-menu">
                                                                <a class="dropdown-item" href="<?php echo site_url('inventory/equipment_edit_p3105/' . $rs->equipment_record_id.'/'.$rs->equipment_record_num); ?>">แก้ไข</a>
                                                                <a class="dropdown-item" href="<?php echo site_url('inventory/equipment_sub_group1/' . $rs->equipment_record_id.'/'.$rs->equipment_record_num); ?>">ครุภัณฑ์ย่อย</a>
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