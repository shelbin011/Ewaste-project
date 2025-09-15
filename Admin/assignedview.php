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
    $("#status").change(function () {
      var status = $(this).val();
      //  alert(locationid);
      $.ajax({
        url: "getstatus.php",
        method: "POST",
        data: {
          sid: status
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
            <h4 class="card-title">Assigned Requests</h4>
            <!-- <a href="category.php"> <button type="button" class="btn btn-primary btn-rounded btn-fw"><span style="color:white">Add</span></button></a> -->
            <div class="table-responsive">

              <label>Status</label>
              <select class="form-control" id="status" name="status">
                <option value="Assigned">Assigned</option>
                <option value="Collected">Collected</option>
                <option value="Paid">Paid</option>
                <option value="Recycled">Recycled</option>
                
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
              $sql = "SELECT * FROM tbl_request r inner join tbl_user u on r.user_id=u.user_id inner join tbl_category c on r.category_id=c.category_id inner join tbl_location l on r.location_id=l.location_id where r.status ='Assigned'";
              $res = $obj->executequery($sql);
              ?>
              <form action=".php" method="post">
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
                        <span>N/A</span>
                        </td>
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