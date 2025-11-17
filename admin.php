<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>admin</title>
    <style>
        h2 {
            color: #4CAF50; /* Blue color */
            font-size: 38px;
            margin-top: 0;
        }
        p {
            color: #4CAF50; /* Blue color */
            font-size: 20px;
        }
        body {
            background-color: #f2f2f2;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background-color: #fff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
            text-align: center;
            max-width: 400px;
            width: 90%;
        }

        h1 {
            color: #4CAF50; /* Green color */
            font-size: 28px;
            margin-top: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th {
            padding: 20px;
            border: 1px solid #ccc;
        }
        td {
            padding: 20px;
            width:50%;
            border: 1px solid #ccc;
        }

        th {
            background-color: #f2f2f2; /* Light gray background for table headers */
        }

        a {
            text-decoration: none;
            color: #4CAF50; /* Green color for links */
            transition: color 0.3s;
        }

        a:hover {
            color: #0056b3; /* Dark blue on hover */
        }
    </style>
</head>
<body>
  <div class="container">
    <h2>Welcome Mo</h2>
    <p>Welcome to the admin page</p>
    <h1>Reserved tickets</h1>
    <table>
      <tbody>
        <tr>
          <th>الاسم</th>
          <th>عدد التذاكر</th>
          <th colspan="2">سحب الطلب</th>
        </tr>
        <?php
        include ("connect.php");
        $show = $conn->prepare("SELECT * FROM viewers;");
        $show->execute();
        $viewer = $show->fetchAll();
        ?>
        <?php
        foreach ($viewer as $tmp) {
            echo
            "<tr>
              <td>" . $tmp['Fname'] . " " . $tmp['Lname'] . "</td>
              <td>" . $tmp['numberOfTikets'] . "</td>
              <td><a href=delete.php?id=" . $tmp['id'] . ">حذف</a></td>
              <td><a href=update.php?id=" . $tmp['id'] . ">تعديل<a></td>
            </tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</body>
</html>