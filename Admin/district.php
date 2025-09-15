<?php
include_once ("header.php");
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
                            <a href='districtview.php'> <button type="submit"
                                    class="btn btn-primary mr-2">View</button></a>
                        </div>
                        <h4 class="card-title">District Details</h4>

                        <form class="forms-sample" action="districtaction.php" method="post">
                            <div class="form-group">
                                <label for="district">District Name</label>
                                <div>
                                    <input type="text" class="form-control" id="district" name="district"
                                        placeholder="Enter District Name" required>
                                </div>
                                <div style="margin-top:30px; margin-left:10px;">

                                    <button type="submit" name="submit" class="btn btn-primary mr-2">Add</button>
                                </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
include_once ('footer.php');
?>