<?php
include_once('../dboperation.php');
$obj=new dboperation();
$requestid=$_GET['id'];
$sql="select * from tbl_request r inner join tbl_user u on r.user_id=u.user_id where r.request_id='$requestid'";
$res=$obj->executequery($sql);
$display=mysqli_fetch_array($res);
$email=$display['user_email'];
$name=$display['user_name'];
$bodyContent="Dear $name, Please send us your Account details to receive the payment!";
$mailtoaddress=$email;
require('phpmailer1.php');