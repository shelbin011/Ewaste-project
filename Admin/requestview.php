<?php
include ("header.php");
include ("../dboperation.php");
$obj = new dboperation();
$s = 1;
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
<script>
  $(document).ready(function () {
    // alert('hi');
    $("#locationid").change(function () {
      var locationid = $(this).val();
      //  alert(locationid);
      $.ajax({
        url: "getrequest.php",
        method: "POST",
        data: {
          rid: locationid
        },
        success: function (response) {
          $("#requestid").html(response);
        },
        error: function () {
          $("#requestid").html("Error occurred while getting location!");
        }
      });
    });
  });
</script>
<div class="main-panel">
  <div class="content-wrapper">
    <div class="row">
      <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">
            <h4 class="card-title">Requests</h4>
            <!-- <a href="category.php"> <button type="button" class="btn btn-primary btn-rounded btn-fw"><span style="color:white">Add</span></button></a> -->
            <div class="table-responsive">

              <label>District</label>
              <select class="form-control" id="districtid" name="districtid">
                <option value="0">-----Select District-----</option>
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
              <br>

              <label>Location</label>
              <select class="form-control" id="locationid" name="locationid">
                <option value="0">-----Select Location-----</option>
                <!-- Location options will be dynamically populated based on selected district -->
              </select>
              <br>

              <!-- <div class="dropdown">
                    <button class="btn btn-danger btn-lg dropdown-toggle" type="button" id="dropdownMenuSizeButton1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" > Location </button>
                    <div class="dropdown-menu" aria-labelledby="dropdownMenuSizeButton1" >
                    <h6 class="dropdown-header">Settings</h6>
                    <a class="dropdown-item" href="#">Action</a>
                    <a class="dropdown-item" href="#">Another action</a>
                    <a class="dropdown-item" href="#">Something else here</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="#">Separated link</a>
                    </div>
                    </div> -->
              <?php
              $sql = "SELECT * FROM tbl_request r inner join tbl_user u on r.user_id=u.user_id inner join tbl_category c on r.category_id=c.category_id inner join tbl_location l on r.location_id=l.location_id where r.status='Requested'";
              $res = $obj->executequery($sql);
              ?>
              <form action="requestassign.php" method="post">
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

                  </tr>
                </thead>
                <tbody>
                  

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
              </form>
              </tbody>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <?php
  include ("footer.php");
  ?>