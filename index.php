<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>SB Admin 2 - Dashboard</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-size: 1rem;
            font-weight: 400;
            line-height: 1.5;
            background-color: white;

        }

        h2 {
            font-size: 21px;
            font-weight: 500;
            margin-top: 20px;
        }

        .container1 {
            padding: 0%;
            padding-bottom: 35px;
            height: auto;
            width: 60%;
            background-color: rgb(255, 255, 255);
            border-radius: 5px;
            box-shadow: 0 .15rem 1.75rem 0 rgba(98, 99, 109, 0.15);
            margin-bottom: 30px;
            border: 1px solid rgb(83, 135, 180);
        }

        .container2 {
            width: 50%;
            margin-top: 20px;
            height: 60px;
            color: white;
            background-color: rgb(51, 122, 183);
        }

        h1 {
            margin-top: 20px;
            padding: 0%;
            font-weight: bold;
        }

        input[type="submit"] {
            width: 150px;
            color: rgb(20, 19, 19);
            background-color: rgb(95, 230, 95);
            font-size: medium;
            border: none;
            font-weight: 700;
            border-radius: 10px;
            height: 30px;
            margin-top: 20px;
        }

        .row {
            display: flex;
            align-items: center;
        }

        .inp {
            width: 50%;
        }
        .inp-3{
            width: 33%;
        }
        .input-text {
            width: 85%;
            height: 35px;
        }

        .inp-1 {
            width: 80%;
        }

        :placeholder-shown {
            padding-left: 10px;
        }
        .row-1 {
            overflow-x: scroll;
    margin-left: 1%;
    padding-right: 30px ;
    display: flex;
    }

    table {
        border:1px solid;
        border-collapse: collapse;
        width: 100%;
        margin-top: 20px;
    }

    th, td {
        font-weight: 700;
    font-style: inherit;
    color: black;
    border: 3px solid #393c9970;
    text-align: left;
    padding: 3px;
    background-color: #eef3f1;
    }

    th {
        background-color: #546ce3;
    color: beige;
    }

    tr:hover {
        background-color: #f5f5f5;
    }
    </style>

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-laugh-wink"></i>
                </div>
                <div class="sidebar-brand-text mx-3">S<sup>park</sup></div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item active">
                <a class="nav-link" href="index.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Addmition Form</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                Interface
            </div>

            <!-- Nav Item - Pages Collapse Menu -->
            <li class="nav-item active">
                <a class="nav-link" href="buttons.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Schools Info</span></a>
            </li>

            <!-- Nav Item - Utilities Collapse Menu -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUtilities"
                    aria-expanded="true" aria-controls="collapseUtilities">
                    <i class="fas fa-fw fa-wrench"></i>
                    <span>Utilities</span>
                </a>
                <div id="collapseUtilities" class="collapse" aria-labelledby="headingUtilities"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Custom Utilities:</h6>
                        <a class="collapse-item" href="cards.php">Class Info</a>
                        <a class="collapse-item" href="utilities-color.php">Teachers</a>
                        <a class="collapse-item" href="utilities-border.php">Subjects</a>
                        <a class="collapse-item" href="utilities-animation.php">Exams</a>
                        <a class="collapse-item" href="utilities-other.php">Results</a>
                    </div>
                </div>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                Addons
            </div>

            <!-- Nav Item - Pages Collapse Menu -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePages"
                    aria-expanded="true" aria-controls="collapsePages">
                    <i class="fas fa-fw fa-folder"></i>
                    <span>Pages</span>
                </a>
                <div id="collapsePages" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Login Screens:</h6>
                        <a class="collapse-item" href="sign_in.html">Login</a>
                        <a class="collapse-item" href="sign_up.html">Sign Up</a>
                    </div>
                </div>
            </li>

            <!-- Nav Item - Charts -->
            <li class="nav-item">
                <a class="nav-link" href="charts.php">
                    <i class="fas fa-fw fa-chart-area"></i>
                    <span>Daily Diry</span></a>
            </li>

            <!-- Nav Item - Tables -->
            <li class="nav-item">
                <a class="nav-link" href="tables.html">
                    <i class="fas fa-fw fa-table"></i>
                    <span>Tables</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

            <!-- Sidebar Message -->
            <div class="sidebar-card d-none d-lg-flex">
                <img class="sidebar-card-illustration mb-2" src="img/undraw_rocket.svg" alt="...">
                <p class="text-center mb-2"><strong>SB Admin Pro</strong> is packed with premium features, components, and more!</p>
                <a class="btn btn-success btn-sm" href="https://startbootstrap.com/theme/sb-admin-pro">Upgrade to Pro!</a>
            </div>

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar Search -->
                    <form
                        class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
                        <div class="input-group">
                            <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..."
                                aria-label="Search" aria-describedby="basic-addon2">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="button">
                                    <i class="fas fa-search fa-sm"></i>
                                </button>
                            </div>
                        </div>
                    </form>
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

                        <!-- Nav Item - Alerts -->
                        <li class="nav-item dropdown no-arrow mx-1">
                            <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-bell fa-fw"></i>
                                <!-- Counter - Alerts -->
                                <span class="badge badge-danger badge-counter">3+</span>
                            </a>
                            <!-- Dropdown - Alerts -->
                            <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="alertsDropdown">
                                <h6 class="dropdown-header">
                                    Alerts Center
                                </h6>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-primary">
                                            <i class="fas fa-file-alt text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="small text-gray-500">December 12, 2019</div>
                                        <span class="font-weight-bold">A new monthly report is ready to download!</span>
                                    </div>
                                </a>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-success">
                                            <i class="fas fa-donate text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="small text-gray-500">December 7, 2019</div>
                                        $290.29 has been deposited into your account!
                                    </div>
                                </a>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-warning">
                                            <i class="fas fa-exclamation-triangle text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="small text-gray-500">December 2, 2019</div>
                                        Spending Alert: We've noticed unusually high spending for your account.
                                    </div>
                                </a>
                                <a class="dropdown-item text-center small text-gray-500" href="#">Show All Alerts</a>
                            </div>
                        </li>

                        <!-- Nav Item - Messages -->
                        <li class="nav-item dropdown no-arrow mx-1">
                            <a class="nav-link dropdown-toggle" href="#" id="messagesDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-envelope fa-fw"></i>
                                <!-- Counter - Messages -->
                                <span class="badge badge-danger badge-counter">7</span>
                            </a>
                            <!-- Dropdown - Messages -->
                            <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="messagesDropdown">
                                <h6 class="dropdown-header">
                                    Message Center
                                </h6>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="dropdown-list-image mr-3">
                                        <img class="rounded-circle" src="img/undraw_profile_1.svg"
                                            alt="...">
                                        <div class="status-indicator bg-success"></div>
                                    </div>
                                    <div class="font-weight-bold">
                                        <div class="text-truncate">Hi there! I am wondering if you can help me with a
                                            problem I've been having.</div>
                                        <div class="small text-gray-500">Emily Fowler · 58m</div>
                                    </div>
                                </a>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="dropdown-list-image mr-3">
                                        <img class="rounded-circle" src="img/undraw_profile_2.svg"
                                            alt="...">
                                        <div class="status-indicator"></div>
                                    </div>
                                    <div>
                                        <div class="text-truncate">I have the photos that you ordered last month, how
                                            would you like them sent to you?</div>
                                        <div class="small text-gray-500">Jae Chun · 1d</div>
                                    </div>
                                </a>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="dropdown-list-image mr-3">
                                        <img class="rounded-circle" src="img/undraw_profile_3.svg"
                                            alt="...">
                                        <div class="status-indicator bg-warning"></div>
                                    </div>
                                    <div>
                                        <div class="text-truncate">Last month's report looks great, I am very happy with
                                            the progress so far, keep up the good work!</div>
                                        <div class="small text-gray-500">Morgan Alvarez · 2d</div>
                                    </div>
                                </a>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="dropdown-list-image mr-3">
                                        <img class="rounded-circle" src="https://source.unsplash.com/Mv9hjnEUHR4/60x60"
                                            alt="...">
                                        <div class="status-indicator bg-success"></div>
                                    </div>
                                    <div>
                                        <div class="text-truncate">Am I a good boy? The reason I ask is because someone
                                            told me that people say this to all dogs, even if they aren't good...</div>
                                        <div class="small text-gray-500">Chicken the Dog · 2w</div>
                                    </div>
                                </a>
                                <a class="dropdown-item text-center small text-gray-500" href="#">Read More Messages</a>
                            </div>
                        </li>

                        <div class="topbar-divider d-none d-sm-block"></div>

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">          
                                    <?php
