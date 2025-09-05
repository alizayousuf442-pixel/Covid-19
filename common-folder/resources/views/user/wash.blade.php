@extends('user.master')

@section('content')
<div class="hero-v1 py-5" style="background-color: #0dcaf0; color: white;">
  <div class="container">
    <div class="row align-items-center justify-content-center">
      <div class="col-lg-8 text-center mx-auto">
       
        <h1 class="heading mb-3 fw-bold">Wear a Face Mask – Protect Yourself & Others</h1>
        <p class="mb-4 fs-5">Face masks help reduce the spread of COVID‑19, especially in crowded or enclosed public spaces. Learn the proper way to wear, handle, and dispose of masks.</p>
        <a href="#mask" class="btn btn-dark px-4 py-2">Read More</a>
      </div>
    </div>
  </div>
</div>



 <!-- Carousel Pagination -->
<div class="slide-pagination py-3" id="mask">
  <div class="d-flex flex-wrap align-items-center gap-3">

    <!-- Pagination Item 1 (Active) -->
    <div class="pagination-item active d-flex align-items-center p-2 rounded shadow-sm">
      <img src="{{ asset('user/images/Maintain 6 Feet Distance in Public.jpg') }}" 
           alt="Distance" class="rounded me-2 pagination-img">
      <div>
        <span class="text-muted small d-block">Safety Tip</span>
        <h6 class="mb-0 fw-bold">Maintain 6 Feet Distance in Public</h6>
      </div>
    </div>

    <!-- Pagination Item 2 -->
    <div class="pagination-item d-flex align-items-center p-2 rounded shadow-sm">
      <img src="{{ asset('user/images/Stay Home.png') }}" 
           alt="Stay Home" class="rounded me-2 pagination-img">
      <div>
        <span class="text-muted small d-block">Safety Tip</span>
        <h6 class="mb-0 fw-bold">Avoid Large Gatherings and Crowded Places</h6>
      </div>
    </div>

    <!-- Pagination Item 3 -->
    <div class="pagination-item d-flex align-items-center p-2 rounded shadow-sm">
      <img src="{{ asset('user/images/Protect the Elderly with Extra Care.jpeg') }}" 
           alt="Elderly Care" class="rounded me-2 pagination-img">
      <div>
        <span class="text-muted small d-block">Safety Tip</span>
        <h6 class="mb-0 fw-bold">Protect the Elderly with Extra Care</h6>
      </div>
    </div>

  </div>
</div>


<!-- Social Distancing Services Section -->
<div class="site-section py-5" >
  <div class="container">
    <div class="row g-4">
      
      <!-- Card 1 -->
      <div class="col-6 col-md-3">
        <div class="service-card text-center h-100 p-3 shadow-sm rounded bg-white">
          <a href="#" class="d-block mb-3">
            <img src="{{ asset('user/images/Distance Guidelines.jpg') }}" alt="Distance Rule" class="img-fluid rounded service-img">
          </a>
          <h3 class="h5 fw-bold">Distance Guidelines</h3>
          <p class="text-muted small mb-0">Keep at least 6 feet distance when outside.</p>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-6 col-md-3">
        <div class="service-card text-center h-100 p-3 shadow-sm rounded bg-white">
          <a href="#" class="d-block mb-3">
            <img src="{{ asset('user/images/Wear Masks.jpeg') }}" alt="Mask" class="img-fluid rounded service-img">
          </a>
          <h3 class="h5 fw-bold">Wear Masks</h3>
          <p class="text-muted small mb-0">Masks reduce virus transmission in public spaces.</p>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col-6 col-md-3">
        <div class="service-card text-center h-100 p-3 shadow-sm rounded bg-white">
          <a href="#" class="d-block mb-3">
            <img src="{{ asset('user/images/Hand hygine.png') }}" alt="Hand Wash" class="img-fluid rounded service-img">
          </a>
          <h3 class="h5 fw-bold">Hand Hygiene</h3>
          <p class="text-muted small mb-0">Wash hands frequently with soap for 20 seconds.</p>
        </div>
      </div>

      <!-- Card 4 -->
      <div class="col-6 col-md-3">
        <div class="service-card text-center h-100 p-3 shadow-sm rounded bg-white">
          <a href="#" class="d-block mb-3">
            <img src="{{ asset('user/images/stayshome.png') }}" alt="Stay Home" class="img-fluid rounded service-img">
          </a>
          <h3 class="h5 fw-bold">Stay Home</h3>
          <p class="text-muted small mb-0">Limit travel unless absolutely necessary.</p>
        </div>
      </div>

    </div>
  </div>
</div>


<!-- Statistics Section -->
<div class="site-section "style="background-color: #0dcaf0;">
  <div class="container">
    <div class="row">
      <div class="col-6 col-sm-6 col-md-6 col-lg-3 mb-4 mb-lg-0">
        <div class="counter-wrap text-center">
          <strong class="counter d-block">6</strong>
          <span class="text-white">Feet Distance Rule</span>
        </div>
      </div>
      <div class="col-6 col-sm-6 col-md-6 col-lg-3 mb-4 mb-lg-0">
        <div class="counter-wrap text-center">
          <strong class="counter d-block">20</strong>
          <span class="text-white">Seconds Hand Wash</span>
        </div>
      </div>
      <div class="col-6 col-sm-6 col-md-6 col-lg-3 mb-4 mb-lg-0">
        <div class="counter-wrap text-center">
          <strong class="counter d-block">14</strong>
          <span class="text-white">Days Quarantine</span>
        </div>
      </div>
      <div class="col-6 col-sm-6 col-md-6 col-lg-3 mb-4 mb-lg-0">
        <div class="counter-wrap text-center">
          <strong class="counter d-block">100%</strong>
          <span class="text-white">Commitment to Safety</span>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Awareness Content -->
<div class="site-section py-5">
  <div class="container">
    <div class="row align-items-center gy-4">

      <!-- Left Content -->
      <div class="col-lg-7">
        <div class="section-heading">
          <h2 class="heading mb-3 fw-bold">Why Social Distancing Matters</h2>
          <p class="mb-4 text-white">
            Reducing physical contact helps slow the spread of COVID-19 and protects vulnerable people in our community.
          </p>

          <div class="row g-5">
            

            <!-- List -->
            <div class="col-6">
              <ul class="list-unstyleds ul-check primary">
                <li class="mb-2">Avoid large gatherings</li>
                <li class="mb-2">Work from home when possible</li>
                <li class="mb-2">Follow local health advisories</li>
              </ul>
            </div>
          </div>
        </div>
      </div>

      <!-- Right Image + Text -->
      <div class="col-lg-5">
        <div class="custom-media text-center p-3 shadow-sm rounded bg-light h-100">
          <h3 class="mb-3 fw-bold">Protect Your Family and Community</h3>
          <div class="img-bg rounded" 
               style="background-image: url('{{ asset('user/images/Why Social Distancing Matters.png') }}');
                      background-size: cover; 
                      background-position: center; 
                      height: 250px;">
          </div>
        </div>
      </div>

    </div>
  </div>
</div>



@endsection
