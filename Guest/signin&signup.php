<style>
    body{
	margin:0;
	color:#6a6f8c;
	background:#c8c8c8;
	font:600 16px/18px 'Open Sans',sans-serif;
}
*,:after,:before{box-sizing:border-box}
.clearfix:after,.clearfix:before{content:'';display:table}
.clearfix:after{clear:both;display:block}
a{color:inherit;text-decoration:none}

.login-wrap{
	width:100%;
	margin:auto;
	max-width:525px;
	min-height: 1000px;
	position:relative;
	/* background:url(https://raw.githubusercontent.com/khadkamhn/day-01-login-form/master/img/bg.jpg) no-repeat center; */
	box-shadow:0 12px 15px 0 rgba(0,0,0,.24),0 17px 50px 0 rgba(0,0,0,.19);
}
.login-html{
	width:100%;
    height: 100%;
	position:absolute;
	padding:90px 70px 50px 70px;
	background: rgba(144, 238, 144, 0.9);

}
.login-html .sign-in-htm,
.login-html .sign-up-htm{
	top:0;
	left:0;
	right:0;
	bottom:0;
	position:absolute;
	transform:rotateY(180deg);
	backface-visibility:hidden;
	transition:all .4s linear;
}
.login-html .sign-in,
.login-html .sign-up,
.login-form .group .check{
	display:none;
}
.login-html .tab,
.login-form .group .label,
.login-form .group .button{
	text-transform:uppercase;
}
.login-html .tab{
	font-size:22px;
	margin-right:15px;
	padding-bottom:5px;
	margin:0 15px 10px 0;
	display:inline-block;
	border-bottom:2px solid transparent;
}
.login-html .sign-in:checked + .tab,
.login-html .sign-up:checked + .tab{
	color:green;
	border-color:darkgreen;
}
.login-form{
	min-height:345px;
	position:relative;
	perspective:1000px;
	transform-style:preserve-3d;
}
.login-form .group{
	margin-bottom:15px;
}
.login-form .group .label,
.login-form .group .input,
.login-form .group .button{
	width:100%;
	color:#fff;
	display:block;
}
.login-form .group .input,
.login-form .group .button{
	border:none;
	padding:15px 20px;
	border-radius:25px;
	background: rgba(0, 100, 0, 0.1);

}
.login-form .group input[data-type="password"]{
	text-security:circle;
	-webkit-text-security:circle;
}
.login-form .group .label{
	color:green;
	font-size:12px;
}
.login-form .group .button{
	background: rgba(0, 100, 0, 0.5);
}
.login-form .group label .icon{
	width:15px;
	height:15px;
	border-radius:2px;
	position:relative;
	display:inline-block;
	background:rgba(255,255,255,.1);
}
.login-form .group label .icon:before,
.login-form .group label .icon:after{
	content:'';
	width:10px;
	height:2px;
	background:#fff;
	position:absolute;
	transition:all .2s ease-in-out 0s;
}
.login-form .group label .icon:before{
	left:3px;
	width:5px;
	bottom:6px;
	transform:scale(0) rotate(0);
}
.login-form .group label .icon:after{
	top:6px;
	right:0;
	transform:scale(0) rotate(0);
}
.login-form .group .check:checked + label{
	color:#fff;
}
.login-form .group .check:checked + label .icon{
	background:#1161ee;
}
.login-form .group .check:checked + label .icon:before{
	transform:scale(1) rotate(45deg);
}
.login-form .group .check:checked + label .icon:after{
	transform:scale(1) rotate(-45deg);
}
.login-html .sign-in:checked + .tab + .sign-up + .tab + .login-form .sign-in-htm{
	transform:rotate(0);
}
.login-html .sign-up:checked + .tab + .login-form .sign-up-htm{
	transform:rotate(0);
}

.hr{
	height:2px;
	margin:60px 0 50px 0;
	background: rgba(0, 100, 0, 0.1);
}
.foot-lnk{
	text-align:center;
}
</style>
<?php
include_once("../dboperation.php");
$obj=new dboperation();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>EMS</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500&family=Roboto:wght@500;700;900&display=swap" rel="stylesheet"> 

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/lightbox/css/lightbox.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>


<script src="../jquery-3.6.0.min.js"></script>
  <script>
    $(document).ready(function () {
      // alert('hi');
      $("#districtid").change(function () {
        var districtid = $(this).val();
        //  alert(districtid);
        $.ajax({
          url: "getlocation.php",
          method: "POST",
          data: {
            id: districtid
          },
          success: function (response) {
            $("#locationid").html(response);
          },
          error: function () {
            $("#locationid").html("Error occurred while getting location!");
          }
        });
      });
    });
  </script>
<form method="POST" action="loginaction.php">
<div class="login-wrap">
	<div class="login-html" style="height: 1000px;">
		<input id="tab-1" type="radio" name="tab" class="sign-in" checked><label for="tab-1" class="tab">Sign In</label>
		<input id="tab-2" type="radio" name="tab" class="sign-up"><label for="tab-2" class="tab">Sign Up</label>
		<div class="login-form">
			<div class="sign-in-htm">
				<div class="group">
					<label for="user" class="label">Username</label>
					<input id="user" type="text" class="input" name="username" required>
				</div>
				<div class="group">
					<label for="pass" class="label">Password</label>
					<input id="pass" type="password" class="input" data-type="password" name="password" required>
				</div>
				<!-- <div class="group">
					<input id="check" type="checkbox" class="check" checked>
					<label for="check"><span class="icon"></span> Keep me Signed in</label>
				</div> -->
				<div class="group">
					<input type="submit" class="button" value="Sign In">
				</div>
				<div class="hr"></div>
				<div class="foot-lnk">
					<a href="forgotpass.php">Forgot Password?</a>
				</div><br>
				<div class="foot-lnk">
					<a href="Guesthome.php">Go Back</a>
				</div>
			</div>
</form>
<form method="POST" action="userregaction.php" enctype="multipart/form-data">
    <div class="sign-up-htm">
        <div class="group">
            <label for="name" class="label">Name</label>
            <input id="name" type="text" class="input" name="user_name" required>
        </div>
        <div class="group">
            <label for="email" class="label">Email Address</label>
            <input id="email" type="email" class="input" name="user_email" required>
        </div>
        <div class="group">
            <label for="phone" class="label">Phone No</label>
            <input id="phone" type="text" class="input" name="user_phone" pattern="[0-9]{10}" required>
        </div>
        <div class="group">
            <label for="districtid" class="label">District</label>
            <select class="input" id="districtid" name="districtid" required>
                <option value="0">-----Select District-----</option>
                <!-- Populate district options dynamically -->
                <?php
                $sql = "SELECT * FROM tbl_district";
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
        <div class="group">
            <label for="locationid" class="label">Location</label>
            <select class="input" id="locationid" name="locationid" required>
                <option value="0" selected disabled>-----Select Location-----</option>
                <!-- Location options will be dynamically populated based on selected district -->
            </select>
        </div>
        <div class="group">
            <label for="username" class="label">Username</label>
            <input id="username" type="text" class="input" name="username" required>
        </div>
        <div class="group">
            <label for="password" class="label">Password</label>
            <input id="password" type="password" class="input" data-type="password" name="password" required>
        </div>
		<div class="group">
            <label for="id_proof" class="label">ID Proof</label>
            <input type="file" class="input" id="id_proof" name="id_proof" required>
        </div>
        <div class="group">
            <input type="submit" class="button" value="Sign Up">
        </div>
    </div>
</form>
