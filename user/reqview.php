<?php
session_start();
$userid = $_SESSION["user_id"];
include_once("header.php");
include_once("../dboperation.php");
$obj = new dboperation();
$s = 1;
$sql = "SELECT * FROM tbl_request r inner join tbl_user u on r.user_id=u.user_id inner join tbl_category c on r.category_id=c.category_id inner join tbl_location l on r.location_id=l.location_id inner join tbl_assign a on r.request_id=a.request_id inner join tbl_employee e on a.emp_id=e.emp_id where r.user_id=$userid";
$res = $obj->executequery($sql);
?>
<div class="container-xxl py-5">
<div class="container">
<div class="text-center wow fadeInUp" data-wow-delay="0.1s">
    <div class="bg-primary mb-3 mx-auto" style="width: 60px; height: 2px;"></div>
    <h1 class="display-5 mb-5">Request View</h1>
</div>
<div class="row g-4 portfolio-container">
<table class="table table-borderless" id="requestid" style="width: 93%;margin-left: 69px;margin-top: 81px;">
    <thead>
        <tr style="color: #100e0e;">
            <th scope="col">Sl.no</th>
            <th scope="col">Category</th>
            <th scope="col">Description</th>
            <th scope="col">Employee</th>
            <th scope="col">Contact No</th>
            <th scope="col">Requested Date</th>
            <th scope="col">Pickup Date</th>
            <th scope="col">Status</th>

        </tr>
    </thead>
    <tbody>


        <?php
        while ($display = mysqli_fetch_array($res)) {
            ?>

            <tr style="color: #100e0e;">
                <!-- <th scope="row">1</th> -->
                <td><?php echo $s++ ?></td>
                <td><?php echo $display["category_name"] ?></td>
                <td><?php echo $display["product_des"] ?></td>
                <td><?php echo $display["emp_name"] ?></td>
                <td><?php echo $display["emp_phone"] ?></td>
                <td><?php echo $display["request_date"] ?></td>
                <?php
                if ($display["pickup_date"] == 'null') {
                    ?>
                    <td><?php echo '---' ?></td>
                    <?php
                } else {
                    ?>
                    <td><?php echo $display["pickup_date"] ?></td>
                    <?php
                }
                ?>
                <td><?php echo $display["status"] ?></td>

                <!-- <td>
                          <input type="checkbox" name="select[]" value="<?php echo $display['request_id']; ?>">
                        </td> -->




            </tr>
            <?php
        }
        ?>
        <!-- <tr>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td>

                        <button type="submit" class="btn btn-primary" name="accept">Accept</button>

                        <button type="submit" class="btn btn-danger" name="reject">Reject</button>
                      </td>
                    </tr> -->


    </tbody>
</table>
</div>
</div>
</div>
<?php
include_once("footer.php");
?>