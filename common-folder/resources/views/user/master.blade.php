<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>COVID-19 Awareness & Prevention | Stay Safe, Stay Informed</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Favicon -->
  <link rel="icon" href="{{ asset('user/images/Covid.jpeg') }}" type="image/x-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700&family=Mulish:wght@400;700&display=swap" rel="stylesheet">

  <!-- Bootstrap CSS (CDN) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Custom CSS -->
  <link rel="stylesheet" href="{{ asset('user/css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('user/css/jquery-ui.css') }}">
  <link rel="stylesheet" href="{{ asset('user/css/owl.carousel.min.css') }}">
  <link rel="stylesheet" href="{{ asset('user/css/owl.theme.default.min.css') }}">
  <link rel="stylesheet" href="{{ asset('user/css/jquery.fancybox.min.css') }}">
  <link rel="stylesheet" href="{{ asset('user/css/bootstrap-datepicker.css') }}">
  <link rel="stylesheet" href="{{ asset('user/fonts/flaticon/font/flaticon.css') }}">
  <link rel="stylesheet" href="{{ asset('user/fonts/flaticon-covid/font/flaticon.css') }}">
  <link rel="stylesheet" href="{{ asset('user/css/aos.css') }}">

  <style>
    body {
      font-family: 'Mulish', sans-serif;
      padding-top: 80px;
      background-color: #000;
      color: #fff;
    }

    /* Navbar link color and hover effect */
    .navbar-nav .nav-link {
      color: white !important;
      transition: color 0.3s ease;
    }

    .navbar-nav .nav-link:hover {
      color: #0dcaf0 !important;
    }

    .navbar {
      background-color: #000 !important;
      box-shadow: 2px 2px 2px 2px white;
    }

    .navbar-brand {
      font-family: 'Orbitron', sans-serif;
      font-size: 1.8rem;
      display: flex;
      align-items: center;
    }

    .navbar-brand span.emoji {
      font-size: 2rem;
      margin-right: 10px;
    }

    .dropdown-menu {
      background-color: #111;
    }

    .dropdown-item {
      color: white;
    }

    .dropdown-item:hover {
      color: black;
      background-color: #0dcaf0;
    }

    .btn-login {
      border-color: white;
      color: white;
    }

    .btn-login:hover {
      background-color: #0dcaf0;
      color: black;
      border-color: #0dcaf0;
    }

    .btn-register {
      background-color: #0dcaf0;
      color: white;
      border: none;
    }

    .btn-register:hover {
      background-color: #0dcaf0;
      color: white;
    }
  a {
    color: white;
    text-decoration: none;
  }

  a:hover {
    color: #0dcaf0;
  }
    .site-footer {
      background-color: #121416;
      color: white;
      padding: 40px 0;
      box-shadow: 0px 4px 10px white;
    }

    .footer a {
      color: white;
      text-decoration: none;
    }

    .footer a:hover {
      color: #0dcaf0;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-xl fixed-top navbar-dark">
  <div class="container-fluid px-3">
    <a class="navbar-brand" href="{{ route('index') }}">
      <span class="emoji">🦠</span><span><span style="color:#0dcaf0;">C</span>ovid</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu"
            aria-controls="navbarMenu" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse " id="navbarMenu">
      <ul class="navbar-nav ms-auto mb-2 mb-xl-0">
        <li class="nav-item"><a class="nav-link" href="{{ route('index') }}">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('symptoms') }}">Symptoms</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">About</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('blog') }}">Blogs</a></li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="preventionDropdown" role="button" data-bs-toggle="dropdown"
             aria-expanded="false">Prevention</a>
          <ul class="dropdown-menu dropdown-menu-dark">
           
            <li><a class="dropdown-item" href="{{ route('prevention.socialdistancing') }}">Keep Social Distancing</a></li>
            <li><a class="dropdown-item" href="{{ route('prevention.facemask') }}">Wear Face Mask</a></li>
          </ul>
        </li>

      @auth
   <li class="nav-item"><a class="nav-link" href="{{ route('covidtests.create') }}">Covid Test</a>

</li>

<li class="nav-item"><a class="nav-link" href="{{ route('vaccine.create') }}">Vaccine Registration</a></li>
<li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">Contact</a></li>
<li class="nav-item d-flex align-items-center ms-3">
  <a href="{{ url('/dashboard') }}" class="btn btn-lg btn-login me-2">Dashboard</a>
</li>
@else 
<li class="nav-item d-flex align-items-center ms-3">
  <a href="{{ route('login') }}" class="btn btn-sm btn-login me-2">Log in</a>
  <a href="{{ route('register') }}" class="btn btn-sm btn-register">Register</a>
</li>
@endauth

      </ul>
    </div>
  </div>
</nav>

<!-- Page Content -->
@yield('content')

<!-- Footer -->
<footer class="site-footer">
  <div class="container">
    <div class="row text-center text-lg-start">
      <div class="col-lg-4 mb-4">
        <h5 style="font-weight: bold; color: #0dcaf0;">About Us</h5>
        <p>Trusted COVID-19 guidance to keep your family safe.</p>
      </div>

      <div class="col-lg-4 mb-4">
        <h5 style="font-weight: bold; color: #0dcaf0;">Quick Links</h5>
        <ul style="list-style: none; padding-left: 0;">
          <li><a href="{{ route('symptoms') }}">Symptoms</a></li>
          <li><a href="{{ route('prevention.socialdistancing') }}">Prevention</a></li>
          <li><a href="{{ route('blog') }}">Blog</a></li>
          <li><a href="{{ route('about') }}">About</a></li>
          <li><a href="{{ route('contact') }}">Contact</a></li>
        </ul>
      </div>

      <div class="col-lg-4 mb-4">
        <h5 style="font-weight: bold; color: #0dcaf0;">Helpful Resources</h5>
        <ul style="list-style: none; padding-left: 0;">
          <li><a href="{{ route('prevention.facemask') }}">For Professionals</a></li>
          {{-- <li><a href="{{ route('prevention.stayhome') }}">Local Facilities</a></li> --}}
          <li><a href="{{ route('prevention.socialdistancing') }}">Protect Family</a></li>
        </ul>
      </div>
    </div>
    <div class="text-center mt-4" style="border-top:3px solid #0dcaf0; padding-top:10px;">
      &copy; {{ date('Y') }} | Designed with <span style="color: red;">❤️</span> by Aliza Yousuf
    </div>
  </div>
</footer>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('user/js/jquery-3.3.1.min.js') }}"></script>
<script src="{{ asset('user/js/jquery-ui.js') }}"></script>
<script src="{{ asset('user/js/popper.min.js') }}"></script>
<script src="{{ asset('user/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('user/js/owl.carousel.min.js') }}"></script>
<script src="{{ asset('user/js/jquery.countdown.min.js') }}"></script>
<script src="{{ asset('user/js/jquery.easing.1.3.js') }}"></script>
<script src="{{ asset('user/js/aos.js') }}"></script>
<script src="{{ asset('user/js/jquery.fancybox.min.js') }}"></script>
<script src="{{ asset('user/js/jquery.sticky.js') }}"></script>
<script src="{{ asset('user/js/isotope.pkgd.min.js') }}"></script>

</body>
</html>
