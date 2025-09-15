<?php
include("header.php");
include("../dboperation.php");
$obj = new dboperation();

$sql = "SELECT count(*) as usercount,user_name,location_name FROM tbl_user u inner join tbl_location l on u.location_id=l.location_id  group by l.location_id ";
$result = $obj->executequery($sql);
?>
<!DOCTYPE html>
<html>

<head>
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <script type="text/javascript">
        google.charts.load('current', { 'packages': ['corechart'] });
        google.charts.setOnLoadCallback(drawChart);
        function drawChart() {
            var data = google.visualization.arrayToDataTable([
                ['district', 'Number'],
                <?php
                while ($row = mysqli_fetch_array($result)) {
                    echo "['" . $row["location_name"] . "', " . $row["usercount"] . "],";
                }
                ?>
            ]);
            var options = {
                title: 'Percentage ',
                //is3D:true,  
                pieHole: 0.4

            };
            var chart = new google.visualization.PieChart(document.getElementById('piechart'));
            chart.draw(data, options);
        }  
    </script>
</head>

<body>

    <div class="logo">
        <a href="adminhome.php">
            <br>
            <img src="img/logo.png" alt="">&nbsp; &nbsp;</a>
    </div>
    <div style="width:900px; margin-top:6%">
        <h3 align="center">Pie Chart showing the Count of Users in Each Location</h3>
        <br />
        <div id="piechart" style="width: 900px; height: 500px;"></div>
        <!-- <div class="card">
            <div class="card-body">
                <canvas id="piechart" style="width: 900px; height: 500px;"></canvas>
            </div>
        </div> -->
    </div>

    <!-- <div class="col-lg-6 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Pie chart</h4>
                <canvas id="piechart" style="height:250px"></canvas>
            </div>
        </div>
    </div> -->
    </div>
</body>

</html>
</body>

</html>
<?php
include("footer.php");
?>