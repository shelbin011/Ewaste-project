<?php
include("header.php");
include("../dboperation.php");
$obj = new dboperation();
$id = $_GET['id'];
?>
<!-- [ Main Content ] start -->
<section class="pcoded-main-container">
    <div class="pcoded-content">
        <!-- [ breadcrumb ] start -->
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <!-- <div class="page-header-title">
                            <h5 class="m-b-10">Assigned Requests</h5>
                        </div> -->
                        <!-- <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html"><i class="feather icon-home"></i></a></li>
                            <li class="breadcrumb-item"><a href="#!">Bootstrap Table</a></li>
                            <li class="breadcrumb-item"><a href="#!">Basic Tables</a></li>
                        </ul> -->
                    </div>
                </div>
            </div>
        </div>
        <!-- [ breadcrumb ] end -->
        <!-- [ Main Content ] start -->
        <div class="row">

            <div class="col-md-6">
                <h5 class="mt-5">Status Updation</h5>
                <hr>
                <form action="statusaction.php" method="POST">
                    <?php
                    $sql = "SELECT * FROM tbl_request r inner join tbl_user u on r.user_id=u.user_id inner join tbl_category c on r.category_id=c.category_id inner join tbl_assign a on r.request_id=a.request_id WHERE r.request_id=$id";
                    $res = $obj->executequery($sql);
                    $display = mysqli_fetch_array($res);
                    $request_id = $display['request_id'];
                    ?>

                    <div class="form-group row">
                        <label for="user" class="col-sm-3 col-form-label">User</label>
                        <div class="col-sm-9">
                            <input type="text" readonly class="form-control-plaintext" id="user" value=<?php echo $display["user_name"] ?>>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="category" class="col-sm-3 col-form-label">Category</label>
                        <div class="col-sm-9">
                            <input type="text" readonly class="form-control-plaintext" id="category" value=<?php echo $display["category_name"] ?>>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="des" class="col-sm-3 col-form-label">Product Discription</label>
                        <div class="col-sm-9">
                            <input type="text" readonly class="form-control-plaintext" id="des" value="<?php echo $display["product_des"] ?>">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="adate" class="col-sm-3 col-form-label">Assigned On</label>
                        <div class="col-sm-9">
                            <input type="text" readonly class="form-control-plaintext" id="adate" value=<?php echo $display["assign_date"] ?>>
                        </div>
                    </div>

                    <!-- <div class="form-group row">
                        <label for="pickupdate" class="col-sm-3 col-form-label">Pickup Date</label>
                        <div class="col-sm-9">
                            <input type="date" class="form-control" id="pickupdate" name="pickupdate" Required>
                        </div>
                    </div> -->

                    <div class="form-group row">
                        <label for="status" class="col-sm-3 col-form-label text-left">Status</label>
                        <div class="col-sm-9">
                            <?php
                            if ($display["status"] == 'Assigned') {
                                ?>
                                <div class="input-group">
                                    <select class="custom-select" id="status" name="status" required>
                                        <option selected>Choose...</option>
                                        <option value="Collected">Collected</option>
                                    </select>
                                    <div class="input-group-append">
                                        <button class="btn btn-primary" type="submit">Update</button>
                                        <input type="hidden" name="id" value="<?php echo $request_id; ?>">
                                    </div>
                                </div>
                                <?php
                            } else{ 
                            ?>
                            <div class="input-group">
                                    <select class="custom-select" id="status" name="status" required>
                                        <option selected>Choose...</option>
                                        <option value="Recycled">Recycled</option>
                                    </select>
                                    <div class="input-group-append">
                                        <button class="btn btn-primary" type="submit">Update</button>
                                        <input type="hidden" name="id" value="<?php echo $request_id; ?>">
                                    </div>
                                </div>
                                <?php
                            }
                            ?>
                        </div>
                    </div>

                </form>
            </div>

        </div>
        <!-- [ Main Content ] end -->
    </div>



</section>
<!-- [ Main Content ] end -->


<!-- Required Js -->
<script src="assets/js/vendor-all.min.js"></script>
<script src="assets/js/plugins/bootstrap.min.js"></script>
<script src="assets/js/pcoded.min.js"></script>


</body>

</html>