<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Flexy Admin Dashboard - COVID-19 Management</title>
  <link rel="shortcut icon" type="image/png"
    href="https://demos.adminmart.com/premium/bootstrap/flexy-bootstrap/package/assets/images/logos/favicon.png" />

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="admindashboard/assets/css/style.css">

 
</head>

<body>
  <div class="page-wrapper" id="main-wrapper">

    <!-- Overlay -->
    <div class="overlay" id="overlay"></div>

    <!-- Sidebar -->
    <aside class="left-sidebar">
      <nav class="sidebar-nav">
        <ul id="sidebarnav">
          <li class="nav-small-cap mt-3">Home</li>
          <li class="sidebar-item">
            <a class="sidebar-link active" href="#">
              <i data-feather="home" class="me-2"></i> Dashboard Overview
            </a>
          </li>

          <li class="nav-small-cap mt-3"> Records</li>
          
          
        

        
        
             <li class="nav-small-cap mt-3"> User Records</li>
                <li class="sidebar-item">
            <a class="sidebar-link text-white" href="{{route('admin.users.index')}}"><i data-feather="users" class="me-2"></i> Users Information</a>
             
          </li>
         <li class="sidebar-item">
    <a class="sidebar-link" href="{{ route('admin.contacts.index') }}">
        <i data-feather="database" class="me-2"></i> Contact Records
    </a>
</li>
 <li class="nav-small-cap mt-3"> User Blogs </li>
   <li class="sidebar-item">
 
  <a class="sidebar-link" href="{{ route('admin.blogs.index') }}">
      <i data-feather="file-text" class="me-2 text-white"></i> ADD Blog Records
  </a>
</li>

        
         <li class="sidebar-item">
    <a class="sidebar-link" href="{{ route('admin.statistics.index') }}">
        <i data-feather="bar-chart-2" class="me-2"></i> Statistics
    </a>
</li>
        </ul>
      </nav>
    </aside>
<header class="app-header">
  <nav class="navbar navbar-expand-lg navbar-light w-100 d-flex justify-content-between">
    <!-- Logo -->
    <div class="navbar-brand text-white">
      <a class="navbar-brand" href="{{ route('index') }}">
        <span class="emoji">🦠</span><span class="text-white"><span style="color:white;">C</span>ovid</span>
      </a>
    </div>

    <!-- Right Section (Admin Profile) -->
    <ul class="navbar-nav ms-auto align-items-center">
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" role="button"
           data-bs-toggle="dropdown" aria-expanded="false">
          <!-- COVID Image with Right Border Radius -->
          <img src="{{ asset('user/images/Covid.jpeg') }}" alt="Profile"
               style="width:40px; height:40px; object-fit:cover; border-radius:50%;" class="me-2">
          
          <!-- Name + Email -->
          <div class="d-flex flex-column text-start">
            <span class="text-white fw-semibold">{{ Auth::user()->name }}</span>
            <small class="text-light">{{ Auth::user()->email }}</small>
          </div>
        </a>

        <!-- Dropdown Menu -->
        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
          <li>
            <!-- Logout Form -->
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="dropdown-item text-danger">Logout</button>
            </form>
          </li>
        </ul>
      </li>
    </ul>

    <!-- Toggler Button for Small Screens -->
    <ul class="navbar-nav d-lg-none">
      <li class="nav-item">
        <a class="nav-link sidebartoggler nav-icon-hover toggler-btn" id="headerCollapse" href="javascript:void(0)">
          <i data-feather="menu" class="toggler-icon"></i>
        </a>
      </li>
    </ul>
  </nav>
