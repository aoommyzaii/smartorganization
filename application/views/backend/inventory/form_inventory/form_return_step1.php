<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>ลงะเบียนคืน ขั้นตอนที่ 1</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?php echo base_url() ?>inventory">หน้าหลัก พัสดุ</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo base_url() ?>inventory_p3105/p3105_list">รายการ พ.3105</a></li>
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
                    <form action="<?= site_url('inventory_p3105/save_return_step1'); ?>" method="post" enctype="multipart/form-data">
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
                                                    <input type="text" name="department_sub_name" class="form-control" readonly value="<?= $userdata->department_sub_name; ?>">
                                                    <input type="text" name="department_sub" class="form-control" readonly hidden value="<?= $userdata->department_sub; ?>">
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
                                    <h3 class="timeline-header"><a>ข้อมูล เอกสาร</a></h3>
                                    <div class="timeline-body">
                                        <div class="row">
                                            <div class="col-12 col-sm-2">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">ปีงบประมาณ</label>
                                                    <select type="text" name="fiscal_year" class="form-control select2" required style="width: 100%;">
                                                        <option selected="selected" value=""></option>
                                                        <?php foreach ($fiscal_year as $row) { ?>
                                                            <option value="<?php echo $row['fiscal_year_name'] ?>">
                                                                <?php echo $row['fiscal_year_name'] ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-2">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">เลขที่เอกสารจากหน่วยงาน</label>
                                                    <!-- <input type="text" name="equipment_num" class="form-control" maxlength="13" required> -->
                                                    <input type="text" name="department_sub_number_file" class="form-control" required>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-4">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">หน่วยงานที่ส่งคืน</label>
                                                    <select type="text" name="department_withdraw" class="form-control select2" required style="width: 100%;">
                                                        <option selected="selected" value=""></option>
                                                        <?php foreach ($department_sub as $row) { ?>
                                                            <option value="<?php echo $row['department_sub_id'] ?>">
                                                                <?php echo $row['department_sub_name'] ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-4">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">ส่งคืนหน่วยงาน (ต้องเป็นพัสดุกลาง)</label>
                                                    <input type="text" name="department_center" value="16" class="form-control" readonly hidden>
                                                    <select type="text" class="form-control select2" disabled style="width: 100%;">
                                                        <option selected="selected" value="16">พัสดุกลาง</option>
                                                        <?php foreach ($department_sub as $row) { ?>
                                                            <option value="<?php echo $row['department_sub_id'] ?>">
                                                                <?php echo $row['department_sub_name'] ?></option>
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
                                                    <label for="exampleInputFile">ประเภทเงิน</label>
                                                    <select type="text" name="typemoney" class="form-control select2" required style="width: 100%;">
                                                        <option selected="selected" value=""></option>
                                                        <?php foreach ($typemoney as $row) { ?>
                                                            <option value="<?php echo $row['equipment_typemoney_id'] ?>">
                                                                <?php echo $row['equipment_typemoney_name'] ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                             <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">การจัดชื้อ</label>
                                                    <select type="text" name="typebuy" class="form-control select2" required style="width: 100%;">
                                                        <option selected="selected" value=""></option>
                                                        <?php foreach ($typebuy as $row) { ?>
                                                            <option value="<?php echo $row['equipment_typebuy_id'] ?>">
                                                                <?php echo $row['equipment_typebuy_name'] ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                             <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">ประเภทการส่งคืน</label>
                                                    <select type="text" name="typereturn" class="form-control select2" required style="width: 100%;">
                                                        <option selected="selected" value=""></option>
                                                        <?php foreach ($typereturn as $row) { ?>
                                                            <option value="<?php echo $row['equipment_typereturn_id'] ?>">
                                                                <?php echo $row['equipment_typereturn_name'] ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                             <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">ไฟล์เอกสารที่เกี่ยวข้อง</label>
                                                    <div class="custom-file">
                                                        <input type="file" class="custom-file-input" name="file_return" id="input-File" accept="image/*">
                                                        <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                                                    </div>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                        </div>
                                        <!-- /.row -->
                                    </div>
                                    <div class="timeline-footer">
                                        <input type="submit" class="btn btn-primary float-right" value="บันทึก">
                                        <a href="<?php echo site_url('inventory_p3105/p3105_list'); ?>" class="btn btn-danger">ยกเลิก</a>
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