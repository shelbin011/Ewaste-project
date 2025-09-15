<?php
session_start();
include_once('header.php');
include("../dboperation.php");
$obj = new dboperation();
$s = 1;
$id = 0;
?>
<style>
    /* Modal background */
    .modal {
        display: none;
        /* Hidden by default */
        position: fixed;
        /* Stay in place */
        z-index: 1;
        /* Sit on top */
        left: 0;
        top: 0;
        width: 100%;
        /* Full width */
        height: 100%;
        /* Full height */
        overflow: auto;
        /* Enable scroll if needed */
        background-color: rgba(0, 0, 0, 0.4);
        /* Black with opacity */
    }

    /* Modal Content */
    .modal-content {
        background-color: #fefefe;
        margin: 15% auto;
        /* 15% from the top and centered */
        padding: 20px;
        border: 1px solid #888;
        width: 80%;
        /* Could be more or less, depending on screen size */
        position: relative;
        /* Position relative to ensure the close button is positioned correctly */
    }

    /* The Close Button */
    .close {
        color: #aaa;
        float: right;
        font-size: 28px;
        font-weight: bold;
        cursor: pointer;
        /* Ensure cursor is pointer for clickable element */
    }

    .close:hover,
    .close:focus {
        color: black;
        text-decoration: none;
    }
</style>

<style>
    /* Popup Open button */
    .open-button {
        color: #FFF;
        background: #0066CC;
        padding: 10px;
        text-decoration: none;
        border: 1px solid #0157ad;
        border-radius: 3px;
    }

    .open-button:hover {
        background: #01478e;
    }

    .popup {
        position: fixed;
        top: 0px;
        left: 0px;
        background: rgba(0, 0, 0, 0.75);
        width: 100%;
        height: 100%;
        display: none;
    }

    /* Popup inner div */
    .popup-content {
        width: 700px;
        margin: 0 auto;
        box-sizing: border-box;
        padding: 40px;
        margin-top: 124px;
        box-shadow: 0px 2px 6px rgba(0, 0, 0, 1);
        border-radius: 3px;
        background: #fff;
        position: relative;
    }

    /* Popup close button */
    .close-button {
        width: 25px;
        height: 25px;
        position: absolute;
        top: -10px;
        right: -10px;
        border-radius: 20px;
        background: rgba(0, 0, 0, 0.8);
        font-size: 16px;
        text-align: center;
        color: #fff;
        text-decoration: none;
    }

    .close-button:hover {
        background: rgba(0, 0, 0, 1);
    }

    @media screen and (max-width: 720px) {
        .popup-content {
            width: 90%;
        }
    }
</style>


