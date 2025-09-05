


@extends('user.master')

@section('content')

<div class="hero-v1">
  <div class="container">
    <div class="row align-items-center justify-content-center">
      <div class="col-lg-8 text-center mx-auto">
        <span class="d-block subheading f-bold text-primary">Update Vaccine Registration</span>
        <h1 class="heading mb-3">Edit Your Vaccine Details</h1>
        <p class="mb-5">Update your vaccination booking details below.</p>
      </div>
    </div>
  </div>
</div>

<div class="site-section">
  <div class="container">
    <div class="row">
      <div class="col-lg-7 p-0 rounded" style="position: relative; overflow: hidden; box-shadow: 0 4px 30px rgba(0,0,0,0.5);">
        <div style="background: url('{{ asset('user/images/Covid.jpeg') }}') center center / cover no-repeat; position: absolute; top: 0; left: 0; width: 100%; height: 100%;"></div>
        <div style="position: relative; z-index: 2; background: rgba(0,0,0,0.6); padding: 50px; color: #fff;">

<form action="{{ route('vaccine.update', $vaccine->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label for="fname">First Name</label>
                <input type="text" id="fname" name="fname" value="{{ $vaccine->fname }}" class="form-control" required>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="form-group">
                <label for="lname">Last Name</label>
                <input type="text" id="lname" name="lname" value="{{ $vaccine->lname }}" class="form-control" required>
            </div>
        </div>
    </div>

    <div class="form-group">
        <label for="cnic_image">Upload CNIC Image (Leave empty to keep current)</label><br>
        <img src="{{ asset($vaccine->cnic_image) }}" width="80" class="mb-2"><br>
        <input type="file" id="cnic_image" name="cnic_image" class="form-control" accept="image/*">
    </div>

    <div class="form-group">
        <label for="cnic">CNIC</label>
        <input type="text" id="cnic" name="cnic" value="{{ $vaccine->cnic }}" class="form-control" required>
    </div>

    <div class="form-group">
        <label for="age">Age</label>
        <input type="number" id="age" name="age" value="{{ $vaccine->age }}" class="form-control" required>
    </div>

    <div class="form-group">
        <label for="location">Location</label>
        <input type="text" id="location" name="location" value="{{ $vaccine->location }}" class="form-control" required>
    </div>

    <div class="form-group">
        <label for="vaccine">Preferred Vaccine</label>
        <select id="vaccine" name="vaccine" class="form-control" required>
            <option value="Pfizer" {{ $vaccine->vaccine == 'Pfizer' ? 'selected' : '' }}>Pfizer</option>
            <option value="Moderna" {{ $vaccine->vaccine == 'Moderna' ? 'selected' : '' }}>Moderna</option>
            <option value="AstraZeneca" {{ $vaccine->vaccine == 'AstraZeneca' ? 'selected' : '' }}>AstraZeneca</option>
            <option value="Sinopharm" {{ $vaccine->vaccine == 'Sinopharm' ? 'selected' : '' }}>Sinopharm</option>
        </select>
    </div>

    <div class="form-group">
        <label for="date">Preferred Date</label>
        <input type="date" id="date" name="date" value="{{ $vaccine->date }}" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-primary btn-block mt-3">Update Vaccine Details</button>
</form>

        </div>
      </div>

      <div class="col-lg-5 ml-auto mt-5 mt-lg-0">
        <div class="quick-info-card text-white p-4 rounded shadow-lg" style="background: rgba(0,0,0,0.5);">
          <h3 class="mb-4 border-bottom pb-2">Why Update?</h3>
          <ul>
            <li>Change your vaccination date</li>
            <li>Update CNIC or location if incorrect</li>
            <li>Choose a different vaccine</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection
