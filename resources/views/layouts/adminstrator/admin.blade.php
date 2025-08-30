
<!--- Remember for EDIT PROFILE merchant got s only edit profile--->


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Default Title')</title>
    
    <!--- AdminLTE Library --->
    <link rel="stylesheet" href="{{ asset('vendor/adminlte/dist/css/adminlte.min.css') }}">

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0-alpha1/css/bootstrap.min.css"> <!-- Bootstrap for dropdown -->

    <style>
        
        .profile-btn {
            position: absolute;
            top: 10px;
            right: 20px;
            z-index: 9999; 
        }

        .profile-icon {
            font-size: 24px;
            margin-right: 10px;
            color: #fff;
        }

        .profile-name {
            font-size: 18px;
            font-weight: 500;
            color: #fff;
            text-transform: capitalize;
            display: inline-block;
            vertical-align: middle;
        }

        .brand-link {
            display: flex;
            align-items: center;
            padding: 10px 15px;
            text-decoration: none;
            background-color: #343a40;
            border-radius: 5px;
        }

        .brand-link:hover {
            background-color: #495057;
            transition: background-color 0.3s ease;
        }

        
        .content-wrapper {
            margin-top: 0px; /* Adjust this value based on navbar height */
        }

        /* Ensure the submenu is hidden by default */
        .nav .nav-treeview {
            display: none;
            margin-left: 20px;
        }

        /* Show submenu on hover */
        .nav-item.has-treeview:hover > .nav-treeview {
            display: block;
        }

        /* Add some transition effect for smoothness */
        .nav-item.has-treeview > .nav-treeview {
            transition: all 0.3s ease-in-out;
        }


    </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

    <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="{{ route('dashboard') }}" class="brand-link">
        <i class="fas fa-user-circle profile-icon"></i>
        <span class="brand-text font-weight-light profile-name">{{ Auth::user()->name }} Dashboard</span>
    </a>

    <div class="sidebar">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

                <li class="nav-item">
                    <a href="{{ route('roles.create') }}" class="nav-link">
                        <i class="fas fa-fw fa-user-tag"></i>
                        <p>Roles Management</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ url('/users') }}" class="nav-link">
                        <i class="fas fa-fw fa-users"></i>
                        <p>User Management</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('permissions.create') }}" class="nav-link">
                        <i class="fas fa-fw fa-key"></i>
                        <p>Permissions Management</p>
                    </a>
                </li>



            </ul>
        </nav>
    </div>
</aside>


        <!-- Navbar with profile dropdown -->
    <nav class="main-header navbar navbar-expand navbar-light bg-white shadow-sm" style="height: 50px; border-bottom: 1px solid #dee2e6;">
        <div class="container-fluid">
            <!-- Navbar Content -->
            <div class="navbar-nav ml-auto">               

                <div class="dropdown">
                        <button class="btn btn-link text-dark d-flex align-items-center" type="button" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="text-decoration: none;">
                            <i class="fas fa-user-circle me-2" style="font-size: 20px;"></i>
                            <span style="font-size: 16px; font-weight: 500;">{{ Auth::user()->name }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                            <li><a class="dropdown-item" href="{{ route('profile.view') }}">Edit Profile</a></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Logout</button>
                                </form>
                            </li>
                        </ul>
                </div>

            </div>
        </div>
    </nav>


<script>
    document.getElementById('fullscreenBtn').addEventListener('click', function () {
        if (!document.fullscreenElement) {
            if (document.documentElement.requestFullscreen) {
                document.documentElement.requestFullscreen();
            } else if (document.documentElement.mozRequestFullScreen) { 
                document.documentElement.mozRequestFullScreen();
            } else if (document.documentElement.webkitRequestFullscreen) { 
                document.documentElement.webkitRequestFullscreen();
            } else if (document.documentElement.msRequestFullscreen) { 
                document.documentElement.msRequestFullscreen();
            }
        } else {
            if (document.exitFullscreen) {
                document.exitFullscreen();
            } else if (document.mozCancelFullScreen) { 
                document.mozCancelFullScreen();
            } else if (document.webkitExitFullscreen) { 
                document.webkitExitFullscreen();
            } else if (document.msExitFullscreen) { 
                document.msExitFullscreen();
            }
        }
    });
</script>


        <!-- Content Wrapper -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                          
                        </div>
                    </div>
                </div>
            </section>
            <section class="content">
                <div class="container-fluid">


                    @yield('content')
                </div>
            </section>
        </div>

    </div>


    <script src="{{ asset('js/app.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0-alpha1/js/bootstrap.bundle.min.js"></script> <!-- Bootstrap JS for dropdown functionality -->
    
    <script src="{{ asset('vendor/adminlte/dist/js/adminlte.min.js') }}"></script>

</body>
</html>
