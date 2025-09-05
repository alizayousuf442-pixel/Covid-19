@extends('user.master')

@section('content')




    


    <div class="hero-v1">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6 mr-auto text-center text-lg-left">
        <span class="d-block subheading">Covid-19 Prevention</span>
        <h1 class="heading mb-3">Protect Yourself & Others</h1>
        <p class="mb-5">Prevent the spread of Covid-19 by practicing proper hygiene, wearing masks, maintaining social distance, and getting vaccinated.</p>
        <p class="mb-4"><a href="#tip" class="btn btn-primary">Learn Prevention Tips</a></p>


          </div>
          <div class="col-lg-6">
            <figure class="illustration-2" style = "margin-top:60px;">
              <img src="user/images/protect.png" alt="Image" class="img-fluid">
            </figure>
          </div>
          <div class="col-lg-6"></div>
        </div>
      </div>
    </div>


    <!-- MAIN -->
    


<div class="site-section" id="tip">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6">
        <div class="row"></div>
        <div class="row">
          <div class="col-6 col-lg-6 mt-lg-5">
            <div class="media-v1 bg-1">
              <div class="icon-wrap">
                <span class="flaticon-stay-at-home text-white"></span>
              </div>
              <div class="body text-white">
                <h3>Stay at Home</h3>
                <p>Reduce your risk of infection by staying at home, especially if you feel unwell.</p>
              </div>
            </div>

            <div class="media-v1 bg-2">
              <div class="icon-wrap">
                <span class="flaticon-patient"></span>
              </div>
              <div class="body">
                <h3>Wear a Face Mask</h3>
                <p>Use a face mask in public spaces to protect yourself and others from the virus.</p>
              </div>
            </div>
          </div>

          <div class="col-6 col-lg-6">
            <div class="media-v1 bg-3">
              <div class="icon-wrap">
                <span class="flaticon-social-distancing"></span>
              </div>
              <div class="body">
                <h3>Keep Social Distance</h3>
                <p>Maintain at least 6 feet of distance between yourself and others in public areas.</p>
              </div>
            </div>

            <div class="media-v1 bg-4">
              <div class="icon-wrap">
                <span class="flaticon-hand-washing"></span>
              </div>
              <div class="body">
                <h3>Wash Your Hands</h3>
                <p>Clean your hands regularly with soap and water or a hand sanitizer.</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-5 ml-auto">
        <h2 class="section-heading mb-4 ">How to Prevent Coronavirus?</h2>
        <p class = "text-white">Follow essential health guidelines to reduce the spread of COVID-19 and protect your community.</p>
        <p class="mb-4 text-white">Stay informed, act responsibly, and encourage others to follow preventive measures.</p>

        <ul class="list-check list-unstyled mb-5 ">
          <li>Avoid large gatherings</li>
          <li>Disinfect surfaces often</li>
          <li>Stay informed from reliable sources</li>
        </ul>

        <p><a href="#" class="btn btn-primary">Read more about prevention</a></p>
      </div>
    </div>
  </div>
</div>



    
  

    <div class="site-section">
      <div class="container">
        <div class="row mb-5">
          <div class="col-lg-7 mx-auto text-center">
            <span class="subheading text-white">What you need to do</span>
            <h2 class="mb-4 section-heading">How To Protect Yourself</h2>
           <p class= "text-white">Follow these simple do's and don'ts to reduce your risk of infection and help stop the spread of COVID-19. Staying informed and cautious makes a big difference.</p>
          </div>
        </div>
        <div class="row">
          <div class="col-lg-6 ">
            <div class="row mt-5 pt-5">
              <div class="col-lg-6 do ">
                <h3>You should do</h3>
                <ul class="list-unstyled check">
                  <li>Stay at home</li>
                  <li>Wear mask</li>
                  <li>Use Sanitizer</li>
                  <li>Disinfect your home</li>
                  <li>Wash your hands</li>
                  <li>Frequent self-isolation</li>
                </ul>
              </div>
              <div class="col-lg-6 dont ">
                <h3>You should avoid</h3>
                <ul class="list-unstyled cross">
                  <li>Avoid infected people</li>
                  <li>Avoid animals</li>
                  <li>Avoid handshaking</li>
                  <li>Aviod infected surfaces</li>
                  <li>Don't touch your face</li>
                  <li>Avoid droplets</li>
                </ul>
              </div>
            </div>
          </div>
          <div class="col-lg-6">
            <img src="user\images\Untitled design.png" alt="Image" class="img-fluid">
          </div>
        </div>
      </div>
    </div>


@endsection


    