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
                                <i class="fas fa-user bg-blue"></i>
                                <div class="timeline-item">
                                    <h3 class="timeline-header"><a>ข้อมูลส่วนตัว</a></h3>
                                    <div class="timeline-body">
                                        <div class="row">
                                            <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">ผู้ลงทะเบียน</label>
                                                    <input type="text" name="id_person" class="form-control" hidden value="<?= $userdata->id_person; ?>">
                                                    <input type="text" name="token" class="form-control" hidden value="<?= $userdata->token; ?>">
                                                    <input type="text" name="person_fullname" class="form-control" readonly value="<?= $userdata->person_prefix_name; ?> <?= $userdata->person_name; ?> <?= $userdata->person_lastname; ?>">
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">ตำแหน่ง</label>
                                                    <input type="text" name="person_position" class="form-control" readonly value="<?= $userdata->person_position_name; ?>">
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">แผนก/งาน</label>
                                                    <input type="text" name="department_sub" class="form-control" readonly value="<?= $userdata->department_sub_name; ?>">
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">เบอร์โทร แผนก/งาน</label>
                                                    <input type="text" name="department_sub_phone" class="form-control" readonly value="<?= $userdata->department_sub_phone; ?>">
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                        </div>
                                        <!-- /.row -->
                                    </div>
                                </div>
                            </div>
                            <!-- END timeline item -->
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
                                                    <input type="text" name="equipment_id" class="form-control" readonly hidden value="<?= $query->equipment_id; ?>">
                                                    <input type="text" name="equipment_num" class="form-control" maxlength="13" value="<?= $query->equipment_num; ?>" required>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-5">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">ชื่อครุภัณฑ์</label>
                                                    <input type="text" name="equipment_name" class="form-control" value="<?= $query->equipment_name; ?>" required>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-4">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">ลักษณะ</label>
                                                    <textarea name=" equipment_style" class=" form-control"><?= $query->equipment_style; ?></textarea>
                                                    <!-- <input type="text" name="equipment_style" class="form-control" value="<?= $query->equipment_style; ?>" required> -->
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
                                                    <textarea name="equipment_detail" class="form-control"><?= $query->equipment_detail; ?></textarea>
                                                    <!-- <input type="text" name="equipment_detail" class="form-control" value="<?= $query->equipment_detail; ?>" required> -->
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-2">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">หมวดพัสดุ</label>
                                                    <select type="text" name="equipment_group" class="form-control select2" required style="width: 100%;">
                                                        <option selected="selected" value="<?= $query->equipment_group_id; ?>"><?= $query->equipment_group_name; ?></option>
                                                        <?php foreach ($equipment_group as $row) { ?>
                                                            <option value="<?php echo $row['equipment_group_id'] ?>">
                                                                <?php echo $row['equipment_group_name'] ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-2">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">ประเภทพัสดุ</label>
                                                    <select type="text" name="equipment_type" class="form-control select2" required style="width: 100%;">
                                                        <option selected="selected" value="<?= $query->equipment_type_id; ?>"><?= $query->equipment_type_name; ?></option>
                                                        <?php foreach ($equipment_type as $row) { ?>
                                                            <option value="<?php echo $row['equipment_type_id'] ?>">
                                                                <?php echo $row['equipment_type_name'] ?></option>
                                                        <?php } ?>
                                                    </select>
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
                                                    <select type="text" name="equipment_subunit" class="form-control select2" required style="width: 100%;">
                                                        <option selected="selected" value="<?= $query->equipment_subunit_id; ?>"><?= $query->equipment_subunit_name; ?></option>
                                                        <?php foreach ($equipment_subunit as $row) { ?>
                                                            <option value="<?php echo $row['equipment_subunit_id'] ?>">
                                                                <?php echo $row['equipment_subunit_name'] ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">หน่วยบรรจุ</label>
                                                    <select type="text" name="equipment_packingunit" class="form-control select2" required style="width: 100%;">
                                                        <option selected="selected" value="<?= $query->equipment_packingunit_id; ?>"><?= $query->equipment_packingunit_name; ?></option>
                                                        <?php foreach ($equipment_packingunit as $row) { ?>
                                                            <option value="<?php echo $row['equipment_packingunit_id'] ?>">
                                                                <?php echo $row['equipment_packingunit_name'] ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-4">
                                                <?php if ($query->equipment_imag == null) { ?>
                                                    <img src="<?php echo base_url(); ?>asset/dist/img/gallery.png" id="equipment-imag" width="350" height="350">
                                                <?php } else { ?>
                                                    <img src="<?= base_url('asset/uploads/file_imag_equipment/' . $query->equipment_imag); ?>" id="equipment-imag" width="350" height="350">
                                                <?php } ?>
                                                <div class="form-group">
                                                    <label for="exampleInputFile">รูปภาพ (ไม่บังคับ)</label>
                                                    <div class="input-group">
                                                        <div class="custom-file">
                                                            <input type="file" class="custom-file-input" name="equipment_imag" id="input-File" accept="image/*">
                                                            <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                        </div>
                                        <!-- /.row -->
                                    </div>
                                    <div class="timeline-footer">
                                        <input type="submit" class="btn btn-primary  float-right" value="บันทึก">
                                        <a href="<?php echo site_url('inventory/equipment_num_list'); ?>" class="btn btn-danger">ยกเลิก</a>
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