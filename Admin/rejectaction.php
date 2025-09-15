<?php
session_start();
include_once("../dboperation.php");
$obj = new dboperation();

$requestids = $_GET['request_id']; // This will be an array of request IDs
$emp = $_GET["empid"];
$requestdate = date('Y-m-d');

// Check if $requestids is an array before processing
if (is_array($requestid)) {
    foreach ($requestid as $req) {
        // Insert each request_id with emp_id and assign_date into tbl_assign
        $sql="UPDATE tbl_request SET status='Rejected' where request_id=$req";
        $res = $obj->executequery($sql);
    }

    if ($res == 1) {
        echo "<script>alert('Send successfully.');
        window.location='requestview.php'</script>";
    } else {
        echo "<script>alert('Failed.');
        window.location='requestassign.php'</script>";
    }
} else {
    echo "<script>alert('No valid request IDs provided.');
    window.location='requestassign.php'</script>";
}
?>
