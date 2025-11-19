<?php 
  use App\Models\Setting;
  use App\Models\AboutUs;

  $settings = Setting::first();
  $about = AboutUs::first();
?>  
  
  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
      <a href="{{ url('panel/dashboard') }}" class="logo d-flex align-items-center">
        <img src="{{ $settings ? asset('storage/' . $settings->logo) : asset('/assets/img/elogo.jpeg') }}" 
            alt="Logo" 
            style="border-radius: 50%; width: 25px; height: 25px; border: 2px solid #24486e; padding: 2px;"
        >
        <span class="d-none d-lg-block" style="font-size: 20px;">{{ $settings->company_name ?? "" }}</span>
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div><!-- End Logo -->


    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">

        <li class="nav-item dropdown pe-3">

          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <img src="{{ url('assets/img/elogo.jpeg') }} " alt="Profile" class="rounded-circle"
            style="border-radius: 50%; width: 30px; height: 30px; border: 2px solid #24486e; padding: 2px;"
            >
            <span class="d-none d-md-block dropdown-toggle ps-2">{{ Auth::user()->name }}</span>
          </a><!-- End Profile Iamge Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            
            <li>
              <a class="dropdown-item d-flex align-items-center" href="{{ url('logout') }}">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
              </a>
            </li>

          </ul>
        </li>

      </ul>
    </nav>

  </header>