<!DOCTYPE html>
<html>

<head>
  <style>
    .grid-container {
      display: flex;
      /* กำหนดให้ container เป็น flex container */
      flex-wrap: wrap;
      /* อนุญาตให้ item ขึ้นบรรทัดใหม่เมื่อเกินพื้นที่ */
      margin-bottom: -110px;
      /* กำหนด margin ด้านล่างระหว่าง item */

    }

    .grid-item {
      width: calc(49.33% - 20px);
      /* กำหนดความกว้างให้แต่ละ item (ปรับได้ตามต้องการ) */
      margin-bottom: 10px;
      /* กำหนด margin ด้านล่างระหว่าง item */
      box-sizing: border-box;
      /* รวม padding และ border เข้ากับขนาดของ element */
      padding: 10px;
      border: 2px solid #ccc;
      text-align: center;

    }

    /* ปรับ margin ด้านข้างเพื่อเว้นช่องว่างระหว่าง item */
    .grid-item:not(:nth-child(2n)) {
      margin-right: 30px;

    }
  </style>
</head>

<body>
  <div class="grid-container">
    <?php foreach ($print as $rs) { ?>
      <div class="grid-item"><?= $rs->equipment_sub_name . '<br>' . $rs->equipment_full_num . '<br>วันที่ได้มา: ' . $rs->date_received . ' ราคา: ' . number_format($rs->equipment_sub_price, 2) .
                                '<br>หน่วยงาน/แผนก: ' . $rs->department_sub_name; ?></div>
    <?php  } ?>
  </div>
</body>

</html>