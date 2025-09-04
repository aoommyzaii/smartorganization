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
                            <form action="<?= site_url('inventory_p3105/p3105_year'); ?>" method="post" class="form-horizontal">
                                <div class="card-body">
                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">ปีงบประมาณ</label>
                                        <div class="col-sm-3">
                                            <select type="text" name="fiscal_year" class="form-control select2" style="width: 100%;">
                                                <option selected="selected" value="<?= $year; ?>"><?= $year; ?></option>
                                                <?php foreach ($fiscal_year as $row) { ?>
                                                    <option value="<?php echo $row['fiscal_year_name'] ?>">
                                                        <?php echo $row['fiscal_year_name'] ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                        <!-- <a href="<?php echo site_url('inventory/add_equipment_num'); ?>" class="btn btn-primary btn-md"><i class="fas fa-plus-circle"></i> เพิ่มรายการ</a> -->
                                        <input type="submit" class="btn btn-primary" value="ค้นหา">

                                        <label class="col-sm-1"></label>
                                        <a href="<?php echo site_url('inventory/get_print_p3105/' . $year); ?>" target="_blank" class="btn btn-primary btn-md"><i class="fas fa-plus-circle"></i> ปริ้น</a>
                                        <!-- <input type="submit" class="btn btn-primary" value="ค้าหา"> -->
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

                                            <!-- <td align="center">(<?php echo $i;
                                                                        $i++; ?>)<br><?= $rs->equipment_record_id . "-" . $rs->last_two_characters_year; ?></td> -->
                                            <td align="center"><?= $rs->equipment_record_id . "-" . $rs->last_two_characters_year; ?></td>
                                            <!-- <td align="center"><?= $rs->equipment_record_date_register; ?></td> -->
                                            <?php if ($rs->status_withdraw == '1') { ?>
                                                <td align="center " style="background-color:#ff9999"><?= $rs->equipment_record_type_name; ?></td>
                                            <?php } elseif ($rs->status_withdraw == '2') { ?>
                                                <td align="center " style="background-color:#ffff99"><?= $rs->equipment_record_type_name; ?></td>
                                            <?php } elseif ($rs->status_withdraw == '3') { ?>
                                                <td align="center " style="background-color:#80ff80"><?= $rs->equipment_record_type_name; ?></td>
                                            <?php } elseif ($rs->status_withdraw == null) { ?>
                                            <?php } ?>

                                            <?php if ($rs->status_receive == '1') { ?>
                                                <td align="center " style="background-color:#ff9999"><?= $rs->equipment_record_type_name; ?></td>
                                            <?php } elseif ($rs->status_receive == '2') { ?>
                                                <td align="center " style="background-color:#ffff99"><?= $rs->equipment_record_type_name; ?></td>
                                            <?php } elseif ($rs->status_receive == '3') { ?>
                                                <td align="center " style="background-color:#80ff80"><?= $rs->equipment_record_type_name; ?></td>
                                            <?php } elseif ($rs->status_receive == null) { ?>
                                            <?php } ?>

                                            <?php if ($rs->status_return == '1') { ?>
                                                <td align="center " style="background-color:#ff9999"><?= $rs->equipment_record_type_name; ?></td>
                                            <?php } elseif ($rs->status_return == '2') { ?>
                                                <td align="center " style="background-color:#ffff99"><?= $rs->equipment_record_type_name; ?></td>
                                            <?php } elseif ($rs->status_return == '3') { ?>
                                                <td align="center " style="background-color:#80ff80"><?= $rs->equipment_record_type_name; ?></td>
                                            <?php } elseif ($rs->status_return == null) { ?>
                                            <?php } ?>

                                            <?php if ($rs->status_transfer == '1') { ?>
                                                <td align="center " style="background-color:#ff9999"><?= $rs->equipment_record_type_name; ?></td>
                                            <?php } elseif ($rs->status_transfer == '2') { ?>
                                                <td align="center " style="background-color:#ffff99"><?= $rs->equipment_record_type_name; ?></td>
                                            <?php } elseif ($rs->status_transfer == '3') { ?>
                                                <td align="center " style="background-color:#80ff80"><?= $rs->equipment_record_type_name; ?></td>
                                            <?php } elseif ($rs->status_transfer == null) { ?>
                                            <?php } ?>

                                            <!-- <td align="center"><?= $rs->equipment_record_type_name; ?></td> -->
                                            <?php if ($rs->equipment_record_type == '3' or $rs->equipment_record_type == '7' or $rs->equipment_record_type == '8') { ?>
                                                <td align="center"><?= $rs->department_sub_name; ?></td>
                                            <?php } elseif ($rs->equipment_record_type == '9') { ?>
                                                <td align="center"><?= $rs->equipment_depart_transfer_name; ?></td>
                                            <?php } else { ?>
                                                <td align="center"><?= $rs->equipment_dealer_name; ?></td>
                                            <?php } ?>
                                            <td align="center"><?= $rs->equipment_record_name; ?></td>
                                            <td align="center"><?= $rs->equipment_record_num; ?></td>
                                            <td align="center"><?= $rs->equipment_record_date_register; ?></td>
                                            <td align="center"><?= $rs->equipment_record_num_file_relevant; ?></td>
                                            <td align="center">
                                                <button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                    จัดการ
                                                </button>
                                                <div class="dropdown-menu">
                                                    <?php if ($rs->status_receive == '1') { ?>
                                                        <a class="dropdown-item" href="<?php echo site_url('inventory_p3105/edit_receive_step1/' . $rs->equipment_record_id); ?>">แก้ไข</a>
                                                        <a class="dropdown-item" href="<?php echo site_url('inventory_p3105/p3105_receive_step2/' . $rs->equipment_record_id); ?>" target="">รับเข้าขั้นตอนที่ 2</a>
                                                        <!-- <a class="dropdown-item" href="<?php echo site_url('inventory_p3105/get_print_withdraw/' . $rs->equipment_record_id); ?>" target="_blank">ปริ้น</a> -->
                                                    <?php } ?>
                                                    <?php if ($rs->status_receive == '2') { ?>
                                                        <a class="dropdown-item" href="<?php echo site_url('inventory_p3105/p3105_receive_step3/' . $rs->equipment_record_id); ?>" target="">รับเข้าขั้นตอนที่ 3</a>
                                                        <!-- <a class="dropdown-item" href="<?php echo site_url('inventory_p3105/get_print_withdraw/' . $rs->equipment_record_id); ?>" target="_blank">ปริ้น</a> -->
                                                    <?php } ?>
                                                    <?php if ($rs->status_receive == '3') { ?>
                                                        <a class="dropdown-item" href="<?php echo site_url('inventory_p3105/withdraw_list/' . $rs->equipment_record_id); ?>" target="_blank">รายการที่รับเข้า</a>
                                                        <!-- <a class="dropdown-item" href="<?php echo site_url('inventory_p3105/get_print_withdraw/' . $rs->equipment_record_id); ?>" target="_blank">ปริ้น</a> -->
                                                    <?php } ?>
                                                    <?php if ($rs->status_withdraw == '1') { ?>
                                                        <a class="dropdown-item" href="<?php echo site_url('inventory_p3105/edit_withdraw_step1/' . $rs->equipment_record_id); ?>">แก้ไข</a>
                                                        <a class="dropdown-item" href="<?php echo site_url('inventory_p3105/p3105_withdraw_step2/' . $rs->equipment_record_id); ?>" target="">เบิกขั้นตอนที่ 2</a>
                                                        <!-- <a class="dropdown-item" href="<?php echo site_url('inventory_p3105/get_print_withdraw/' . $rs->equipment_record_id); ?>" target="_blank">ปริ้น</a> -->
                                                    <?php } ?>
                                                    <?php if ($rs->status_withdraw == '2') { ?>
                                                        <a class="dropdown-item" href="<?php echo site_url('inventory_p3105/p3105_withdraw_step3/' . $rs->equipment_record_id); ?>" target="">เบิกขั้นตอนที่ 3</a>
                                                        <!-- <a class="dropdown-item" href="<?php echo site_url('inventory_p3105/get_print_withdraw/' . $rs->equipment_record_id); ?>" target="_blank">ปริ้น</a> -->
                                                    <?php } ?>
                                                    <?php if ($rs->status_withdraw == '3') { ?>
                                                        <a class="dropdown-item" href="<?php echo site_url('inventory_p3105/withdraw_list/' . $rs->equipment_record_id); ?>" target="">รายการที่เบิก</a>
                                                        <a class="dropdown-item" href="<?php echo site_url('inventory_p3105/get_print_withdraw/' . $rs->equipment_record_id); ?>" target="_blank">ปริ้น</a>
                                                    <?php } ?>
                                                    <?php if ($rs->status_return == '1') { ?>
                                                        <a class="dropdown-item" href="<?php echo site_url('inventory_p3105/edit_return_step1/' . $rs->equipment_record_id); ?>">แก้ไข</a>
                                                        <a class="dropdown-item" href="<?php echo site_url('inventory_p3105/return_equipment_step2/' . $rs->equipment_record_id); ?>" target="">ส่งคืนขั้นตอนที่ 2</a>
                                                        <!-- <a class="dropdown-item" href="<?php echo site_url('inventory_p3105/get_print_withdraw/' . $rs->equipment_record_id); ?>" target="_blank">ปริ้น</a> -->
                                                    <?php } ?>
                                                    <?php if ($rs->status_return == '2') { ?>
                                                        <a class="dropdown-item" href="<?php echo site_url('inventory_p3105/return_equipment_step3/' . $rs->equipment_record_id); ?>" target="">ส่งคืนขั้นตอนที่ 3</a>
                                                        <!-- <a class="dropdown-item" href="<?php echo site_url('inventory_p3105/get_print_withdraw/' . $rs->equipment_record_id); ?>" target="_blank">ปริ้น</a> -->
                                                    <?php } ?>
                                                    <?php if ($rs->status_return == '3') { ?>
                                                        <a class="dropdown-item" href="<?php echo site_url('inventory_p3105/withdraw_list/' . $rs->equipment_record_id); ?>" target="_blank">รายการที่ส่งคืน</a>
                                                        <a class="dropdown-item" href="<?php echo site_url('inventory_p3105/get_print_return/' . $rs->equipment_record_id); ?>" target="_blank">ปริ้น</a>
                                                    <?php } ?>
                                                    <?php if ($rs->status_transfer == '1') { ?>
                                                        <a class="dropdown-item" href="<?php echo site_url('inventory_p3105/edit_transfer_step1/' . $rs->equipment_record_id); ?>">แก้ไข</a>
                                                        <a class="dropdown-item" href="<?php echo site_url('inventory_p3105/transfer_equipment_step2/' . $rs->equipment_record_id); ?>" target="">โอนออกขั้นตอนที่ 2</a>
                                                        <!-- <a class="dropdown-item" href="<?php echo site_url('inventory_p3105/get_print_withdraw/' . $rs->equipment_record_id); ?>" target="_blank">ปริ้น</a> -->
                                                    <?php } ?>
                                                    <?php if ($rs->status_transfer == '2') { ?>
                                                        <a class="dropdown-item" href="<?php echo site_url('inventory_p3105/transfer_equipment_step3/' . $rs->equipment_record_id); ?>" target="">โอนออกขั้นตอนที่ 3</a>
                                                        <!-- <a class="dropdown-item" href="<?php echo site_url('inventory_p3105/get_print_withdraw/' . $rs->equipment_record_id); ?>" target="_blank">ปริ้น</a> -->
                                                    <?php } ?>
                                                    <?php if ($rs->status_transfer == '3') { ?>
                                                        <a class="dropdown-item" href="<?php echo site_url('inventory_p3105/withdraw_list/' . $rs->equipment_record_id); ?>" target="_blank">รายการที่โอนออก</a>
                                                        <!-- <a class="dropdown-item" href="<?php echo site_url('inventory_p3105/get_print_return/' . $rs->equipment_record_id); ?>" target="_blank">ปริ้น</a> -->
                                                    <?php } ?>
                                                </div>
                                                <!-- /btn-group -->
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