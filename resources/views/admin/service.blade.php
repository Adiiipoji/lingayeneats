<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Healthily</title>
  <link rel="shortcut icon" type="image/png" href="admin/template/assets/images/favicon.png" />
  <link rel="stylesheet" href="admin/template/assets/vendors/mdi/css/materialdesignicons.min.css">
  <link rel="stylesheet" href="admin/template/assets/vendors/css/vendor.bundle.base.css">
  <link rel="stylesheet" href="admin2/src/assets/css/styles.min.css">
  <style>
    body {
      font-family: Arial, sans-serif;
      background: url('logo/spabg.png') no-repeat center center fixed;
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
      color: black;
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

    .div_design {
        margin-bottom: 15px;
    }

    .full-width-input {
        width: 100%;
        padding: 10px;
        box-sizing: border-box; /* Ensures padding is included in the width */
        border: 1px solid #ccc;
        border-radius: 5px;
    }

    .div_center {
        max-width: 600px; /* Set a reasonable max width for the form container */
        margin: 0 auto;
        padding: 20px;
        background-color: #f9f9f9;
        border-radius: 10px;
    }

    .font_size {
        text-align: center;
        margin-bottom: 20px;
    }

    .btn-primary {
        width: 100%;
        padding: 10px;
    }
    #notification-count {
            position: absolute;
            top: 226px;
            right: 10px;
            background-color: red;
            color: white;
            font-size: 12px;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            display: none;
        }

        #notification-modal {
            display: none;
            position: fixed;
            top: 20%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 300px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 15px;
            z-index: 1000;
        }

        #notification-list {
            list-style: none;
            padding: 0;
        }

        #close-notification {
            margin-top: 10px;
            width: 100%;
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 8px;
            border-radius: 4px;
            cursor: pointer;
        }

        #close-notification:hover {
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
            <img src="logo/logo1.png" width="150px" alt="Healthily Logo" />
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
              <div id="notification-icon">
                <i class="mdi mdi-bell fs-2"></i>
                <div id="notification-count">0</div>
            </div>
            <div id="notification-modal" style="display:none;">
                <ul id="notification-list"></ul>
                <button id="close-notification">Close</button>
            </div>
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

      <div class="container-fluid">
        <div class="main-panel">
          <div class="content-wrapper">
            @if(session()->has('message'))
              <div class="alert alert-success">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button>
                {{session()->get('message')}}
              </div>
            @endif
            <div class="div_center">
              <h1 class="font_size">Add Services</h1>
              <form action="{{ url('/add_service') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Service Title -->
  <div class="mb-3 row">
    <label for="title" class="col-sm-2 col-form-label">Service Title:</label>
    <div class="col-sm-10">
      <input class="form-control" type="text" name="title" placeholder="Write a Service Title" required="">
    </div>
  </div>

  <!-- Upload up to 5 Images -->
  <div class="mb-3 row">
    <label for="images" class="col-sm-2 col-form-label">Images (up to 5):</label>
    <div class="col-sm-10">
      <input type="file" name="images[]" multiple class="form-control" accept="image/*">
      <small class="text-muted">You can upload up to 5 pictures.</small>
    </div>
  </div>

  <!-- Description -->
  <div class="mb-3 row">
    <label for="description" class="col-sm-2 col-form-label">Description:</label>
    <div class="col-sm-10">
      <textarea class="form-control" name="description" rows="3" placeholder="Write a Description" required=""></textarea>
    </div>
  </div>

  <!-- Price -->
  <div class="mb-3 row">
    <label for="price" class="col-sm-2 col-form-label">Price:</label>
    <div class="col-sm-10">
      <input class="form-control" type="number" name="price" placeholder="Write a Price" required="">
    </div>
  </div>

  <!-- Time (Service Duration or Available Hours) -->
  <div class="mb-3 row">
    <label for="time" class="col-sm-2 col-form-label">Time:</label>
    <div class="col-sm-10">
      <input class="form-control" type="text" name="time" placeholder="e.g. 9:00 AM - 5:00 PM" required="">
    </div>
  </div>

  <!-- Location -->
  <div class="mb-3 row">
    <label for="location" class="col-sm-2 col-form-label">Location:</label>
    <div class="col-sm-10">
      <input class="form-control" type="text" name="location" placeholder="Enter service location" required="">
    </div>
  </div>

  <!-- Submit Button -->
  <div class="row">
    <div class="col-sm-12">
      <input type="submit" value="Add Service" class="btn btn-primary w-100">
    </div>
  </div>
              </form>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>

  <script>
    const priceInput = document.getElementById('priceInput');
    priceInput.addServiceListener('input', function() {
      // Restrict input to 6 digits
      if (this.value.length > 6) {
        this.value = this.value.slice(0, 6);
      }
    });
  </script>

    <script src="admin/template/assets/vendors/js/vendor.bundle.base.js"></script>
    <script src="admin/template/assets/js/off-canvas.js"></script>
    <script src="admin/template/assets/js/hoverable-collapse.js"></script>
    <script src="admin/template/assets/js/misc.js"></script>
    <script src="admin/template/assets/js/settings.js"></script>
    <script src="admin/template/assets/js/todolist.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const notificationIcon = document.getElementById('notification-icon');
            const notificationCount = document.getElementById('notification-count');
            const notificationModal = document.getElementById('notification-modal');
            const notificationList = document.getElementById('notification-list');
            const closeNotificationButton = document.getElementById('close-notification');

            function fetchNewBookings() {
                fetch('/new-bookings')
                    .then(response => response.json())
                    .then(data => {
                        // If there are pending bookings, display the notification count and list them
                        if (data.length > 0) {
                            notificationCount.style.display = 'flex';
                            notificationCount.textContent = data.length;

                            // Clear the current list and add new bookings to the list
                            notificationList.innerHTML = '';
                            data.forEach(booking => {
                                const listItem = document.createElement('li');
                                listItem.textContent = `${booking.name} booked "${booking.service_title}" on ${booking.date}`;
                                notificationList.appendChild(listItem);
                            });
                        } else {
                            // Hide the notification count if no pending bookings exist
                            notificationCount.style.display = 'none';
                        }
                    })
                    .catch(error => console.error('Error fetching bookings:', error));
            }

            // Show the notification modal when the notification icon is clicked
            notificationIcon.addEventListener('click', () => {
                notificationModal.style.display = 'block';
            });

            // Close the notification modal when the close button is clicked
            closeNotificationButton.addEventListener('click', () => {
                notificationModal.style.display = 'none';
                notificationCount.style.display = 'none'; // Hide the count after viewing notifications
            });

            // Fetch new bookings every 30 seconds and on page load
            setInterval(fetchNewBookings, 30000);
            fetchNewBookings();
        });
    </script>
  </body>
</html>
