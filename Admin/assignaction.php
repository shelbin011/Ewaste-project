<?php
session_start();
include_once("../dboperation.php");
$obj = new dboperation();

$requestids = $_GET['request_id']; // This will be an array of request IDs
$emp = $_GET["empid"];
$requestdate = date('Y-m-d');

// Check if $requestids is an array before processing
if (is_array($requestids)) {
    foreach ($requestids as $req) {
        // Insert each request_id with emp_id and assign_date into tbl_assign
        $sql = "INSERT INTO tbl_assign(request_id, emp_id, assign_date) VALUES ('$req', '$emp', '$requestdate')";
        $res = $obj->executequery($sql);
        $sql1="UPDATE tbl_request SET status='Assigned' where request_id=$req";
        $res1 = $obj->executequery($sql1);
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
