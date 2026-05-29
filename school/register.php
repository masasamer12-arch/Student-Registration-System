<html>
<head>
    <style>
        body { 
            background-color: #f0f2f5; 
            font-family: sans-serif; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            margin: 0; }
        .card { 
            background: white; 
            padding: 30px; 
            border-radius: 10px; 
            box-shadow: 0 4px 8px rgba(0,0,0,0.1); 
            width: 350px; 
            text-align: center; }
        input[type="text"], input[type="password"] { 
            width: 100%; 
            padding: 10px; 
            margin: 10px 0; 
            border: 1px solid #ccc; 
            border-radius: 5px; 
            box-sizing: border-box; }
        input[type="submit"] { 
            width: 100%; 
            background: #28a745; 
            color: white; 
            padding: 10px; 
            border: none; 
            border-radius: 5px; 
            cursor: pointer; }
        a { 
            display: block; 
            margin-top: 15px; 
            color: #007bff; 
            text-decoration: none; 
            font-size: 14px; }
    </style>
</head>
<body>
<div class="card">
    <h2>Teacher Registration</h2>
    <?php
        if (isset($_POST["username"])){
            $con = mysqli_connect("localhost", "root", "") or die("No connection to DB!");
            mysqli_select_db($con, "school_db");
            $username = $_POST["username"];
            $password = $_POST["password"];
            $query = "insert into teachers (username, password) values('$username', '$password');";
            try{
                mysqli_query($con, $query);
                echo "<p style='color:green'>Teacher registered!</p>";
                echo "<a href='index.php'>Go to Login</a>";
            }catch(Exception $e) {
                echo "<p style='color:red'> Error: (".$e->getmessage().") </p>";
            }
        }
    ?>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="submit" value="Register">
    </form>
    <a href="index.php">Back to Login</a>
</div>
</body>
</html>