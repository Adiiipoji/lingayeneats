<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Healthily</title>
  <link rel="shortcut icon" type="image/png" href="{{ asset('admin/template/assets/images/favicon.png') }}" />
  <link rel="stylesheet" href="{{ asset('admin/template/assets/vendors/mdi/css/materialdesignicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/template/assets/vendors/css/vendor.bundle.base.css') }}">
    <link rel="stylesheet" href="{{ asset('admin2/src/assets/css/styles.min.css') }}">

    <style>
        body {
        font-family: Arial, sans-serif;
        background: url('{{ asset('logo/spabg.png') }}') no-repeat center center fixed;
        background-size: cover;
        margin: 0;
        padding: 0;
        }

        .page-wrapper {
        background: none; /* Ensure the wrapper doesn't block the background */
        }

        .main-panel {
        max-width: 800px;
        margin: 20px auto;
        background-color: rgba(255, 255, 255, 0.8); /* Light semi-transparent background */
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
        background-color: transparent; /* Transparent table background */
        }

        th, td {
        padding: 10px;
        text-align: center; /* Center text in table cells */
        border-bottom: 1px solid #ccc;
        background-color: rgba(255, 255, 255, 0.7); /* Slight transparency for readability */
        }

        th {
        background-color: rgba(255, 255, 255, 0.9); /* Header with less transparency */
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

        .btn-primary {
        background-color: #90EE90;
        color: white;
        border: none;
        padding: 5px 10px;
        border-radius: 4px;
        text-decoration: none;
        }

        .btn-primary:hover {
        background-color: #FFA07A;
        color: #FFF;
        }

        /* Sidebar background color */
        .left-sidebar {
        background-color: #66ca69;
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
            <img src="{{ asset('logo/logo1.png') }}" width="150px" alt="Healthily Logo" />
          </a>
          <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
            <i class="ti ti-x fs-8"></i>
          </div>
        </div>
        <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
          <ul id="sidebarnav">
            <li class="nav-small-cap">
              <i class="ti ti-dots nav-small-cap-icon fs-6"></i>
              <span class="hide-menu">Services</span>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="{{url('/create_service')}}" aria-expanded="false">
                <span>
                  <i class="mdi mdi-laptop"></i>
                </span>
                <span class="hide-menu">Add Services</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="{{url('/show_service')}}" aria-expanded="false">
                <span>
                  <i class="mdi mdi-book"></i>
                </span>
                <span class="hide-menu">Show Services</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="{{url('/show_reservation')}}" aria-expanded="false">
                <span>
                  <i class="mdi mdi-calendar-check"></i>
                </span>
                <span class="hide-menu">Booked Services</span>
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
      </header>
      <!-- Header End -->

      <div class="main-panel">
        <div class="content-wrapper">
        <h2 class="font_size">Update Service</h2>

            @if(session()->has('message'))
            <div class="alert alert-success">
                {{ session()->get('message') }}
            </div>
            @endif

            <form action="{{ url('update_service', $service->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label>Service Title</label>
                    <input type="text" name="service_title" value="{{ $service->service_title }}" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control" required>{{ $service->description }}</textarea>
            </div>
            <div class="form-group">
                <label>Price</label>
                <input type="number" name="price" value="{{ $service->price }}" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Current Image</label>
                <img src="/service_img/{{ $service->image }}" alt="Service Image" class="img_size">
            </div>
            <div class="form-group">
                <label>Change Image</label>
                <input type="file" name="image" class="form-control">
            </div>

            <div class="form-group" style="margin-top: 20px;">
                <input type="submit" value="Update Service" class="btn-primary">
            </div>
            </form>
        </div>
    </div>

    <script src="{{ asset('admin/template/assets/vendors/js/vendor.bundle.base.js') }}"></script>
    <script src="{{ asset('admin/template/assets/js/off-canvas.js') }}"></script>
    <script src="{{ asset('admin/template/assets/js/hoverable-collapse.js') }}"></script>
    <script src="{{ asset('admin/template/assets/js/misc.js') }}"></script>
    <script src="{{ asset('admin/template/assets/js/settings.js') }}"></script>
    <script src="{{ asset('admin/template/assets/js/todolist.js') }}"></script>

  </body>
</html>
