<?php
include("../dboperation.php");
$obj=new dboperation();
$id= $_GET['id'];
$sql="DELETE FROM tbl_district where dis_id='$id'";
$res=$obj->executequery($sql);
if($res==1)
{
    echo "<script>alert('Deleted successfully.');
    window.location='districtview.php'</script>";
}
else
{
    echo "<script>alert('Deletion failed.');
    window.location='district.php'</script>";
}
?>