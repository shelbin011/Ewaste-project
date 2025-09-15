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
                  <h4 class="card-title">Employee</h4>         
                  <a href="employeereg.php"> <button type="button" class="btn btn-primary btn-rounded btn-fw"><span style="color:white">Add</span></button></a>
                  <div class="table-responsive">
                    <table class="table table-hover">
                      <thead>
                        <tr>
                          <th>Sl.no</th>
                          <th>Name</th>
                          <th>District</th>
                          <th>Location</th>
                          <th>Contact Number</th>
                          <th>Registration Date</th>
                          <th>Status</th>
                          <th>Delete</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        $sql= "SELECT * FROM tbl_employee e inner join tbl_location l on e.location_id=l.location_id inner join tbl_district d on d.dis_id=l.dis_id";
                        $result=$obj->executequery($sql);
                        while($display=mysqli_fetch_array($result)){
                        ?> 
                          <tr>
                          <td><?php echo $s++?></td>
                          <td><?php echo $display["emp_name"]?></td>
                          <td><?php echo $display["dis_name"]?></td>
                          <td><?php echo $display["location_name"]?></td>
                          <td><?php echo $display["emp_phone"]?></td>
                          <td><?php echo $display["emp_regdate"]?></td>
                          <td><?php echo $display["emp_status"]?></td>
        
                          <td>
                          <a href="employeedel.php?id=<?php echo $display['emp_id']?>" onclick="return confirm('Are you sure to Delete?')">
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