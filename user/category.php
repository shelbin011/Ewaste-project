<?php
include_once("header.php");
include("../dboperation.php");
$obj = new dboperation();
?>
<!-- Page Header Start -->
<!-- <div class="container-fluid page-header py-5 mb-5">
    <div class="container py-5 text-center"> 
        <h1 class="display-3 text-white mb-3 animated slideInDown">Welcome User</h1>
    </div>
</div> -->
<!-- Page Header End -->

<!-- Projects Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <div class="bg-primary mb-3 mx-auto" style="width: 60px; height: 2px;"></div>
            <h1 class="display-5 mb-5">Select a Category</h1>
        </div>
        <div class="row g-4 portfolio-container">
            <?php
            $sql = "SELECT * FROM tbl_category";
            $res = $obj->executequery($sql);
            while ($display = mysqli_fetch_array($res)) {
            ?>
                <div class="col-lg-4 col-md-6 portfolio-item wow fadeInUp" data-wow-delay="0.1s">
                    <div class="portfolio-inner">
                        <a href="requestpage.php?category_id=<?php echo $display['category_id']?>"><img class="img-fluid w-100" src="../Uploads/<?php echo $display['category_img']; ?>" style="width: 100px; height: 250px;"alt=""></a>
                        <div class="text-center p-4">
                            <p class="text-primary mb-2"><?php echo $display['category_name']; ?></p>
                        </div>
                        <div class="portfolio-text text-center bg-white p-4">
                        <a href="requestpage.php?category_id=<?php echo $display['category_id']?>"> <p class="text-primary mb-2"><?php echo $display['category_name']; ?></p> </a>
                        </div>
                    </div>
                </div>
            <?php
            }
            ?>
        </div>
    </div>
</div>
<!-- Projects End -->

<?php
include_once("footer.php");
?>
