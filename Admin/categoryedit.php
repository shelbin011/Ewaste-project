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
            <h4 class="card-title">Category Edit</h4>
            <p class="card-description">
            </p>
            <form class="forms-sample" action="categoryeditaction.php" method="POST" enctype="multipart/form-data">
            <?php
            $sql="SELECT * FROM tbl_category WHERE category_id='$id'";
                $res=$obj->executequery($sql);
                while($display=mysqli_fetch_array($res))
                {
                ?>
              <div class="form-group">
                <label for="name">Category Name</label>
                <input type="text" class="form-control" value="<?php echo $display['category_name'] ?>" name="name" placeholder="Enter Category Name" required>
              </div>
              <div class="form-group">
                      <label for="category_img">Category Image</label>
                      <input type="file" class="form-control" id="category_img" name="category_img" required>
                      <img src="../Uploads/<?php echo $display['category_img'];?>"
                              style="width:100px;height:100px;" alt="category Image">
              </div>
              <div class="form-group">
                <label for="category_rate">Category Rate</label>
                <input type="text" class="form-control" value="<?php echo $display['category_rate'] ?>" name="category_rate" placeholder="Enter Category Rate" required>
              </div>
              <button type="submit" name="submit" id="submit" class="btn btn-primary mr-2">Save</button>
              <!-- <button class="btn btn-light">Cancel</button> -->
              <input type="hidden" name="id" value="<?php echo $display['category_id']; ?>">
              <?php
                }
              ?>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
  <?php
  include_once ("footer.php");
  ?>