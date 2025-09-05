@extends('user.master')

@section('content')

<!-- Hero Section -->
<div class="hero-v1 text-center text-white d-flex align-items-center" 
     style="background: url('{{ asset('user/images/Covid.jpeg') }}') center center / cover no-repeat; height: 300px;">
  <div class="container">
    <h1 class="fw-bold display-4 text-white">COVID-19 Testing Centers & Online Registration</h1>
    <p class="fs-5">Find trusted hospitals and register online for your COVID-19 test</p>
  </div>
</div>

<!-- Hospital Info Section -->
<div class="site-section py-5">
  <div class="container">
    <h2 class="text-center fw-bold mb-5 text-white">COVID-19 Testing Hospitals</h2>

    <div class="row g-4">
      <!-- Hospital Cards -->
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow border-0">
          <img src="{{ asset('user/images/hospital1.jpeg') }}" class="card-img-top" alt="City Hospital">
          <div class="card-body">
            <h5 class="card-title fw-bold">City Hospital – Karachi</h5>
            <p class="card-text text-muted mb-2">
              Offers 24/7 COVID-19 PCR & Rapid Antigen testing. Govt-approved lab with same-day results.
            </p>
            <p class="mb-1"><strong>Address:</strong> M.A Jinnah Road, Karachi</p>
            <p class="mb-1"><strong>Hotline:</strong> +92 21 111 222 333</p>
            <span class="badge bg-success">PCR Available</span>
            <span class="badge bg-info text-dark">Vaccination Onsite</span>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow border-0">
          <img src="{{ asset('user/images/hospital2.jpg') }}" class="card-img-top" alt="National Health Center">
          <div class="card-body">
            <h5 class="card-title fw-bold">National Health Center – Lahore</h5>
            <p class="card-text text-muted mb-2">
              Govt-run facility providing free COVID-19 tests and vaccination services.
            </p>
            <p class="mb-1"><strong>Address:</strong> Jail Road, Lahore</p>
            <p class="mb-1"><strong>Hotline:</strong> +92 42 1234 5678</p>
            <span class="badge bg-success">Free Testing</span>
            <span class="badge bg-primary">24/7 Support</span>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow border-0">
          <img src="{{ asset('user/images/hospital3.jpeg') }}" class="card-img-top" alt="Shifa International Hospital">
          <div class="card-body">
            <h5 class="card-title fw-bold">Shifa International Hospital – Islamabad</h5>
            <p class="card-text text-muted mb-2">
              Premium hospital offering comprehensive COVID-19 care including ICU, testing, and vaccination.
            </p>
            <p class="mb-1"><strong>Address:</strong> H-8/4, Islamabad</p>
            <p class="mb-1"><strong>Hotline:</strong> +92 51 444 8888</p>
            <span class="badge bg-danger">ICU Available</span>
            <span class="badge bg-info text-dark">Home Sampling</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Registration Form Section -->
<div class="site-section py-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="p-5 bg-white rounded-4 shadow-lg">

          <!-- Display Errors -->
          @if ($errors->any())
            <div class="alert alert-danger">
              <ul class="mb-0">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <!-- Display Success -->
          @if (session('success'))
            <div class="alert alert-success">
              {{ session('success') }}
            </div>
          @endif

          <h3 class="text-center mb-4 fw-bold text-dark">Register for Your COVID-19 Test</h3>
          <p class="text-center text-muted mb-5">
            Fill out the form below to schedule your COVID-19 test at a nearby hospital.
          </p>

          <form action="{{ route('covidtests.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Full Name -->
            <div class="mb-4">
              <label for="fname" class="form-label fw-semibold text-dark">Full Name *</label>
              <input type="text" name="fname" id="fname" class="form-control form-control-lg shadow-sm" required>
            </div>

            <!-- CNIC -->
            <div class="mb-4">
              <label for="cnic" class="form-label fw-semibold text-dark">CNIC *</label>
              <input type="text" name="cnic" id="cnic" class="form-control form-control-lg shadow-sm" required>
            </div>

            <!-- Contact -->
            <div class="mb-4">
              <label for="phone" class="form-label fw-semibold text-dark">Contact Number *</label>
              <input type="text" name="phone" id="phone" class="form-control form-control-lg shadow-sm" required>
            </div>

            <!-- Email -->
            <div class="mb-4">
              <label for="email" class="form-label fw-semibold text-dark">Email *</label>
              <input type="email" name="email" id="email" class="form-control form-control-lg shadow-sm" required>
            </div>

            <!-- Address -->
            <div class="mb-4">
              <label for="address" class="form-label fw-semibold text-dark">Address *</label>
              <textarea name="address" id="address" rows="3" class="form-control form-control-lg shadow-sm" required></textarea>
            </div>

            <!-- Preferred Test Date -->
            <div class="mb-4">
              <label for="test_date" class="form-label fw-semibold text-dark">Preferred Test Date *</label>
              <input type="date" name="test_date" id="test_date" class="form-control form-control-lg shadow-sm" required>
            </div>

            <!-- Symptoms -->
            <div class="mb-4">
              <label class="form-label fw-bold text-dark">Select Symptoms (if any)</label>
              <div class="row">
                <div class="col-md-6">
                  @foreach(['Fever','Cough','Loss of Smell'] as $index => $symptom)
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" name="symptoms[]" value="{{ $symptom }}" id="symptom{{ $index+1 }}">
                      <label class="form-check-label text-dark" for="symptom{{ $index+1 }}">{{ $symptom }}</label>
                    </div>
                  @endforeach
                </div>
                <div class="col-md-6">
                  @foreach(['Shortness of Breath','Sore Throat','Fatigue'] as $index => $symptom)
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" name="symptoms[]" value="{{ $symptom }}" id="symptom{{ $index+4 }}">
                      <label class="form-check-label text-dark" for="symptom{{ $index+4 }}">{{ $symptom }}</label>
                    </div>
                  @endforeach
                </div>
              </div>
            </div>

            <!-- Hospital -->
            <div class="mb-4">
              <label for="hospital" class="form-label fw-semibold text-dark">Select Hospital *</label>
              <select name="hospital" id="hospital" class="form-select form-select-lg shadow-sm" required>
                <option value="" disabled selected>Choose Hospital</option>
                <option value="City Hospital - Karachi">City Hospital - Karachi</option>
                <option value="National Health Center - Lahore">National Health Center - Lahore</option>
                <option value="Shifa International Hospital - Islamabad">Shifa International Hospital - Islamabad</option>
                <option value="HealthPlus Medical Center - Lahore">HealthPlus Medical Center - Lahore</option>
              </select>
            </div>

            <!-- Upload CNIC Image -->
            <div class="mb-4">
              <label for="cnic_image" class="form-label fw-semibold text-dark">Upload CNIC Image *</label>
              <input type="file" name="cnic_image" id="cnic_image" class="form-control form-control-lg shadow-sm" accept="image/*" required>
            </div>

            <!-- Submit -->
            <div class="d-grid">
              <button type="submit" class="btn btn-primary btn-lg shadow-sm">Submit Registration</button>
            </div>

          </form>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection
