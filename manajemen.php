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

    <!-- Custom fonts for this template -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap4.min.css">

   
</head>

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

                     <!-- DataTales Example -->
                     <div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between">
        <h5 class="m-0 font-weight-bold" style="color:#D2691E">
            Manajemen Dataset Training
        </h5>
        <div>
            <button
                class="btn btn-success"
                id="btnTambah">
                <i class="fas fa-plus"></i>
                Tambah Data
            </button>
            <button
                class="btn btn-primary"
                id="btnTrain">
                <i class="fas fa-brain"></i>
                Train Model AI
            </button>
        </div>
    </div>
    <div class="card-body">
        <table
            id="tblTraining"
            class="table table-bordered table-hover">
            <thead>
            <tr>
                <th>No</th>
                <th>Suhu (°C)</th>
                <th>BPM</th>
                <th>Acceleration</th>
                <th>Label</th>
                <th>Dibuat</th>
                <th>Aksi</th>
            </tr>
            </thead>
        </table>
    </div>
</div>
<!-- Modal Tambah/Edit -->
<div class="modal fade" id="modalTraining">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 id="judulModal">Tambah Dataset</h5>
                <button class="close" data-dismiss="modal">
                    &times;
                </button>
            </div>

            <div class="modal-body">

                <input type="hidden" id="id">

                <div class="form-group">
                    <label>Suhu</label>
                    <input type="number" step="0.1"
                        id="temperature"
                        class="form-control">
                </div>

                <div class="form-group">
                    <label>BPM</label>
                    <input type="number"
                        id="bpm"
                        class="form-control">
                </div>

                <div class="form-group">
                    <label>Acceleration</label>
                    <input type="number"
                        step="0.01"
                        id="acceleration"
                        class="form-control">
                </div>

                <div class="form-group">
                    <label>Label</label>

                    <select
                        id="label"
                        class="form-control">

                        <option value="Healthy">Healthy</option>
                        <option value="Warning">Warning</option>
                        <option value="Sick">Sick</option>

                    </select>

                </div>

            </div>

            <div class="modal-footer">

                <button
                    class="btn btn-secondary"
                    data-dismiss="modal">
                    Batal
                </button>

                <button
                    class="btn btn-success"
                    id="btnSimpan">

                    Simpan

                </button>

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

<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

<script src="js/sb-admin-2.min.js"></script>

<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap4.min.js"></script>

    <script>
let table;
let mode="add";

$(document).ready(function(){

    table=$("#tblTraining").DataTable({

        ajax:{
            url:"http://localhost:3000/api/training",
            dataSrc:"data"
        },

        columns:[

            {
                data:null,
                render:function(data,type,row,meta){
                    return meta.row+1;
                }
            },

            {data:"temperature"},

            {data:"bpm"},

            {data:"acceleration"},

            {data:"label"},

            {data:"created_at"},

            {
                data:null,
                render:function(data){

                    return `
                    <button
                        class="btn btn-warning btn-sm edit"
                        data-id="${data.id}">
                        Edit
                    </button>

                    <button
                        class="btn btn-danger btn-sm hapus"
                        data-id="${data.id}">
                        Hapus
                    </button>
                    `;

                }
            }

        ]

    });

});

$("#btnTambah").click(function(){

    mode="add";

    $("#judulModal").text("Tambah Dataset");

    $("#id").val("");

    $("#temperature").val("");

    $("#bpm").val("");

    $("#acceleration").val("");

    $("#label").val("Healthy");

    $("#modalTraining").modal("show");

});

$("#btnSimpan").click(function(){

    let url;
    let method;

    if(mode=="add"){

        url="http://localhost:3000/api/training";

        method="POST";

    }else{

        url="http://localhost:3000/api/training/"+$("#id").val();

        method="PUT";

    }

    $.ajax({

        url:url,

        type:method,

        contentType:"application/json",

        data:JSON.stringify({

            temperature:$("#temperature").val(),

            bpm:$("#bpm").val(),

            acceleration:$("#acceleration").val(),

            label:$("#label").val()

        }),

        success:function(){

            $("#modalTraining").modal("hide");

            table.ajax.reload(null,false);

            alert("Berhasil");

        }

    });

});

$("#tblTraining").on("click",".edit",function(){

    mode="edit";

    $("#judulModal").text("Edit Dataset");

    let data=table.row($(this).parents("tr")).data();

    $("#id").val(data.id);

    $("#temperature").val(data.temperature);

    $("#bpm").val(data.bpm);

    $("#acceleration").val(data.acceleration);

    $("#label").val(data.label);

    $("#modalTraining").modal("show");

});

$("#tblTraining").on("click",".hapus",function(){

    if(!confirm("Yakin ingin menghapus?"))
        return;

    let id=$(this).data("id");

    $.ajax({

        url:"http://localhost:3000/api/training/"+id,

        type:"DELETE",

        success:function(){

            table.ajax.reload(null,false);

        }

    });

});

$("#btnTrain").click(function(){

    if(!confirm("Train model sekarang?"))
        return;

    $("#btnTrain")
        .prop("disabled",true)
        .html("Training...");

    $.ajax({

        url:"http://localhost:3000/api/training/train",

        type:"POST",

        success:function(res){

            alert(res.message);

        },

        complete:function(){

            $("#btnTrain")
                .prop("disabled",false)
                .html('<i class="fas fa-brain"></i> Train Model AI');

        }

    });

});


    </script>

</body>

</html>
