<?php
include_once("../dboperation.php");
$obj=new dboperation();
if(isset($_POST['submit']))
{
    $name=$_POST['district'];
    $sql="SELECT*FROM tbl_district WHERE dis_name='$name'";
    $res=$obj->executequery($sql);
    $rows= mysqli_num_rows($res);
    if($rows> 0)
    {
        echo "<script>alert('Already Exists.');
        window.location='district.php'</script>";
    }
    else
    {
        $sql="INSERT INTO tbl_district(dis_name)VALUES('$name')";
        $res=$obj->executequery($sql);
        if($res==1)
        {
            echo "<script>alert('Saved successfully.');
            window.location='districtview.php'</script>";
        }
        else
        {
            echo "<script>alert('Registration failed.');
            window.location='district.php'</script>";
        }
    }
}
?>