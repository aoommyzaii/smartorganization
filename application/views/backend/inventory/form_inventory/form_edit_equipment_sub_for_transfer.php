<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>แก้ไขครุภัณฑ์ เพื่อโอนออก</h1>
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
                    <form action="<?= site_url('inventory/update_equipment_sub_transfer'); ?>" method="post" enctype="multipart/form-data">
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
                                    <h3 class="timeline-header"><a>ข้อมูลครุภัณฑ์</a></h3>
                                    <div class="timeline-body">
                                    <div class="row">
                                            <div class="col-12 col-sm-4">
                                            <label for="exampleInputFile">กำหนดเลขครุภัณฑ์</label>
                                                <div class="form-row">
                                                <div class="col">
                                                    <input type="text" class="form-control" name="equipment_num" value="<?= $query->equipment_num; ?>" readonly>
                                                    <input type="text" class="form-control" name="equipment_id" value="<?= $query->equipment_sub_id; ?>" readonly hidden>
                                                    <input type="text" class="form-control" name="equipment_record_id" value="<?= $equipment_record_id->equipment_record_id; ?>" readonly hidden>
                                                </div>
                                                <div class="col">
                                                    <!-- <input type="text" class="form-control" data-inputmask-mask="[999-999]" name="equipment_sub_num" maxlength="7" required> -->
                                                    <input type="text" class="form-control" value="<?= $query->equipment_sub_num; ?>" readonly name="equipment_sub_num" data-inputmask='"mask":"999-999"' data-mask>
                                                </div>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-5">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">ชื่อครุภัณฑ์</label>
                                                    <input type="text" name="equipment_name" class="form-control" value="<?= $query->equipment_sub_name;?>" readonly>
                                                    <input type="text" name="doc_num" class="form-control" value="<?= $equipment_record_id->equipment_record_num_file_relevant;?>" readonly hidden>
                                                    <input type="text" name="depart_id" class="form-control" value="<?= $department->department_sub_id;?>" readonly hidden>
                                                    <input type="text" name="equipment_record_type" class="form-control" value="<?= $equipment_record_id->equipment_record_type;?>" readonly hidden>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col --><div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">ปีงบประมาณ</label>
                                                     <input type="text" name="fiscal_year" class="form-control" value="<?= $query->equipment_year_id;?>" readonly>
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
                                                    <input type="text" name="" class="form-control" value="<?= $query->equipment_sub_style;?>" readonly>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-5">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">เลขเครื่อง</label>
                                                    <input type="text" name="" class="form-control" value="<?= $query->equipment_sub_serial;?>" readonly>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                             <div class="col-12 col-sm-2">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">หน่วยนับ</label>
                                                    <input type="text" name="" class="form-control" value="<?= $query->equipment_subunit_name;?>" readonly>
                                                    <input type="text" name="equipment_subunit" class="form-control" value="<?= $query->equipment_sub_unit;?>" readonly hidden>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                        </div>
                                        <!-- /.row -->
                                         <div class="row">
                                            <div class="col-12 col-sm-3">
                                            <div class="form-group">
                                                    <label for="exampleInputFile">ยี่ห้อ</label>>
                                                    <input type="text" name="" class="form-control" value="<?= $query->equipment_brand_name;?>" readonly>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">รุ่น</label>
                                                    <input type="text" name="" class="form-control" value="<?= $query->equipment_model_name;?>" readonly>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">สี</label>
                                                    <input type="text" name="" class="form-control" value="<?= $query->equipment_color_name;?>" readonly>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                             <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">ขนาด</label>
                                                    <input type="text" name="" class="form-control" value="<?= $query->equipment_size_name;?>" readonly>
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
                                                    <input type="text" class="form-control" value="<?= $query->equipment_sub_price;?>" name="equipment_sub_price" readonly data-inputmask="'alias': 'numeric', 'digits': 2, 'digitsOptional': false, 'placeholder': '0', 'groupSeparator':','" data-mask>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">วันที่รับเข้า</label>
                                                    <input type="date" name="" class="form-control" value="<?= $query->date_received;?>" readonly>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                             <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">วิธีการได้มา</label>
                                                    <input type="text" name="" class="form-control" value="<?= $query->equipment_origin_name;?>" readonly>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">การจัดชื้อ</label>
                                                    <input type="text" name="" class="form-control" value="<?= $query->equipment_typebuy_name;?>" readonly>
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
                                                    <input type="text" name="" class="form-control" value="<?= $query->equipment_typemoney_name;?>" readonly>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-4">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">ประเภท</label>
                                                    <input type="text" name="" class="form-control" value="<?= $query->equipment_type_name;?>" readonly>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                             <div class="col-12 col-sm-4">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">ประเภทค่าเสื่อม</label>
                                                    <input type="text" name="" class="form-control" value="<?= $query->equipment_sub_risk;?>" readonly>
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
                                                    <input type="text" name="" class="form-control" value="<?= $query->equipment_dealer_name;?>" readonly>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-4">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">ประจำหน่วยงาน (ต้องเป็น - )</label>
                                                    <select type="text" name="equipment_sub_location" class="form-control select2" required style="width: 100%;">
                                                    <option selected="selected" value="1">-</option>
                                                    <?php foreach ($department_sub as $row ) { ?>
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
                                                    <label for="exampleInputFile">อาคาร (ต้องเป็น - )</label>
                                                    <select type="text" name="equipment_sub_building" class="form-control select2" required style="width: 100%;">
                                                    <option selected="selected" value="1">-</option>
                                                    <?php foreach ($building as $row ) { ?>
                                                        <option value="<?php echo $row['building_id'] ?>">
                                                        <?php echo $row['building_name'] ?></option>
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
                                                    <label for="exampleInputFile">ชั้น (ต้องเป็น - )</label>
                                                    <select type="text" name="equipment_sub_floor" class="form-control select2" required style="width: 100%;">
                                                    <option selected="selected" value="1">-</option>
                                                    <?php foreach ($building_floor as $row ) { ?>
                                                        <option value="<?php echo $row['building_floor_id'] ?>">
                                                        <?php echo $row['building_floor_name'] ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-2">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">ห้อง</label>
                                                    <input type="text" name="equipment_sub_room" value="พัสดุกลาง" class="form-control" required>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                             <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">หน่วยงานที่รับโอน (กรณีโอนออก)</label>
                                                    <select type="text" name="equipment_depart_transfer" class="form-control select2" required style="width: 100%;">
                                                    <option selected="selected" value="<?= $equipment_record_id->equipment_record_transfer;?>"><?= $equipment_record_id->equipment_depart_transfer_name;?></option>
                                                    <?php foreach ($equipment_depart_transfer as $row ) { ?>
                                                        <option value="<?php echo $row['equipment_depart_transfer_id'] ?>">
                                                        <?php echo $row['equipment_depart_transfer_name'] ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                             <div class="col-12 col-sm-5">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">หมายเหตุ</label>
                                                    <input type="text" name="equipment_sub_note" value="<?= $query->equipment_sub_note;?>" class="form-control" >
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                        </div>
                                        <!-- /.row -->
                                        <div class="row">
                                            <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">สถานะกรใช้งาน</label>
                                                    <select type="text" name="equipment_sub_status" class="form-control select2" required style="width: 100%;">
                                                    <option selected="selected" value="<?= $query->equipment_sub_status;?>"><?= $query->equipment_status_name;?></option>
                                                    <?php foreach ($equipment_status as $row ) { ?>
                                                        <option value="<?php echo $row['equipment_status_id'] ?>">
                                                        <?php echo $row['equipment_status_name'] ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-2">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">อายุการใช้งาน</label>
                                                    <input type="text" name="" value="<?= $query->equipment_sub_life;?>" class="form-control" readonly>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                             <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">หมดสภาพ</label>
                                                    <input type="date" name="" value="<?= $query->equipment_sub_endlife;?>" class="form-control" readonly>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                        </div>
                                        <!-- /.row -->
                                    </div>
                                    <div class="timeline-footer">
                                        <input type="submit" class="btn btn-primary float-right" value="บันทึก">
                                        <a href="<?php echo site_url('inventory/equipment_sub_for_return/'.$query->equipment_num.'/'.$department->department_sub_id.'/'.$equipment_record_id->equipment_record_id); ?>" class="btn btn-danger">ยกเลิก</a>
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