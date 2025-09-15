<?php
include("../dboperation.php");
$obj=new dboperation();
$id= $_GET['id'];
$sql="DELETE FROM tbl_location where location_id='$id'";
$res=$obj->executequery($sql);
if($res==1)
{
    echo "<script>alert('Deleted successfully.');
    window.location='locationview.php'</script>";
}
else
{
    echo "<script>alert('Deletion failed.');
    window.location='location.php'</script>";
}
?>