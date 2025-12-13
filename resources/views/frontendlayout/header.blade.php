<div class="header header-light">
      <div class="contact-info mb-4" style="background-color: rgba(1, 0, 77, 1) !important; color: white; padding: 10px 0;">
        {{-- <div>
        </div> --}}
        <div class="row align-items-center">
          {{-- <p style="color: #fff; font-weight: bold"><marquee>This is for advert placement</marquee></p> --}}
          <div class="col-auto">
            <span class="me-3" style="padding: 5px 10px;"><i class="fa-solid fa-envelope me-2"></i>info@kinqins.com</span>
            <span class="me-3" style="padding: 5px 10px;"><i class="fa-solid fa-phone me-2"></i>+234 915 5556 401</span>
            <span style="padding: 5px 10px;"><i class="fa-solid fa-building me-2"></i>RC 1427066</span>
          </div>
          <div class="col d-flex justify-content-end">
            <ul class="list-inline mb-0" style="padding: 5px 10px;">
              <li class="list-inline-item"><a href="JavaScript:Void(0);" class="text-white"><i class="fa-brands fa-facebook fs-5"></i></a></li>
              <li class="list-inline-item"><a href="JavaScript:Void(0);" class="text-white"><i class="fa-brands fa-twitter fs-5"></i></a></li>
              <li class="list-inline-item"><a href="JavaScript:Void(0);" class="text-white"><i class="fa-brands fa-instagram fs-5"></i></a></li>
            </ul>
          </div>
        </div>
      </div>
      <div class="container">
        <nav id="navigation" class="navigation navigation-landscape">
          <div class="nav-header">
            <a class="nav-brand" href="{{url('/')}}">
              <!-- <img src="assets/img/logo.png" class="logo" alt=""> -->
              Kinqins Flight Agency
            </a>
            <div class="nav-toggle"></div>
            <div class="mobile_nav">
              <ul>
                <li>
                  <a href="#" class="bg-light-primary text-primary rounded" data-bs-toggle="modal"
                    data-bs-target="#login"><i class="fa-regular fa-circle-user fs-6"></i></a>
                </li>
              </ul>
            </div>
          </div>
          <div class="nav-menus-wrapper" style="transition-property: none;">
            <ul class="nav-menu">
              <li><a href="{{ url('/') }}">Home<span class="submenu-indicator"></span></a></li>
              <li><a href="{{ url('about') }}">About Us</a></li>
              {{-- <li><a href="{{ url('/destinations') }}">Destinations</a></li> --}}
              <li><a href="{{ url('visa-application') }}">Visa</a></li>
              <li><a href="{{ url('contact-us') }}">Contact Us</a></li>
            </ul>

            <ul class="nav-menu nav-menu-social align-to-right">
              <li class="list-buttons">
                <a href="#" 
                  style="background-color: rgba(255, 183, 18, 1) !important; 
                          border: none !important;
                          box-shadow: none !important;"
                  data-bs-toggle="modal" 
                  data-bs-target="#login">
                  <i class="fa-regular fa-circle-user fs-6 me-2"></i>Sign In / Register
                </a>
              </li>
            </ul>
          </div>
        </nav>
      </div>
    </div>