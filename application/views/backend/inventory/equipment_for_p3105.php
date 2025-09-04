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
                                            <select type="text" name="fiscal_year" class="form-control select2" style="width: 100%;" required>
                                                <option selected="selected"></option>
                                                <?php foreach ($fiscal_year as $row) { ?>
                                                    <option value="<?php echo $row['fiscal_year_name'] ?>">
                                                        <?php echo $row['fiscal_year_name'] ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                        <!-- <a href="<?php echo site_url('inventory/add_equipment_num'); ?>" class="btn btn-primary btn-md"><i class="fas fa-plus-circle"></i> เพิ่มรายการ</a> -->
                                        <input type="submit" class="btn btn-primary" value="ค้นหา">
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
                                    <tr>
                                        <!-- <td align="center"><?php echo $i;
                                                                $i++; ?></td> -->
                                        <td align="center"></td>
                                        <!-- <td align="center"><?= $rs->equipment_record_date_register; ?></td> -->
                                        <td align="center"></td>
                                        <td align="center"></td>
                                        <td align="center"></td>
                                        <td align="center"></td>
                                        <td align="center"></td>
                                        <td align="center"></td>
                                        <td align="center"></td>
                                    </tr>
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