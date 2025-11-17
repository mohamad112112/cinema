<html dir="rtl">
<?php
include ("connection.php");
$stmt=$conn->prepare('select * from books');
$stmt->execute();
$books = $stmt->fetchAll();
?>
<table border=1>
    <tr>
        <th>عنوان الكتاب</th>
        <th>صورة</th><th>لمحة</th><th></th><th></th></tr>
    <?php foreach($books as $book){ ?>
        <tr>
            <td><?= $book['title']?></td>
            <td><img src="<?= $book['image']?>" width= 90px height=90px></td>
            <td style="max-width:150px;word-break: break-all"><?= $book['content']?></td>
            <td><a href="delete.php?id=<?= $book['book_id']?>">حذف</a></td>
            <td><a href="update.php?id=<?= $book['book_id']?>">تعديل</a></td>
        </tr>
    <?php  } ?>
</table>
</html>