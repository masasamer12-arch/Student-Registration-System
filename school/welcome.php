<?php
session_start();
if (!isset($_SESSION["name"])){
    header("location: index.php?error=1");
}
$name = $_SESSION["name"];
?>
<html>
<head>
    <style>
        body { 
            font-family: sans-serif; 
            background-color: #f8f9fa; 
            padding: 20px; }
        .container { 
            max-width: 800px; 
            margin: auto; 
            background: white; 
            padding: 20px; 
            border-radius: 8px; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
         }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 20px;
         }
        th, td { 
            padding: 12px; 
            text-align: left; 
            border-bottom: 1px solid #ddd;
         }
        th { 
            background-color: #007bff; 
            color: white;
         }
        tr:hover
         {
             background-color: #f5f5f5;
         }

        ul { 
            list-style: none; 
            padding: 0; 
            display: flex; 
            gap: 20px; 
        }
        a { 
            text-decoration: none; 
            color: #007bff; 
            font-weight: bold;
         }
        .logout { color: red; }
    </style>
</head>
<body>
<div class="container">
    <h2>Welcome, <?php echo $name ?>!</h2>
    <ul>
        <li><a href="add_student.php">➕ Add Student & Grade</a></li>
        <li><a href="logout.php" class="logout">🚪 Logout</a></li>
    </ul>
    
    <table>
        <tr>
            <th>Student Name</th>
            <th>Grade</th>
        </tr>
        <?php
            $con = mysqli_connect("localhost", "root", "") or die("No connection to DB!");
            mysqli_select_db($con, "school_db");
            $select_q = "select name, grade from students;";
            $resq = mysqli_query($con, $select_q);
            while($s = mysqli_fetch_array($resq)){
                echo "<tr><td>$s[0]</td><td>$s[1]</td></tr>";
            }
        ?>
    </table>
</div>
</body>
</html>