<style>
  body {
    font-family: tahoma;
    height: 100vh;
    /* background-image: url(https://picsum.photos/g/3000/2000); */
    background-size: cover;
    background-position: center;
    display: flex;
    align-items: center;
  }

  .our-team {
    padding: 30px 0 40px;
    margin-bottom: 30px;
    background-color: #f7f5ec;
    background-color: white;
    text-align: center;
    overflow: hidden;
    position: relative;
  }

  .our-team .picture {
    display: inline-block;
    height: 130px;
    width: 130px;
    margin-bottom: 50px;
    z-index: 1;
    position: relative;
  }

  .our-team .picture::before {
    content: "";
    width: 100%;
    height: 0;
    border-radius: 50%;
    background-color: #1369ce;
    position: absolute;
    bottom: 135%;
    right: 0;
    left: 0;
    opacity: 0.9;
    transform: scale(3);
    transition: all 0.3s linear 0s;
  }

  .our-team:hover .picture::before {
    height: 100%;
  }

  .our-team .picture::after {
    content: "";
    width: 100%;
    height: 100%;
    border-radius: 50%;
    background-color: #1369ce;
    position: absolute;
    top: 0;
    left: 0;
    z-index: -1;
  }

  .our-team .picture img {
    width: 100%;
    height: auto;
    border-radius: 50%;
    transform: scale(1);
    transition: all 0.9s ease 0s;
  }

  .our-team:hover .picture img {
    box-shadow: 0 0 0 14px #f7f5ec;
    transform: scale(0.7);
  }

  .our-team .title {
    display: block;
    font-size: 15px;
    color: #4e5052;
    text-transform: capitalize;
  }

  .our-team .social {
    width: 100%;
    padding: 0;
    margin: 0;
    background-color: #1369ce;
    position: absolute;
    bottom: -100px;
    left: 0;
    transition: all 0.5s ease 0s;
  }

  .our-team:hover .social {
    bottom: 0;
  }

  .our-team .social li {
    display: inline-block;
  }

  .our-team .social li a {
    display: block;
    padding: 10px;
    font-size: 17px;
    color: white;
    transition: all 0.3s ease 0s;
    text-decoration: none;
  }

  .our-team .social li a:hover {
    color: #1369ce;
    background-color: #f7f5ec;
  }
</style>
<?php
include("header.php");
include("../dboperation.php");
$obj = new dboperation();
$id = 0;
$requestid = $_POST['select'];
if(isset($_POST['accept'])){
foreach ($requestid as $rid) 
{
  $id = $rid;
  break;
}
?>
<div class="main-panel">
  <div class="content-wrapper" style="width: 1257px;">
    <div class="container">
      <h2 class="text-dark font-weight-bold mb-2">Request Assign</h2><br>
      <form action="assignaction.php" method="post">
        <div class="row">
          <!-- <form action="requestaction.php" method="POST" enctype="multipart/form-data"> -->
          <?php
          $sql = "SELECT * FROM tbl_request r inner join tbl_employee e on r.location_id=e.location_id where r.request_id=$id";
          $res = $obj->executequery($sql);
          while ($display = mysqli_fetch_array($res)) {
            $eid=$display['emp_id'];
            $sql1= "SELECT count(*) as employeecount FROM tbl_assign where emp_id=$eid";
            $res1 = $obj->executequery($sql1);
            $display1 = mysqli_fetch_array($res1);
            ?>



            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
              <div class="our-team">
                <div class="picture">
                  <img class="img-fluid" src="../Uploads/<?php echo $display['emp_img']; ?>">
                </div>
                <!-- <?php
                // foreach ($requestid as $rid) {
              
                ?>
                  <input type="hidden" name="request[]" value="<?php echo $rid; ?> ">
                  <?php
                  // }
                  ?> -->
                <div class="team-content">
                  <h3 class="name"><?php echo $display['emp_name']; ?></h3>
                  <h4 class="title">Assigned : <?php echo $display1['employeecount']; ?></h4>
                </div>
                <ul class="social">
                  <li><a href="assignaction.php?<?php
                  foreach ($requestid as $rid) {
                    echo "request_id[]=" . $rid . "&";
                  }
                  ?>empid=<?php echo $display['emp_id']; ?>" aria-hidden="true">Assign</a></li>

                  <!-- <li><a href="https://codepen.io/collection/XdWJOQ/" class="fa fa-twitter" aria-hidden="true"></a></li>
          <li><a href="https://codepen.io/collection/XdWJOQ/" class="fa fa-google-plus" aria-hidden="true"></a></li>
          <li><a href="https://codepen.io/collection/XdWJOQ/" class="fa fa-linkedin" aria-hidden="true"></a></li> -->
                </ul>
              </div>
            </div>
            <?php
          }
          ?>
          <!-- </form> -->
        </div>
      </form>
    </div>
  </div>

<?php
}
if(isset($_POST['reject']))
{
  // if (is_array($requestid)) {
    foreach ($requestid as $req) {
        // Insert each request_id with emp_id and assign_date into tbl_assign
        $sql="UPDATE tbl_request SET status='Rejected' where request_id=$req";
        $res = $obj->executequery($sql);
    }
    if ($res == 1) {
        echo "<script>alert('Reject successfully.');
        window.location='requestview.php'</script>";
    } else {
        // echo "<script>alert('Failed.');
        // window.location='requestview.php'</script>";
    }
// } else {
//     // echo "<script>alert('No valid request IDs provided.');
//     // window.location='requestview.php'</script>";
// }
}
?>
<script src="../../assets/vendors/js/vendor.bundle.base.js"></script>
<!-- endinject -->
<!-- Plugin js for this page -->
<!-- End plugin js for this page -->
<!-- inject:js -->
<script src="../../assets/js/off-canvas.js"></script>
<script src="../../assets/js/hoverable-collapse.js"></script>
<script src="../../assets/js/misc.js"></script>
<?php
include("footer.php");
?>