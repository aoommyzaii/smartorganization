<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>เพิ่ม ประวัติการซ่อมบำรุง</h1>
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

            <!-- Timelime example  -->
            <div class="row">
                <div class="col-md-12">
                    <!-- The time line -->
                    <form action="<?= site_url('inventory/save_equipment_hist'); ?>" method="post" enctype="multipart/form-data">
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
                                    <h3 class="timeline-header"><a>ข้อมูล การซ่อมบำรุง</a></h3>
                                    <div class="timeline-body">
                                        <div class="row">
                                            <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">หมายเลขครุภัณฑ์</label>
                                                    <!-- <input type="text" name="equipment_num" class="form-control" maxlength="13" required> -->
                                                    <input type="text" value="<?=$query->equipment_full_num;?>" name="equipment_full_num" class="form-control" readonly>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-4">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">ชื่อ ครุภัณฑ์</label>
                                                    <input type="text" value="<?=$query->equipment_sub_name;?>" name="equipment_sub_name" class="form-control" readonly>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-5">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">ลักษณะ</label>
                                                    <textarea type="text"  name="equipment_sub_style" class="form-control" readonly><?=$query->equipment_sub_style;?></textarea>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                        </div>
                                        <!-- /.row -->
                                         <div class="row">
                                            <div class="col-12 col-sm-2">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">ปีงบประมาณ</label>
                                                    <select type="text" name="addmore[0][fiscal_year]" class="form-control select2" required style="width: 100%;">
                                                        <option selected="selected" value=""></option>
                                                        <?php foreach ($fiscal_year as $row) { ?>
                                                            <option value="<?php echo $row['fiscal_year_name'] ?>">
                                                                <?php echo $row['fiscal_year_name'] ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-5">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">ผู้ให้บริการ</label>
                                                    <!-- <input type="text" name="equipment_num" class="form-control" maxlength="13" required> -->
                                                    <input type="text" name="addmore[0][source]" class="form-control" required>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-5">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">หลักฐาน</label>
                                                    <input type="text" name="addmore[0][evidence]" class="form-control" required>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                        </div>
                                        <!-- /.row -->
                                        <div class="row">
                                            <div class="col-12 col-sm-4">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">วันที่รับบริการ</label>
                                                    <input type="date" name="addmore[0][datetime_add]" class="form-control" required>
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-4">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">ไฟล์เอกสารที่เกี่ยวข้อง</label>
                                                    <div class="custom-file">
                                                        <input type="file" class="custom-file-input" name="addmore[0][file]" id="input-File" accept="image/*">
                                                        <label class="custom-file-label" for="exampleInputFile">Choose file</label>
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
                                                            <th style="text-align: center; width: 50%;">รายการ</th>
                                                            <th style="text-align: center; width: 10%;">จำนวน</th>
                                                            <th style="text-align: center; width: 15%;">หน่วยเรียก</th>
                                                            <th style="text-align: center; width: 15%;">ราคารวม</th>
                                                            <th style="text-align: center; width: 10%;"></th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>  
                                                        <!-- <tr>
                                                            <td hidden><input type="text" name="addmore[0][repair_code]" id="repair_code" value=""/></td>
                                                            <td hidden><input type="text" name="addmore[0][date_time]" id="date_time" value="" /></td>
                                                            <td><input type="text" name="addmore[0][item_name]" id="item_name" placeholder="" class="form-control name_list"  /></td>

                                                            <td><input type='number' name='addmore[0][qty]' index="0" placeholder="" class="form-control name_list qty" /></td>
                                                            <td><input type='number' name='addmore[0][price]' index="0" placeholder="" class="form-control name_list price" /></td>
                                                            <td><input type='number' name='addmore[0][total]' index="0" placeholder="" class="form-control name_list total" /></td>  
                                                            <td><button type="button" name="add" id="add" class="btn btn-success">+ เพิ่ม</button></td>  
                                                        </tr>  -->
                                                        
                                                        <tr class="form-group">
                                                            <td hidden><input type="text" value="<?=$userdata->id_person;?>" class="form-control" name="addmore[0][id_person_add]" id="id_person_add" readonly></td>
                                                            <td hidden><input type="text" value="<?=$query->equipment_full_num;?>" class="form-control" name="addmore[0][equipment_full_num]" id="equipment_full_num" readonly></td>
                                                            <td><textarea type="text" class="form-control autocomplete-input" name="addmore[0][item_name]" id="item_name" placeholder="รายการสุดท้ายต้องเป็น รวม เท่านั้น" required></textarea></td>
                                                            <td><input type="text" class="form-control" name="addmore[0][amount]" id="amount" ></td>
                                                            <td><input type="text" class="form-control" name="addmore[0][unit]" id="unit" placeholder="ชุด/ขวด/แกลลอน"></td>
                                                            <td><input type="text" class="form-control" name="addmore[0][sum_price]" id="sum_price" min="0" step="0.01" value="0.00" required ></td>
                                                            <td><a class="btn btn-success" id="add">+ รายการ</a></td>
                                                        </tr>

                                                    </tbody>  
                                                </table>
                                            </div>
                                        </div>
                                        <!-- /.row -->
                                    </div>
                                    <div class="timeline-footer">
                                        <a href="<?php echo site_url('inventory/equipment_sub_list'); ?>" class="btn btn-danger">ยกเลิก</a>
                                        <input type="submit" class="btn btn-primary float-right" value="บันทึก">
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
<script type="text/javascript">
    $(document).ready(function(){
      var i=1;  


      $('#add').click(function(){  
           
           $('#dynamic_field').append('<tr id="row'+i+'" class="dynamic-added"><td hidden><input type="text" value="<?=$userdata->id_person;?>" class="form-control" name="addmore['+i+'][id_person_add]" id="id_person_add" readonly></td> <td hidden><input type="text" value="<?=$query->equipment_full_num;?>" class="form-control" name="addmore['+i+'][equipment_full_num]" id="equipment_full_num" readonly></td>  <td><textarea type="text" class="form-control autocomplete-input" name="addmore['+i+'][item_name]" id="item_name" placeholder="รายการสุดท้ายต้องเป็น รวม เท่านั้น" required></textarea></td>  <td><input type="text" class="form-control" name="addmore['+i+'][amount]" id="amount" ></td>  <td><input type="text" class="form-control" name="addmore['+i+'][unit]" id="unit" placeholder="ชุด/ขวด/แกลลอน"></td>   <td><input type="text" class="form-control" name="addmore['+i+'][sum_price]" id="sum_price" min="0" step="0.01" value="0.00" required ></td>  <td><button type="button" name="remove" id="'+i+'" class="btn btn-danger btn_remove">- ลบ</button></td>      </tr>');  i++;  
      });


      $(document).on('click', '.btn_remove', function(){  
           var button_id = $(this).attr("id");   
           $('#row'+button_id+'').remove();  
      });
    });  
</script>
