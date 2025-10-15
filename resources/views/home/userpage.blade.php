<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="keywords" content="Lingayen Eats, Pangasinan Food, Filipino Restaurant, Local Cuisine" />
  <meta name="description" content="Discover authentic Lingayen flavors at Lingayen Eats — your home for local cuisine and Filipino favorites." />
  <meta name="author" content="Lingayen Eats Team" />
  <title>Lingayen Eats — Discover Local Cuisine</title>

  <!-- Logo and Styles -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      font-size: 18px;
      background-color: #fffaf4;
      color: #333;
    }

    header {
      background-color: #fff;
      padding: 10px 0;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
      position: sticky;
      top: 0;
      z-index: 999;
    }

    .navbar-brand {
      display: flex;
      align-items: center;
      gap: 10px;
      text-decoration: none;
    }

    .navbar-brand img {
      width: 60px;
      height: 60px;
      border-radius: 50%;
    }

    .navbar-brand span {
      font-size: 26px;
      font-weight: 700;
      color: #d9531e;
      letter-spacing: 1px;
    }

    nav ul {
      list-style: none;
      display: flex;
      justify-content: flex-end;
      gap: 25px;
      margin: 0;
      padding: 0;
    }

    nav ul li a {
      text-decoration: none;
      color: #222;
      font-weight: 500;
      padding: 10px 20px;
      transition: color 0.2s ease-in-out;
    }

    nav ul li a:hover {
      color: #d9531e;
    }

    .hero_area {
      position: relative;
      text-align: center;
      background-image: url('home/images/restaurant-bg.jpg');
      background-size: cover;
      background-position: center;
      padding: 15%;
    }

    .hero_area::before {
      content: '';
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0, 0, 0, 0.55);
    }

    .hero_area .content {
      position: relative;
      z-index: 2;
    }

    .hero_area h1 {
      color: #fff;
      font-size: 56px;
      font-weight: 700;
      text-shadow: 0 3px 8px rgba(0,0,0,0.4);
    }

    .hero_area p {
      color: #f0f0f0;
      font-size: 20px;
      margin-top: 20px;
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

    /* MENU CARD DESIGN */
    .service_card {
      height: 100%;
      border: none;
      border-radius: 12px;
      overflow: hidden;
      transition: transform 0.3s;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      background-color: #fff;
    }

    .service_card:hover {
      transform: translateY(-6px);
    }

    .service_card img {
      width: 100%;
      height: 260px;
      object-fit: cover;
    }

    .service_card .card-body {
      padding: 20px;
      padding-bottom: 70px;
    }

    .service_card h5 {
      font-size: 22px;
      font-weight: 600;
      margin-bottom: 10px;
      color: #d9531e;
    }

    .description-container {
      max-height: 100px;
      overflow-y: auto;
      color: #555;
    }

    .card-footer {
      position: absolute;
      bottom: 0;
      left: 0; right: 0;
      padding: 15px 20px;
      background-color: #fff8f4;
      border-top: 1px solid #f1f1f1;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .card-footer span {
      font-weight: 600;
      color: #333;
    }

    .btn-primary {
      background-color: #d9531e;
      border: none;
      color: white;
      padding: 6px 14px;
      border-radius: 6px;
      transition: all 0.2s;
    }

    .btn-primary:hover {
      background-color: #b63f13;
    }

    /* ABOUT SECTION */
    .about_section {
      background-color: #fff3ec;
    }

    .about_section h2 {
      color: #d9531e;
      font-size: 36px;
      font-weight: 700;
      margin-bottom: 20px;
    }

    .detail-box {
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .detail-box p {
      color: #555;
      line-height: 1.8;
    }

    /* FOOTER */
    .footer_section {
      background-color: #2b2b2b;
      color: #fff;
      padding: 50px 0;
    }

    .footer_section img {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      margin-bottom: 10px;
    }

    .footer_section h4 {
      color: #fff;
    }

    .footer_section p {
      color: #ddd;
    }

    .footer-info p {
      margin-top: 30px;
      color: #aaa;
    }

    @media (max-width: 768px) {
      .hero_area {
        padding: 25% 10%;
      }
      .hero_area h1 {
        font-size: 38px;
      }
      .service_card img {
        height: 220px;
      }
    }
  </style>
</head>
<body>

  <!-- HEADER -->
  <header>
    <div class="container d-flex justify-content-between align-items-center">
      <a href="{{ url('/') }}" class="navbar-brand">
        <span>Lingayen Eats</span>
      </a>
      <nav>
        <ul>
          <li><a href="/#menu">Restaurant</a></li>
          <li><a href="/#about">About</a></li>
          <li><a href="/#map">Map</a></li>
          <li><a href="/#contact">Contact</a></li>
          <li><a href="{{ url('accepted_bookings') }}">Bookings History</a></li>
          @if (Route::has('login'))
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

<!-- HERO -->
<section class="hero_area">
  <div class="overlay"></div>
  <div class="content text-center">
    <h1 class="hero-title">Welcome to Lingayen Eats</h1>
    <p class="hero-subtitle">Where every bite tells a story of local flavor and tradition.</p>
  </div>
</section>

<style>
.hero_area {
  position: relative;
  background-image: url('home/images/gg.jpg'); /* Replace with your hero image */
  background-size: cover;
  background-position: center;
  padding: 15% 0;
  clip-path: ellipse(100% 100% at 50% 0%); /* curved bottom */
  color: #fff;
}

.hero_area .overlay {
  position: absolute;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: linear-gradient(135deg, #b63f13, rgba(0,0,0,0.5));
  z-index: 1;
}

.hero_area .content {
  position: relative;
  z-index: 2;
  animation: fadeInUp 1s ease-out;
}

.hero_area h1.hero-title {
  font-size: 4rem;
  font-weight: 700;
  margin-bottom: 20px;
  text-shadow: 0 3px 8px rgba(0,0,0,0.5);
}

.hero_area p.hero-subtitle {
  font-size: 1.5rem;
  font-weight: 500;
  margin-bottom: 30px;
  text-shadow: 0 2px 6px rgba(0,0,0,0.5);
}

/* Animation */
@keyframes fadeInUp {
  0% { opacity: 0; transform: translateY(30px); }
  100% { opacity: 1; transform: translateY(0); }
}
</style>


  <!-- MENU SECTION -->
  <section id="menu">
    <div class="container">
      <div class="heading_container">
        <h2>Best Restaurant In Lingayen</h2>
      </div>
      <div class="row">
        @foreach($services as $service)
          <div class="col-lg-4 col-md-6 mb-4">
            <div class="service_card card">
    @php
        $images = json_decode($service->images, true);
    @endphp

    @if($images && count($images) > 0)
    <div id="carouselService{{ $service->id }}" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            @foreach($images as $key => $img)
                <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                    <img src="{{ asset($img) }}" class="d-block w-100" style="height:260px; object-fit:cover;" alt="Service Image">
                </div>
            @endforeach
        </div>
        @if(count($images) > 1)
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselService{{ $service->id }}" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselService{{ $service->id }}" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
        @endif
    </div>
    @endif

    <div class="card-body">
        <h5>{{ $service->service_title }}</h5>
        <div class="description-container">
            <p>{{ $service->description }}</p>
        </div>
        <div class="location-container">
            <p><i class="fa fa-map-marker-alt"></i> {{ $service->location }}</p>
        </div>
        <div class="time-container">
            <p><i class="fa fa-clock"></i> {{ $service->time }}</p>
        </div>
    </div>
    <div class="card-footer">
        <span><b>₱</b> {{ $service->price }}</span>
        <button onclick="checkLogin({{ $service->id }})" class="btn btn-primary">View</button>
    </div>
</div>

          </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- ABOUT -->
  <section id="about" class="about_section">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6">
          <img src="home/images/1.jpg" alt="About Lingayen Eats" class="img-fluid rounded shadow">
        </div>
        <div class="col-md-6">
          <div class="detail-box">
            <h2>About Lingayen Eats</h2>
            <p>At Lingayen Eats, we celebrate the rich culinary traditions of Pangasinan. Our dishes are inspired by the warmth of Filipino hospitality and the bold flavors of local ingredients — freshly caught, locally sourced, and lovingly prepared.</p>
            <p>Whether you crave savory seafood, grilled delights, or classic comfort food, our menu has something for every foodie’s heart.</p>
            <p><b>Authentic | Fresh | Proudly Pangasinense</b></p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- MAP SECTION -->
<section id="map" class="map_section">
  <div class="container">
    <div class="heading_container">
      <h2>Explore Lingayen’s Best Restaurants</h2>
  </div>

  <div id="restaurantMap"></div>
</section>

<!-- Leaflet JS and CSS -->
<link
  rel="stylesheet"
  href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<style>
  .map_section {
    background-color: #fff;
    padding: 80px 0;
  }

  #restaurantMap {
    width: 90%;
    height: 600px;
    margin: 0 auto;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
  }

  .leaflet-popup-content {
    font-size: 15px;
    line-height: 1.5;
  }

  .leaflet-popup-content h4 {
    margin: 0;
    font-size: 18px;
    color: #d9531e;
  }

  .leaflet-popup-content small {
    color: #666;
  }
</style>

<script>
  // Initialize map centered on Lingayen
  const map = L.map('restaurantMap').setView([16.0215, 120.2314], 13);

  // Add OpenStreetMap tiles
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; <a href="https://openstreetmap.org">OpenStreetMap</a> contributors'
  }).addTo(map);

  // Custom icon
   const restaurantIcon = L.icon({
    iconUrl: 'https://cdn-icons-png.flaticon.com/512/684/684908.png', // red pin icon
    iconSize: [36, 36],
    iconAnchor: [18, 36],
    popupAnchor: [0, -30]
  });

  // Restaurant data
  const restaurants = [
    {
      name: "AMBAG Lechon Pugon",
      address: "Maramba Blvd, Maniboc, Lingayen",
      desc: "Specializing in Lechon Pugon - smoky crispy skin.",
      hours: "10AM - 11PM",
      price: "₱₱",
      rating: 4.5,
      coords: [16.0117, 120.2254]
    },
    {
      name: "Gilda's Pancit Malabon",
      address: "08 Avenida Rizal W, Lingayen",
      desc: "Famous for Pancit Malabon.",
      hours: "9AM - 6PM",
      price: "₱",
      rating: 4.3,
      coords: [16.0242, 120.2308]
    },
    {
      name: "B&T Pigar-Pigar",
      address: "Brgy. Tonton, Libsong Road, Lingayen",
      desc: "Known for Pigar-Pigar (sizzling stir-fry).",
      hours: "6AM - 9PM",
      price: "₱",
      rating: 4.4,
      coords: [16.0267, 120.2353]
    },
    {
      name: "Biggs Kaleskes",
      address: "Ramos West, Lingayen",
      desc: "Kaleskes and Pinapaitan specialist.",
      hours: "7AM - 10PM",
      price: "₱",
      rating: 4.2,
      coords: [16.0259, 120.2271]
    },
    {
      name: "Uncle Sam Restaurant",
      address: "Torres Bugallon, Lingayen",
      desc: "Famous for Binagoongan and Pinakbet.",
      hours: "6AM - 7PM",
      price: "₱",
      rating: 4.1,
      coords: [16.0272, 120.2389]
    },
    {
      name: "Julia Food House",
      address: "Avenida Rizal, Lingayen",
      desc: "Kaleskes specialist.",
      hours: "9AM - 10PM",
      price: "₱",
      rating: 4.3,
      coords: [16.0275, 120.2320]
    },
    {
      name: "Cacècay Restaurant",
      address: "Poblacion, Ramos East St., Lingayen",
      desc: "Tinolang Native na Manok sa Buko specialty.",
      hours: "8AM - 9PM",
      price: "₱",
      rating: 4.4,
      coords: [16.0228, 120.2300]
    },
    {
      name: "Calazan View Grill",
      address: "Brgy. Talogtog Dike, Lingayen",
      desc: "Bangus Belly Kare-Kare & seafood.",
      hours: "9AM - 10PM",
      price: "₱",
      rating: 4.5,
      coords: [16.0156, 120.2261]
    },
    {
      name: "Chatanoga Grill Seafoods",
      address: "Baywalk, Lingayen",
      desc: "Nilasing na Hipon & seafood specialties.",
      hours: "12PM - 12AM",
      price: "₱",
      rating: 4.6,
      coords: [16.0177, 120.2230]
    },
    {
      name: "Mesa De Amor Bangus",
      address: "134 Avenida Rizal West, Lingayen",
      desc: "Cheesy Baked Bangus & fusion bangus dishes.",
      hours: "9AM - 8PM",
      price: "₱",
      rating: 4.7,
      coords: [16.0260, 120.2317]
    },
    {
      name: "El Jardine Fastfood and Catering",
      address: "Airport Road, Lingayen",
      desc: "Catering services & classic Filipino dishes.",
      hours: "8AM - 8PM",
      price: "₱",
      rating: 4.2,
      coords: [16.0192, 120.2364]
    }
  ];

  // Add markers
  restaurants.forEach(r => {
    const popup = `
      <h4>${r.name}</h4>
      <small>${r.address}</small><br>
      ⭐ ${r.rating} | ${r.price}<br>
      <b>Hours:</b> ${r.hours}<br>
      <p>${r.desc}</p>
    `;
    L.marker(r.coords, { icon: restaurantIcon })
      .addTo(map)
      .bindPopup(popup);
  });
</script>


<!-- FOOTER -->
<footer id="contact" class="footer_section text-center py-5" style="background: linear-gradient(135deg, #1e2a38, #28343f); color: #fff;">
  <div class="container">
    <div class="row justify-content-center mb-4">
      <div class="col-md-6">
        <h4 class="mb-3" style="color: # #d9531e; font-weight: 700;">Contact Us</h4>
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
  color:  #d9531e;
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


  <!-- SCRIPTS -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/js/bootstrap.bundle.min.js"></script>

  <script>
    function checkLogin(serviceId) {
      @if(Auth::check())
        window.location.href = "{{ url('service_details') }}/" + serviceId;
      @else
        window.location.href = "{{ url('login') }}";
      @endif
    }
    document.getElementById("displayYear").textContent = new Date().getFullYear();
  </script>
</body>
</html>
