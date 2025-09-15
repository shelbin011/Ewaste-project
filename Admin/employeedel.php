<?php
include("../dboperation.php");
$obj=new dboperation();
$id= $_GET['id'];
$sql="DELETE FROM tbl_employee where emp_id='$id'";
$res=$obj->executequery($sql);
if($res==1)
{
    echo "<script>alert('Deleted successfully.');
    window.location='employeeview.php'</script>";
}
else
{
    echo "<script>alert('Deletion failed.');
    window.location='employeeview.php'</script>";
}
?>