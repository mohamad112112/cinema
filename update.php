<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="ssup.css">
</head>
<body>
<h3>Edit the ticket</h3>
<form method="post" enctype="multipart/form-data">
<input type="text" name="id" value="<?=  $_GET['id'] ?>">

  <label>الاسم الاول</label>
  <input type="text" name="inputtitle" value="<?= !empty($viewer['Fname'])? $viewer['Fname'] : '' ?>" placeholder="الاسم">
  <br>
  <label>الاسم الاخير</label>
  <input type="text" name="inputname" value="<?= !empty($viewer['Lname'])? $viewer['Lname'] : '' ?>" placeholder="الاسم">
  <br>
  <label>عدد التذاكر</label>
  <input type="number" name="num" value="<?= !empty($viewer['numberOfTikets'])? $viewer['numberOfTikets'] : '' ?>" placeholder="عدد التذاكر">
  <button type="submit" name="edit">تعديل</button>
</form>
</body>
</html>




<?php
include("connection.php");
if (isset($_POST['edit']) && isset($_POST['id'])) {
  if (!empty($_POST['inputtitle']) && !empty($_POST['inputname']) && !empty($_POST['num'])) {

    $id = $_POST['id']; 
    $inputtitle = trim($_POST['inputtitle']);
    $inputname = trim($_POST['inputname']);
    $num = trim($_POST['num']);

    $sql = "UPDATE viewers SET Fname=?, Lname=?, numberOfTikets=?  WHERE id=?";
    $stmt= $conn->prepare($sql);
    $stmt->execute([$inputtitle, $inputname,$num ,$id]);

    echo "<script> alert('تم التعديل بنجاح')</script>";
  } else {
    echo "<script> alert('الرجاء ادخال كل الحقول')</script>";
  }
}
?>