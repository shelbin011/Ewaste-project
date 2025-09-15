<?php
include("../dboperation.php");
$obj=new dboperation();
$id=$_POST['districtid'];
$s=1;
?>

<table class="table table-hover" id="location" >
<div class="table-responsive">
 
<thead>
<tr>
                          <th>Sl.no</th>
                          <th>Location</th>
                          <th>Edit</th>
                          <th>Delete</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        $sql="SELECT * FROM tbl_location WHERE dis_id='$id'";
                        $res=$obj->executequery($sql);
                        while($display=mysqli_fetch_array($res)){
                         ?> 
                          <tr>
                          <td><?php echo $s++ ?></td>
                            <td><?php echo $display["location_name"]?></td>
                            <td>
                          <a href="locationedit.php?id=<?php echo $display['location_id']?>">
                          <button type="button" class="btn btn-success" name="edit">Edit</button></a></td>
                          <td>
                          <a href="locationdel.php?id=<?php echo $display['location_id']?>" onclick="return confirm('Are you sure to Delete?')">
                            <button type="button" class="btn btn-danger" name="delete">Delete</button></a></td>
                        </tr>
                        <?php
                      }
                      ?>
                      </tbody>
                      </div>
                      </table>