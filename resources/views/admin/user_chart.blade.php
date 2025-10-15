<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Healthily</title>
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

        .adi {
            display: flex;
            justify-content: center;
            align-items: center;
            height: auto;
            padding: 20px;
        }

        .counter {
            display: flex;
            justify-content: space-around;
            width: 100%;
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .counter-item {
            text-align: center;
            flex: 1;
            margin: 0 10px;
            padding: 20px;
            border: 1px solid green;
            border-radius: 10px;
            background-color: #e9f5e9;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .font_size {
            font-size: 24px;
            color: #333;
        }

        .div_center {
            text-align: center;
        }

        .booked-services {
            margin: 20px auto;
            padding: 20px;
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            max-width: 800px;
        }

        .booked-service {
            border-bottom: 1px solid #ccc;
            padding: 10px 0;
        }

        .booked-service:last-child {
            border-bottom: none;
        }

        .service-title {
            font-weight: bold;
        }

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
                <div class="div_center"  style="margin-top: 10%">
                    <h2 class="font_size">Dashboard</h2>
                </div>
                <div class="adi">
                    <div class="counter">
                        <div class="counter-item">
                            <h3>Users Registered</h3>
                            <p id="usersRegistered">0</p>
                        </div>
                        <div class="counter-item">
                            <h3>Booked Services</h3>
                            <p id="bookedServices">0</p>
                        </div>
                        <div class="counter-item">
                            <h3>Rejected Services</h3>
                            <p id="rejectedServices">0</p>
                        </div>
                        <div class="counter-item">
                            <h3>Upcoming Services</h3>
                            <p id="upcomingServices">0</p>
                        </div>
                    </div>
                </div>
                <script>
                    // Function to fetch actual data from your server
                    async function fetchData() {
                        try {
                            const response = await fetch('/api/reservations'); // Adjust this URL to your API
                            const data = await response.json();

                            // Update counters
                            document.getElementById('usersRegistered').innerText = data.usersRegistered;
                            document.getElementById('bookedServices').innerText = data.bookedServices;
                            document.getElementById('rejectedServices').innerText = data.rejectedServices;
                            document.getElementById('upcomingServices').innerText = data.upcomingServices;

                            const bookedServicesContainer = document.getElementById('bookedServicesDetails');
                            bookedServicesContainer.innerHTML = ""; // Clear previous content

                            data.bookedServicesDetails.forEach(service => {
                                const serviceDiv = document.createElement('div');
                                serviceDiv.classList.add('booked-service');
                                serviceDiv.innerHTML = <span class="service-title">${service.title}</span> - ${service.date} - Status: ${service.status};
                                bookedServicesContainer.appendChild(serviceDiv);
                            });
                        } catch (error) {
                            console.error('Error fetching data:', error);
                        }
                    }

                    // Call the fetchData function on page load
                    fetchData();
                </script>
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
