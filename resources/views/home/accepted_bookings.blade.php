<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Healthily — Your Bookings</title>

  <link rel="icon" href="logo/w-logo.png" type="image/x-icon">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      font-size: 18px;
      background-color: #fffaf4;
      color: #333;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    /* HEADER */
    header {
      background-color: #fff;
      padding: 10px 0;
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
      position: sticky;
      top: 0;
      z-index: 999;
    }

    .navbar-brand {
      display: flex;
      align-items: center;
      gap: 10px;
      text-decoration: none;
      font-weight: 700;
      font-size: 26px;
      color: #d9531e;
    }

    nav ul {
      list-style: none;
      display: flex;
      justify-content: flex-end;
      gap: 20px;
      margin: 0;
      padding: 0;
    }

    nav ul li a, nav ul li span {
      text-decoration: none;
      color: #222;
      font-weight: 500;
      padding: 8px 14px;
      transition: color 0.2s ease-in-out;
    }

    nav ul li a:hover {
      color: #d9531e;
    }

    .btn-primary {
      background-color: #d9531e;
      border: none;
      color: white;
      border-radius: 6px;
    }

    .btn-primary:hover {
      background-color: #b63f13;
    }

    .btn-danger {
      background-color: transparent;
      color: #f44336;
      border: none;
    }

    .btn-danger:hover {
      color: #c12a2a;
    }

    /* HERO AREA */
    .hero_area {
      position: relative;
      background-image: url('home/images/hero-healthily.jpg'); /* replace with your hero image */
      background-size: cover;
      background-position: center;
      padding: 12% 0;
      clip-path: ellipse(100% 100% at 50% 0%);
      color: #fff;
      text-align: center;
    }

    .hero_area .overlay {
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: linear-gradient(135deg, #d9531e, rgba(0,0,0,0.5));
      z-index: 1;
    }

    .hero_area .content {
      position: relative;
      z-index: 2;
      animation: fadeInUp 1s ease-out;
    }

    .hero_area h1 {
      font-size: 4rem;
      font-weight: 700;
      margin-bottom: 20px;
      text-shadow: 0 3px 8px rgba(0,0,0,0.5);
    }

    .hero_area p {
      font-size: 1.5rem;
      margin-bottom: 30px;
      text-shadow: 0 2px 6px rgba(0,0,0,0.5);
    }

    @keyframes fadeInUp {
      0% { opacity: 0; transform: translateY(30px); }
      100% { opacity: 1; transform: translateY(0); }
    }

    /* BOOKINGS SECTION */
    main {
      flex: 1;
    }

    section {
      padding: 80px 20px;
    }

    .heading_container h2 {
      font-size: 40px;
      font-weight: 700;
      margin-bottom: 50px;
      text-align: center;
      color: #333;
    }

    .booking_card {
      border: none;
      border-radius: 12px;
      overflow: hidden;
      transition: transform 0.3s;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      background-color: #fff;
      margin-bottom: 30px;
      position: relative;
    }

    .booking_card:hover {
      transform: translateY(-5px);
    }

    .booking_card .card-body {
      padding: 20px;
    }

    .booking_card h5 {
      font-size: 22px;
      font-weight: 600;
      margin-bottom: 10px;
      color: #d9531e;
    }

    .booking_card p {
      color: #555;
      margin: 5px 0;
    }

    .card-footer {
      position: absolute;
      bottom: 0;
      left: 0; right: 0;
      padding: 15px 20px;
      background-color: #fffaf4;
      border-top: 1px solid #f1f1f1;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    /* TABLE */
    table th, table td {
      text-align: center;
      vertical-align: middle;
      padding: 10px;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
      .hero_area h1 { font-size: 2.5rem; }
      .hero_area p { font-size: 1.2rem; }
    }

    /* FOOTER */
    footer.footer_section {
      background: linear-gradient(135deg, #1e2a38, #28343f);
      color: #e2e0dfff;
      padding: 60px 0 40px;
      margin-top: 50px;
    }

    footer.footer_section h4 {
      color: #f5f3f2ff;
      font-weight: 700;
      margin-bottom: 20px;
    }

    footer.footer_section p, footer.footer_section a {
      color: #eeecebff;
      text-decoration: none;
      margin: 5px 0;
    }

    footer.footer_section a:hover {
      color: #dbdadaff;
      text-decoration: underline;
      transition: 0.3s;
    }

    footer.footer_section p#copyright {
      margin-top: 20px;
      font-size: 16px;
    }
  </style>
</head>
<body>

<!-- HEADER -->
<header>
  <div class="container d-flex justify-content-between align-items-center">
    <a href="{{ url('/') }}" class="navbar-brand">Lingayen Eats</a>
    <nav>
      <ul>
        <li><a href="/#services">Restaurant</a></li>
        @if(Route::has('login'))
          @auth
            <li><span>Welcome, {{ Auth::user()->name }}!</span></li>
            <li>
              <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
              <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="btn btn-primary">Logout</a>
            </li>
          @else
            <li><a href="{{ route('login') }}" class="btn btn-primary">Login</a></li>
            <li><a href="{{ route('register') }}" class="btn btn-primary">Sign Up</a></li>
          @endauth
        @endif
      </ul>
    </nav>
  </div>
</header>



<main>
<div class="container">
  <h1 class="text-center mb-4">Your Bookings</h1>

  @if (isset($message))
    <div class="alert alert-info text-center">{{ $message }}</div>
  @endif

  <div class="table-responsive">
    <table class="table table-bordered">
      <thead>
        <tr>
          <th>Service</th>
          <th>Price</th>
          <th>Name</th>
          <th>Email</th>
          <th>Phone</th>
          <th>Date</th>
          <th>Time</th>
          <th>Status</th>
          <th>Cancel</th>
        </tr>
      </thead>
      <tbody>
        @foreach($userbookings as $reservation)
        <tr>
          <td>{{ $reservation->service->service_title ?? 'No Service Found' }}</td>
          <td>{{ $reservation->service->price ?? 'No Price Found' }}</td>
          <td>{{ $reservation->name }}</td>
          <td>{{ $reservation->email }}</td>
          <td>{{ $reservation->phone }}</td>
          <td>{{ $reservation->date }}</td>
          <td>{{ $reservation->time }}</td>
          <td>{{ $reservation->status }}</td>
          <td>
            @if (trim(strtolower($reservation->status)) === 'pending')
            <form action="{{ route('reservation.cancel', $reservation->id) }}" method="POST" style="display:inline-block;">
              @csrf
              <button class="btn btn-cancel" type="submit" title="Cancel Reservation">
                <i class="fa fa-times"></i>
              </button>
            </form>
            @else
              <span>-----</span>
            @endif
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
</main>

<!-- FOOTER -->
<footer id="contact" class="footer_section text-center py-5" style="background: linear-gradient(135deg, #1e2a38, #28343f); color: #fff;">
  <div class="container">
    <div class="row justify-content-center mb-4">
      <div class="col-md-6">
        <h4 class="mb-3" style="color: # #eae7e6ff; font-weight: 700;">Contact Us</h4>
        <p><i class="fa fa-map-marker-alt me-2"></i>Lingayen Town Proper, Pangasinan</p>
        <p><i class="fa fa-phone-alt me-2"></i>0963-285-4430</p>
        <p><i class="fa fa-envelope me-2"></i><a href="mailto:lingayeneats@gmail.com" style="color:  #c3bfbeff; text-decoration: none;">lingayeneats@gmail.com</a></p>
      </div>
    </div>

    <div class="footer-info mt-4">
      <p style="color: #ccc;">&copy; <span id="displayYear"></span> Lingayen Eats | All Rights Reserved</p>
    </div>
  </div>
</footer>

<style>
.footer_section a:hover {
  color:  #dbd7d6ff;
  text-decoration: underline;
  transition: 0.3s;
}

.footer_section p {
  font-size: 16px;
  margin: 5px 0;
}

.footer_section h4 {
  font-size: 24px;
}

@media (max-width: 576px) {
  .footer_section p {
    font-size: 14px;
  }
  .footer_section h4 {
    font-size: 20px;
  }
}
</style>

<script>
document.getElementById("displayYear").textContent = new Date().getFullYear();
</script>


<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/js/bootstrap.bundle.min.js"></script>
<script>
  document.getElementById("displayYear").textContent = new Date().getFullYear();
</script>

</body>
</html>
