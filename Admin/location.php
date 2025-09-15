<?php
include_once ('header.php');
include ("../dboperation.php");
$obj = new dboperation();
?>
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row" style="width:1000px;">
            <div class="col-md-10 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-end">
                            <a href='locationview.php'> <button type="submit"
                                    class="btn btn-primary mr-2">View</button></a>
                        </div>
                        <h4 class="card-title">Location Details</h4>

                        <form class="forms-sample" action="locationaction.php" method="post">
                            <div class="form-group">
                                <label for="district">District</label>
                                <select class="form-control" id="district" name="district" required>
                                    <option value="0">-----select-----</option>
                                    <?php
                                    $sql = "SELECT * From tbl_district";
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
                                <label for="location">Location Name</label>
                                <input type="text" class="form-control" id="location" name="location"
                                    placeholder="Enter Location Name" required>
                            </div>

                            <button type="submit" name="submit" class="btn btn-primary mr-2">Add</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <?php
    include_once ('footer.php');
    ?>