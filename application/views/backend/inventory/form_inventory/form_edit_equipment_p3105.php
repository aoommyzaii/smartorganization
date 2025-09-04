<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>ลงทะเบียน พ.3105</h1>
                </div>
                <!-- <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Timeline</li>
                    </ol>
                </div> -->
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
                    <form action="<?= site_url('inventory/update_equipment_p3105'); ?>" method="post" enctype="multipart/form-data">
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
                                    <h3 class="timeline-header"><a>ข้อมูล พ.3105</a></h3>
                                    <div class="timeline-body">
                                    <div class="row">
                                            <div class="col-12 col-sm-2">
                                            <label for="exampleInputFile">หมายเลข พัสดุ</label>
                                                <div class="form-row">
                                                <div class="col">
                                                    <input type="text" class="form-control" name="equipment_num" value="<?= $data_record->equipment_record_num; ?>" readonly>
                                                    <input type="text" class="form-control" name="equipment_record_id" value="<?= $data_record->equipment_record_id; ?>" readonly hidden>
                                                </div>
                                                <!-- <div class="col">
                                                    <input type="text" class="form-control" data-inputmask-mask="[999-999]" name="equipment_sub_num" maxlength="7" required>
                                                    <input type="text" class="form-control" name="equipment_sub_num" data-inputmask='"mask":"999-999"' data-mask>
                                                </div> -->
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-7">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">ชื่อพัสดุ</label>
                                                    <input type="text" name="equipment_name" class="form-control" value="<?=$data_record->equipment_record_name;?>" required>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col --><div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">ปีงบประมาณ</label>
                                                    <select type="text" name="equipment_year" class="form-control select2" required style="width: 100%;">
                                                    <option selected="selected" value="<?=$data_record->equipment_record_year;?>"><?=$data_record->equipment_record_year;?></option>
                                                    <?php foreach ($fiscal_year as $row ) { ?>
                                                        <option value="<?php echo $row['fiscal_year_name'] ?>">
                                                        <?php echo $row['fiscal_year_name'] ?></option>
                                                        <?php } ?>
                                                    </select>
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
                                                    <textarea name="equipment_style" class="form-control" required><?=$data_record->equipment_record_style;?></textarea>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-5">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">เลขเครื่อง</label>
                                                    <input type="text" name="equipment_serial" class="form-control"  value="<?=$data_record->equipment_record_serial;?>" required>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                             <div class="col-12 col-sm-2">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">หน่วยนับ</label>
                                                    <select type="text" name="equipment_subunit" class="form-control select2" required style="width: 100%;">
                                                    <option selected="selected" value="<?= $data_record->equipment_record_subunit;?>"><?=$data_record->equipment_subunit_name;?></option>
                                                    <?php foreach ($equipment_subunit as $row ) { ?>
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
                                                    <select type="text" name="equipment_brand" class="form-control select2" required style="width: 100%;">
                                                    <option selected="selected" value="<?=$data_record->equipment_record_brand;?>"><?=$data_record->equipment_brand_name;?></option>
                                                    <?php foreach ($equipment_brand as $row ) { ?>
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
                                                    <select type="text" name="equipment_model" class="form-control select2" required style="width: 100%;">
                                                    <option selected="selected" value="<?=$data_record->equipment_record_model;?>"><?=$data_record->equipment_model_name;?></option>
                                                    <?php foreach ($equipment_model as $row ) { ?>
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
                                                    <select type="text" name="equipment_color" class="form-control select2" required style="width: 100%;">
                                                    <option selected="selected" value="<?=$data_record->equipment_record_color;?>"><?=$data_record->equipment_color_name;?></option>
                                                    <?php foreach ($equipment_color as $row ) { ?>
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
                                                    <select type="text" name="equipment_size" class="form-control select2" required style="width: 100%;">
                                                    <option selected="selected" value="<?=$data_record->equipment_record_size;?>"><?=$data_record->equipment_size_name;?></option>
                                                    <?php foreach ($equipment_size as $row ) { ?>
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
                                            <div class="col-12 col-sm-2">
                                              <div class="form-group">
                                                  <label for="exampleInputFile">ราคา</label>
                                                  <input type="text" class="form-control" value="<?=$data_record->equipment_record_price;?>" name="equipment_price" id="num1" data-inputmask="'alias': 'numeric', 'groupSeparator': ',', 'radixPoint': '.', 'digits': 2, 'digitsOptional': false, 'autoGroup': true, 'allowMinus': true" oninput="multiplyAutomatically()">
                                              </div>
                                              <!-- /.form-group -->
                                            </div>
                                          <!-- /.col -->
                                            <div class="col-12 col-sm-3">
                                              <div class="form-group">
                                                  <label for="exampleInputFile">จำนวน</label>
                                                  <input type="number" class="form-control" value="<?=$data_record->equipment_record_amount;?>" id="num2" name="equipment_amount" oninput="multiplyAutomatically()">
                                              </div>
                                              <!-- /.form-group -->
                                            </div>
                                          <!-- /.col -->
                                            <div class="col-12 col-sm-3">
                                              <div class="form-group">
                                                  <label for="exampleInputFile">ราคารวม</label>
                                                  <input type="text" class="form-control" id="result" name="equipment_sum_price" value="<?=$data_record->equipment_record_sum_price;?>" readonly>
                                              </div>
                                              <!-- /.form-group -->
                                            </div>
                                          <!-- /.col -->
                                            <div class="col-12 col-sm-4">
                                              <div class="form-group">
                                                  <label for="exampleInputFile">งบที่ใช้</label>
                                                  <select type="text" name="equipment_sub_typemoney" class="form-control select2" required style="width: 100%;">
                                                    <option selected="selected" value="<?=$data_record->equipment_record_typemoney;?>"><?=$data_record->equipment_typemoney_name;?></option>
                                                    <?php foreach ($equipment_typemoney as $row ) { ?>
                                                        <option value="<?php echo $row['equipment_typemoney_id'] ?>">
                                                        <?php echo $row['equipment_typemoney_name'] ?></option>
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
                                                    <label for="exampleInputFile">วิธีการได้มา</label>
                                                    <select type="text" name="equipment_sub_origin" class="form-control select2" required style="width: 100%;">
                                                    <option selected="selected" value="<?=$data_record->equipment_record_origin;?>"><?=$data_record->equipment_origin_name;?></option>
                                                    <?php foreach ($equipment_origin as $row ) { ?>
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
                                                    <select type="text" name="equipment_sub_typebuy" class="form-control select2" required style="width: 100%;">
                                                    <option selected="selected" value="<?=$data_record->equipment_record_typebuy;?>"><?=$data_record->equipment_typebuy_name;?></option>
                                                    <?php foreach ($equipment_typebuy as $row ) { ?>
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
                                                    <label for="exampleInputFile">ประเภท</label>
                                                    <select type="text" name="equipment_sub_type" class="form-control select2" required style="width: 100%;">
                                                    <option selected="selected" value="<?= $data_record->equipment_record_typeequipment;?>"><?= $data_record->equipment_type_name;?></option>
                                                    <?php foreach ($equipment_type as $row ) { ?>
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
                                            
                                            
                                            <div class="col-12 col-sm-4">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">ผู้จำหน่าย</label>
                                                    <select type="text" name="equipment_sub_dealer" class="form-control select2" required style="width: 100%;">
                                                    <option selected="selected" value="<?=$data_record->equipment_record_dealer;?>"><?=$data_record->equipment_dealer_name;?></option>
                                                    <?php foreach ($equipment_dealer as $row ) { ?>
                                                        <option value="<?php echo $row['equipment_dealer_id'] ?>">
                                                        <?php echo $row['equipment_dealer_name'] ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-4">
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
                                                <input type="text" class="form-control" value="<?=$data_record->file_upload_img;?>" name="equipment_imag" hidden>
                                            </div>
                                            <!-- /.col -->
                                        </div>
                                        <!-- /.row -->
                                        <div class="row">
                                            <div class="col-12 col-sm-4">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">ประเภทเอกสาร</label>
                                                    <select type="text" name="equipment_record_type" class="form-control select2" required style="width: 100%;">
                                                    <option selected="selected" value="<?=$data_record->equipment_record_type;?>"><?=$data_record->equipment_record_type_name;?></option>
                                                    <?php foreach ($equipment_record_type as $row ) { ?>
                                                        <option value="<?php echo $row['equipment_record_type_id'] ?>">
                                                        <?php echo $row['equipment_record_type_name'] ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-4">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">เลขที่เอกสารที่เกี่ยวข้อง</label>
                                                    <input type="text" name="equipment_record_num_file_relevant" class="form-control" value="<?=$data_record->equipment_record_num_file_relevant;?>" required>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                             <div class="col-12 col-sm-4">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">ไฟล์เอกสาร</label>
                                                    <div class="input-group">
                                                    <div class="custom-file">
                                                    <input type="file" class="custom-file-input" name="equipment_record_file" id="input-File" accept=".gif,.jpg,.png,.jpeg,.pdf">
                                                    <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                                                    </div>
                                                </div>
                                                </div>
                                                <!-- /.form-group -->
                                                <input type="text" class="form-control" value="<?=$data_record->equipment_record_file_relevant;?>" name="equipment_record_file" hidden>

                                            </div>
                                            <!-- /.col -->
                                        </div>
                                        <!-- /.row -->
                                        
                                    </div>
                                    <div class="timeline-footer">
                                        <input type="submit" class="btn btn-primary" value="บันทึก">
                                        <a href="<?php echo site_url('Jobs_Ie/Qstatus_repairlist_ie'); ?>" class="btn btn-danger float-right">ยกเลิก</a>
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