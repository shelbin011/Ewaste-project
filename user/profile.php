<?php
session_start();
$userid = $_SESSION["user_id"];
include_once("header.php");
include_once("../dboperation.php");
$obj = new dboperation();
$s = 1;
$sql = "SELECT * FROM tbl_user u inner join tbl_location l on u.location_id=l.location_id inner join tbl_district d on l.dis_id=d.dis_id where user_id=$userid";
$res = $obj->executequery($sql);
$display = mysqli_fetch_array($res);
?>
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <div class="bg-primary mb-3 mx-auto" style="width: 60px; height: 2px;"></div>
            <h1 class="display-5 mb-5">Profile Details</h1>
        </div>

        <!-- Form Start -->
        <div class="d-flex justify-content-center align-items-center" style="height: 450px;">
            <div class="col-lg-6">
                <div class="quote-text py-5 wow fadeIn" data-wow-delay="0.5s">
                    <div class="bg-light p-5 rounded shadow">
                        <form action="profileedit.php" method="POST">
                            <div class="row g-3">
                                <!-- Full width for each input field with labels on the left -->
                                <div class="col-12">
                                    <div class="row">
                                        <div class="col-4 d-flex align-items-center">
                                            <label for="name" class="form-label mb-0">Name</label>
                                        </div>
                                        <div class="col-8">
                                            <input type="text" id="name" class="form-control border-0" value="<?php echo $display['user_name']; ?>" style="height: 55px;" readonly>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="row">
                                        <div class="col-4 d-flex align-items-center">
                                            <label for="email" class="form-label mb-0">Email</label>
                                        </div>
                                        <div class="col-8">
                                            <input type="email" id="email" class="form-control border-0" value="<?php echo $display['user_email']; ?>" style="height: 55px;" readonly>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="row">
                                        <div class="col-4 d-flex align-items-center">
                                            <label for="mobile" class="form-label mb-0">Mobile</label>
                                        </div>
                                        <div class="col-8">
                                            <input type="text" id="mobile" class="form-control border-0" value="<?php echo $display['user_phone']; ?>" style="height: 55px;" readonly>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="row">
                                        <div class="col-4 d-flex align-items-center">
                                            <label for="address" class="form-label mb-0">District</label>
                                        </div>
                                        <div class="col-8">
                                            <input type="text" id="address" class="form-control border-0" value="<?php echo $display['dis_name']; ?>" style="height: 55px;" readonly>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="row">
                                        <div class="col-4 d-flex align-items-center">
                                            <label for="service" class="form-label mb-0">Location</label>
                                        </div>
                                        <div class="col-8">
                                            <input type="text" id="service" class="form-control border-0" value="<?php echo $display['location_name']; ?>" style="height: 55px;" readonly>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <button class="btn btn-primary w-100 py-3" type="submit" name="submit">Edit</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- Form End -->

    </div>
</div>

<?php
include_once("footer.php");
?>
