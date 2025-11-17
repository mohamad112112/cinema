<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Welcome Page</title>
    <style>
        body {
         background-image: url("./images/ff.jpg");
         background-repeat: no-repeat;
         background-position: center center;
         
         background-attachment: fixed;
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
            text-align: center;
        }

        h1 {
            color: #4CAF50; /* Blue color */
            font-size: 36px;
        }

        .button-container {
            margin-top: 20px;
        }

        .button {
            display: inline-block;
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
    </style>
</head>
<body>
    <div class="container">
        <h1>Welcome to Our Website</h1>
        <div class="button-container">
		
		
            <a class="button" href="registration.php">Registration</a>
            <a class="button" href="login.php">Login</a>
			
			
        </div>
    </div>
</body>
</html>
