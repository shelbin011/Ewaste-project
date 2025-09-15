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
                            <a href='categoryview.php'> <button type="submit"
                                    class="btn btn-primary mr-2">View</button></a>
                        </div>
                        <h4 class="card-title">Category Registration</h4>
                        <form class="forms-sample" action="categoryaction.php" method="post"
                            enctype="multipart/form-data">
                            <div class="form-group">

                                <label for="category">Category Name</label>
                                <input type="text" class="form-control" id="category" name="category"
                                    placeholder="Enter Category Name" required>
                            </div>
                            <div class="form-group">
                                <label for="category_img">Category Image</label>
                                <input type="file" class="form-control" id="category_img" name="category_img" required>
                            </div>
                            <div class="form-group">
                                <label for="category_rate">Category Rate</label>
                                <input type="text" class="form-control" id="category_rate" name="category_rate"
                                    placeholder="Enter Category Rate" required>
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