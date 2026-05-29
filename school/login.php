<?php
session_start();

if (isset($_POST["username"])) {
    $con = mysqli_connect("localhost", "root", "") or die("No connection to DB!");
    mysqli_select_db($con, "school_db");

    $username = $_POST["username"];
    $password = $_POST["password"];

  
    $query = "SELECT * FROM teachers WHERE username='$username' AND password='$password'";
    $result = mysqli_query($con, $query);

   
    if (mysqli_num_rows($result) == 1) {
        $_SESSION["name"] = $username; 
        header("location: welcome.php");
    } else {
      
        header("location: index.php?error=2");
    }
} else {
   
    header("location: index.php");
}
?>