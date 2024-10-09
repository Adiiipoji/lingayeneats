<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Eventrix</title>
  <link rel="shortcut icon" type="image/png" href="admin/template/assets/images/favicon.png" />
  <link rel="stylesheet" href="admin/template/assets/vendors/mdi/css/materialdesignicons.min.css">
  <link rel="stylesheet" href="admin/template/assets/vendors/css/vendor.bundle.base.css">
  <link rel="stylesheet" href="admin2/src/assets/css/styles.min.css">
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f4f4;
      margin: 0;
      padding: 0;
    }
    .main-panel {
      max-width: 800px;
      margin: 20px auto;
      background-color: #ffffff;
      border: 1px solid #ccc;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      padding: 20px;
    }
    .font_size {
      font-size: 24px;
      color: #333;
      margin-bottom: 20px;
    }
    .div_center {
      text-align: center;
      margin-bottom: 20px;
    }
    .alert {
      margin-bottom: 20px;
      padding: 10px;
      background-color: #dff0d8;
      border: 1px solid #d6e9c6;
      color: #3c763d;
      border-radius: 4px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin: 20px 0; /* Margin to separate the table from other elements */
      table-layout: auto; /* Allow for flexible column widths */
    }
    th, td {
      padding: 10px;
      text-align: center; /* Center text in table cells */
      border-bottom: 1px solid #ccc;
    }
    th {
      background-color: #f8f8f8;
      color: #333;
    }
    img.img_size {
      max-width: 100px;
      height: auto;
    }
    .btn-danger {
      background-color: #dc3545;
      color: white;
      border: none;
      padding: 5px 10px;
      border-radius: 4px;
      text-decoration: none;
    }
    .btn-danger:hover {
      background-color: #c82333;
    }
  </style>
</head>

<body>
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed">

    <!-- Sidebar Start -->
    <aside class="left-sidebar">
      <div>
        <div class="brand-logo d-flex align-items-center justify-content-between">
          <a href="./index.html" class="text-nowrap logo-img">
            <img src="logo/logo1.png" width="150px" alt="Eventrix Logo" />
          </a>
          <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
            <i class="ti ti-x fs-8"></i>
          </div>
        </div>
        <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
          <ul id="sidebarnav">
            <li class="nav-small-cap">
              <i class="ti ti-dots nav-small-cap-icon fs-6"></i>
              <span class="hide-menu">Navigation</span>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="{{url('graph')}}" aria-expanded="false">
                <span>
                  <i class="mdi mdi-speedometer"></i>
                </span>
                <span class="hide-menu">Dashboard</span>
              </a>
            </li>
            <li class="nav-small-cap">
              <i class="ti ti-dots nav-small-cap-icon fs-6"></i>
              <span class="hide-menu">Events</span>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="{{url('/create_event')}}" aria-expanded="false">
                <span>
                  <i class="mdi mdi-laptop"></i>
                </span>
                <span class="hide-menu">Add Events</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="{{url('/show_event')}}" aria-expanded="false">
                <span>
                  <i class="mdi mdi-book"></i>
                </span>
                <span class="hide-menu">Show Events</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="{{url('/show_reservation')}}" aria-expanded="false">
                <span>
                  <i class="mdi mdi-calendar-check"></i>
                </span>
                <span class="hide-menu">Booked Events</span>
              </a>
            </li>
            <li class="nav-small-cap">
              <i class="ti ti-dots nav-small-cap-icon fs-6"></i>
              <span class="hide-menu">Admin</span>
              <x-app-layout>
              </x-app-layout>
            </li>
          </ul>
        </nav>
      </div>
    </aside>
    <!-- Sidebar End -->

    <!-- Main wrapper -->
    <div class="body-wrapper">
      <!-- Header Start -->
      <header class="app-header">
          <div class="navbar-brand-wrapper d-flex d-lg-none align-items-center justify-content-center">
            <a class="navbar-brand brand-logo-mini" href="index.html"><img src="admin/template/assets/images/logo-mini.svg" alt="logo" /></a>
          </div>
        </nav>
      </header>
      <!-- Header End -->
      <div class="container-fluid page-body-wrapper">
        <nav class="navbar p-0 fixed-top d-flex flex-row">
          <div class="navbar-brand-wrapper d-flex d-lg-none align-items-center justify-content-center">
            <a class="navbar-brand brand-logo-mini" href="index.html"><img src="admin/template/assets/images/logo-mini.svg" alt="logo" /></a>
          </div>
        </nav>
          <div class="main-panel">
          <div class="content-wrapper">
          <div class="div_center">
          <h2 class="font_size">Booked Events</h2>
            </div>
            <ul>
        @foreach($data as $reservation)
            <li>
                <h2>{{ $reservation->name }}</h2>
                <p>Email: {{ $reservation->email }}</p>
                <p>Phone: {{ $reservation->phone }}</p>
                <p>Start Date: {{ $reservation->start_date }}</p>
                <p>End Date: {{ $reservation->end_date }}</p>
            </li>
        @endforeach
    </ul>
        </div>
        </div>
      </div>
    </div>
    <script src="admin/template/assets/vendors/js/vendor.bundle.base.js"></script>
  <script src="admin/template/assets/js/off-canvas.js"></script>
  <script src="admin/template/assets/js/hoverable-collapse.js"></script>
  <script src="admin/template/assets/js/misc.js"></script>
  <script src="admin/template/assets/js/settings.js"></script>
  <script src="admin/template/assets/js/todolist.js"></script>
  </body>
</html>
