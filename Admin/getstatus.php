<?php
include("../dboperation.php");
$obj = new dboperation();
$id = $_POST['sid'];
$s = 1;
$sql = "SELECT * FROM tbl_request r inner join tbl_user u on r.user_id=u.user_id inner join tbl_category c on r.category_id=c.category_id inner join tbl_location l on r.location_id=l.location_id where r.status='$id'";
$res = $obj->executequery($sql);
?>
<table class="table table-hover" id="requestid">
    <thead>
        <tr>
            <th>Sl.no</th>
            <th>User</th>
            <th>Category</th>
            <th>Description</th>
            <th>Product Image</th>
            <th>Location</th>
            <th>Requested Date</th>
            <th>Status</th>

            <th>Payment</th>
        </tr>
    </thead>
    <tbody>
        <!-- <form action="requestassign.php" method="post"> -->

        <?php
        while ($display = mysqli_fetch_array($res)) {
            ?>
            <tr>
                <td><?php echo $s++ ?></td>
                <td><?php echo $display["user_name"] ?></td>
                <td><?php echo $display["category_name"] ?></td>
                <td><?php echo $display["product_des"] ?></td>
                <td>
                    <img src="../Uploads/<?php echo $display['product_img']; ?>" style="width:100px;height:100px;"
                        alt="product image">
                </td>
                <td><?php echo $display["location_name"] ?></td>
                <td><?php echo $display["request_date"] ?></td>
                <td><?php echo $display["status"] ?></td>

                <td>
                    <?php if ($display["status"] === "Collected"): ?>
                        <a href="payment.php?id=<?php echo $display['request_id'] ?>">
                            <button type="button" class="btn btn-primary" name="pay">Pay Now</button>
                        </a>
                        <a href="sendmail.php?id=<?php echo $display['request_id'] ?>">
                            <button type="button" class="btn btn-warning" name="request">SendRequest</button>
                        </a>
                    <?php else: ?>
                        <span>N/A</span>
                    <?php endif; ?>
                </td>



            </tr>
            <?php
        }
        ?>
        <tr>
            <td></td>

        </tr>
        <!-- </form> -->

    </tbody>
</table>