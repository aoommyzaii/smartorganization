<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>ลงะเบียนรับเข้า ขั้นตอนที่ 2</h1>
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
                    <form action="<?= site_url('inventory_p3105/save_receive_step2'); ?>" method="post" enctype="multipart/form-data">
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
                                                    <input type="text" name="" class="form-control" readonly value="<?= $query->equipment_record_year; ?>">
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-2">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">เลขที่เอกสารที่เกี่ยวข้อง</label>
                                                    <input type="text" name="" class="form-control" readonly value="<?= $query->equipment_record_num_file_relevant; ?>">
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-4">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">ผู้จำหน่าย</label>
                                                    <input type="text" name="" class="form-control" readonly value="<?= $query->equipment_dealer_name; ?>">
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col -->
                                            <div class="col-12 col-sm-4">
                                                <div class="form-group">
                                                    <label for="exampleInputFile">ประเภทเอกสาร</label>
                                                    <input type="text" name="" class="form-control" readonly value="<?= $query->equipment_record_type_name; ?>">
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
                                                    <label for="exampleInputFile">การจัดชื้อ</label>
                                                    <input type="text" name="" class="form-control" readonly value="<?= $query->equipment_typebuy_name; ?>">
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
                                                                <a class="btn btn-info" href="<?php echo site_url('asset/uploads/file_receive/' . $query->equipment_record_file_relevant); ?>" target="_blank"><i class="fas fa-file-pdf"> +</i></a>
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
                                                    <tbody id="dynamic-inputs-container">
                                                        <tr class="form-group">
                                                            <td hidden><input type="text" class="form-control" name="addmore[0][equipment_record_id]" value="<?= $query->equipment_record_id; ?>" readonly></td>
                                                            <td hidden><input type="text" class="form-control" name="addmore[0][equipment_record_num_file_relevant]" value="<?= $query->equipment_record_num_file_relevant; ?>" readonly></td>
                                                            <td hidden><input type="text" class="form-control" name="addmore[0][equipment_record_year]" value="<?= $query->equipment_record_year; ?>" readonly></td>
                                                            <td><input type="text" class="form-control autocomplete-input" name="addmore[0][equipment_num]" id="autocomplete_name_0" 
                                                            data-target-id="autocomplete_id_0" data-target-code="autocomplete_code_0" data-target-subunit="autocomplete_subunit_0" maxlength="13"></td>
                                                            <td><input type="text" class="form-control" name="addmore[0][equipment_name]" id="autocomplete_code_0" readonly></td>
                                                            <td hidden><input type="text" class="form-control" name="addmore[0][subunit]" id="autocomplete_subunit_0" readonly></td>
                                                            <td><input type="number" class="form-control input1" id="input1_0" data-row-id="0" name="addmore[0][amount]"></td>
                                                            <td><input type="text" class="form-control input2 formatted-number" id="input2_0" data-row-id="0" name="addmore[0][price]"></td>
                                                            <td><input type="text" class="form-control result formatted-number" id="result_0" name="addmore[0][sum_price]" readonly></td>
                                                            <td hidden><input type="text" class="form-control" name="addmore[0][id_equipment]" id="autocomplete_id_0" readonly></td>
                                                            <td hidden><input type="text" class="form-control" name="addmore[0][id_equipment]" id="autocomplete_id_0" readonly></td>
                                                            <td><a class="btn btn-success" id="addMoreFieldsBtn">+ รายการ</a></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <!-- /.row -->
                                    </div>
                                    <div class="timeline-footer">
                                        <input type="submit" class="btn btn-primary float-right" value="บันทึก">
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
<script>
    $(document).ready(function() {
        let fieldCounter = 1;

        function formatNumber(number) {
            return parseFloat(number).toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        function calculateResult(rowId) {
                const input1 = parseFloat($(`#input1_${rowId}`).val()) || 0;
                const input2Raw = $(`#input2_${rowId}`).val().replace(/,/g, '');
                const input2 = parseFloat(input2Raw) || 0;
                // $(`#result_${rowId}`).val(input1 * input2);
                $(`#result_${rowId}`).val(formatNumber(input1 * input2));

            }

        function initializeAutocomplete(nameInput) {
            $(nameInput).autocomplete({
                source: "<?php echo base_url('autocomplete/get_suggestions_two_fields'); ?>",
                minLength: 1,
                select: function(event, ui) {
                    const idInputId = $(this).data('target-id');
                    const codeInputId = $(this).data('target-code');
                    const subunitInputId = $(this).data('target-subunit');
                    $('#' + idInputId).val(ui.item.id);
                    $('#' + codeInputId).val(ui.item.code);
                    $('#' + subunitInputId).val(ui.item.subunit);
                        console.log("Selected: " + ui.item.label + " (ID: " + ui.item.id + ")");
                    }
            }).autocomplete("instance")._renderItem = function(ul, item) {
                return $("<li>")
                    .append(`<div class="autocomplete-suggestion"><span class="autocomplete-name">${item.label} </span><span class="autocomplete-name"> ${item.code}</span></div>`)
                    .appendTo(ul);
            };
        }
        $('#dynamic-inputs-container').on('focus', '.formatted-number', function() {
            const rawValue = parseFloat($(this).val().replace(/,/g, ''));
            if (!isNaN(rawValue)) {
                $(this).val(rawValue);
            }
        }).on('blur', '.formatted-number', function() {
            const rawValue = parseFloat($(this).val());
            if (!isNaN(rawValue)) {
                $(this).val(formatNumber(rawValue));
            } else if ($(this).val() !== '') {
                $(this).val('0.00');
            }
            const rowId = $(this).data('row-id');
                if ($(this).hasClass('input2')) {
                    calculateResult(rowId);
                }
            });

        $('#dynamic-inputs-container').on('input', '.input1, .input2', function() {
            const rowId = $(this).data('row-id');
            calculateResult(rowId);
        });

        // Initialize autocomplete on the initial input field
        initializeAutocomplete('#autocomplete_name_0');

        $('#addMoreFieldsBtn').on('click', function() {
            const newRowId = fieldCounter;

            const newFieldGroup = `
                    <tr class="form-group" for="autocomplete_name_${fieldCounter}>

                        <td hidden><input value=""></td>
                        <td hidden><input type="text" class="form-control" name="addmore[${fieldCounter}][equipment_record_id]" value="<?= $query->equipment_record_id; ?>" readonly></td>
                        <td hidden><input type="text" class="form-control" name="addmore[${fieldCounter}][equipment_record_num_file_relevant]" value="<?= $query->equipment_record_num_file_relevant; ?>" readonly></td>
                        <td hidden><input type="text" class="form-control" name="addmore[${fieldCounter}][equipment_record_year]" value="<?= $query->equipment_record_year; ?>" readonly></td>
                        <td><input type="text" class="form-control autocomplete-input" name="addmore[${fieldCounter}][equipment_num]" id="autocomplete_name_${fieldCounter}" 
                        data-target-id="item_id_${fieldCounter}" data-target-code="item_code_${fieldCounter}" data-target-subunit="item_subunit_${fieldCounter}" maxlength="13"></td>
                        <td><input type="text" class="form-control" name="addmore[${fieldCounter}][equipment_name]" id="item_code_${fieldCounter}" readonly></td>
                        <td hidden><input type="text" class="form-control" name="addmore[${fieldCounter}][subunit]" id="item_subunit_${fieldCounter}" readonly></td>
                        <td><input type="number" class="form-control input1" id="input1_${fieldCounter}" data-row-id="${fieldCounter}" name="addmore[${fieldCounter}][amount]"></td>
                        <td><input type="text" class="form-control formatted-number input2" id="input2_${fieldCounter}" data-row-id="${fieldCounter}" name="addmore[${fieldCounter}][price]"></td>
                        <td><input type="text" class="form-control formatted-number result" id="result_${fieldCounter}" name="addmore[${fieldCounter}][sum_price]" readonly></td>
                        <td hidden><input type="text" class="form-control" name="addmore[${fieldCounter}][id_equipment]" id="item_id_${fieldCounter}" readonly></td>
                        <td><a type="button" class="btn btn-danger remove-field-btn">- รายการ</a></td>

                    </tr>
                `;
            $('#dynamic-inputs-container').append(newFieldGroup);
            initializeAutocomplete(`#autocomplete_name_${newRowId}`);
            
            fieldCounter++;
        });

        $('#dynamic-inputs-container').on('click', '.remove-field-btn', function() {
            $(this).closest('.form-group').remove();
        });
        $('form').on('submit', function() {
            $('.formatted-number').each(function() {
                const rawValue = parseFloat($(this).val().replace(/,/g, ''));
                $(this).val(isNaN(rawValue) ? '' : rawValue);
            });
        });
    });
</script>