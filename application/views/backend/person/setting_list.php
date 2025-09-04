<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>ตั้งค่า บุคลากร</h1>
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

                        <div class="card-body p-0">
                            <table class="table table-striped">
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
                                        <td>คำนำหน้า</td>
                                        <td><a class="btn btn-md btn-primary" href="<?php echo site_url('person/prefix_list'); ?>">จัดการ</a></td>
                                    </tr>
                                    <tr>
                                        <td>เพศ</td>
                                        <td><a class="btn btn-md btn-primary" href="<?php echo site_url('person/sex_list'); ?>">จัดการ</a></td>
                                    </tr>
                                    <tr>
                                        <td>ตำแหน่ง</td>
                                        <td><a class="btn btn-md btn-primary" href="<?php echo site_url('person/position_list'); ?>">จัดการ</a></td>
                                    </tr>
                                    <tr>
                                        <td>หน่วยงาน / แผนก</td>
                                        <td><a class="btn btn-md btn-primary" href="<?php echo site_url('person/department_sub_list'); ?>">จัดการ</a></td>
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