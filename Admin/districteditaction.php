<?php
include("../dboperation.php");
include("header.php");
$obj=new dboperation();
if(isset($_POST['submit']))
{
    $name=$_POST['name'];
    $id=$_POST['id'];
    $sql="UPDATE tbl_district SET dis_name='$name' where dis_id='$id'";
    $res=$obj->executequery($sql);
        if($res==1)
        {
            echo "<script>alert('Saved successfully.');
            window.location='districtview.php'</script>";
        }
        else
        {
            echo "<script>alert('Registration failed.');
            window.location='districtedit.php'</script>";
        }
}
?>
