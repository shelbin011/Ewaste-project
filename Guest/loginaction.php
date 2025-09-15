<?php
session_start();
$username = $_POST["username"];
$password = $_POST["password"];
require_once("../dboperation.php");
$obj = new dboperation();

$sqlquery = "select * from tbl_login where username='$username' and password='$password'";
$result = $obj->executequery($sqlquery);


if (mysqli_num_rows($result) == 1) {
    $row = mysqli_fetch_array($result);
    $_SESSION["username"] = $username;
    $_SESSION["login_id"] = $row["login_id"];
    echo "<script>alert('Login Successfull'); window.location='../Admin/adminhome.php'</script>";
} 
else if (mysqli_num_rows($result) == 0) {
    $sqlquery = "select * from tbl_employee where username='$username' and password='$password'";
    $result = $obj->executequery($sqlquery);


    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_array($result);
        $_SESSION["username"] = $username;
        $_SESSION["emp_id"] = $row["emp_id"];


        echo "<script>alert('Login Successfull'); window.location='../Employee/requests.php'</script>";
    } else {
        $sqlquery = "select * from tbl_user where username='$username' and password='$password'";
        $result = $obj->executequery($sqlquery);


        if (mysqli_num_rows($result) == 1) {
            $row = mysqli_fetch_array($result);
            $_SESSION["username"] = $username;
            $_SESSION["user_id"] = $row["user_id"];

            echo "<script>alert('Login Successfull'); window.location='../user/userhome.php'</script>";
        } else {

            echo "<script>alert('Invalid Username/Password!!'); window.location='signin&signup.php'</script>";
        }
    }
}
    ?>