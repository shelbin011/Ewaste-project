<?php
include_once("../dboperation.php");
$obj=new dboperation();
if(isset($_POST['submit']))
{
    $name=$_POST['location'];
    $id=$_POST['district'];
    $sql="SELECT * FROM tbl_location WHERE location_name='$name' and dis_id='$id'";
    $res=$obj->executequery($sql);
    $rows= mysqli_num_rows($res);
    if($rows> 0)
    {
        echo "<script>alert('Already Exists.');
        window.location='location.php'</script>";
    }
    else
    {
        $sql="INSERT INTO tbl_location(location_name,dis_id)VALUES('$name','$id')";
        $res=$obj->executequery($sql);
        if($res==1)
        {
            echo "<script>alert('Saved successfully.');
            window.location='locationview.php'</script>";
        }
        else
        {
            echo "<script>alert('Registration failed.');
            window.location='location.php'</script>";
        }
    }
}
?>