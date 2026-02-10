<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?> - Employee Tracking System</title>
    
    <!-- CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="./image/favicon.png"> 
    <style>
        /* General Styles */
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f8f9fa;
            overflow-x: hidden;
        }
        
        /* Sidebar Styles */
        .sidebar {
            width: 250px;
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            z-index: 1030;
            background-color: #212529;
            transition: all 0.3s;
            padding-top: 20px;
            overflow-y: auto;
        }
        
        .sidebar.collapsed {
            margin-left: -250px;
        }
        
        .main-content {
            margin-left: 250px;
            transition: all 0.3s;
            padding: 20px;
            min-height: 100vh;
            width: calc(100% - 250px);
        }
        
        .main-content.expanded {
            margin-left: 0;
            width: 100%;
        }
        
        /* Sidebar Navigation */
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.75);
            padding: 0.75rem 1.25rem;
            border-left: 3px solid transparent;
        }
        
        .sidebar .nav-link:hover {
            color: #fff;
            background-color: rgba(255, 255, 255, 0.1);
            border-left: 3px solid #0d6efd;
        }
        
        .sidebar .nav-link.active {
            color: #fff;
            background-color: rgba(13, 110, 253, 0.25);
            border-left: 3px solid #0d6efd;
        }
        
        .sidebar .nav-link i {
            margin-right: 0.5rem;
        }
        
        /* Navbar Styles */
        .navbar {
            padding: 0.75rem 1rem;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            background-color: #fff;
        }
        
        .navbar-brand {
            padding: 0;
            font-weight: 600;
            font-size: 1.25rem;
        }
        
        /* Responsive Styles */
        @media (max-width: 991.98px) {
            .sidebar {
                margin-left: -250px;
            }
            
            .sidebar.active {
                margin-left: 0;
                z-index: 1050;
            }
            
            .main-content {
                margin-left: 0;
                width: 100%;
            }
        }
        
        @media (max-width: 768px) {
            .sidebar {
                margin-left: -250px;
            }
            .sidebar.active {
                margin-left: 0;
            }
            main {
                margin-left: 0;
                padding: 1rem;
            }
            .navbar-toggler {
                display: block;
            }
        }
        
        /* Card Styles */
        .card {
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            border-radius: 0.5rem;
            border: none;
            margin-bottom: 1.5rem;
        }
        
        .card-header {
            background-color: rgba(0, 0, 0, 0.03);
            border-bottom: 1px solid rgba(0, 0, 0, 0.125);
            font-weight: 600;
        }
        
        /* Table Styles */
        .table th {
            font-weight: 600;
            border-top: none;
        }
        
        /* Form Styles */
        .form-control {
            border-radius: 0.25rem;
        }
        
        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }
        
        /* Add spacing for content */
        .container-fluid {
            padding: 0;
            width: 100%;
        }
        
        /* Fix table overflow */
        .table-responsive {
            overflow-x: auto;
        }
        
        /* Remove extra white container */
        .content-wrapper {
            padding: 20px;
            background-color: transparent;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar bg-dark">
        <div class="d-flex justify-content-between align-items-center p-3">
            <div class="sidebar-header">
                <h3 class="text-white">Company Dashboard</h3>
            </div>
            <button id="sidebarCollapse" class="btn btn-outline-light d-md-none">
                <i class="fas fa-bars"></i>
            </button>
        </div>
        <div class="sidebar-menu">
            <ul class="nav flex-column p-3">
                <li class="nav-item">
                    <a class="nav-link <?php echo $this->uri->segment(1) === 'dashboard' || $this->uri->segment(1) === '' ? 'active' : ''; ?>" 
                       href="<?php echo site_url('dashboard'); ?>">
                        <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                    </a>
                </li>
                
                <?php if ($this->session->userdata('role') === 'employee'): ?>
                <li class="nav-item">
                    <a class="nav-link <?php echo $this->uri->segment(1) === 'employeedashboard' ? 'active' : ''; ?>" 
                       href="<?php echo site_url('employeedashboard'); ?>">
                        <i class="fas fa-user-clock me-2"></i> Work Sessions
                    </a>
                </li>
                <?php endif; ?>
                
                <?php if ($this->session->userdata('role') === 'admin'): ?>
                <li class="nav-item">
                    <a class="nav-link <?php echo $this->router->fetch_class() == 'employees' ? 'active' : ''; ?>" href="<?php echo site_url('employees'); ?>">
                        <i class="fas fa-users me-2"></i> Employees
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $this->router->fetch_class() == 'tasks' ? 'active' : ''; ?>" href="<?php echo site_url('tasks'); ?>">
                        <i class="fas fa-tasks me-2"></i> Tasks
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $this->router->fetch_class() == 'reports' ? 'active' : ''; ?>" href="<?php echo site_url('reports'); ?>">
                        <i class="fas fa-chart-bar me-2"></i> Reports
                    </a>
                </li>
                <?php endif; ?>
                
                <li class="nav-item">
                    <a class="nav-link <?php echo $this->router->fetch_class() == 'profile' ? 'active' : ''; ?>" href="<?php echo site_url('profile'); ?>">
                        <i class="fas fa-user-cog me-2"></i> Profile
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo site_url('auth/logout'); ?>">
                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <!-- Page Content -->
    <div class="main-content">
        <nav class="navbar navbar-expand-lg navbar-light bg-white">
            <div class="container-fluid">
                <button type="button" id="sidebarCollapseMain" class="btn btn-outline-dark d-md-block d-lg-none">
                    <i class="fas fa-bars"></i>
                </button>
                <span class="navbar-brand ms-3">
                    <?php echo $title; ?>
                </span>
                <div class="ms-auto">
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user-circle me-1"></i> 
                            <?php echo $this->session->userdata('username'); ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li><a class="dropdown-item" href="<?php echo site_url('profile'); ?>"><i class="fas fa-user-cog me-2"></i> Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?php echo site_url('auth/logout'); ?>"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>

        <div class="content-wrapper">
            <div class="container-fluid">
                <div class="row">
                    <nav id="sidebar" class="col-md-3 col-lg-2 d-md-block sidebar">
                        <div class="sidebar-sticky">
                            <ul class="nav flex-column">
                                <li class="nav-item">
                                    <a class="nav-link <?php echo $this->uri->segment(1) === 'dashboard' ? 'active' : ''; ?>" 
                                       href="<?php echo site_url('dashboard'); ?>">
                                        <i class="fas fa-home"></i> Dashboard
                                    </a>
                                </li>
                                <?php if ($this->session->userdata('role') === 'admin'): ?>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo $this->router->fetch_class() == 'employees' ? 'active' : ''; ?>" href="<?php echo site_url('employees'); ?>">
                                        <span class="nav-link-text ms-1">Employees</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo $this->router->fetch_class() == 'tasks' ? 'active' : ''; ?>" href="<?php echo site_url('tasks'); ?>">
                                        <span class="nav-link-text ms-1">Tasks</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo $this->router->fetch_class() == 'reports' ? 'active' : ''; ?>" href="<?php echo site_url('reports'); ?>">
                                        <span class="nav-link-text ms-1">Reports</span>
                                    </a>
                                </li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </nav>
<!--
                    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                            <h1 class="h2"><?php echo $title; ?></h1>
                        </div>
                        <!-- Content will go here -->
                    </main> 
                </div>
            </div>
        </div>

    <script>
    $(document).ready(function() {
        // Sidebar toggle
        $('#sidebarCollapse').on('click', function() {
            $('.sidebar').toggleClass('collapsed');
            $('.main-content').toggleClass('expanded');
        });

        // On mobile, collapse sidebar when clicking outside
        $(document).on('click', function(e) {
            if ($(window).width() < 992 && 
                !$(e.target).closest('.sidebar').length && 
                !$(e.target).closest('#sidebarCollapse').length) {
                $('.sidebar').addClass('collapsed');
                $('.main-content').removeClass('expanded');
            }
        });
    });
    </script>
</body>
</html> 