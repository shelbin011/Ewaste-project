<?php
include("header.php");
include("../dboperation.php");
$obj=new dboperation();
$id=$_GET['id'];
?>
<div class="main-panel">
  <div class="content-wrapper">
    <div class="row">
      <div class="col-12 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">
            <h4 class="card-title">Location Edit</h4>
            <p class="card-description">
            </p>
            <form class="forms-sample" action="locationeditaction.php" method="POST">
            <?php
                $sql="SELECT * FROM tbl_location l inner join tbl_district d on l.dis_id=d.dis_id WHERE location_id='$id'";
                $res=$obj->executequery($sql); 
                $display=mysqli_fetch_array($res);
                ?>
                 <div class="form-group">
                <label for="exampleInputName1">District</label>
                <input type="text" class="form-control" value="<?php echo $display['dis_name'] ?>" name="name" readonly placeholder="Enter Location Name" required>
              </div>
                <div class="form-group">
                <label for="exampleInputName1">Location Name</label>
                <input type="text" class="form-control" value="<?php echo $display['location_name'] ?>" name="name" placeholder="Enter Location Name" required>
              </div>
              <button type="submit" name="submit" class="btn btn-primary mr-2">Save</button>
              <!-- <button class="btn btn-light">Cancel</button> -->
              <input type="hidden" name="id" value="<?php echo $id; ?>">
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
  <?php
  include_once ("footer.php");
  ?>