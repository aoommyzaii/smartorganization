<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>แบบ_พ.3105_ปีงบประมาณ_<?= $year; ?></title>

  <style>
table, th, td {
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

h2.head2 {
  text-align: center;
}

p.date {
  text-align: right;
}
</style>
</head>

<body>
<h4 class="head1"><u>หน่วยจ่าย - พัสดุกลาง</u></h4>
<h2 class="head2"><u>ทะเบียนเอกสาร - ครุภัณฑ์</u></h2>
<p class="date"><b>แบบ พ.3105</b></p>
  <table id="example1" class="center">
    <thead>
      <tr>
        <th style="text-align: center; width: 5%">ทะเบียนที่</th>
        <th style="text-align: center; width: 10%">วันที่ลงทะเบียน</th>
        <th style="text-align: center; width: 10%">เอกสาร</th>
        <th style="text-align: center; width: 15%">จาก</th>
        <th style="text-align: center; width: 40%"  colspan="2">รายการแรกในเอกสาร</th>
        <th style="text-align: center; width: 10%">วันที่เก็บเข้าแฟ้ม</th>
        <th style="text-align: center; width: 10%">เลขที่เอกสารที่เกี่ยวข้อง</th>
      </tr>
    </thead>
    <tbody>
      <?php $i = 1;  foreach ($print as $rs) { ?>
        <tr>
        <td align="center">(<?php echo $i; $i++; ?>)<br><?= $rs->equipment_record_id."-".$rs->last_two_characters_year;?></td>
        <td align="center"><?= $rs->equipment_record_date_register; ?></td>
        <td align="center"><?= $rs->equipment_record_type_name; ?></td>
        <?php if ($rs->equipment_record_type == '3' OR $rs->equipment_record_type == '7' OR $rs->equipment_record_type == '8')   { ?>
          <td align="center"><?= $rs->department_sub_name; ?></td>
          <?php } elseif ($rs->equipment_record_type == '9')   { ?>
          <td align="center"><?= $rs->equipment_depart_transfer_name; ?></td>
          <?php } else  { ?>
          <td align="center"><?= $rs->equipment_dealer_name; ?></td>
          <?php } ?>
        <td align="center"><?= $rs->equipment_record_name; ?></td>
        <td align="center"><?= $rs->equipment_record_num; ?></td>
        <td align="center"><?= $rs->equipment_record_date_register; ?></td>
        <td align="center"><?= $rs->equipment_record_num_file_relevant; ?></td>
        </tr>
      <?php  } ?>
    </tbody>


  </table>
</body>

</html>