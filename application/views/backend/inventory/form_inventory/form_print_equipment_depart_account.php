<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>แบบ_พ.3108_หมายเลขพัสดุ_<?= $dataequipment->equipment_num; ?></title>

    <style>
        table,
        th,
        td {
            border: 1px solid black;
            border-collapse: collapse;
            font-size: 18px;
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
</head>

<body>
    <!-- <h4 class="head1"><u>หน่วยจ่าย - พัสดุกลาง</u></h4> -->
    <h1 class="head2"><u>บัญชีคุมครุภัณฑ์จ่ายให้หน่วย</u></h1>
    <p class="date"><b>แบบ พ.3108</b><b> แผ่นที่ {PAGENO}/{nb}</b></p>
    <table id="example1" class="table table-bordered table-striped" style="width: 100%;">
        <thead>
            <tr>
                <th align="left" colspan="3"><b></b>ชื่อพัสดุ : <?= $dataequipment->equipment_name; ?></th>
                <th align="left" colspan="2"><b>หมายเลขพัสดุ :</b> <?= $dataequipment->equipment_num; ?></th>
            </tr>
            <tr>
                <th align="center"><b>นามหน่วย</b></th>
                <th align="center"><b>หลักฐานรับ</b></th>
                <th align="center"><b>หลักฐานจ่าย</b></th>
                <th align="center"><b>จำนวน</b></th>
                <th align="center"><b>ลำดับเลขครุภัณฑ์</b></th>
            </tr>
            <?php $i = 1;
            foreach ($query2 as $rs) { ?>
                <tr>
                    <?php if ($rs->equipment_record_type != '8') { ?>
                        <td align="center"><?= $rs->depart_withdraw; ?></td>
                        <td align="center"><?= $rs->equipment_record_type_name . ' ' . $rs->doc_num_receive . '<br>' . $rs->equipment_record_id . '-' . $rs->year2; ?></td>
                        <td align="center"><?= $rs->typename_withdraw . ' ' . $rs->doc_num_withdraw . '<br>' . $rs->equipment_record_id_withdraw . '-' . $rs->year2_withdraw; ?></td>
                        <td align="center"><?= $i; ?></td>
                        <td align="center"><?= $rs->equipment_back_num; ?></td>
                    <?php } ?>
                    <?php if ($rs->equipment_record_type == '8') { ?>
                        <td align="center"><?= $rs->depart_transfer; ?></td>
                        <td align="center"><?= $rs->equipment_record_type_name . ' ' . $rs->doc_num_receive . '<br>' . $rs->equipment_record_id . '-' . $rs->year2; ?></td>
                        <td align="center"><?= $rs->type_name . ' ' . $rs->doc_num_transfer . '<br>' . $rs->equipment_record_id_withdraw . '-' . $rs->year2_withdraw; ?></td>
                        <td align="center"><?= $i; ?></td>
                        <td align="center"><?= $rs->equipment_back_num; ?></td>
                    <?php } ?>
                </tr>
            <?php  } ?>
        </thead>
    </table>

</body>

</html>