<?php
include("../dboperation.php");
include("header.php");
$obj=new dboperation();
if(isset($_POST['submit']))
{
    $name=$_POST['name'];
    $id=$_POST['id'];
    $img=$_FILES["category_img"]["name"];
    $rate=$_POST['category_rate'];
    if($img=="")
    {
        $sql="UPDATE tbl_category SET category_name='$name',category_rate='$rate'where category_id='$id'";
        $res=$obj->executequery($sql);
    }
    else
    {
    move_uploaded_file($_FILES["category_img"]["tmp_name"],"../Uploads/".$img);
    $sql="UPDATE tbl_category SET category_name='$name',category_img='$img',category_rate='$rate' where category_id='$id'";
    $res=$obj->executequery($sql);
    }
    if($res==1)
    {
        echo "<script>alert('Saved successfully.');
        window.location='categoryview.php'</script>";
    }
    else
    {
        echo "<script>alert('Registration failed.');
        window.location='categoryedit.php'</script>";
    }
}
?>
