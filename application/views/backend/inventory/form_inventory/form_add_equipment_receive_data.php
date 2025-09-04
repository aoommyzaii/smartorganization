<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>เพิ่มครุภัณฑ์</h1>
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
                    <form action="<?= site_url('inventory/save_equipment_receive'); ?>" method="post" enctype="multipart/form-data">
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
                                <i class="fas fa-user bg-green"></i>
                                <div class="timeline-item">
                                    <h3 class="timeline-header"><a>ข้อมูลส่วนตัว</a></h3>
                                    <div class="timeline-body">
                                        <div class="row">
                                            <div class="col-12 col-sm-4">
                                                <label for="exampleInputFile">กำหนดเลขครุภัณฑ์</label>
                                                <span>เลขล่าสุด <?= $maxnum->last_num; ?></span>
                                                <div class="form-row">
                                                    <div class="col">
                                                        <input type="text" class="form-control" name="equipment_record_num" value="<?= $query->equipment_num; ?>" readonly>
                                                        <input type="text" class="form-control" name="equipment_record_id" value="<?= $datarecord->equipment_record_id; ?>" readonly hidden>
                                                        <input type="text" class="form-control" name="maxnum" value="<?= $maxnum->last_num; ?>" readonly hidden>
                                                    </div>
                                                    <div class="col">
                                                        <!-- <input type="text" class="form-control" data-inputmask-mask="[999-999]" name="equipment_sub_num" maxlength="7" required> -->
                                                        <!-- <input type="text" class="form-control" required name="equipment_sub_num" data-inputmask='"mask":"999-999"' data-mask> -->
                                                        <input type="text" class="form-control" required name="equipment_sub_num" placeholder="999-9999" maxlength="8">
                                                    </div>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-5">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">ชื่อครุภัณฑ์</label>
                                                    <input type="text" name="equipment_sub_name" class="form-control" value="<?= $query->equipment_sub_name; ?>" readonly>
                                                    <input type="text" name="doc_num" class="form-control" value="<?= $datarecord->equipment_record_num_file_relevant; ?>" readonly hidden>
                                                    <input type="text" name="depart_id" class="form-control" value="<?= $datarecord->equipment_record_from; ?>" readonly hidden>
                                                    <input type="text" name="equipment_record_type" class="form-control" value="<?= $datarecord->equipment_record_type; ?>" readonly hidden>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">ปีงบประมาณ</label>
                                                    <input type="text" name="equipment_sub_year" value="<?= $query->equipment_year_id; ?>" class="form-control" readonly>
                                                    <input type="text" name="" value="<?= $query->equipment_year_id; ?>" class="form-control" hidden>
                                                    <!-- <option selected="selected" value="<?= $query->equipment_record_year; ?>"><?= $query->equipment_record_year; ?></option>
                                                    <?php foreach ($fiscal_year as $row) { ?>
                                                        <option value="<?php echo $row['fiscal_year_name'] ?>">
                                                        <?php echo $row['fiscal_year_name'] ?></option>
                                                        <?php } ?>
                                                    </select> -->
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                        </div>
                                        <!-- /.row -->
                                        <div class="row">
                                            <div class="col-12 col-sm-5">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">ลักษณะ</label>
                                                    <!-- <input type="text" name="equipment_sub_style" class="form-control" value="<?= $query->equipment_record_style; ?>" readonly> -->
                                                    <textarea name="equipment_sub_style" class="form-control"><?= $query->equipment_sub_style; ?></textarea>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-5">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">เลขเครื่อง</label>
                                                    <input type="text" name="equipment_sub_serial" class="form-control" value="<?= $query->equipment_sub_serial; ?>">
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-2">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">หน่วยนับ</label>
                                                    <!-- <input type="text" name="equipment_sub_unit" value="<?= $query->equipment_sub_unit; ?>" class="form-control" hidden>
                                                    <input type="text" name="" value="<?= $query->equipment_subunit_name; ?>" class="form-control" > -->
                                                    <select type="text" name="equipment_sub_unit" class="form-control select2" style="width: 100%;">
                                                        <option selected="selected" value="<?= $query->equipment_sub_unit; ?>"><?= $query->equipment_subunit_name; ?></option>
                                                        <?php foreach ($equipment_subunit as $row) { ?>
                                                            <option value="<?php echo $row['equipment_subunit_id'] ?>">
                                                                <?php echo $row['equipment_subunit_name'] ?></option>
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
                                                    <label for="exampleInputFile">ยี่ห้อ</label>
                                                    <!-- <input type="text" name="equipment_sub_brand" value="<?= $query->equipment_sub_brand; ?>" class="form-control" hidden>
                                                    <input type="text" name="" value="<?= $query->equipment_brand_name; ?>" class="form-control" > -->
                                                    <select type="text" name="equipment_sub_brand" class="form-control select2" style="width: 100%;">
                                                        <option selected="selected" value="<?= $query->equipment_sub_brand; ?>"><?= $query->equipment_brand_name; ?></option>
                                                        <?php foreach ($equipment_brand as $row) { ?>
                                                            <option value="<?php echo $row['equipment_brand_id'] ?>">
                                                                <?php echo $row['equipment_brand_name'] ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">รุ่น</label>
                                                    <!-- <input type="text" name="equipment_sub_modle" value="<?= $query->equipment_sub_model; ?>" class="form-control" hidden>
                                                    <input type="text" name="" value="<?= $query->equipment_model_name; ?>" class="form-control" > -->
                                                    <select type="text" name="equipment_sub_modle" class="form-control select2" style="width: 100%;">
                                                        <option selected="selected" value="<?= $query->equipment_sub_model; ?>"><?= $query->equipment_model_name; ?></option>
                                                        <?php foreach ($equipment_model as $row) { ?>
                                                            <option value="<?php echo $row['equipment_model_id'] ?>">
                                                                <?php echo $row['equipment_model_name'] ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">สี</label>
                                                    <!-- <input type="text" name="equipment_sub_color" value="<?= $query->equipment_sub_color; ?>" class="form-control" hidden>
                                                    <input type="text" name="" value="<?= $query->equipment_color_name; ?>" class="form-control" > -->
                                                    <select type="text" name="equipment_sub_color" class="form-control select2" style="width: 100%;">
                                                        <option selected="selected" value="<?= $query->equipment_sub_color; ?>"><?= $query->equipment_color_name; ?></option>
                                                        <?php foreach ($equipment_color as $row) { ?>
                                                            <option value="<?php echo $row['equipment_color_id'] ?>">
                                                                <?php echo $row['equipment_color_name'] ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">ขนาด</label>
                                                    <!-- <input type="text" name="equipment_sub_size" value="<?= $query->equipment_sub_size; ?>" class="form-control" hidden>
                                                    <input type="text" name="" value="<?= $query->equipment_size_name; ?>" class="form-control" > -->
                                                    <select type="text" name="equipment_sub_size" class="form-control select2" style="width: 100%;">
                                                        <option selected="selected" value="<?= $query->equipment_sub_size; ?>"><?= $query->equipment_size_name; ?></option>
                                                        <?php foreach ($equipment_size as $row) { ?>
                                                            <option value="<?php echo $row['equipment_size_id'] ?>">
                                                                <?php echo $row['equipment_size_name'] ?></option>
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
                                                    <label for="exampleInputFile">ราคา</label>
                                                    <input type="text" class="form-control" value="<?= $query->equipment_sub_price; ?>" readonly name="" id="num1" data-inputmask="'alias': 'numeric', 'groupSeparator': ',', 'radixPoint': '.', 'digits': 2, 'digitsOptional': false, 'autoGroup': true, 'allowMinus': true" oninput="multiplyAutomatically()">
                                                    <input type="text" class="form-control" value="<?= $query->equipment_sub_price; ?>" readonly name="equipment_price" hidden>
                                                    <!-- <input type="text" class="form-control" name="equipment_sub_price" data-inputmask="'alias': 'numeric', 'digits': 2, 'digitsOptional': false, 'placeholder': '0', 'groupSeparator':','" data-mask> -->
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">วันที่รับเข้า</label>
                                                    <input type="date" name="date_received" value="<?= $query->date_received; ?>" class="form-control" required>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">วิธีการได้มา</label>
                                                    <!-- <input type="text" name="equipment_sub_origin" value="<?= $query->equipment_sub_origin; ?>" class="form-control" hidden>
                                                    <input type="text" name="" value="<?= $query->equipment_origin_name; ?>" class="form-control" > -->
                                                    <select type="text" name="equipment_sub_origin" class="form-control select2" style="width: 100%;">
                                                        <option selected="selected" value="<?= $query->equipment_sub_origin; ?>"><?= $query->equipment_origin_name; ?></option>
                                                        <?php foreach ($equipment_origin as $row) { ?>
                                                            <option value="<?php echo $row['equipment_origin_id'] ?>">
                                                                <?php echo $row['equipment_origin_name'] ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">การจัดชื้อ</label>
                                                    <!-- <input type="text" name="equipment_sub_typebuy" value="<?= $query->equipment_sub_typebuy; ?>" class="form-control" hidden>
                                                    <input type="text" name="" value="<?= $query->equipment_typebuy_name; ?>" class="form-control" > -->
                                                    <select type="text" name="equipment_sub_typebuy" class="form-control select2" style="width: 100%;">
                                                        <option selected="selected" value="<?= $query->equipment_sub_typebuy; ?>"><?= $query->equipment_typebuy_name; ?></option>
                                                        <?php foreach ($equipment_typebuy as $row) { ?>
                                                            <option value="<?php echo $row['equipment_typebuy_id'] ?>">
                                                                <?php echo $row['equipment_typebuy_name'] ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                        </div>
                                        <!-- /.row -->
                                        <div class="row">
                                            <div class="col-12 col-sm-4">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">งบที่ใช้</label>
                                                    <input type="text" name="equipment_sub_typemoney" value="<?= $query->equipment_sub_typemoney; ?>" class="form-control" hidden>
                                                    <input type="text" name="" value="<?= $query->equipment_typemoney_name; ?>" class="form-control" readonly>
                                                    <!-- <select type="text" name="equipment_sub_typemoney" class="form-control select2" disabled style="width: 100%;">
                                                    <option selected="selected" value="<?= $query->equipment_sub_typemoney; ?>"><?= $query->equipment_typemoney_name; ?></option>
                                                    <?php foreach ($equipment_typemoney as $row) { ?>
                                                        <option value="<?php echo $row['equipment_typemoney_id'] ?>">
                                                        <?php echo $row['equipment_typemoney_name'] ?></option>
                                                        <?php } ?>
                                                    </select> -->
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">ประเภท</label>
                                                    <!-- <input type="text" name="equipment_sub_type" value="<?= $query->equipment_sub_type; ?>" class="form-control" hidden>
                                                    <input type="text" name="" value="<?= $query->equipment_type_name; ?>" class="form-control" > -->
                                                    <select type="text" name="equipment_sub_type" class="form-control select2" style="width: 100%;">
                                                        <option selected="selected" value="<?= $query->equipment_sub_type; ?>"><?= $query->equipment_type_name; ?></option>
                                                        <?php foreach ($equipment_type as $row) { ?>
                                                            <option value="<?php echo $row['equipment_type_id'] ?>">
                                                                <?php echo $row['equipment_type_name'] ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-2">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">อายุการใช้งาน</label>
                                                    <input type="text" name="equipment_sub_life" value="<?= $query->equipment_sub_life; ?>" class="form-control" readonly>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">หมดสภาพ</label>
                                                    <input type="date" name="equipment_sub_endlife" value="<?= $query->equipment_sub_endlife; ?>" class="form-control" readonly>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <!-- <div class="col-12 col-sm-4">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">ประเภทค่าเสื่อม</label>
                                                    <select type="text" name="equipment_sub_risk" class="form-control select2" disabled style="width: 100%;">
                                                    <option selected="selected" value=""></option>
                                                    <?php foreach ($equipment_group as $row) { ?>
                                                        <option value="<?php echo $row['equipment_group_id'] ?>">
                                                        <?php echo $row['equipment_group_name'] ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div> -->
                                            <!-- /.col -->
                                        </div>
                                        <!-- /.row -->
                                        <div class="row">
                                            <div class="col-12 col-sm-4">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">ผู้จำหน่าย</label>
                                                    <input type="text" name="equipment_sub_dealer" value="<?= $query->equipment_sub_dealer; ?>" class="form-control" hidden>
                                                    <input type="text" name="" value="<?= $query->equipment_dealer_name; ?>" class="form-control" readonly>
                                                    <!-- <select type="text" name="equipment_sub_dealer" class="form-control select2" disabled style="width: 100%;">
                                                    <option selected="selected" value="<?= $query->equipment_sub_dealer; ?>"><?= $query->equipment_dealer_name; ?></option>
                                                    <?php foreach ($equipment_dealer as $row) { ?>
                                                        <option value="<?php echo $row['equipment_dealer_id'] ?>">
                                                        <?php echo $row['equipment_dealer_name'] ?></option>
                                                        <?php } ?>
                                                    </select> -->
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-4">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">เลขที่เอกสารที่เกี่ยวข้อง</label>
                                                    <input type="text" name="equipment_num_relevant" value="<?= $query->equipment_num_relevant; ?>" class="form-control" readonly>
                                                    <input type="text" name="equipment_record_type" value="<?= $query->equipment_record_type; ?>" class="form-control" hidden>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <!-- <div class="col-12 col-sm-4">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">ไฟล์เอกสาร</label>
                                                    <div class="input-group">
                                                    <div class="custom-file">
                                                    <input type="file" class="custom-file-input"  name="equipment_record_file" id="input-File" accept=".gif,.jpg,.png,.jpeg,.pdf">
                                                    <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                                                    </div>
                                                </div>
                                                </div>
                                            </div> -->
                                            <!-- /.col -->
                                        </div>
                                        <!-- /.row -->
                                    </div>
                                    <div class="timeline-footer">
                                        <input type="submit" class="btn btn-primary float-right" value="บันทึก">
                                        <a href="<?php echo site_url('inventory_p3105/p3105_receive_step3/' . $datarecord->equipment_record_id); ?>" class="btn btn-danger">ยกเลิก</a>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <i class="fas fa-user bg-green"></i>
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