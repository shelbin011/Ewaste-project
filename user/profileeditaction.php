<?php
include_once("../dboperation.php");
$obj = new dboperation();

    $userid=$_POST['userid'];
    $name = $_POST['name'];
    $email=$_POST['email'];
    $mobile=$_POST['mobile'];
    $sql = "UPDATE tbl_user SET user_name='$name',user_email='$email',user_phone='$mobile' where user_id=$userid";
    $res = $obj->executequery($sql);
    if ($res == 1) {
        echo "<script>alert('Updated successfully.');
            window.location='profile.php'</script>";
    } else {
        echo "<script>alert('Registration failed.');
            window.location='profileedit.php'</script>";
    }
?>