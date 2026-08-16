<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Monitoring Kesehatan Ayam</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.css" rel="stylesheet">
    <link rel="stylesheet" href="text/css" href="assets/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

</head>

<style type="text/css">
    
</style>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav sidebar sidebar-dark accordion" style="background-color: 	#D2691E;" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php">
                <img src="img/hen.png" alt="Tomat" width="50" height="50">
                <div class="sidebar-brand-text mx-3">Monitoring Kesehatan Ayam</div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item active">
                <a class="nav-link" href="index.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item active">
                <a class="nav-link" href="realtime.php">
                    <i class="fas fa-fw fa-table"></i>
                    <span>Data Realtime</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item active">
                <a class="nav-link" href="manajemen.php">
                    <i class="fas fa-fw fa-database"></i>
                    <span>Manajemen Dataset</span></a>
            </li>

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        <!-- Nav Item - Search Dropdown (Visible Only XS) -->
                        <li class="nav-item dropdown no-arrow d-sm-none">
                            <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-search fa-fw"></i>
                            </a>
                            <!-- Dropdown - Messages -->
                            <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in"
                                aria-labelledby="searchDropdown">
                                <form class="form-inline mr-auto w-100 navbar-search">
                                    <div class="input-group">
                                        <input type="text" class="form-control bg-light border-0 small"
                                            placeholder="Search for..." aria-label="Search"
                                            aria-describedby="basic-addon2">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="button">
                                                <i class="fas fa-search fa-sm"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </li>

                        <div class="topbar-divider d-none d-sm-block"></div>

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                                <?php echo $_SESSION['username']; ?>
                                </span>
                                <img class="img-profile rounded-circle" src="img/undraw_profile.svg">
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="login.php" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Keluar
                                </a>
                            </div>
                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
             <div class="container-fluid">
                    <!-- Content Row -->
                        <div class="row">
                        <div class="col-xl-4 col-lg-5">
                            <div class="card shadow mb-4">
                                <!-- Card Header - Dropdown -->
                                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h5 class="m-0 font-weight-bold" style="color: #D2691E;">Total Ayam</h5>
                                </div>
                                <!-- Card Body -->
                                <div class="card-body text-center">
                                <h1 class="font-weight-bold text-dark">
                                 🐔 <span id="totalAyam">0</span> Ekor
                                </h1>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-5">
                     <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h5 class="m-0 font-weight-bold" style="color: #D2691E">Kondisi Sehat</h5>
                        </div>
                        <div class="card-body text-center">
                        <h1 class="font-weight-bold text-success">
                            ✅ <span id="healthy">0</span> Ekor
                        </h1>
                        </div>
                    </div>
                    
                    </div>

                    <div class="col-xl-4 col-lg-5">
                     <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h5 class="m-0 font-weight-bold" style="color: #D2691E">Terindikasi CRD</h5>
                        </div>
                        <div class="card-body text-center">
                       <h1 class="font-weight-bold text-danger">
                        ❌ <span id="sick">0</span> Ekor
                        </h1>
                        </div>
                    </div>
                    
                    </div>

                 </div>

                <div class="row">

                    <div class="col-xl-12 col-lg-5">
                            <div class="card shadow mb-3">
                                <!-- Card Header - Dropdown -->
                                <div
                                    class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h5 class="m-0 font-weight-bold" style="color: #D2691E;">Alarm</h5>
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">
                                     <div id="alarmContainer"></div>
                                </div>
                            </div>
                    </div>
                </div>    
                        
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="font-weight-bold">
                            Pilih Ayam Untuk Menampilkan Grafik
                        </label>
                        <select id="rfid" class="form-control">
                        </select>
                    </div>
                </div>
                    <!-- Content Row -->

                <div class="row">
                    <!-- Grafik Temperature -->
                    <div class="col-xl-6">
                        <div class="card shadow mb-3">
                            <div class="card-header">
                                <h5 class="font-weight-bold m-0" style="color:#D2691E">
                                    🌡 Grafik Suhu
                                </h5>
                            </div>
                            <div class="card-body">
                                <canvas id="grafik"></canvas>
                            </div>
                        </div>
                    </div>
                    <!-- Grafik BPM -->
                    <div class="col-xl-6">
                        <div class="card shadow mb-3">
                            <div class="card-header">
                                <h5 class="font-weight-bold m-0" style="color:#D2691E">
                                    ❤️ Grafik BPM
                                </h5>
                            </div>
                            <div class="card-body">
                                <canvas id="grafik2"></canvas>
                            </div>
                        </div>
                    </div>
                    <!-- Grafik Acceleration -->
                    <div class="col-xl-6">
                        <div class="card shadow mb-3">
                            <div class="card-header">
                                <h5 class="font-weight-bold m-0" style="color:#D2691E">
                                    📈 Grafik Acceleration
                                </h5>
                            </div>
                            <div class="card-body">
                                <canvas id="grafik3"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
                    
                        

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Dipersembahkan &copy; Politeknik Negeri Malang</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>



    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Anda akan keluar?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Pilih Keluar untuk meninggalkan halaman</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Kembali</button>
                    <a class="btn btn-primary" style="background-color:#D2691E;" href="login.php">Keluar</a>
                </div>
            </div>
        </div>
    </div>

