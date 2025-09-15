<?php
include_once("../dboperation.php");
$obj = new dboperation();
if (isset($_POST['submit'])) 
{
    $date = Date('y-m-d');
    $id = $_POST['id'];
    $amount=$_POST['amount'];
    $status="Paid";
    $sql = "INSERT INTO tbl_payment(payment_date,request_id,payment_amount,payment_status)VALUES('$date','$id','$amount','$status')";
    $res = $obj->executequery($sql);
    $sql1="UPDATE tbl_request SET status='Paid' where request_id=$id";
    $res1 = $obj->executequery($sql1);
    if ($res == 1)
     {
        echo "<script>alert('Payment successfull.');
            window.location='assignedview.php'</script>";
    } 
    else 
    {
        echo "<script>alert('Payment failed.');
            window.location='payment.php'</script>";
    }
}
?>