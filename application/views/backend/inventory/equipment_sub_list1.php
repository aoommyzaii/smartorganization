<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>แก้ไขบัญชี เลขครุภัณฑ์</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <!-- <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Timeline</li> -->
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
                    <form action="<?= site_url('inventory/update_equipment_num'); ?>" method="post" enctype="multipart/form-data">
                        <div class="timeline">
                            <!-- timeline item -->
                            <div>
                                <i class="fas fa-file-invoice bg-yellow"></i>
                                <div class="timeline-item">
                                    <h3 class="timeline-header"><a href="<?php  echo site_url('inventory/add_equipment_sub1/'.$data->equipment_record_id); ?>" class="btn btn-primary btn-md"><i class="fas fa-plus-circle"></i> เพิ่มรายการ</a> 
                                    <a href="<?php  echo site_url('inventory/get_print/'.$data->equipment_record_num); ?>" target="_blank" class="btn btn-primary btn-md"><i class="fas fa-plus-circle"></i> ปริ้น</a></h3>
                                    <div class="timeline-body">
                                        <table id="example1" class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th style="text-align: center; width: 4%;">ลำดับ</th>
                                                    <th style="text-align: center; width: 15%;">เลขครุภัณฑ์</th>
                                                    <th style="text-align: center; width: 15%;">ชื่อครุภัณฑ์</th>
                                                    <th style="text-align: center; width: 15%;">หน่วยงาน/แผนก</th>
                                                    <th style="text-align: center; width: 10%">เลขที่หนังสือที่เกี่ยวข้อง</th>
                                                    <!-- <th style="text-align: center; width: 5%;">การจัดชื้อ</th> -->
                                                    <th style="text-align: center; width: 5%;">สถานะการใช้งาน</th>
                                                    <th style="text-align: center; width: 5%;">จัดการ</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $i = 1;
                                                foreach ($query as $rs) { ?>
                                                    <tr>
                                                        <td align="center"><?php echo $i;$i++; ?></td>
                                                        <td align="center"><?= $rs->equipment_full_num; ?></td>
                                                        <td><?= $rs->equipment_sub_name; ?></td>
                                                        <td><?= $rs->department_sub_name; ?></td>
                                                        <td><?= $rs->equipment_num_relevant; ?></td>
                                                        <!-- <td><?= $rs->equipment_typebuy_name; ?></td> -->
                                                        <!-- <td><?= $rs->equipment_status_name; ?></td> -->
                                                        <?php if ($rs->equipment_sub_status == '0')   { ?>
                                                        <td align="center">ว่าง</td>
                                                        <?php } else { ?>
                                                        <td align="center"><?= $rs->equipment_status_name; ?></td>
                                                        <?php } ?>
                                                        <td align="center">
                                                            <button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                                จัดการ
                                                            </button>
                                                            <div class="dropdown-menu">
                                                                <a class="dropdown-item" href="<?php echo site_url('inventory/edit_equipment_sub/' . $rs->equipment_sub_id); ?>">แก้ไข</a>
                                                                <a class="dropdown-item" href="<?php echo site_url('inventory/withdraw_equipment_sub/' .$rs->equipment_sub_id); ?>">เบิก</a>
                                                            </div>
                                                            <!-- /btn-group -->
                                                        </td>
                                                    </tr>
                                                <?php  } ?>
                                            </tbody>


                                        </table>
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
<script>
    let equipment_imag = document.getElementById("equipment-imag");
    let inputFile = document.getElementById("input-File");

    inputFile.onchange = function() {
        equipment_imag.src = URL.createObjectURL(inputFile.files[0]);
    }
</script>