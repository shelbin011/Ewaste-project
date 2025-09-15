<?php
include("header.php");
include("../dboperation.php");
$obj = new dboperation();
$s = 1;
?>
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Employee Ewaste Collected Report</h4>
                        <a href="employeereg.php"> <button type="button"
                                class="btn btn-primary btn-rounded btn-fw"><span
                                    style="color:white">Add</span></button></a>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Sl.no</th>
                                        <th>Employee</th>
                                        <th>Location</th>
                                        <th>Total Ewaste Collected</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql = "SELECT count(r.request_id) as collectcount,emp_name,location_name FROM tbl_request r inner join tbl_assign a on r.request_id=a.request_id inner join tbl_employee e on e.emp_id=a.emp_id inner join tbl_location l on l.location_id=e.location_id where r.status in('Collected','Recycled','Paid') group by a.emp_id ";
                                    $result = $obj->executequery($sql);
                                    while ($display = mysqli_fetch_array($result)) {
                                        ?>
                                        <tr>
                                            <td><?php echo $s++ ?></td>
                                            <td><?php echo $display["emp_name"] ?></td>
                                            <td><?php echo $display["location_name"] ?></td>
                                            <td><?php echo $display["collectcount"] ?></td>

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