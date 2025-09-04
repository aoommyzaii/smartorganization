<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>แบบ พ.3109_หมายเลขพัสดุ_<?= $dataequipment->equipment_num; ?></title>

    <style>
        table,
        th {
            border: 1px solid black;
            border-collapse: collapse;
            font-size: 15px;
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
    <h1 class="head2"><u>บันทึกประวัติการใช้งานครุภัณฑ์</u></h1>
    <p class="date"><b>แบบ พ.3109</b><b> แผ่นที่ {PAGENO}/{nb}</b></p>
    <table id="example1" class="table table-bordered table-striped" style="width: 100%;">
        <thead>
            <tr>
                <th align="left" colspan="5"><b></b>รายการ : <?= $dataequipment->equipment_name; ?></th>
                <th align="left" colspan="3"><b>หมายเลขพัสดุ :</b> <?= $dataequipment->equipment_num; ?></th>
            </tr>
            <tr>
                <th align="left" colspan="2"><b></b>เลขทะเบียน : <?= $sub_num; ?></th>
                <th align="left" colspan="3"><b></b>แบบ : <?= $dataequipment->equipment_name; ?></th>
                <th align="left" colspan="2"><b></b>ปีที่ผลิต : <?= $dataequipment->equipment_name; ?></th>
                <th align="left" colspan="1"><b>สี :</b> <?= $sub_num; ?></th>
            </tr>
            <tr>
                <th align="left" colspan="2"><b></b>หมายเลขเครื่อง : <?= $date_received->equipment_sub_serial; ?></th>
                <th align="left" colspan="3"><b></b>ส่วนประกอบสำคัญ</th>
                <th align="left" colspan="3"><b></b>วันที่ได้รับ : <?= $date_received->date_received; ?></th>
            </tr>
            <tr>
                <th align="center"><b>วันที่</b></th>
                <th align="center"><b>จำนวนการใช้งาน</b></th>
                <th align="center" colspan="3"><b>ประวัติ</b></th>
                <th align="center" colspan="2"><b>แหล่งและหลักฐาน</b></th>
                <th align="center"><b>จำนวนเงิน</b></th>
            </tr>
            <?php $i = 1;
            foreach ($query as $rs) { ?>
                <tr>
                    <td align="center" style="border: 1px solid black;"><?= $rs->datetime_add; ?></td>
                    <td align="center" style="border: 1px solid black;"></td>
                    <td align="left" style="border-bottom: 1px solid black;"><?= $rs->item_name; ?></td>
                    <td align="center" style="width: 5%; border-bottom: 1px solid black;"><?= $rs->amount; ?></td>
                    <td align="center" style="width: 10%; border-bottom: 1px solid black;"><?= $rs->unit; ?></td>
                    <!-- <td align="center" style="border-bottom: 1px solid black;"><?= $rs->price; ?></td> -->
                    <td align="center" style="border-bottom: 1px solid black;border-left: 1px solid black; font-size: 15px;"><?= $rs->source; ?></td>
                    <td align="center" style="border-bottom: 1px solid black; font-size: 15px;"><?= $rs->evidence; ?></td>
                    <td align="center" style="border-bottom: 1px solid black;border-left: 1px solid black;"><?= $rs->sum_price; ?></td>
                </tr>
            <?php  } ?>
        </thead>
    </table>
</body>

</html>