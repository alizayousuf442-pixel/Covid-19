@extends('user.master')

@section('content')

 <div class="hero-v1" >
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6 mr-auto text-center text-lg-left">
        <h1 class="heading mb-3">About Us</h1>
        <p class="mb-5">
          We are a dedicated team of healthcare professionals and educators committed to providing accurate, up-to-date information about public health, disease prevention, and wellness. Our goal is to empower communities through trusted knowledge and resources.
        </p>
      <a href="{{ route('blog') }}" class="btn btn-primary btn-lg px-5 py-2 shadow">
    BlOG PAGE
</a>
      </div>
      <div class="col-lg-6">
        <figure class="illustration">
          <img src="user/images/illustration.png" alt="Health Awareness Illustration" class="img-fluid">
        </figure>
      </div>
    </div>
  </div>
</div>



    <!-- MAIN -->




    <div class="site-section">
      <div class="container">
        <div class="row">
          <div class="col-lg-6 mb-4 mb-lg-0">
            <figure class="img-play-vid">
              <img src="user/images/hero_1.jpg" alt="Image" class="img-fluid">
              
            </figure>
          </div>
      <div class="col-lg-5 ml-auto">
  <h2 class="mb-4 section-heading">What is Coronavirus?</h2>
  <p class="text-white">Coronavirus refers to a family of viruses that can cause illnesses ranging from the common cold to more severe diseases like COVID-19, which emerged in late 2019.</p>
  <ul class="list-check list-unstyled mb-5">
    <li>Caused by the SARS-CoV-2 virus</li>
    <li>Transmitted mainly through respiratory droplets</li>
    <li>Symptoms include fever, cough, and fatigue</li>
  </ul>
  <p><a href="https://www.who.int/health-topics/coronavirus" class="btn btn-primary" target="_blank">Learn more</a></p>
</div>

        </div>
      </div>
    </div>

<div class="site-section">
  <div class="container">
    <div class="row mb-5">
      <div class="col-lg-7 text-center mx-auto">
        <h2 class="section-heading">Meet Our Team</h2>
        <p class="text-white">Our team is composed of passionate professionals committed to improving health education and public awareness across communities.</p>
      </div>
    </div>

    <div class="row">
      <!-- Team Member 1 -->
      <div class="col-lg-4 mb-4">
        <div class="card border-0 shadow text-center p-4">
          <img src="user/images/person_1.jpg" alt="Jane Smith" class="rounded-circle mx-auto mb-3" style="width: 120px; height: 120px; object-fit: cover;">
          <h4 class="mb-1">Jane Smith</h4>
          <p class="text-muted mb-2">Public Health Specialist</p>
          <p>Jane leads our outreach programs, ensuring that reliable information reaches every corner of the community.</p>
          <div>
            <a href="#" class="p-2 icon-facebook text-dark"></a>
            <a href="#" class="p-2 icon-twitter text-dark"></a>
            <a href="#" class="p-2 icon-linkedin text-dark"></a>
            <a href="#" class="p-2 icon-instagram text-dark"></a>
          </div>
        </div>
      </div>

      <!-- Team Member 2 -->
      <div class="col-lg-4 mb-4">
        <div class="card border-0 shadow text-center p-4">
          <img src="user/images/person_2.jpg" alt="Cynthia Anderson" class="rounded-circle mx-auto mb-3" style="width: 120px; height: 120px; object-fit: cover;">
          <h4 class="mb-1">Cynthia Anderson</h4>
          <p class="text-muted mb-2">Medical Advisor</p>
          <p>Cynthia brings over 10 years of clinical experience and helps develop accurate, up-to-date health content.</p>
          <div>
            <a href="#" class="p-2 icon-facebook text-dark"></a>
            <a href="#" class="p-2 icon-twitter text-dark"></a>
            <a href="#" class="p-2 icon-linkedin text-dark"></a>
            <a href="#" class="p-2 icon-instagram text-dark"></a>
          </div>
        </div>
      </div>

      <!-- Team Member 3 -->
      <div class="col-lg-4 mb-4">
        <div class="card border-0 shadow text-center p-4">
          <img src="user/images/person_3.jpg" alt="Gregg Wallace" class="rounded-circle mx-auto mb-3" style="width: 120px; height: 120px; object-fit: cover;">
          <h4 class="mb-1">Gregg Wallace</h4>
          <p class="text-muted mb-2">Community Engagement Lead</p>
          <p>Gregg manages partnerships and community events that drive awareness and encourage participation.</p>
          <div>
            <a href="#" class="p-2 icon-facebook text-dark"></a>
            <a href="#" class="p-2 icon-twitter text-dark"></a>
            <a href="#" class="p-2 icon-linkedin text-dark"></a>
            <a href="#" class="p-2 icon-instagram text-dark"></a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>




                
        </div>
      </div>
    </div>




@endsection