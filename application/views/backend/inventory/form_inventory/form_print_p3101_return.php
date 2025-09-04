<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>แบบ_พ.3101_ส่งคืน</title>

  <style>
table, th, td {
  
  border-collapse: collapse;
  font-size: large;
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
<!-- <h4 class="head1"><u>หน่วยจ่าย - พัสดุกลาง</u></h4>
<h2 class="head2"><u>ทะเบียนเอกสาร - ครุภัณฑ์</u></h2>
<p class="date"><b>แบบ พ.3105</b></p> -->
  <table class="center" style="width: 100%;">
    <thead>
      <tr>
        <th style="text-align: center; width: 33%"></th>
        <th style="text-align: center; width: 33%"><h1>ใบส่งคืน</h1></th>
        <th style="text-align: right; width: 33%">แบบ พ.3101</th>
      </tr>
    </thead>
  </table>
  <br>
  <table id="example1" class="center"  style="width: 90%; border: 1px solid black;">
    <thead >
      <tr>
        <!-- <th><div style="text-align: right; font-size: 8pt;">Page {PAGENO} of {nb} - Summary Value: Some Value</div></th> -->
        <th style="text-align: left;border: 1px solid black;"  colspan="3"><br>แผ่นที่____{PAGENO}_____ ของจำนวน____{nb}_____แผ่น</th>
        <th style="text-align: left;border: 1px solid black;"  colspan="7"><br>เลขที่ใบส่งคืน <?= $query->equipment_record_id.'-'.$query->equipment_record_year; ?></th>
      </tr>
      <tr>
        <th style="text-align: left;border: 1px solid black;"  colspan="3"><br>จาก <?= $query->department_sub_name; ?></th>
        <th style="text-align: center;border: 1px solid black;"><br>/</th>
        <th style="text-align: center;border: 1px solid black;"  colspan="2"><br>ส่งคืน</th>
        <th style="text-align: left;border: 1px solid black;"  colspan="4"><br>ทะเบียนเอกสาร <?= $query->equipment_record_num_file_relevant; ?></th>
      </tr>
      <tr>
        <th style="text-align: left;border: 1px solid black;"  colspan="3"><br>ถึง <?= $query->department_center_name; ?></th>
        <th style="text-align: left;border: 1px solid black;"  colspan="3"><br>วันที่ต้องการ</th>
        <th style="text-align: left;border: 1px solid black;"  colspan="4"><br>ประเภทเงิน <?= $query->equipment_typemoney_name; ?></th>
      </tr>
      <tr>
        <th style="text-align: left;border: 1px solid black;"  colspan="3"><br>ประเภทพัสดุและ / หรือครุภัณฑ์ที่เกี่ยวข้อง</th>
        <th style="text-align: center;border: 1px solid black;"><br>ขึ้นต้น</th>
        <th style="text-align: center;border: 1px solid black;"><br>ทดแทน</th>
        <th style="text-align: center;border: 1px solid black;"><br>ยืม</th>
        <th style="text-align: left;border: 1px solid black;"  colspan="4"><br>หมายเหตุ</th>
      </tr>
      <tr>
        <th style="text-align: left;border: 1px solid black;"  colspan="10"></th>
      </tr>
      <tr>
        <th style="text-align: center;border: 1px solid black;">ลำดับ</th>
        <th style="text-align: center;border: 1px solid black;">หมายเลขพัสดุ</th>
        <th style="text-align: center;border: 1px solid black;">รายการ</th>
        <th style="text-align: center;border: 1px solid black;">รหัส</th>
        <th style="text-align: center;border: 1px solid black;">หน่วยนับ</th>
        <th style="text-align: center;border: 1px solid black;">จำนวน</th>
        <th style="text-align: center;border: 1px solid black;">จ่าย</th>
        <th style="text-align: center;border: 1px solid black;">ค้างจ่าย</th>
        <th style="text-align: center;border: 1px solid black;">ราคาหน่วยละ</th>
        <th style="text-align: center;border: 1px solid black;">ราคารวม</th>
      </tr>
      
    </thead>
    <tbody>
    <?php $i = 1;  foreach ($print as $rs) { ?>
        <tr>
        <td align="center" style="border: 1px solid black;"><?php echo $i; $i++; ?></td>
        <td align="center" style="border: 1px solid black;"><?= $rs->equipment_num; ?></td>
        <td align="center" style="border: 1px solid black;"><?= $rs->equipment_name; ?></td>
        <td align="center" style="border: 1px solid black;"></td>
        <td align="center" style="border: 1px solid black;"><?= $rs->equipment_subunit_name; ?></td>
        <td align="center" style="border: 1px solid black;"><?= $rs->amount; ?></td>
        <td align="center" style="border: 1px solid black;"></td>
        <td align="center" style="border: 1px solid black;"></td>
        <td align="center" style="border: 1px solid black;"><?=number_format ($rs->price); ?></td>
        <td align="center" style="border: 1px solid black;"><?=number_format ($rs->sum_price); ?></td>
        </tr>
      <?php  } ?>
      <tr>
        <td align="center" style="border: 1px solid black;"></td>
        <td align="center" style="border: 1px solid black;"></td>
        <td align="center" style="border: 1px solid black;">- หมดรายการ -</td>
        <td align="center" style="border: 1px solid black;"></td>
        <td align="center" style="border: 1px solid black;"></td>
        <td align="center" style="border: 1px solid black;"></td>
        <td align="center" style="border: 1px solid black;"></td>
        <td align="center" style="border: 1px solid black;"></td>
        <td align="center" style="border: 1px solid black;"></td>
        <td align="center" style="border: 1px solid black;"></td>
        </tr>
    </tbody>
  </table>
  <table class="center"  style="width: 90%; border: 1px solid black;">
  <tbody>
      <tr>
        <td align="left" style="border: 1px solid black;" colspan="3" rowspan="2">หลักฐานที่ใช้ส่งคืน</td>
        <td align="left" style="border: 1px solid black;" colspan="6">รวมแผ่นนี้</td>
        <td align="rigth" style="border: 1px solid black;"></td>
      </tr>
      <tr>
        <td align="left" style="border: 1px solid black;" colspan="6">รวมทั้งสิ้น</td>
        <td align="center" style="border: 1px solid black;"><b><?=number_format ($sum->Total); ?></b></td>
      </tr>
      <tr>
        <td style="vertical-align: top;border: 1px solid black;" colspan="3" rowspan="3">ให้บุคคลต่อไปนี้รับแทนได้</td>
        <td align="left" style="border: 1px solid black;" colspan="7">ผู้ตรวจสอบ<br><br><br></td>
      </tr>
      <tr>
        <td align="left" style="border: 1px solid black;" colspan="7">ผู้อนุมัติจ่าย<br><br><br></td>
      </tr>
      <tr>
        <td align="left" style="border: 1px solid black;" colspan="7">ผู้จ่าย<br><br><br></td>
      </tr>
      <tr>
        <td align="left" style="border: 1px solid black;" colspan="3">ได้รับของตามจำนวนและรายการที่จ่ายเรียบร้อยแล้ว<br><br><br>ผู้รับพัสดุ</td>
        <td colspan="4">รหัสจ่าย<br><br>รหัสส่งคืน</td>
        <td colspan="3"><br>ป. ประจำ<br>ช. ใช้การได้<br>ชม. ใช้การไม่ได้</td>
      </tr>
    </tbody>
  </table>
</body>

</html>