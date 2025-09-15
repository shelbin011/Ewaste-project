<?php
session_start();
$userid=$_SESSION["user_id"];
include_once("../dboperation.php");
$obj=new dboperation();
if(isset($_POST['submit']))
{
    $categoryid=$_POST["category_id"];
    $locationid=$_POST["locationid"];
    $productdes=$_POST['product_des'];
    $productimg=$_FILES["product_img"]["name"];
    move_uploaded_file($_FILES["product_img"]["tmp_name"],"../Uploads/".$productimg);
    $requestdate = Date('y-m-d');
    $status="Requested";
    // $expprice=$_POST['expected_price'];
    // $actualprice=0;

    $sql="INSERT INTO tbl_request(user_id,category_id,location_id,product_des,product_img,request_date,status,pickup_date)VALUES('$userid','$categoryid','$locationid','$productdes','$productimg','$requestdate','$status','null')";
    $res=$obj->executequery($sql);
    if($res==1)
    {
        echo "<script>alert('Send successfully.');
        window.location='userhome.php'</script>";
    }
    else
    {
        echo "<script>alert('failed.');
        window.location='requestpage.php'</script>";
    }

}
?>