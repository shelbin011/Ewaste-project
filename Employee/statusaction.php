<?php
include_once("../dboperation.php");
$obj = new dboperation();

    $status = $_POST['status'];
    $id=$_POST['id'];
    $sql = "UPDATE tbl_request SET status='$status' where request_id=$id and pickup_date !='null'";
    $res = $obj->executequery($sql);
    if ($res == 1) {
        echo "<script>alert('Updated successfully.');
            window.location='requests.php'</script>";
    } else {
        echo "<script>alert('Registration failed.');
            window.location='requests.php'</script>";
    }
?>