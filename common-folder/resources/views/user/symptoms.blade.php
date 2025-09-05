@extends('user.master')

@section('content')
    

   <div class="hero-v1" >
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6 mr-auto text-center text-lg-left">
        <span class="d-block subheading">COVID-19 Awareness</span>
        <h1 class="heading mb-3">Common Symptoms of COVID-19</h1>
        <p class="mb-5">
          COVID-19 symptoms can vary but commonly include fever, dry cough, and tiredness. Some may experience loss of taste or smell, sore throat, and difficulty breathing.
        </p>
       <a href="{{ route('vaccine.create') }}" class="btn btn-primary btn-lg px-5 py-2 shadow">
    Vaccine Registration
</a>
      </div>
      <div class="col-lg-6">
        <figure class="illustration-2">
          <img src="user/images/symptoms.png" alt="COVID-19 Symptoms Illustration" class="img-fluid">
        </figure>
      </div>
      <div class="col-lg-6"></div>
    </div>
  </div>
</div>



    <!-- MAIN -->
    





<div class="site-section">
  <div class="container">
    <div class="row mb-5">
      <div class="col-lg-12 mx-auto text-center">
        <h2 class="mb-4 section-heading">Symptoms of Coronavirus (COVID-19)</h2>
        <p class="text-white">Recognize the common symptoms of COVID-19 to protect yourself and those around you. Early detection is key to stopping the spread.</p>
      </div>
    </div>

    <div class="symptoms-grid">
      <div class="symptom-card" style="background-image: url('user/images/symptom_high-fever.png');">
        <h3>High Fever</h3>
        <p>A persistent high fever is a common symptom indicating your body is fighting an infection.</p>
      </div>

      <div class="symptom-card" style="background-image: url('user/images/symptom_cough.png');">
        <h3>Dry Cough</h3>
        <p>A dry, continuous cough without mucus can be a sign of COVID-19 infection.</p>
      </div>

      <div class="symptom-card" style="background-image: url('user/images/symptom_sore-troath.png');">
        <h3>Sore Throat</h3>
        <p>A scratchy or painful throat can occur early during the infection.</p>
      </div>
    </div>

    <div class="d-flex">
      <div class="note col-lg-12 col-grid">
        <strong>If you experience symptoms, stay at home and contact your healthcare provider immediately.</strong>
        <a href="{{route('contact')}}" class="btn btn-primary"><span class="icon-phone mr-2"></span>Help line</a>
      </div>
    </div>
  </div>
</div>







    @endsection