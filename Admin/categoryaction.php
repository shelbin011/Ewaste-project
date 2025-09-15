<?php
include_once("../dboperation.php");
$obj=new dboperation();
if(isset($_POST['submit']))
{
    $name=$_POST['category'];
    $img=$_FILES["category_img"]["name"];
    move_uploaded_file($_FILES["category_img"]["tmp_name"],"../Uploads/".$img);
    $rate=$_POST['category_rate'];
    $sql="SELECT*FROM tbl_category WHERE category_name='$name'";
    $res=$obj->executequery($sql);
    $rows= mysqli_num_rows($res);
    if($rows> 0)
    {
        echo "<script>alert('Already Exists.');
        window.location='category.php'</script>";
    }
    else
    {
        $sql="INSERT INTO tbl_category(category_name,category_img,category_rate)VALUES('$name','$img','$rate')";
        $res=$obj->executequery($sql);
        if($res==1)
        {
            echo "<script>alert('Saved successfully.');
            window.location='categoryview.php'</script>";
        }
        else
        {
            echo "<script>alert('Registration failed.');
            window.location='category.php'</script>";
        }
    }
}
?>