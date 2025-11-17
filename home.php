<!DOCTYPE html >
<html lang="en" >
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ticket</title>
  <link rel="stylesheet" href="ss.css">
</head>

<body >
<form method="post"  enctype="multipart/form-data">
<h1>Ticket</h1>
  <label>الاسم الاول</label>
  <input type="text" name="inputtitle" placeholder="الاسم" required><br />
    <label>الاسم الاخير</label>
  <input type="text" name="inputname" placeholder=" الاسم" required><br />
  <label>التذاكر </label>
  <input type="number" name="num" id="num" placeholder="عدد التذاكر"required><br />

  <button type="submit" name="add" >اقطع تذكرة</button><br/>
  </div>
</form>
<a href="viewers.php">التذاكر المحجوزة</a>
</body>

</html>


<?php
include "connect.php";
if (isset($_POST['add'])) {
  if (!empty($_POST['inputtitle']) && ($_POST['inputname'])) {
    $inputFname = trim($_POST['inputtitle']);
    $inputLname = trim($_POST['inputname']);
    $numberOfTikets=trim($_POST['num']);
    $sql = "INSERT INTO viewers (Fname,Lname,numberOfTikets) VALUES (?,?,?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$inputFname, $inputLname, $numberOfTikets]);

    echo "<script> alert('تمَّ قطع تذكرة من أجلك')</script>";
  } else echo "<script> alert('خطأ')</script>";
}
?>