</header>




      <div class="container-fluid">
        <h2 class="section-title">COVID-19 Dashboard Overview</h2>

        <!-- Metric Cards -->
        <div class="row ">
          <div class="col-lg-3 col-md-6 mt-5">
            <div class="card metric-card">
              <div class="card-body">
                <div class="icon-wrapper text-danger"><i data-feather="activity"></i></div>
                <h4 class="text-danger">1,234</h4>
                <p>Total Active Cases</p>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-6  mt-5">
            <div class="card metric-card">
              <div class="card-body">
                <div class="icon-wrapper text-warning"><i data-feather="alert-triangle"></i></div>
                <h4 class="text-warning">45</h4>
                <p>Available ICU Beds</p>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-6 mt-5">
            <div class="card metric-card">
              <div class="card-body">
                <div class="icon-wrapper text-success"><i data-feather="shield"></i></div>
                <h4 class="text-success">98,765</h4>
                <p>Total Vaccinations</p>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-6 mt-5">
            <div class="card metric-card">
              <div class="card-body">
                <div class="icon-wrapper text-info"><i data-feather="clipboard"></i></div>
                <h4 class="text-info">12</h4>
                <p>New Content Drafts</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Table + Announcements -->
        <div class="row mt-4">
          <div class="col-lg-7">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title text-primary mb-4">Recent Hospital Activities</h5>
                <div class="table-responsive">
                  <table class="table text-nowrap mb-0 align-middle">
                    <thead>
                      <tr>
                        <th>Patient</th>
                        <th>Event</th>
                        <th>Time</th>
                        <th>Status</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td>Jane Smith</td>
                        <td>Admission</td>
                        <td>10:30 AM</td>
                        <td><span class="badge bg-danger">COVID Ward</span></td>
                      </tr>
                      <tr>
                        <td>Michael Brown</td>
                        <td>Discharged</td>
                        <td>09:15 AM</td>
                        <td><span class="badge bg-success">Recovered</span></td>
                      </tr>
                      <tr>
                        <td>Sarah Johnson</td>
                        <td>New Test Result</td>
                        <td>08:00 AM</td>
                        <td><span class="badge bg-warning">Pending Review</span></td>
                      </tr>
                      <tr>
                        <td>David Lee</td>
                        <td>ICU Transfer</td>
                        <td>Yesterday</td>
                        <td><span class="badge bg-info">Critical</span></td>
                      </tr>
                      <tr>
                        <td>Emily White</td>
                        <td>Vaccine Admin.</td>
                        <td>Yesterday</td>
                        <td><span class="badge bg-primary">Dose 1</span></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <a href="#" class="btn btn-primary mt-4">View All Hospital Records</a>
              </div>
            </div>
          </div>

          <div class="col-lg-5 mt-5">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title text-primary mb-4">Latest Content & Announcements</h5>
                <ul class="list-group list-group-flush">
                  <li class="list-group-item d-flex justify-content-between">
                    <span>New Mask Mandate Advisory</span>
                    <span class="badge bg-success">Published</span>
                  </li>
                  <li class="list-group-item d-flex justify-content-between">
                    <span>Guidance for Home Isolation</span>
                    <span class="badge bg-warning">Draft</span>
                  </li>
                  <li class="list-group-item d-flex justify-content-between">
                    <span>Vaccine Availability Update</span>
                    <span class="badge bg-primary">Scheduled</span>
                  </li>
                  <li class="list-group-item d-flex justify-content-between">
                    <span>Local Testing Centers List</span>
                    <span class="badge bg-success">Published</span>
                  </li>
                  <li class="list-group-item d-flex justify-content-between">
                    <span>FAQ: Booster Shots</span>
                    <span class="badge bg-info">Pending Review</span>
                  </li>
                </ul>
                <a href="#" class="btn btn-primary mt-4">Manage All Content</a>
              </div>
            </div>
          </div>
        </div>

        <!-- Progress + Chart -->
        <div class="row mt-4">
          <div class="col-lg-6">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title text-primary mb-3">Vaccination Progress</h5>
                <p>Target Population Vaccinated: 75%</p>
                <div class="progress">
                  <div class="progress-bar bg-success" role="progressbar" style="width: 75%"></div>
                </div>
                <p class="mt-3 text-muted small">Goal: 90% by end of year.</p>
              </div>
            </div>
          </div>
          <div class="col-lg-6 mt-5">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title text-primary mb-3">COVID-19 Cases Trend</h5>
                <p>Daily New Cases: 25 (-5% from yesterday)</p>
                <div class="bg-dark p-3 rounded text-center">
                  <p class="text-muted">Placeholder for chart (Chart.js)</p>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div> <!-- container-fluid -->
    </div> <!-- body-wrapper -->
  </div> <!-- page-wrapper -->

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Feather Icons -->
  <script src="https://unpkg.com/feather-icons"></script>
  <script src="admindashboard\assets\js\script.js"></script>
</body>

</html>
