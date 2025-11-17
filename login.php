<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <style>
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
        }

        h1 {
            color: #4CAF50; /* Blue color */
            font-size: 28px;
        }

        form {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .form-group {
            margin: 10px 0;
            width: 100%;
            max-width: 400px;
        }

        .form-group label {
            font-weight: bold;
            font-size: 16px;
            color: #333;
        }

        .form-group input {
            width: 90%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }

        .button-container {
            margin-top: 20px;
        }

        .button {
            padding: 15px 30px;
            font-size: 18px;
            background-color: #4CAF50; /* Blue color */
            color: #fff;
            text-decoration: none;
            border: none;
            border-radius: 5px;
            margin: 10px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .button:hover {
            background-color: #0056b3; /* Darker blue on hover */
        }

        .error {
            color: #FF0000; /* Red color for error messages */
            font-size: 16px;
        }
    </style>
</head>



<body>

<?php



session_start();
if (empty($_SESSION['user_id'])) {
    
 

    ?>

    <div class="container">
        <h1>Login</h1>
        
        <form action="login_process.php" method="post">
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="button-container">
                <button class="button" type="submit">Login</button>
            </div>
        </form>


        <?php
    }
    else
       {
   
       echo ('<p>You are logged in as ' . $_SESSION['name'] . '</p>');
       echo "<a href='logout.php'>logout</a>";
        }
        ?>

<p class="error">
            <?php
            if(isset($_GET['msg']) && !empty($_GET['msg'])){
                echo $_GET['msg'];
            }
            ?>
        </p>

    </div>
</body>
</html>
