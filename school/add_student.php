<?php
session_start();
if (!isset($_SESSION["name"])){
    header("location: index.php?error=1");
}
?>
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
            margin: 0; 
            flex-direction: column; }
        .card { 
            background: white; 
            padding: 30px; 
            border-radius: 10px; 
            box-shadow: 0 4px 8px rgba(0,0,0,0.1); 
            width: 350px; }
        input[type="text"] { 
            width: 100%; 
            padding: 10px; 
            margin: 10px 0; 
            border: 1px solid #ccc; 
            border-radius: 5px; 
            box-sizing: border-box; }
        input[type="submit"] { 
            width: 100%; 
            background: #17a2b8; 
            color: white; 
            padding: 10px; 
            border: none; 
            border-radius: 5px; 
            cursor: pointer; }
        a  {
             margin-bottom: 10px; 
             color: #007bff; 
             text-decoration: none; 
            }
    </style>
</head>
<body>
    <a href="welcome.php">⬅ Go back to home</a>
    <div class="card">
        <h3>Add New Student</h3>
        <form method="post">
            <input type="text" name="sname" placeholder="Student Name" required>
            <input type="text" name="sgrade" placeholder="Grade" required>
            <input type="submit" value="Add Grade">
        </form>
        <?php
            if(isset($_POST["sname"])){
                $sname = $_POST["sname"]; $sgrade = $_POST["sgrade"];
                $con = mysqli_connect("localhost", "root", "") or die("No connection to DB!");
                mysqli_select_db($con, "school_db");
                $query = "insert into students (name, grade) values ('$sname', '$sgrade')";
                mysqli_query($con, $query) or die("Error adding student");
                echo "<p style='color:green'>Data saved!</p>";
            }
        ?>
    </div>
</body>
</html>
