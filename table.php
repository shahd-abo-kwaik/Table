<?php
$students = [
  ['stdNo'=>'20003','stdName'=>'Ahmed Ali','stdEmail'=>'ahmed@gmail.com','stdGAP'=>88.7],
  ['stdNo'=>'30304','stdName'=>'Mona Khalid','stdEmail'=>'mona@gmail.com','stdGAP'=>78.5],
  ['stdNo'=>'10002','stdName'=>'Bilal Hmaza','stdEmail'=>'bilal@gmail.com','stdGAP'=>98.7],
  ['stdNo'=>'10005','stdName'=>'Said Ali','stdEmail'=>'said@gmail.com','stdGAP'=>98.7],
  ['stdNo'=>'10007','stdName'=>'Mohammed Ahmed','stdEmail'=>'mohamed@gmail.com','stdGAP'=>98.7],
];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <title>قائمة الطلاب</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css?v=2" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@500&display=swap" rel="stylesheet">

  <style>
 body {
    background-color: #fff0f5;
    color: #333;
    font-family: 'Cairo', sans-serif;
    padding: 40px;
  }

  h2 {
    text-align: center;
    margin-bottom: 30px;
    color: #880e4f;
    font-weight: bold;
  }

  .card {
    border: none;
    border-radius: 12px;
    background: #fff;
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
    padding: 24px;
  }

  table {
    border-radius: 12px;
    overflow: hidden;
  }

  thead {
    background-color: #f48fb1;
    color: white;
    font-weight: bold;
    font-size: 16px;
  }

  tbody tr:nth-child(even) {
    background-color: #fce4ec;
  }

  tbody tr:hover {
    background-color: #f8bbd0;
  }

  th, td {
    text-align: center;
    vertical-align: middle !important;
    padding: 12px !important;
  }

  .count-box {
    text-align: center;
    font-size: 18px;
    color: #880e4f;
    margin-top: 20px;
    font-weight: bold;
  }
  </style>
</head>
<body>
  <div class="container">
    <h2>قائمة الطلاب</h2>

    <div class="card p-3">
      <div class="table-responsive">
        <table class="table table-bordered mb-0">
          <thead>
            <tr>
              <th style="width:70px">#</th>
              <th style="width:140px">الرقم الجامعي</th>
              <th>الاسم</th>
              <th>البريد</th>
              <th style="width:120px">المعدل</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($students as $i => $s): ?>
              <tr>
                <th scope="row"><?= $i + 1 ?></th>
                <td><?= htmlspecialchars($s['stdNo']) ?></td>
                <td><?= htmlspecialchars($s['stdName']) ?></td>
                <td><?= htmlspecialchars($s['stdEmail']) ?></td>
                <td><?= number_format((float)$s['stdGAP'], 1) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <div class="count-box">عدد الطلاب: <?= count($students) ?></div>
    </div>
  </div>
</body>
</html>
