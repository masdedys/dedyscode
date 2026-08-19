<?php
$conn=mysqli_connect("localhost","root","","exampledb");
$query="select*from account";
$result=mysqli_query($conn,$query);
$chartdata='';
while($row=mysqli_fetch_array($result)){
    $chartdata .= "{year:'".$row["year"]."',profit:".$row["profit"].",purcase:".$row["purcase"].",sale:".$row["sale"]."}, ";
}
$chartdata=substr($chartdata,0,-2);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chart | masdedys.github.io</title>
    <link rel="shortcut icon" href="../../assets/img/logo.png" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
    <link rel="stylesheet" href="morris.js-0.5.1/morris.css">
    <script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.0/jquery.min.js"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/raphael/2.1.0/raphael-min.js"></script>
    <script src="morris.js-0.5.1/morris.min.js"></script>
    <link rel="stylesheet" href="../../assets/css/style.css" />
</head>
<body>
    <div class="container">
        <div class="row d-flex justify-content-center align-items-center" style="height: 85vh;">
            <div class="col-md-8 text-center">
                <h2>Chart</h2>      
                <div id="chart"></div>
            </div>
        </div>
    </div>
    <!-- copyright start -->
      <div class="copyright container-fluid">
            <div class="copyright-item container">
                <div class="row">
                    <div class="col-md text-dark">
                        <small>&copy;2026&nbsp;<a href="https://masdedys.github.io/">masdedys.github.io</a>, All Rights Reserved</small>
                    </div>
                </div>
            </div>
      </div>
    <!-- copyright end -->


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"></script>
</body>
</html>
<script>
    Morris.Line({
        element:'chart',
        data:[<?php echo $chartdata; ?>],
        xkey:'year',
        ykeys:['profit','purcase','sale'],
        labels:['Laba','Pembelian','Penjualan'],
        hideHower:'auto',
        stacked:true
    })
</script>