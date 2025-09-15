<?php
    include("header.php");
    include("../dboperation.php");
    $obj= new dboperation();
    $s=1;
    ?>
    <script src="../jquery-3.6.0.min.js"></script>
  <script>
    $(document).ready(function () {
      // alert('hi');
      $("#district").change(function () {
        var districtid = $(this).val();
        //  alert(districtid);
        $.ajax({
          url: "getlocation.php",
          method: "POST",
          data: {
            districtid: districtid
          },
          success: function (response) {
            $("#location").html(response);
          },
          error: function () {
            $("#location").html("Error occurred while getting location!");
          }
        });
      });
    });
  </script>

     <div class="main-panel">
        <div class="content-wrapper">
          <form method="POST">
          <div class="row">
          <div class="col-lg-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Location</h4>         
                  <a href="location.php"> <button type="button" class="btn btn-primary btn-rounded btn-fw"><span style="color:white">Add</span></button></a>
                 <div style="margin-top:30px;">
                        <label>District</label>
                        <select class="form-control" name="district" id="district">
                          <option value="0">Choose District</option>
                          <?php
                          $sql="SELECT * FROM tbl_district";
                          $res=$obj->executequery($sql);
                          while($row=mysqli_fetch_array($res)){
                          ?>
                          <option value="<?php echo $row['dis_id'];?>"><?php echo $row['dis_name']; ?></option>
                          <?php
                          }
                          ?>
                          </select>
                      
                          <table class="table table-hover" id="location" ></table>
                          </div>
                        </div>
                </div>
              </div>
          
          </div>
          </form>
        </div>
    <?php
    include("footer.php");
    ?>
                            
