<?php
include("../dboperation.php");
$obj=new dboperation();
if($_POST)
{
$name=$_POST["user_name"];
$email=$_POST["user_email"];
$phone=$_POST["user_phone"];
$locationid=$_POST["locationid"];
$username=$_POST["username"];
$password=$_POST["password"];
$idproof=$_FILES["id_proof"]["name"];
move_uploaded_file($_FILES["id_proof"]["tmp_name"],"../Uploads/".$idproof);
$date = Date('y-m-d');
$sql="INSERT INTO tbl_user(user_name,user_email,user_phone,location_id,username,password,id_proof,reg_date)values('$name','$email','$phone','$locationid','$username','$password','$idproof','$date')";
$res=$obj->executequery($sql);
if($res==1)
{
    echo "<script>alert('Saved successfully.');window.location='signin&signup.php'</script>";
}
else
{
   echo "<script>alert('Registration failed.');window.location='signin&signup.php'</script>";
}
}
?>