<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>บุคลากร</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">บุคลากร</li>
                        <li class="breadcrumb-item"></li>
                        <!-- <li class="breadcrumb-item"><a href="<?php echo base_url() ?>inventory_p3105/p3105_list">รายการ พ.3105</a></li> -->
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

                        <div class="card-body">
                            <h3><a href="<?php echo site_url('person/add_person'); ?>" class="btn btn-primary btn-md"><i class="fas fa-plus-circle"></i> บุคลากร</a></h3>
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th style="text-align: center;">ลำดับ</th>
                                        <th style="text-align: center;">ชื่อ - สกุล</th>
                                        <th style="text-align: center;">หน่วยงาน/แผนก</th>
                                        <th style="text-align: center;">สถานะ</th>
                                        <th style="text-align: center;">จัดการ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i = 1;
                                    foreach ($query as $rs) { ?>
                                        <tr>
                                            <td><?php echo $i++; ?></td>
                                            <td><?= $rs->person_prefix_name . $rs->person_name . ' ' . $rs->person_lastname; ?></td>
                                            <td><?= $rs->department_sub_name; ?></td>
                                            <?php if ($rs->status == 1) { ?>
                                                <td><span class="badge bg-danger">ปิดการใช้งาน</span></td>
                                            <?php } else { ?>
                                                <td><span class="badge bg-success">เปิดการใช้งาน</span></td>
                                            <?php } ?>
                                            <td align="center"><button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown">จัดการ</button>
                                                <div class="dropdown-menu">
                                                    <a class="dropdown-item" href="<?php echo site_url('person/edit_profile/' . $rs->id_person); ?>">แก้ไข</a>
                                                </div>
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