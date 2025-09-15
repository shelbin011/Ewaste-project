<?php
include_once("../dboperation.php");
$obj=new dboperation();

if(isset($_POST['id']))
{
    $districtid=$_POST['id'];
    $sql="SELECT * FROM tbl_location where dis_id='$districtid'";
    $result=$obj->executequery($sql);
    ?>
  
  <select class="form-control" id="locationid" name="locationid">
                        <option value='0' selected disabled>Location</option>
                    <?php
                    while ($res= mysqli_fetch_array($result)) {
                      ?>
                      <option value="<?php echo $res['location_id']; ?>"><?php echo $res['location_name']; ?></option>
                      <?php
                    }
                    ?>
                  </select>
                      </div>


<?php
}
?>