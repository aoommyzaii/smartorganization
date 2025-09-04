<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>ลงะเบียนส่งคืน ขั้นตอนที่ 3</h1>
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
                    <form action="<?= site_url('inventory_p3105/save_return_step3'); ?>" method="post" enctype="multipart/form-data">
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
                                    <h3 class="timeline-header"><a>ข้อมูล เอกสาร</a></h3>
                                    <div class="timeline-body">
                                        <div class="row">
                                            <div class="col-12 col-sm-2">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">ปีงบประมาณ</label>
                                                    <input type="text" name="fiscal_year" class="form-control" readonly value="<?= $query->equipment_record_year; ?>">
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-2">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">เลขที่เอกสารจากหน่วยงาน</label>
                                                    <input type="text" name="" class="form-control" readonly value="<?= $query->equipment_record_num_file_relevant; ?>">
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-4">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">หน่วยงานที่ขอเบิก</label>
                                                    <input type="text" name="" class="form-control" readonly value="<?= $query->department_sub_name; ?>">
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-4">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">เบิกจากหน่วยงาน (ต้องเป็นพัสดุกลาง)</label>
                                                    <input type="text" name="" class="form-control" readonly value="<?= $query->department_center; ?>">
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                        </div>
                                        <!-- /.row -->
                                        <div class="row">
                                            <div class="col-12 col-sm-4">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">ประเภทเงิน</label>
                                                    <input type="text" name="" class="form-control" readonly value="<?= $query->equipment_typemoney_name; ?>">
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-4">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">ไฟล์เอกสารที่เกี่ยวข้อง</label>
                                                    <div class="input-group">
                                                        <div>
                                                            <?php if ($query->equipment_record_file_relevant == null) { ?>
                                                                <span class="badge bg-dark">ไม่ได้แนบ</span>
                                                            <?php } else { ?>
                                                                <a class="btn btn-info" href="<?php echo site_url('asset/uploads/file_return/' . $query->equipment_record_file_relevant); ?>" target="_blank"><i class="fas fa-file-pdf"> +</i></a>
                                                            <?php } ?>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                        </div>
                                        <!-- /.row -->
                                        <div class="row">
                                            <div class="col-12">
                                                <table class="table table-bordered" id="dynamic_field">
                                                    <thead>
                                                        <tr>
                                                            <th style="text-align: center; width: 15%;">เลขพัสดุ</th>
                                                            <th style="text-align: center; width: 35%;">รายการ</th>
                                                            <th style="text-align: center; width: 10%;">จำนวน</th>
                                                            <th style="text-align: center; width: 15%;">ราคา</th>
                                                            <th style="text-align: center; width: 15%;">รวม</th>
                                                            <th style="text-align: center; width: 10%;"></th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php $i = 1;
                                                        foreach ($print as $rs) { ?>
                                                            <tr class="form-group">
                                                                <td hidden><input type="text" class="form-control" name="equipment_record_id" value="<?= $rs->equipment_record_id; ?>" readonly></td>
                                                                <td hidden><input type="text" class="form-control" name="" value="<?= $rs->equipment_record_num_file_relevant; ?>" readonly></td>
                                                                <td hidden><input type="text" class="form-control" name="" value="<?= $rs->equipment_record_year; ?>" readonly></td>
                                                                <td><input type="text" class="form-control" name="" value="<?= $rs->equipment_num; ?>" readonly></td>
                                                                <td><input type="text" class="form-control" name="" value="<?= $rs->equipment_name; ?>" readonly></td>
                                                                <td hidden><input type="text" class="form-control" name="" value="<?= $rs->equipsubunitment_record_year; ?>" readonly></td>
                                                                <td><input type="number" class="form-control" name="" value="<?= $rs->amount; ?>" readonly></td>
                                                                <td><input type="text" class="form-control" name="" value="<?= number_format($rs->price); ?>" readonly></td>
                                                                <td><input type="text" class="form-control" name="" value="<?= number_format($rs->sum_price); ?>" readonly></td>
                                                                <td hidden><input type="text" class="form-control" name="" value="<?= $rs->id_equipment; ?>" readonly></td>
                                                                <td align="center">
                                                                    <button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                                        จัดการ
                                                                    </button>
                                                                    <div class="dropdown-menu">
                                                                        <?php if ($query->status_withdraw == '2') { ?>
                                                                            <a class="dropdown-item" href="<?php echo site_url('inventory/equipment_sub_for_withdraw/' . $rs->equipment_num . '/' . $query->equipment_record_department_sub . '/' . $rs->equipment_record_id); ?>" target="_blank">+ ครุภัณฑ์ย่อย</a>
                                                                            <a class="dropdown-item" href="<?php echo site_url('inventory_p3105/p3105_withdraw_step3/' . $rs->equipment_record_id); ?>" target="_blank">ครุภัณฑ์ย่อย</a>
                                                                        <?php } ?>
                                                                        <?php if ($query->status_withdraw == '3') { ?>
                                                                            <a class="dropdown-item" href="<?php echo site_url('inventory_p3105/p3105_withdraw_step3/' . $rs->equipment_record_id); ?>" target="_blank">ครุภัณฑ์ย่อย</a>
                                                                        <?php } ?>

                                                                        <?php if ($query->status_return == '2') { ?>
                                                                            <a class="dropdown-item" href="<?php echo site_url('inventory/equipment_sub_for_return/' . $rs->equipment_num . '/' . $query->equipment_record_department_sub . '/' . $rs->equipment_record_id); ?>" target="">เลือกครุภัณฑ์เพื่อส่งคืน</a>
                                                                            <!-- <a class="dropdown-item" href="<?php echo site_url('inventory_p3105/p3105_withdraw_step3/' . $rs->equipment_record_id); ?>" target="_blank">ครุภัณฑ์ย่อย</a> -->
                                                                        <?php } ?>
                                                                        <?php if ($query->status_return == '3') { ?>
                                                                            <a class="dropdown-item" href="<?php echo site_url('inventory_p3105/p3105_withdraw_step3/' . $rs->equipment_record_id); ?>" target="_blank">ครุภัณฑ์ย่อย</a>
                                                                        <?php } ?>
                                                                    </div>
                                                                    <!-- /btn-group -->
                                                                </td>
                                                            </tr>
                                                        <?php  } ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <!-- /.row -->
                                    </div>

                                </div>
                            </div>
                            <div>
                                <i class="fas fa-file-invoice bg-yellow"></i>
                                <div class="timeline-item">
                                    <h3 class="timeline-header"><a>ข้อมูล รายการย่อยที่คืน</a></h3>
                                    <div class="timeline-body">
                                        <div class="row">
                                            <div class="col-12">
                                                <table id="example1" class="table table-bordered table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th style="text-align: center; width: 15%;">เลขพัสดุ</th>
                                                            <th style="text-align: center; width: 35%;">รายการ</th>
                                                            <th style="text-align: center; width: 10%;">จำนวน</th>
                                                            <th style="text-align: center; width: 15%;">ราคา</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php $i = 1;
                                                        foreach ($withdraw_list as $wl) { ?>
                                                            <tr class="form-group">
                                                                <td><?= $wl->equipment_num; ?></td>
                                                                <td><?= $wl->equipment_name; ?></td>
                                                                <td><?= $wl->amount; ?></td>
                                                                <td><?= $wl->price; ?></td>
                                                                <!-- <td><?= number_format($rs->price); ?></td> -->
                                                            </tr>
                                                        <?php  } ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <!-- /.row -->
                                    </div>
                                    <div class="timeline-footer">
                                        <!-- <input type="submit" class="btn btn-primary float-right" value="บันทึก"> -->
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