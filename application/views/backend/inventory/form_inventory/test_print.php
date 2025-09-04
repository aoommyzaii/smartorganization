<!DOCTYPE html>
<html>
<head>
<style>
table, th, td :not(:nth-child(2n)){
  border:1px solid black;
  font-size: 30px;
  text-align: center;
}
</style>
</head>
<body>
<?php foreach ($print as $rs) { ?>

<table>
  <tr>
    <td style="width: 100%;"><?=$rs->equipment_sub_name.'<br>'.$rs->equipment_full_num.'<br>วันที่ได้มา: '.$rs->date_received.' ราคา: '.$rs->equipment_sub_price.
  '<br>หน่วยงาน/แผนก: '.$rs->department_sub_name;?></td>
  </tr>
</table>
<?php  } ?>

</body>
</html>

