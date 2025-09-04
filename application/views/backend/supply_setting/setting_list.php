<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>ตั้งค่า พัสดุ</h1>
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

                        <div class="card-body">
                            <table id="example3" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <!-- <th style="width: 10px">#</th> -->
                                        <th>รายการ</th>
                                        <!-- <th>Progress</th> -->
                                        <th style="width: 40px"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>อาคาร</td>
                                        <td><a class="btn btn-md btn-primary" href="<?php echo site_url('supply_setting/building_list'); ?>">จัดการ</a></td>
                                    </tr>
                                    <tr>
                                        <td>ชั้น</td>
                                        <td><a class="btn btn-md btn-primary" href="<?php echo site_url('supply_setting/building_floor_list'); ?>">จัดการ</a></td>
                                    </tr>
                                    <tr>
                                        <td>ปีงบประมาณ</td>
                                        <td><a class="btn btn-md btn-primary" href="<?php echo site_url('supply_setting/fiscal_year_list'); ?>">จัดการ</a></td>
                                    </tr>
                                    <tr>
                                        <td>ขนาด</td>
                                        <td><a class="btn btn-md btn-primary" href="<?php echo site_url('supply_setting/equipment_size_list'); ?>">จัดการ</a></td>
                                    </tr>
                                    <tr>
                                        <td>ยี่ห้อ / แบรนด์</td>
                                        <td><a class="btn btn-md btn-primary" href="<?php echo site_url('supply_setting/equipment_brand_list'); ?>">จัดการ</a></td>
                                    </tr>
                                    <tr>
                                        <td>รุ่น</td>
                                        <td><a class="btn btn-md btn-primary" href="<?php echo site_url('supply_setting/equipment_model_list'); ?>">จัดการ</a></td>
                                    </tr>
                                    <tr>
                                        <td>สี</td>
                                        <td><a class="btn btn-md btn-primary" href="<?php echo site_url('supply_setting/equipment_color_list'); ?>">จัดการ</a></td>
                                    </tr>
                                    <tr>
                                        <td>ผู้จำหน่าย</td>
                                        <td><a class="btn btn-md btn-primary" href="<?php echo site_url('supply_setting/equipment_dealer_list'); ?>">จัดการ</a></td>
                                    </tr>
                                    <tr>
                                        <td>หน่วยนับ / หน่วยบรรจุ</td>
                                        <td><a class="btn btn-md btn-primary" href="<?php echo site_url('supply_setting/equipment_packingunit_list'); ?>">จัดการ</a></td>
                                    </tr>
                                    <tr>
                                        <td>หน่วยย่อย</td>
                                        <td><a class="btn btn-md btn-primary" href="<?php echo site_url('supply_setting/equipment_subunit_list'); ?>">จัดการ</a></td>
                                    </tr>
                                    <tr>
                                        <td>หน่วยงานที่รับโอน</td>
                                        <td><a class="btn btn-md btn-primary" href="<?php echo site_url('supply_setting/equipment_depart_transfer_list'); ?>">จัดการ</a></td>
                                    </tr>
                                    <tr>
                                        <td>หมวดพัสดุ</td>
                                        <td><a class="btn btn-md btn-primary" href="<?php echo site_url('supply_setting/equipment_group_list'); ?>">จัดการ</a></td>
                                    </tr>
                                    <tr>
                                        <td>วิธีการได้มา</td>
                                        <td><a class="btn btn-md btn-primary" href="<?php echo site_url('supply_setting/equipment_origin_list'); ?>">จัดการ</a></td>
                                    </tr>
                                    <tr>
                                        <td>ประเภทครุภัณฑ์</td>
                                        <td><a class="btn btn-md btn-primary" href="<?php echo site_url('supply_setting/equipment_type_list'); ?>">จัดการ</a></td>
                                    </tr>
                                    <tr>
                                        <td>การจัดชื้อ</td>
                                        <td><a class="btn btn-md btn-primary" href="<?php echo site_url('supply_setting/equipment_typebuy_list'); ?>">จัดการ</a></td>
                                    </tr>
                                    <tr>
                                        <td>ประเภทเงิน / งบที่ใช้</td>
                                        <td><a class="btn btn-md btn-primary" href="<?php echo site_url('supply_setting/equipment_typemoney_list'); ?>">จัดการ</a></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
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