@extends('user.master')

@section('content')

<div class="hero-v1">
  <div class="container">
    <div class="row align-items-center justify-content-center">
      <div class="col-lg-6 text-center mx-auto">
        <span class="d-block subheading f-bold">We'd Love to Hear From You</span>
        <h1 class="heading mb-3">Let’s Connect</h1>
        <p class="mb-5">Have questions, suggestions, or just want to say hello? Fill out the form below or reach out through our contact details — we’re here to help you.</p>
      </div>
    </div>
  </div>
</div>



<!-- MAIN -->
<div class="site-section">
  <div class="container">
    <div class="row">
      <!-- Contact Form -->
      <div class="col-lg-6 p-0 rounded" style="position: relative; overflow: hidden; box-shadow: 0 4px 30px rgba(0,0,0,0.5);">
        <div style="background: url('{{ asset('user/images/Covid.jpeg') }}') center center / cover no-repeat; position: absolute; top: 0; left: 0; width: 100%; height: 100%;"></div>
        <div style="position: relative; z-index: 2; background: rgba(0,0,0,0.6); padding: 50px; color: #fff;">
<form action="{{ route('contact.store') }}" method="POST">
    @csrf
    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label for="fname">First name</label>
                <input type="text" id="fname" name="fname" class="form-control" required>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="form-group">
                <label for="lname">Last name</label>
                <input type="text" id="lname" name="lname" class="form-control" required>
            </div>
        </div>
    </div>

    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" class="form-control" required>
    </div>

    <div class="form-group">
        <label for="subject">Subject</label>
        <input type="text" id="subject" name="subject" class="form-control" required>
    </div>

    <div class="form-group">
        <label for="message">Message</label>
        <textarea name="message" id="message" class="form-control" cols="30" rows="6" required></textarea>
    </div>

    <input type="submit" class="btn btn-primary btn-block mt-3"
        value="Send message">
</form>

        </div>
      </div>

      <!-- Quick Info -->
      <div class="col-lg-5 ml-auto mt-5 mt-lg-0">
        <div class="quick-info-card text-white p-4 rounded shadow-lg" style="background: rgba(0,0,0,0.5);">
          <h3 class="mb-4 border-bottom pb-2">Quick Info</h3>

          <div class="d-flex align-items-start mb-3">
            <span class="icon-room mr-3 mt-1"></span>
            <address class="mb-0">3929 Fake Street, London</address>
          </div>

          <div class="d-fex align-items-start mb-3">
            <span class="icon-phone mr-3 mt-1"></span>
            <a href="tel:+12912902392" class="text-white text-decoration-none">+1 291 2902 392</a>
          </div>

          <div class="d-flex align-items-start mb-3">
            <span class="icon-envelope mr-3 mt-1"></span>
            <a href="mailto:info@mydomain.com" class="text-white text-decoration-none">info@mydomain.com</a>
          </div>

          <div class="d-flex align-items-start">
            <span class="icon-globe mr-3 mt-1"></span>
            <a href="https://mywebsite.com" target="_blank" class="text-white text-decoration-none">mywebsite.com</a>
          </div>
        </div>
      </div>
    </div> <!-- End row -->
  </div>
</div>

@endsection
