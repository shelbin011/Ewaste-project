<?php
include_once ('header.php');
include ("../dboperation.php");
$obj = new dboperation(); ?>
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
<div class="main-panel">
  <div class="content-wrapper">
    <div class="row" style="width:1000px;">
      <div class="col-md-10 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">
            <div class="d-flex justify-content-end">
              <a href='employeeview.php'> <button type="submit" class="btn btn-primary mr-2">View</button></a>
            </div>
            <h4 class="card-title">Employee Registration</h4>
            <form class="forms-sample" action="employeeregaction.php" method="POST" enctype="multipart/form-data">
              <div class="form-group">
                <label for="exampleInputUsername1">Name</label>
                <input type="text" class="form-control" id="exampleInputUsername1" placeholder="Name" name="emp_name"
                  required>
              </div>
              <div class="form-group">
                <label for="districtid" class="label">District</label>
                <select class="form-control" id="districtid" name="districtid" required>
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
              </div>
              <div class="form-group">
                <label for="locationid" class="label">Location</label>
                <select class="form-control" id="locationid" name="locationid" required>
                  <option value="0">-----Select Location-----</option>
                  <!-- Location options will be dynamically populated based on selected district -->
                </select>
              </div>
              <div class="form-group">
                <label for="exampleInputEmail1">Email address</label>
                <input type="email" class="form-control" id="exampleInputEmail1" placeholder="Email" name="emp_email"
                  required>
              </div>
              <div class="form-group">
                <label for="exampleInputName1">Contact Number</label>
                <input type="text" class="form-control" placeholder="Contact Number" name="emp_phone" pattern="[0-9]{10}" required>
              </div>
              <div class="form-group">
                <label for="exampleInputUsername1">Username</label>
                <input type="text" class="form-control" id="exampleInputUsername1" placeholder="Name" name="username"
                  required>
              </div>
              <div class="form-group">
                <label for="exampleInputPassword1">Password</label>
                <input type="password" class="form-control" id="exampleInputPassword1" placeholder="Password"
                  name="password" required>
              </div>

              <div class="form-group">
                <label>File upload</label>
                <input type="file" name="img" class="file-upload-default" required>
                <div class="input-group col-xs-12">
                  <input type="text" class="form-control file-upload-info" disabled placeholder="Upload Image">
                  <span class="input-group-append">
                    <button class="file-upload-browse btn btn-primary" type="button">Upload</button>
                  </span>
                </div>
              </div>
              <!-- <div class="form-group">
                <label for="emp_img">Employee Image</label>
                <input type="file" class="form-control" id="emp_img" name="emp_img">
              </div> -->

              <button type="submit" name="submit" class="btn btn-primary mr-2">Save</button>
              <!-- <button class="btn btn-light">Cancel</button> -->
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <?php
  include_once ('footer.php');
  ?>