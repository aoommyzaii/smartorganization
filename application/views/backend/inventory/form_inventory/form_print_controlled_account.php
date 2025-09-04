<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>แบบ_พ.3102-8_หมายเลขพัสดุ_<?= $dataequipment->equipment_num; ?></title>

    <style>
        table,
        th,
        td {
            border: 1px solid black;
            border-collapse: collapse;
        }

        table.center {
            margin-left: auto;
            margin-right: auto;
        }

        h4.head1 {
            text-align: center;
        }

        h1.head2 {
            text-align: center;
        }

        p.date {
            text-align: right;
        }
    </style>
    <style>
        td span {
            transform: rotate(-45deg);
            display: inline-block;
            vertical-align: middle;
            position: absolute;
            right: -70px;
            bottom: 29px;
            height: 0;
            padding: 0.75em 0 1.85em;
            width: 100px;
            z-index: 2;
        }
    </style>
</head>

<body>
    <!-- <h4 class="head1"><u>หน่วยจ่าย - พัสดุกลาง</u></h4> -->
    <h1 class="head2"><u>บัญชีคุมพัสดุ (ครุภัณฑ์)</u></h1>
    <p class="date"><b>แบบ พ.3102-8</b><b> แผ่นที่ {PAGENO}/{nb}</b></p>
    <table id="example1" class="table table-bordered table-striped" style="width: 100%;">
        <thead>
            <tr>
                <td style="text-align: left;" colspan="2"><b>รายละเอียด</b> : <?= $dataequipment->equipment_name; ?></td>
                <td style="text-align: left;" colspan="4"><b>หมายเลขพัสดุ</b> : <?= $dataequipment->equipment_num; ?></td>
                <td style="text-align: left;" colspan="3"><b>หน่วยนับ</b> : <?= $dataequipment->equipment_subunit_name; ?></td>
                <td style="text-align: left;" colspan="2"><b>อัตรา</b> : </td>
            </tr>
            <tr>
                <td style="text-align: left;" colspan="11"><b>รายละเอียด</b> : <?= $dataequipment->equipment_style; ?></td>
            </tr>
            <tr>
                <th style="text-align: center;" rowspan="3">วันที่ลงทะเบียน</th>
                <th style="text-align: center;" rowspan="3">หลักฐาน</th>
                <th style="text-align: center;" colspan="4">รับ</th>
                <th style="text-align: center;" colspan="3">จ่าย</th>
                <th style="text-align: center;" rowspan="3">คงคลัง</th>
                <th style="text-align: center;" rowspan="3">ลายมือชื่อ</th>
            </tr>
            <tr>
                <th style="text-align: center;" rowspan="2">วิธีการได้มา</th>
                <th style="text-align: center;" rowspan="2">ประเภทเงิน</th>
                <th style="text-align: center;" rowspan="2">ราคาต่อหน่วย</th>
                <th style="text-align: center;" rowspan="2">จำนวน</th>
                <th style="text-align: center;" colspan="2">ความต้องการ</th>
                <th style="text-align: center;" rowspan="2">จำนวน</th>
            </tr>
            <tr>
                <th style="text-align: center;">ขั้นต้น</th>
                <th style="text-align: center;">ทดแทน</th>
            </tr>
        </thead>
        <tbody>
            <?php $i = 1;
            foreach ($query as $rs) { ?>
                <tr>
                    <!-- <td align="center"><?php echo $i;
                                            $i++; ?></td> -->
                    <td align="center"><?= $rs->equipment_record_date_register; ?></td>
                    <?php if ($rs->equipment_record_type == '3' or $rs->equipment_record_type == '7' or $rs->equipment_record_type == '8') { ?>
                        <td align="center"><?= $rs->equipment_record_type_name . '-' . $rs->department_sub_name . '<br>' . $rs->equipment_record_num_file_relevant
                                                . '<p style="border: 1px solid black"></p>' . $rs->equipment_record_id . '-' . $rs->last_two_characters_year; ?></td>
                    <?php } elseif (
                        $rs->equipment_record_type == '2' or $rs->equipment_record_type == '4' or $rs->equipment_record_type == '5'
                        or $rs->equipment_record_type == '6' or $rs->equipment_record_type == '8' or $rs->equipment_record_type == '10'
                    ) { ?>
                        <td align="center"><?= $rs->equipment_record_type_name . '-' . $rs->equipment_dealer_name . '<br>' . $rs->equipment_record_num_file_relevant
                                                . '<p style="border: 1px solid black"></p>' . $rs->equipment_record_id . '-' . $rs->last_two_characters_year; ?></td>
                    <?php } elseif (
                        $rs->equipment_record_type == '9'
                    ) { ?>
                        <td align="center"><?= $rs->equipment_record_type_name . '-' . $rs->equipment_depart_transfer_name . '<br>' . $rs->equipment_record_num_file_relevant
                                                . '<p style="border: 1px solid black"></p>' . $rs->equipment_record_id . '-' . $rs->last_two_characters_year; ?></td>
                    <?php } ?>

                    <?php if ($rs->equipment_record_type == '3' or $rs->equipment_record_type == '7') { ?>
                        <td align="center"></td>
                        <td align="center"></td>
                        <td align="center"></td>
                        <td align="center"></td>
                    <?php } elseif (
                        $rs->equipment_record_type == '2' or $rs->equipment_record_type == '4' or $rs->equipment_record_type == '5'
                        or $rs->equipment_record_type == '6' or $rs->equipment_record_type == '8' or $rs->equipment_record_type == '10'
                    ) { ?>
                        <td align="center"><?= $rs->equipment_typebuy_name; ?></td>
                        <td align="center"><?= $rs->equipment_typemoney_name; ?></td>
                        <td align="center"><?= number_format($rs->price); ?></td>
                        <td align="center"><?= $rs->amount; ?></td>
                    <?php } ?>

                    <?php if ($rs->equipment_record_typewithdraw == null) { ?>
                        <td align="center"></td>
                        <td align="center"></td>
                        <td align="center"></td>
                        <td align="center"></td>
                        <td align="center"></td>
                    <?php } ?>

                    <?php if ($rs->equipment_record_typewithdraw == '2' or $rs->equipment_record_typewithdraw == '3') { ?>
                        <td align="center"><?= $rs->amount; ?></td>
                        <td align="center"></td>
                        <td align="center"><?= $rs->amount; ?></td>
                        <td align="center"></td>
                        <td align="center"></td>
                    <?php } ?>

                    <?php if ($rs->equipment_record_transfer == '3') { ?>
                        <td align="center"><?= $rs->amount; ?></td>
                        <td align="center"></td>
                        <td align="center"><?= $rs->amount; ?></td>
                        <td align="center"></td>
                        <td align="center"></td>
                    <?php } ?>

                    <?php if ($rs->equipment_record_typewithdraw == '4') { ?>
                        <td align="center"></td>
                        <td align="center"><?= $rs->amount; ?></td>
                        <td align="center"><?= $rs->amount; ?></td>
                        <td align="center"></td>
                        <td align="center"></td>
                    <?php } ?>
                </tr>
            <?php  } ?>
        </tbody>


    </table>
    <table id="example1" class="table table-bordered table-striped" style="width: 100%;">
        <thead>
            <tr>
                <td style="text-align: left;"><b>สรุปความต้องการ</b></td>
                <td style="text-align: center;"><b>ม.ค.</b></td>
                <td style="text-align: center;"><b>ก.พ.</b></td>
                <td style="text-align: center;"><b>มี.ค.</b></td>
                <td style="text-align: center;"><b>เม.ย.</b></td>
                <td style="text-align: center;"><b>พ.ค.</b></td>
                <td style="text-align: center;"><b>มิ.ย.</b></td>
                <td style="text-align: center;"><b>ก.ค.</b></td>
                <td style="text-align: center;"><b>ส.ค.</b></td>
                <td style="text-align: center;"><b>ก.ย.</b></td>
                <td style="text-align: center;"><b>ต.ค.</b></td>
                <td style="text-align: center;"><b>พ.ย.</b></td>
                <td style="text-align: center;"><b>ธ.ค.</b></td>
                <td style="text-align: center; width: 8%;"><b>รวม</b></td>
                <td style="text-align: center;"><b>ม.ค.</b></td>
                <td style="text-align: center;"><b>ก.พ.</b></td>
                <td style="text-align: center;"><b>มี.ค.</b></td>
                <td style="text-align: center;"><b>เม.ย.</b></td>
                <td style="text-align: center;"><b>พ.ค.</b></td>
                <td style="text-align: center;"><b>มิ.ย.</b></td>
                <td style="text-align: center;"><b>ก.ค.</b></td>
                <td style="text-align: center;"><b>ส.ค.</b></td>
                <td style="text-align: center;"><b>ก.ย.</b></td>
                <td style="text-align: center;"><b>ต.ค.</b></td>
                <td style="text-align: center;"><b>พ.ย.</b></td>
                <td style="text-align: center;"><b>ธ.ค.</b></td>
                <td style="text-align: center; width: 8%;"><b>รวม</b></td>
            </tr>
            <tr>
                <td style="text-align: left;" rowspan="2"><b><br>ขั้นต้น</b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><span></span></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
            </tr>
            <tr>
                <!-- <td style="text-align: left;"><b></b></td> -->
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
            </tr>
            <tr>
                <td style="text-align: left;" rowspan="2"><b><br>ทดแทน</b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
            </tr>
            <tr>
                <!-- <td style="text-align: left;"><b></b></td> -->
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
                <td style="text-align: left;"><b></b></td>
            </tr>
        </thead>
    </table>

</body>

</html>