$host = 'localhost';
$db_user = 'root';
$db_password = '';
$db_name = 'user_db';

$conn = new mysqli($host, $db_user, $db_password, $db_name);

echo "<p>";
echo $_SESSION['username'];
echo "</p>";
?>
</span>
                                <img class="img-profile rounded-circle"
                                    src="img/undraw_profile.svg">
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Profile
                                </a>
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Settings
                                </a>
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-list fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Activity Log
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </div>
                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->
  
                <center>
                <div class="container1">
                    <div>
                        <form action="Addmiton.php" method="POST">
                            <div class="container2" style="border-bottom: 4px solid lightgray;">
                                <h1>Addmition Form </h1>
                            </div>

                            <div class="row">
                                <div class="inp">
                                    <h2 style="margin-left: 20px;">Name </h2>
                                    <input style="border-radius: 10px;  " name="Name" type="text" placeholder="Name" required
                                        class="input-text">
                                </div>
                                <div class="inp">
                                    <h2>Cast </h2>
                                    <input style="border-radius: 10px; " name="cast" type="text" placeholder="Cast" required
                                        class="input-text">
                                </div>
                            </div>
                            <div class="inp-2" style="width: 100%;">
                                <h2>Email </h2>
                                <input style="border-radius: 10px; " name="email" type="email" placeholder="Email" required
                                    class="input-text">
                            </div>
                            <div class="row">
                                <div class="inp">
                                    <h2>CNIC </h2>
                                    <input style="border-radius: 10px;  " name="CNIC" type="number" placeholder="CNIC" required
                                        class="input-text">
                                    </div>
                             <div class="inp">
                                <h2>Father Name </h2>
                                <input style="border-radius: 10px; " name="father" type="text" placeholder="Father Name"
                                    required class="input-text">
                            </div>
                            </div>
                            <div class="inp-2" style="width: 100%;">
                                <h2>Mobile No </h2>
                                <input style="border-radius: 10px; " name="mobile_no" type="number" placeholder="Mobile No"
                                    required class="input-text">
                            </div>
                            <div class="row">
                            <div class="inp-3">
                                <h2>Country </h2>
                                <input style="border-radius: 10px; " name="country" type="text" placeholder="Country" required
                                    class="input-text">
                            </div>
                            <div class="inp-3">
                                <h2>Provine/ State </h2>
                                <input style="border-radius: 10px; " name="province" type="text" placeholder="Provine/ State"
                                    required class="input-text">
                            </div>
                            <div class="inp-3">
                                <h2>City </h2>
                                <input style="border-radius: 10px; " name="city" type="text" placeholder="City" required
                                    class="input-text">
                            </div>
                        </div>
                        <div class="row">
                            <div class="inp">
                                <h2>Home/Postal Address </h2>
                                <input style="border-radius: 10px; " name="home_address" type="text"
                                    placeholder="Home Address/ Postal Address" required class="input-text">
                            </div>
                            <div class="inp">
                                <h2>Parmanent Address </h2>
                                <input style="border-radius: 10px; " name="parmanent_address" type="text"
                                    placeholder="Parmanent Address" required class="input-text">
                            </div>
                        </div>
                            <div class="inp-1">
                                <h2>Gender </h2>
                                <input style="border-radius: 10px; " name="gender" type="text" placeholder="Gender" required
                                    class="input-text">
                            </div> 
                            <div class="button">
                                <input type="submit" name="save">
                            </div>
        
                    </div>
        
                    </form>
                </div>
            </center>
            <div class="row-1">
                <?php
                $conn = new mysqli('localhost','root','','collage');
                $query =$conn->query("select * from addmition");        
            echo "<table>
            <tr>
            <th>Id</th>
            <th>Name</th>
            <th>Cast</th>
            <th>Email</th>
            <th>CNIC</th>
            <th>Father name</th>
            <th>Mobile num</th>
            <th>Country</th>
            <th>Province</th>
            <th>City</th>
            <th>Home Address</th>
            <th>Peranent address</th>
            <th>Gender</th>
            <th>Delete</th>
            <th>Update</th><tr>";
            while($row=mysqli_fetch_object($query)){
            echo"<tr>
            <td>$row->id</td>
            <td>$row->Name</td>
            <td>$row->cast</td>
            <td>$row->email</td>
            <td>$row->cnic</td>
            <td>$row->fathername</td>
            <td>$row->mobilenum</td>
            <td>$row->country</td>
            <td>$row->provine</td>
            <td>$row->city</td>
            <td>$row->homeadd</td>
            <td>$row->padd</td>
            <td>$row->gander</td>
            <td><a href='delet.php?id=$row->id'>Delete</td>
            <td><a href='edit.php?id=$row->id'>Update</td></tr>";
            
            }
           echo "</table>";
         ?>
            </div>
            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Your Website 2021</span>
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
                    <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary" href="sign_in.html">Logout</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="vendor/chart.js/Chart.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="js/demo/chart-area-demo.js"></script>
    <script src="js/demo/chart-pie-demo.js"></script>

</body>

</html>