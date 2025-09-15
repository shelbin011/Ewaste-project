<?php
include_once("../dboperation.php");
$obj = new dboperation();

    $pickup = $_POST['pickup'];
    $id=$_POST['id'];
    $sql = "UPDATE tbl_request SET pickup_date='$pickup' where request_id=$id";
    $res = $obj->executequery($sql);
    if ($res == 1) {
        echo "<script>alert('Updated successfully.');
            window.location='requests.php'</script>";
    } else {
        echo "<script>alert('Registration failed.');
            window.location='requests.php'</script>";
    }
?>