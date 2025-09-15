<?php
session_start();
$userid=$_SESSION["user_id"];
include_once("../dboperation.php");
$obj=new dboperation();
if(isset($_POST['submit']))
{
    $feedback=$_POST["feedback"];
    $feedbackdate = Date('y-m-d');
    $sql="INSERT INTO tbl_feedback(feedback,user_id,feedback_date)VALUES('$feedback','$userid','$feedbackdate')";
    $res=$obj->executequery($sql);
    if($res==1)
    {
        echo "<script>alert('Send successfully.');
        window.location='userhome.php'</script>";
    }
    else
    {
        echo "<script>alert('failed to send');
        window.location='userhome.php'</script>";
    }

}
?>