<!-- [ Main Content ] start -->
<section class="pcoded-main-container">
    <div class="pcoded-content">
        <!-- [ breadcrumb ] start -->
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <!-- <div class="page-header-title">
                            <h5 class="m-b-10">Assigned Requests</h5>
                        </div> -->
                        <!-- <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html"><i class="feather icon-home"></i></a></li>
                            <li class="breadcrumb-item"><a href="#!">Bootstrap Table</a></li>
                            <li class="breadcrumb-item"><a href="#!">Basic Tables</a></li>
                        </ul> -->
                    </div>
                </div>
            </div>
        </div>
        <!-- [ breadcrumb ] end -->
        <!-- [ Main Content ] start -->
        <div class="row">

            <!-- [ stiped-table ] start -->
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Assigned Requests</h5>
                        <!-- <span class="d-block m-t-5">use class <code>table-striped</code> inside table element</span> -->
                    </div>
                    <div class="card-body table-border-style">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Sl no</th>
                                        <th>User</th>
                                        <th>Category</th>
                                        <th>Product Discription</th>
                                        <th>Product Image</th>
                                        <th>Assigned Date</th>
                                        <th>Contact No</th>
                                        <th>Pickup Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php

                                    $sql = "SELECT * FROM tbl_request r inner join tbl_user u on r.user_id=u.user_id inner join tbl_category c on r.category_id=c.category_id inner join tbl_assign a on r.request_id=a.request_id WHERE r.status='Assigned' and emp_id=" . $_SESSION['emp_id'];
                                    $res = $obj->executequery($sql);
                                    while ($display = mysqli_fetch_array($res)) {
                                        $request_id = $display['request_id'];
                                        $image_paths[] = "../upload/" . $display['product_img'];
                                        ?>
                                        <tr>
                                            <td><?php echo $s++ ?></td>
                                            <td><?php echo $display["user_name"] ?></td>
                                            <td><?php echo $display["category_name"] ?></td>
                                            <td><?php echo $display["product_des"] ?></td>
                                            <td>
                                                <img src="../Uploads/<?php echo $display['product_img']; ?>"
                                                    style="width:100px;height:100px;" alt="Product Image"
                                                    class="sizechart-link"
                                                    data-request-id="<?php echo $display['request_id']; ?>"
                                                    data-image-path="../Uploads/<?php echo $display['product_img']; ?>">
                                            </td>

                                            <td><?php echo $display["assign_date"] ?></td>
                                            <td><?php echo $display["user_phone"] ?></td>
                                            <td>
                                                <button class="btn btn-primary pickup-btn"
                                                    data-request-id="<?php echo $request_id; ?>">Pickup</button>
                                            </td>
                                            <?php
                                            if ($display["pickup_date"] == 'null') {
                                                ?>
                                                <td>N/A</td>
                                                <?php
                                            } else {
                                                ?>

                                                <td>
                                                    <a href="statusupdate.php?id=<?php echo $display['request_id'] ?>">
                                                        <button type="button" class="btn  btn-primary">Status</button></a>
                                                </td>
                                                <?php
                                            }
                                            ?>

                                        </tr>
                                        <div id="popup-<?php echo $request_id; ?>" class="popup">
                                            <div class="popup-content">
                                                <form action="pickupaction.php" method="POST">
                                                    <label>Pickup Date</label>
                                                    <input type="date" class="form-control" name="pickup"
                                                        id="pickup-<?php echo $request_id; ?>"
                                                        min="<?php echo date('Y-m-d'); ?>"
                                                        max="<?php echo date('Y-m-d', strtotime('+5 days')); ?>" required>
                                                    <br>
                                                    <button type="submit" class="btn btn-primary">Update</button>
                                                    <input type="hidden" name="id" value="<?php echo $request_id; ?>">
                                                    <a class="close-button" href="javascript:void(0)"
                                                        data-close-popup="popup-<?php echo $request_id; ?>">X</a>
                                                </form>
                                            </div>
                                        </div>

                                        <?php
                                    }
                                    ?>
                                </tbody>
                            </table>

                        </div>
                    </div>
                </div>
            </div>
            <!-- [ stiped-table ] end -->
        </div>


        <!-- [ Main Content ] end -->
        <div id="sizechart-modal" class="modal">
            <div class="modal-content" style="width: 848px;">
                <span class="close">&times;</span>
                <div id="sizechart-images">
                    <!-- Images will be injected here by JavaScript -->
                </div>
            </div>
        </div>
    </div>



</section>
<!-- [ Main Content ] end -->


<!-- Required Js -->
<script src="assets/js/vendor-all.min.js"></script>
<script src="assets/js/plugins/bootstrap.min.js"></script>
<script src="assets/js/pcoded.min.js"></script>

</body>

</html>

<script src="../jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function () {
        // Open Popup
        $('.pickup-btn').on('click', function () {
            var requestId = $(this).data('request-id');
            $('#popup-' + requestId).fadeIn(300);
        });

        // Close Popup
        $(document).on('click', '[data-close-popup]', function () {
            var popupId = $(this).data('close-popup');
            $('#' + popupId).fadeOut(1000);
        });

        // Close popup when clicking outside
        $(window).on('click', function (event) {
            if ($(event.target).hasClass('popup')) {
                $(event.target).fadeOut(1000);
            }
        });
    });
</script>


<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Get modal elements
        var modal = document.getElementById("sizechart-modal");
        var modalContent = document.getElementById("sizechart-images");
        var closeBtn = document.querySelector(".close"); // Use querySelector to get the first element with class 'close'

        // Handle clicks on images
        document.querySelectorAll('.sizechart-link').forEach(function (image) {
            image.onclick = function () {
                var imagePath = this.getAttribute('data-image-path');

                // Clear the modal content and add the clicked image
                modalContent.innerHTML = "";
                var img = document.createElement("img");
                img.src = imagePath;
                img.style.width = "100%"; // Make image responsive
                modalContent.appendChild(img);

                // Display the modal
                modal.style.display = "block";
            };
        });

        // When the user clicks on the close button, close the modal
        closeBtn.onclick = function () {
            modal.style.display = "none";
        };

        // When the user clicks anywhere outside of the modal, close it
        window.onclick = function (event) {
            if (event.target === modal) {
                modal.style.display = "none";
            }
        };
    });

</script>