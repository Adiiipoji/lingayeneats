<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Lingayen Eats — Local Cuisine</title>

  <!-- Bootstrap & FontAwesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />

  <!-- Leaflet CSS -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
  <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.css" />

  <style>
    body { font-family: 'Poppins', sans-serif; font-size: 18px; background-color: #f9f9f9; color: #333; }
    header { background-color: #fff; padding: 10px 0; box-shadow: 0 2px 8px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 999; }
    .navbar-brand span { font-size: 26px; font-weight: 700; color: #d9531e; letter-spacing: 1px; }
    nav ul { list-style: none; display: flex; justify-content: flex-end; gap: 20px; margin: 0; padding: 0; }
    nav ul li a { text-decoration: none; color: #222; font-weight: 500; padding: 8px 16px; transition: color 0.2s ease-in-out; }
    nav ul li a:hover { color: #d9531e; }

    .service-card-container, .reservation-container, .map-section { max-width: 1200px; margin: 0 auto 50px auto; }
    .service_card { border: none; border-radius: 15px; overflow: hidden; transition: transform 0.3s; box-shadow: 0 4px 10px rgba(0,0,0,0.1); background-color: #fff; position: relative; margin-bottom: 50px; }
    .service_card:hover { transform: translateY(-6px); }
    .service_card img { width: 100%; height: 460px; object-fit: cover; }
    .service_card .card-body { padding: 20px; padding-bottom: 70px; }
    .service_card h5 { font-size: 22px; font-weight: 600; margin-bottom: 10px; color: #d9531e; }
    .description-container { max-height: 100px; overflow-y: auto; color: #555; }
    .card-footer { position: absolute; bottom: 0; left: 0; right: 0; padding: 15px 20px; background-color: #f9f9f9; border-top: 1px solid #eee; display: flex; justify-content: space-between; align-items: center; }
    .card-footer span { font-weight: 600; color: #333; }

    .btn-primary { background-color: #d9531e; border: none; color: white; padding: 8px 20px; border-radius: 6px; transition: all 0.2s; }
    .btn-primary:hover { background-color: #c9302c; }

    .reservation-form { background-color: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); margin-bottom: 50px; }
    .reservation-form h1 { font-size: 28px; margin-bottom: 20px; text-align: center; color: #333; }
    .table input { width: 100%; padding: 10px; border-radius: 4px; border: 1px solid #ccc; }
    .alert { margin-bottom: 20px; text-align: center; }
    .error-list { color: red; list-style-type: none; padding: 0; text-align: center; }

    .footer_section { background-color: #333; color: #fff; padding: 50px 0; text-align: center; }
    .footer_section a { color: #e1dbd9ff; text-decoration: none; }
    .footer_section a:hover { text-decoration: underline; }
    .footer_section p { color: #ddd; margin: 5px 0; }
    .footer_section h4 { color: #d9531e; font-weight: 700; margin-bottom: 10px; }

    #map { height: 400px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
  </style>
</head>
<body>

<!-- HEADER -->
<header>
  <div class="container d-flex justify-content-between align-items-center">
    <a href="{{ url('/') }}" class="navbar-brand"><span>Lingayen Eats</span></a>
    <nav>
      <ul>
        <li><a href="{{ url('/') }}">Restaurant</a></li>
        <li><a href="{{ url('/accepted_bookings') }}">Booking History</a></li>
        @if(Route::has('login'))
          @auth
            <li><span>Welcome, {{ Auth::user()->name }}!</span></li>
            <li>
              <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
              <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="btn btn-primary">Logout</a>
            </li>
          @else
            <li><a href="{{ route('login') }}" class="btn btn-primary">Login</a></li>
            <li><a href="{{ route('register') }}" class="btn btn-primary">Register</a></li>
          @endauth
        @endif
      </ul>
    </nav>
  </div>
</header>

<!-- SERVICE DETAIL -->
<section id="service_detail">
  <div class="service-card-container">
    <div class="service_card card text-center">
      @php $images = json_decode($service->images, true); @endphp
      @if($images && count($images) > 0)
      <div id="carouselService{{ $service->id }}" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
          @foreach($images as $key => $img)
          <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
            <img src="{{ asset($img) }}" alt="Service Image">
          </div>
          @endforeach
        </div>
        @if(count($images) > 1)
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselService{{ $service->id }}" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselService{{ $service->id }}" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
        @endif
      </div>
      @endif

      <div class="card-body">
        <h5>{{ $service->service_title }}</h5>
        <div class="description-container"><p>{{ $service->description }}</p></div>
        <div class="location-container"><p><i class="fa fa-map-marker-alt"></i> {{ $service->location }}</p></div>
        <div class="time-container"><p><i class="fa fa-clock"></i> {{ $service->time }}</p></div>
      </div>

      <div class="card-footer">
        <span>Price: ₱{{ $service->price }}</span>
      </div>
    </div>
  </div>

  <!-- RESERVATION FORM -->
  <div class="reservation-container">
    <div class="reservation-form">
      <h1>Reserve Service</h1>
      @if(session()->has('message')) <div class="alert alert-success">{{ session()->get('message') }}</div> @endif
      @if($errors->any()) <ul class="error-list">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul> @endif
      <form action="{{ url('addreservation', $service->id) }}" method="POST" onsubmit="return checkDate()">
        @csrf
        <table class="table table-borderless align-middle">
          <tbody>
            <tr><td>Name:</td><td><input type="text" name="name" value="{{ Auth::user()->name ?? '' }}" required></td></tr>
            <tr><td>Email:</td><td><input type="email" name="email" value="{{ Auth::user()->email ?? '' }}" required></td></tr>
            <tr><td>Phone:</td><td><input type="number" name="phone" value="{{ Auth::user()->phone ?? '' }}" required></td></tr>
            <tr><td>Date:</td><td><input type="date" id="startDate" name="date" required></td></tr>
            <tr><td>Time:</td><td><input type="time" name="time" required></td></tr>
            <tr><td colspan="2" class="text-center"><button type="submit" class="btn btn-primary">Book Service</button></td></tr>
          </tbody>
        </table>
      </form>
    </div>
  </div>
</section>

<!-- MAP SECTION -->
<section class="map-section py-5">
  <div class="container">
    <h2 class="text-center mb-4">Location & Route</h2>
    <div id="map"></div>
  </div>
</section>

<!-- FOOTER -->
<footer class="footer_section text-center py-5">
  <div class="container">
    <div class="row justify-content-center mb-4">
      <div class="col-md-6">
        <h4>Contact Us</h4>
        <p><i class="fa fa-map-marker-alt me-2"></i>Lingayen Town Proper, Pangasinan</p>
        <p><i class="fa fa-phone-alt me-2"></i>0963-285-4430</p>
        <p><i class="fa fa-envelope me-2"></i><a href="mailto:lingayeneats@gmail.com">lingayeneats@gmail.com</a></p>
      </div>
    </div>
    <div class="footer-info mt-4">
      <p>&copy; <span id="displayYear"></span> Lingayen Eats | All Rights Reserved</p>
    </div>
  </div>
</footer>

<!-- Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.js"></script>

<script>
document.getElementById("displayYear").textContent = new Date().getFullYear();

function checkDate() {
  const dateInput = document.getElementById('startDate');
  const selectedDate = new Date(dateInput.value);
  const currentDate = new Date();
  currentDate.setHours(0,0,0,0); selectedDate.setHours(0,0,0,0);
  const minDate = new Date(currentDate); minDate.setDate(currentDate.getDate()+7);
  if(selectedDate < minDate){ alert("Select a date at least 7 days later."); dateInput.value=""; return false; }
  return true;
}

// Leaflet Map + Routing
const lat = {{ $service->latitude ?? '16.0256' }};
const lng = {{ $service->longitude ?? '120.2292' }};
const map = L.map('map').setView([lat, lng], 15);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
  attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

const marker = L.marker([lat, lng]).addTo(map).bindPopup("<b>{{ $service->service_title }}</b><br>{{ $service->location }}").openPopup();

// Routing Machine
let routeControl = L.Routing.control({
  waypoints: [
    null, // user location will be filled below
    L.latLng(lat, lng)
  ],
  routeWhileDragging: true
}).addTo(map);

// Get user's current location
if (navigator.geolocation) {
  navigator.geolocation.getCurrentPosition(function(position) {
    const userLatLng = L.latLng(position.coords.latitude, position.coords.longitude);
    routeControl.setWaypoints([userLatLng, L.latLng(lat, lng)]);
  });
} else {
  alert("Geolocation is not supported by this browser.");
}
</script>

</body>
</html>
