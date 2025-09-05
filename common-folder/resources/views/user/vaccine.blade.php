@extends('user.master')

@section('content')

<div class="hero-v1">
  <div class="container">
    <div class="row align-items-center justify-content-center">
      <div class="col-lg-8 text-center mx-auto">
        <span class="d-block subheading f-bold text-primary">Covid-19 Vaccine Registration</span>
        <h1 class="heading mb-3">Book Your Vaccine Slot</h1>
        <p class="mb-5">Protect yourself and your loved ones. Fill in your details below to register for the Covid-19 vaccination program.</p>
      </div>
    </div>
  </div>
</div>

<!-- MAIN -->
<div class="site-section">
  <div class="container">
    <div class="row">
      <!-- Vaccine Registration Form -->
      <div class="col-lg-7 p-0 rounded" style="position: relative; overflow: hidden; box-shadow: 0 4px 30px rgba(0,0,0,0.5);">
        <div style="background: url('{{ asset('user/images/Covid.jpeg') }}') center center / cover no-repeat; position: absolute; top: 0; left: 0; width: 100%; height: 100%;"></div>
        <div style="position: relative; z-index: 2; background: rgba(0,0,0,0.6); padding: 50px; color: #fff;">
<form action="{{ route('vaccine.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">
              <div class="col-lg-6">
                <div class="form-group">
                  <label for="fname">First Name</label>
                  <input type="text" id="fname" name="fname" class="form-control" required>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="form-group">
                  <label for="lname">Last Name</label>
                  <input type="text" id="lname" name="lname" class="form-control" required>
                </div>
              </div>
            </div>
 
            <div class="form-group">
              <label for="cnic_image">Upload CNIC Image</label>
              <input type="file" id="cnic_image" name="cnic_image" class="form-control" accept="image/*" required>
              <small class="text-light">Accepted formats: JPG, PNG (Max: 2MB)</small>
            </div>
            <div class="form-group">
              <label for="cnic">CNIC / ID Number</label>
              <input type="text" id="cnic" name="cnic" class="form-control" required placeholder="12345-1234567-1">
            </div>

            <div class="form-group">
              <label for="age">Age</label>
              <input type="number" id="age" name="age" class="form-control" required>
            </div>

          <div class="form-group mb-4">
  <label for="vaccine">Location</label>
  <select id="vaccine" name="location" class="form-control" required>
    <option value="" disabled selected>-- Select City --</option>

    <optgroup label="Punjab">
      <option value="Lahore">Lahore</option>
      <option value="Rawalpindi">Rawalpindi</option>
      <option value="Faisalabad">Faisalabad</option>
      <option value="Multan">Multan</option>
      <option value="Sialkot">Sialkot</option>
      <option value="Bahawalpur">Bahawalpur</option>
      <option value="Gujranwala">Gujranwala</option>
    </optgroup>

    <optgroup label="Sindh">
      <option value="Karachi">Karachi</option>
      <option value="Hyderabad">Hyderabad</option>
      <option value="Sukkur">Sukkur</option>
      <option value="Larkana">Larkana</option>
      <option value="Nawabshah">Nawabshah</option>
    </optgroup>

    <optgroup label="Khyber Pakhtunkhwa (KPK)">
      <option value="Peshawar">Peshawar</option>
      <option value="Mardan">Mardan</option>
      <option value="Abbottabad">Abbottabad</option>
      <option value="Swat">Swat</option>
      <option value="Kohat">Kohat</option>
    </optgroup>

    <optgroup label="Balochistan">
      <option value="Quetta">Quetta</option>
      <option value="Gwadar">Gwadar</option>
      <option value="Turbat">Turbat</option>
      <option value="Khuzdar">Khuzdar</option>
    </optgroup>

    <optgroup label="Islamabad Capital Territory">
      <option value="Islamabad">Islamabad</option>
    </optgroup>

    <optgroup label="Azad Jammu & Kashmir (AJK)">
      <option value="Muzaffarabad">Muzaffarabad</option>
      <option value="Mirpur">Mirpur</option>
    </optgroup>

    <optgroup label="Gilgit-Baltistan">
      <option value="Gilgit">Gilgit</option>
      <option value="Skardu">Skardu</option>
    </optgroup>
  </select>
</div>

<div class="form-group mb-4">
  <label for="date">Preferred Date</label>
  <input type="date" id="date" name="date" class="form-control" required>
</div>


            <div class="form-group">
              <label for="vaccine">Preferred Vaccine</label>
              <select id="vaccine" name="vaccine" class="form-control" required>
                <option value="" disabled selected>-- Select Vaccine --</option>
                <option value="Pfizer">Pfizer</option>
                <option value="Moderna">Moderna</option>
                <option value="AstraZeneca">AstraZeneca</option>
                <option value="Sinopharm">Sinopharm</option>
              </select>
            </div>

           

           <input type="submit" class="btn btn-primary btn-block mt-3"
       value="Register for Vaccine">

          </form>
        </div>
      </div>

      <!-- Vaccine Info -->
      <div class="col-lg-5 ml-auto mt-5 mt-lg-0">
        <div class="quick-info-card text-white p-4 rounded shadow-lg" style="background: rgba(0,0,0,0.5);">
          <h3 class="mb-4 border-bottom pb-2">Why Get Vaccinated?</h3>
          <ul>
            <li>Protect yourself from severe illness</li>
            <li>Help reduce community spread</li>
            <li>Meet travel and work requirements</li>
            <li>Safe and government-approved vaccines</li>
          </ul>
          <hr>
          <h5>Need Help?</h5>
          <p>Call: <a href="tel:+1234567890" class="text-white">+1 234 567 890</a></p>
          <p>Email: <a href="mailto:vaccine@covidcare.com" class="text-white">vaccine@covidcare.com</a></p>
        </div>
      </div>
    </div> <!-- End row -->
  </div>
</div>

@endsection
