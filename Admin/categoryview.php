<?php
    include("header.php");
    include("../dboperation.php");
    $obj= new dboperation();
    $s=1;
    ?>
     <div class="main-panel">
        <div class="content-wrapper">
          <div class="row">
          <div class="col-lg-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Category</h4>         
                  <a href="category.php"> <button type="button" class="btn btn-primary btn-rounded btn-fw"><span style="color:white">Add</span></button></a>
                  <div class="table-responsive">
                    <table class="table table-hover">
                      <thead>
                        <tr>
                          <th>Sl.no</th>
                          <th>Category</th>
                          <th>Category Image</th>
                          <th>Category Rate</th>
                          <th>Edit</th>
                          <th>Delete</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        $sql="SELECT*FROM tbl_category";
                        $res=$obj->executequery($sql);
                        while($display=mysqli_fetch_array($res)){
                         ?> 
                          <tr>
                          <td><?php echo $s++?></td>
                            <td><?php echo $display["category_name"]?></td>
                            <td>
                            <img src="../Uploads/<?php echo $display['category_img'];?>"
                              style="width:100px;height:100px;" alt="category Image">
                           </td>
                           <td><?php echo $display["category_rate"]?></td>
                           <td>
                          <a href="categoryedit.php?id=<?php echo $display['category_id']?>">
                          <button type="button" class="btn btn-success" name="edit">Edit</button></a></td>
                          <td>
                          <a href="categorydel.php?id=<?php echo $display['category_id']?>" onclick="return confirm('Are you sure to Delete?')">
                          <button type="button" class="btn btn-danger" name="delete">Delete</button></a></td>
                        </tr>
                        <?php
                      }
                      ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
    <?php
    include("footer.php");
    ?>
                            