<!-- Bootstrap core JavaScript -->
<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- Core plugin JavaScript -->
<script src="vendor/jquery-easing/jquery.easing.min.js"></script>
<!-- Custom scripts for all pages -->
<script src="js/sb-admin-2.min.js"></script>
<!-- Chart.js -->
<script src="vendor/chart.js/Chart.min.js"></script>
<script>
let chartTemp;
let chartBpm;
let chartAcc;
// =======================
// SUMMARY
// =======================
function loadSummary(){
    $.ajax({
        url:"http://localhost:3000/api/sensor/summary",
        type:"GET",
        dataType:"json",
        success:function(res){
            $("#totalAyam").text(res.data.totalAyam);
            $("#healthy").text(res.data.healthy);
            $("#sick").text(res.data.sick);
        }
    });
}
// =======================
// ALARM
// =======================
function loadAlarm(){
    $.ajax({
        url:"http://localhost:3000/api/sensor/alarm",
        type:"GET",
        dataType:"json",
        success:function(res){
            let html="";
            if(res.total==0){
                html=`
                <div class="alert alert-success mb-0">
                    <i class="fas fa-check-circle"></i>
                    Tidak ada alarm.
                </div>
                `;
            }else{
                res.data.forEach(item=>{
                    html+=`
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        Ayam dengan RFID
                        <b>${item.rfid_tag}</b>
                        terindikasi mengalami gejala awal penyakit
                        <b>CRD</b>
                        pada pukul
                        <b>${item.updated_at}</b>
                    </div>
                    `;
                });
            }
            $("#alarmContainer").html(html);
        }
    });
}
// =======================
// RFID DROPDOWN
// =======================
function loadRFID(){
    $.getJSON(
        "http://localhost:3000/api/sensor/rfid",
        function(res){
            let html="";
            res.data.forEach(item=>{
                html += `
                    <option value="${item.rfid_tag}">
                        ${item.rfid_tag}
                    </option>
                `;
            });
            $("#rfid").html(html);
            loadChart($("#rfid").val());
        }
    );
}
// =======================
// LOAD CHART
// =======================
function loadChart(rfid){
    $.getJSON(
        "http://localhost:3000/api/sensor/chart/" + rfid,
        function(res){
            let waktu = [];
            let suhu = [];
            let bpm = [];
            let acc = [];
            res.data.forEach(function(item){
                waktu.push(item.waktu);
                suhu.push(parseFloat(item.temperature));
                bpm.push(parseInt(item.bpm));
                acc.push(parseFloat(item.acceleration));
            });
            drawTemp(waktu, suhu);
            drawBpm(waktu, bpm);
            drawAcc(waktu, acc);
        }
    );
}
// =======================
// DRAW TEMPERATURE
// =======================
function drawTemp(label,data){
    if(chartTemp) chartTemp.destroy();
    chartTemp = new Chart(document.getElementById("grafik"),{
        type:"line",
        data:{
            labels:label,
            datasets:[{
                label:"Temperature",
                data:data,
                borderColor:"red",
                fill:false
            }]
        }
    });
}
// =======================
// DRAW BPM
// =======================
function drawBpm(label,data){
    if(chartBpm) chartBpm.destroy();
    chartBpm = new Chart(document.getElementById("grafik2"),{
        type:"line",
        data:{
            labels:label,
            datasets:[{
                label:"BPM",
                data:data,
                borderColor:"blue",
                fill:false
            }]
        }
    });
}
// =======================
// DRAW ACCELERATION
// =======================
function drawAcc(label,data){
    if(chartAcc) chartAcc.destroy();
    chartAcc = new Chart(document.getElementById("grafik3"),{
        type:"line",
        data:{
            labels:label,
            datasets:[{
                label:"Acceleration",
                data:data,
                borderColor:"green",
                fill:false
            }]
        }
    });
}
// =======================
// EVENT
// =======================
$("#rfid").on("change", function () {

    console.log("RFID dipilih :", $(this).val());

    loadChart($(this).val());

});
// =======================
// LOAD AWAL
// =======================
loadSummary();
loadAlarm();
loadRFID();
setInterval(loadSummary,5000);
setInterval(loadAlarm,5000);
</script>
    

</body>

</html>