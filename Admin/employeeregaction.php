<?php
include_once("../dboperation.php");
$obj=new dboperation();
if(isset($_POST['submit']))
{
    $locationid=$_POST["locationid"];
    $name=$_POST['emp_name'];
    $email=$_POST["emp_email"];
    $phone=$_POST["emp_phone"];
    $username=$_POST["username"];
    $password=$_POST["password"];
    $img=$_FILES["img"]["name"];
    move_uploaded_file($_FILES["img"]["tmp_name"],"../Uploads/".$img);
    $date = Date('y-m-d');
    $status="Active";
    $sql="SELECT * FROM tbl_employee WHERE name='$name'";
    $res=$obj->executequery($sql);
    $row=mysqli_num_rows($res);
    if($row> 0)
    {
        echo "<script>alert('Already Exists.');
        window.location='employeereg.php'</script>";
    }
    else
    {
        $sql1="INSERT INTO tbl_employee(location_id,emp_name,emp_email,emp_phone,username,password,emp_regdate,emp_img,emp_status)VALUES('$locationid','$name','$email','$phone','$username','$password','$date','$img','$status')";
        $res1=$obj->executequery($sql1);
        $bodyContent="Dear $name, Your username is $username and password is $password";
        $mailtoaddress=$email;
    
    // $bodyContent="Dear $name, Your account has been successfully created, Please login using the username $opno";
    // $mailtoaddress=$email;
    require('phpmailer.php');


        if($res==1)
        {
            echo "<script>alert('Saved successfully.');
            window.location='employeeview.php'</script>";
        }
        else
        {
            echo "<script>alert('Registration failed.');
            window.location='employeereg.php'</script>";
        }
    }
}
?>