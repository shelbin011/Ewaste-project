<?php
session_start();
include_once("header.php");
include("../dboperation.php");
$obj = new dboperation();
$categoryid=$_GET['category_id'];

?>
<script src="../jquery-3.6.0.min.js"></script>
  <script>
    $(document).ready(function () {
      // alert('hi');
      $("#districtid").change(function () {
        var districtid = $(this).val();
        //  alert(districtid);
        $.ajax({
          url: "getlocation2.php",
          method: "POST",
          data: {
            id: districtid
          },
          success: function (response) {
            $("#locationid").html(response);
          },
          error: function () {
            $("#locationid").html("Error occurred while getting location!");
          }
        });
      });
    });
  </script>
<!-- Projects Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <div class="bg-primary mb-3 mx-auto" style="width: 60px; height: 2px;"></div>
            <h1 class="display-5 mb-5">Send A Request</h1>
        </div>
        <div class="row justify-content-center" style="margin-top: -39px;"> <!-- Center the form horizontally -->
            <div class="col-lg-6 quote-text py-5 wow fadeIn" data-wow-delay="0.5s">
                <div class="p-lg-5 pe-lg-0">
                    <form action="requestaction.php" method="POST" enctype="multipart/form-data" style="margin-top: -75px;">
                            <div class="row g-3">
                            <!-- <label>Name</label> -->
                            <?php
                            $sql = "SELECT * FROM tbl_user WHERE user_id=" . $_SESSION['user_id'];
                            $res = $obj->executequery($sql);
                            while ($display = mysqli_fetch_array($res)) {
                            ?>
                            <input type="text" class="form-control border-0" placeholder="Name" value="<?php echo $display['user_name']?>" style="height: 55px;" required>
                            <?php
                            }
                            ?>
                            </div> <br>
                            <div class="row g-3">
                                <input type="textarea" class="form-control border-0" id="product_des" name="product_des" placeholder="Product Description" required>
                            </div> <br>
                            <div class="row g-3">
                             <select class="form-select border-0" style="height: 55px;" id="districtid" name="districtid" required>
                             <option value="0">District</option>
                             <!-- Populate district options dynamically -->
                             <?php
                             $sql = "SELECT * FROM tbl_district";
                             $res = $obj->executequery($sql);
                             while ($display = mysqli_fetch_array($res)) {
                             ?>
                             <option value="<?php echo $display["dis_id"]; ?>">
                             <?php echo $display["dis_name"]; ?>
                             </option>
                             <?php
                             }
                             ?>
                             </select>
                            </div> <br>
                            <div class="row g-3">
                              <select class="form-select border-0" style="height: 55px;" id="locationid" name="locationid" required>
                              <option value="0">Location</option>
                              <!-- Location options will be dynamically populated based on selected district -->
                              </select>
                            </div> <br>

                            <div class="row g-3"> 
                            <div class="input-group">
                                <input type="file" class="form-control border-0" id="product_img" name="product_img" aria-describedby="inputGroupFileAddon" required>
                                <label class="input-group-text border-0" for="productImage">Product Image</label>
                            </div>
                            </div><br>
                            <div class="row g-3">
                               <?php
                                $sql1= "SELECT * FROM tbl_category WHERE category_id='$categoryid'";
                                $res = $obj->executequery($sql1);
                                while ($display= mysqli_fetch_array($res)) {
                                ?>
                                <input type="text" class="form-control border-0" id="category_rate" name="category_rate" value="Rate: <?php echo  $display['category_rate']?>" placeholder="Rate" style="height: 55px;" required>
                                <?php
                                }
                                ?>
                            </div><br>
                           
                            <input type="hidden" name="category_id" value="<?php echo $categoryid; ?>">
                            <div class="row g-3"> 
                                <button class="btn btn-primary w-100 py-3" type="submit" name="submit">Send</button>
                            </div> <br>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Projects End -->

<?php
include_once("footer.php");
?>
