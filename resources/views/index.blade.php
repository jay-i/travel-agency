@extends("frontendlayout.master")
@section("title", "Home")

@section("content")

    <!-- ============================ Hero Banner Start ================================== -->
    <div class="image-cover hero-header bg-white" style="background:url(frontend/assets/img/planes/plane5.jpg) no-repeat; height: 350px; min-height: 350px;" data-overlay="5">
    {{-- <div class="image-cover hero-header bg-white" style="background:url(frontend/assets/img/banner.jpg) no-repeat; height: 350px; min-height: 350px;" data-overlay="5"> --}}
        <div class="container h-100">
            <!-- Search Form -->
            <div class="row justify-content-center align-items-center h-100">
                <div class="col-xl-9 col-lg-10 col-md-12 col-sm-12">
                    <div class="position-relative text-center mb-2">
                        <h1>Starts Your Trip with <span class="position-relative z-4">Kinquins<span class="position-absolute top-50 start-50 translate-middle d-none d-md-block mt-4">
                            <svg width="185px" height="23px" viewBox="0 0 445.5 23">
                                <path class="fill-white opacity-7" d="M409.9,2.6c-9.7-0.6-19.5-1-29.2-1.5c-3.2-0.2-6.4-0.2-9.7-0.3c-7-0.2-14-0.4-20.9-0.5 c-3.9-0.1-7.8-0.2-11.7-0.3c-1.1,0-2.3,0-3.4,0c-2.5,0-5.1,0-7.6,0c-11.5,0-23,0-34.5,0c-2.7,0-5.5,0.1-8.2,0.1 c-6.8,0.1-13.6,0.2-20.3,0.3c-7.7,0.1-15.3,0.1-23,0.3c-12.4,0.3-24.8,0.6-37.1,0.9c-7.2,0.2-14.3,0.3-21.5,0.6 c-12.3,0.5-24.7,1-37,1.5c-6.7,0.3-13.5,0.5-20.2,0.9C112.7,5.3,99.9,6,87.1,6.7C80.3,7.1,73.5,7.4,66.7,8 C54,9.1,41.3,10.1,28.5,11.2c-2.7,0.2-5.5,0.5-8.2,0.7c-5.5,0.5-11,1.2-16.4,1.8c-0.3,0-0.7,0.1-1,0.1c-0.7,0.2-1.2,0.5-1.7,1 C0.4,15.6,0,16.6,0,17.6c0,1,0.4,2,1.1,2.7c0.7,0.7,1.8,1.2,2.7,1.1c6.6-0.7,13.2-1.5,19.8-2.1c6.1-0.5,12.3-1,18.4-1.6 c6.7-0.6,13.4-1.1,20.1-1.7c2.7-0.2,5.4-0.5,8.1-0.7c10.4-0.6,20.9-1.1,31.3-1.7c6.5-0.4,13-0.7,19.5-1.1c2.7-0.1,5.4-0.3,8.1-0.4 c10.3-0.4,20.7-0.8,31-1.2c6.3-0.2,12.5-0.5,18.8-0.7c2.1-0.1,4.2-0.2,6.3-0.2c11.2-0.3,22.3-0.5,33.5-0.8 c6.2-0.1,12.5-0.3,18.7-0.4c2.2-0.1,4.4-0.1,6.7-0.1c11.5-0.1,23-0.2,34.6-0.4c7.2-0.1,14.4-0.1,21.6-0.1c12.2,0,24.5,0.1,36.7,0.1 c2.4,0,4.8,0.1,7.2,0.2c6.8,0.2,13.5,0.4,20.3,0.6c5.1,0.2,10.1,0.3,15.2,0.4c3.6,0.1,7.2,0.4,10.8,0.6c10.6,0.6,21.1,1.2,31.7,1.8 c2.7,0.2,5.4,0.4,8,0.6c2.9,0.2,5.8,0.4,8.6,0.7c0.4,0.1,0.9,0.2,1.3,0.3c1.1,0.2,2.2,0.2,3.2-0.4c0.9-0.5,1.6-1.5,1.9-2.5 c0.6-2.2-0.7-4.5-2.9-5.2c-1.9-0.5-3.9-0.7-5.9-0.9c-1.4-0.1-2.7-0.3-4.1-0.4c-2.6-0.3-5.2-0.4-7.9-0.6 C419.7,3.1,414.8,2.9,409.9,2.6z"></path>
                            </svg>
                        </span></span></h1>
                        <p class="fs-5 fw-light">Take a little break from the work stress of everyday. Discover plan trip and explore beautiful destinations.</p>
                    </div>
                </div>

                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12" style="margin-top: -30px;"> 
                    <div class="search-wrap bg-custom rounded-3 p-3" style="min-height: 20vh; --tw-bg-opacity: 0.9;">
                        <form id="flightSearchForm">
                            @csrf
                            <div class="search-upper" style="min-height: 20vh;">
                                <div class="d-flex align-items-center justify-content-between flex-wrap">
                                    <div class="flx-start mb-sm-0 mb-2">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="trip_type" id="round_trip" value="round_trip" checked>
                                            <label class="form-check-label" for="round_trip" style="color: white; font-weight: bold;">Round Trip</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="trip_type" id="one_way" value="one_way">
                                            <label class="form-check-label" for="one_way" style="color: white; font-weight: bold;">One Way</label>
                                        </div>
                                    </div>
                                    <div class="flx-end d-flex align-items-center flex-wrap">
                                        <div class="px-sm-2 pb-3 pt-0 ps-0 mob-full">
                                            <div class="booking-form__input guests-input">
                                                <i class="fa-solid fa-user-clock text-muted me-2"></i>
                                                <button type="button" name="guests-btn" id="guests-input-btn">
                                                    <span id="total-travelers">1</span> Traveler
                                                </button>
                                                <div class="guests-input__options" id="guests-input-options">
                                                    <div>
                                                        <span class="guests-input__ctrl minus" id="adults-subs-btn"><i class="fa-solid fa-minus"></i></span>
                                                        <span class="guests-input__value"><span id="guests-count-adults">1</span> Adults</span>
                                                        <span class="guests-input__ctrl plus" id="adults-add-btn"><i class="fa-solid fa-plus"></i></span>
                                                    </div>
                                                    <div>
                                                        <span class="guests-input__ctrl minus" id="children-subs-btn"><i class="fa-solid fa-minus"></i></span>
                                                        <span class="guests-input__value"><span id="guests-count-children">0</span> Children</span>
                                                        <span class="guests-input__ctrl plus" id="children-add-btn"><i class="fa-solid fa-plus"></i></span>
                                                    </div>
                                                    <div>
                                                        <span class="guests-input__ctrl minus" id="infants-subs-btn"><i class="fa-solid fa-minus"></i></span>
                                                        <span class="guests-input__value"><span id="guests-count-infants">0</span> Infants</span>
                                                        <span class="guests-input__ctrl plus" id="infants-add-btn"><i class="fa-solid fa-plus"></i></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="ps-1 pb-3 pt-0 mob-full">
                                            <div class="dropdowns">
                                                <div class="selections">
                                                    <i class="fa-solid fa-basket-shopping text-muted me-2"></i>
                                                    <span class="selected">Economy</span>
                                                    <div class="caret"></div>
                                                </div>
                                                <ul class="menu">
                                                    <li data-value="ECONOMY" class="active">Economy</li>
                                                    <li data-value="PREMIUM_ECONOMY">Premium Economy</li>
                                                    <li data-value="BUSINESS">Business</li>
                                                    <li data-value="FIRST">First Class</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row gx-lg-2 g-3">
                                <div class="col-xl-6 col-lg-6 col-md-12">
                                    <div class="row gy-3 gx-lg-2 gx-3">
                                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 position-relative">
                                            <div class="form-group hdd-arrow mb-0">
                                                <input type="text" class="form-control fw-bold" id="origin" name="origin" placeholder="From" required autocomplete="off">
                                                <div class="airport-suggestions" id="origin-suggestions"></div>
                                            </div>
                                            <div class="btn-flip-icon mt-md-0">
                                                <button type="button" class="p-0 m-0 text-primary" id="swap-locations">
                                                    <i class="fa-solid fa-right-left"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                                            <div class="form-group hdd-arrow mb-0">
                                                <input type="text" class="form-control fw-bold" id="destination" name="destination" placeholder="To (Leave empty to find cheapest destinations)" autocomplete="off">
                                                <div class="airport-suggestions" id="destination-suggestions"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-12">
                                    <div class="row gy-3 gx-lg-2 gx-3">
                                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                                            <div class="form-group mb-0">
                                                <input type="date" class="form-control fw-bold" id="departure_date" name="departure_date" required min="{{ date('Y-m-d') }}">
                                            </div>
                                        </div>
                                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                                            <div class="form-group mb-0">
                                                <input type="date" class="form-control fw-bold" id="return_date" name="return_date" min="{{ date('Y-m-d') }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-2 col-lg-2 col-md-12">
                                    <div class="form-group mb-0">
                                        <button type="submit" class="btn bg-custom-primary full-width fw-medium text-white" id="search-flights-btn">
                                            <i class="fa-solid fa-magnifying-glass me-2 text-white"></i>Search Flights
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" id="adults" name="adults" value="1">
                            <input type="hidden" id="children" name="children" value="0">
                            <input type="hidden" id="infants" name="infants" value="0">
                            <input type="hidden" id="travel_class" name="travel_class" value="ECONOMY">
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ============================ Hero Banner End ================================== -->

    <!-- Flight Results Modal -->
    <div class="modal fade" id="flightResultsModal" tabindex="-1" aria-labelledby="flightResultsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="flightResultsModalLabel">Available Flights</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="flight-results">
                        <div class="text-center py-5">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-3">Searching for flights...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================ Features Start ================================== -->
    <section class="border-bottom mt-5">
      <div class="container mt-5">
        <div class="row align-items-center justify-content-between g-4">

          <div class="col-xl-3 col-lg-3 col-md-6 col-sm-5 mt-5">
            <div class="featuresBox-wrap">
              <div class="featuresBox-icons mb-3">
                <i class="fa-solid fa-sack-dollar fs-1 text-primary"></i>
              </div>
              <div class="featuresBox-captions">
                <h4 class="fw-bold fs-5 lh-base mb-0">Best Value Deals</h4>
                <p class="m-0">Discover unbeatable prices with our carefully curated flight options and exclusive partnerships with major airlines worldwide.</p>
              </div>
            </div>
          </div>

          <div class="col-xl-3 col-lg-3 col-md-6 col-sm-5 mt-5">
            <div class="featuresBox-wrap">
              <div class="featuresBox-icons mb-3">
                <i class="fa-solid fa-umbrella-beach fs-1 text-primary"></i>
              </div>
              <div class="featuresBox-captions">
                <h4 class="fw-bold fs-5 lh-base mb-0">Premium Destinations</h4>
                <p class="m-0">Explore hand-picked destinations from bustling metropolises to tranquil getaways, each offering unique experiences and memories.</p>
              </div>
            </div>
          </div>

          <div class="col-xl-3 col-lg-3 col-md-6 col-sm-5 mt-5">
            <div class="featuresBox-wrap">
              <div class="featuresBox-icons mb-3">
                <i class="fa-solid fa-person-walking-luggage fs-1 text-primary"></i>
              </div>
              <div class="featuresBox-captions">
                <h4 class="fw-bold fs-5 lh-base mb-0">Expert Travel Guidance</h4>
                <p class="m-0">Get personalized recommendations and insider tips from our travel experts to make your journey truly unforgettable.</p>
              </div>
            </div>
          </div>

          <div class="col-xl-3 col-lg-3 col-md-6 col-sm-5 mt-5">
            <div class="featuresBox-wrap">
              <div class="featuresBox-icons mb-3">
                <i class="fa-solid fa-headset fs-1 text-primary"></i>
              </div>
              <div class="featuresBox-captions">
                <h4 class="fw-bold fs-5 lh-base mb-0">24/7 Customer Support</h4>
                <p class="m-0">Our dedicated support team is available around the clock to assist you with any queries or changes to your travel plans.</p>
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>
    <!-- ============================ Features End ================================== -->
      
    <!-- ============================ Best Locations Design Start ================================== -->
    <section>
      <div class="container">
        <div class="row align-items-center justify-content-center">
          <div class="col-xl-8 col-lg-9 col-md-11 col-sm-12">
            <div class="secHeading-wrap text-center mb-5">
              <h2>Our Countries of Visa</h2>
              <p>From vibrant cities to hidden gems, explore destinations that spark your wanderlust.</p>
            </div>
          </div>
        </div>

        <!-- Visa Categories Section -->
        <div class="row justify-content-center gy-5 gx-4">
          <!-- China Visa Category -->
          <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
            <div class="visa-category-card bg-white p-4 rounded-4 shadow-sm h-100">
              <div class="visa-category-header text-center mb-4">
                <div class="visa-icon-wrapper mb-3">
                  <i class="fa-solid fa-landmark fa-3x text-danger"></i>
                </div>
                <h4 class="fw-bold mb-2">China Visa</h4>
                <p class="text-muted">Explore the rich culture and modern marvels of China</p>
              </div>
              <div class="visa-destinations">
                @php
                  $chinaDestinations = $destinations->where('visa_country', 'China') ?? [];
                @endphp
                @if($chinaDestinations && count($chinaDestinations) > 0)
                  @foreach($chinaDestinations as $destination)
                    <div class="destination-item d-flex align-items-center mb-3 p-2 rounded-3 bg-light">
                      <div class="destination-image me-3 flex-shrink-0">
                        <img src="storage/{{ $destination->photo }}" class="img-fluid rounded-2" width="60" height="60" alt="{{ $destination->name }}">
                      </div>
                      <div class="destination-info flex-grow-1">
                        <h6 class="mb-1 fw-bold">{{ $destination->name }}</h6>
                        <div class="d-flex align-items-center">
                          <span class="badge bg-primary me-2">Visa Ready</span>
                          <small class="text-muted">Processing: 5-7 days</small>
                        </div>
                      </div>
                      <div class="destination-action">
                        <a href="{{ route('single-destination', $destination->slug) }}" class="btn btn-sm btn-outline-primary">Details</a>
                      </div>
                    </div>
                  @endforeach
                @else
                  <div class="text-center py-4">
                    <i class="fa-solid fa-map-location-dot fa-2x text-muted mb-2"></i>
                    <p class="text-muted mb-0">No destinations available for China visa</p>
                  </div>
                @endif
              </div>
            </div>
          </div>

          <!-- South Korea Visa Category -->
          <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
            <div class="visa-category-card bg-white p-4 rounded-4 shadow-sm h-100">
              <div class="visa-category-header text-center mb-4">
                <div class="visa-icon-wrapper mb-3">
                  <i class="fa-solid fa-city fa-3x text-info"></i>
                </div>
                <h4 class="fw-bold mb-2">South Korea Visa</h4>
                <p class="text-muted">Experience K-culture and technological wonders</p>
              </div>
              <div class="visa-destinations">
                @php
                  $koreaDestinations = $destinations->where('visa_country', 'South Korea') ?? [];
                @endphp
                @if($koreaDestinations && count($koreaDestinations) > 0)
                  @foreach($koreaDestinations as $destination)
                    <div class="destination-item d-flex align-items-center mb-3 p-2 rounded-3 bg-light">
                      <div class="destination-image me-3 flex-shrink-0">
                        <img src="storage/{{ $destination->photo }}" class="img-fluid rounded-2" width="60" height="60" alt="{{ $destination->name }}">
                      </div>
                      <div class="destination-info flex-grow-1">
                        <h6 class="mb-1 fw-bold">{{ $destination->name }}</h6>
                        <div class="d-flex align-items-center">
                          <span class="badge bg-success me-2">Visa Ready</span>
                          <small class="text-muted">Processing: 7-10 days</small>
                        </div>
                      </div>
                      <div class="destination-action">
                        <a href="{{ route('single-destination', $destination->slug) }}" class="btn btn-sm btn-outline-primary">Details</a>
                      </div>
                    </div>
                  @endforeach
                @else
                  <div class="text-center py-4">
                    <i class="fa-solid fa-map-location-dot fa-2x text-muted mb-2"></i>
                    <p class="text-muted mb-0">No destinations available for South Korea visa</p>
                  </div>
                @endif
              </div>
            </div>
          </div>

          <!-- Canada Visa Category -->
          <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
            <div class="visa-category-card bg-white p-4 rounded-4 shadow-sm h-100">
              <div class="visa-category-header text-center mb-4">
                <div class="visa-icon-wrapper mb-3">
                  <i class="fa-solid fa-mountain fa-3x text-warning"></i>
                </div>
                <h4 class="fw-bold mb-2">Canada Visa</h4>
                <p class="text-muted">Discover natural beauty and multicultural cities</p>
              </div>
              <div class="visa-destinations">
                @php
                  $canadaDestinations = $destinations->where('visa_country', 'Canada') ?? [];
                @endphp
                @if($canadaDestinations && count($canadaDestinations) > 0)
                  @foreach($canadaDestinations as $destination)
                    <div class="destination-item d-flex align-items-center mb-3 p-2 rounded-3 bg-light">
                      <div class="destination-image me-3 flex-shrink-0">
                        <img src="storage/{{ $destination->photo }}" class="img-fluid rounded-2" width="60" height="60" alt="{{ $destination->name }}">
                      </div>
                      <div class="destination-info flex-grow-1">
                        <h6 class="mb-1 fw-bold">{{ $destination->name }}</h6>
                        <div class="d-flex align-items-center">
                          <span class="badge bg-info me-2">Visa Ready</span>
                          <small class="text-muted">Processing: 10-15 days</small>
                        </div>
                      </div>
                      <div class="destination-action">
                        <a href="{{ route('single-destination', $destination->slug) }}" class="btn btn-sm btn-outline-primary">Details</a>
                      </div>
                    </div>
                  @endforeach
                @else
                  <div class="text-center py-4">
                    <i class="fa-solid fa-map-location-dot fa-2x text-muted mb-2"></i>
                    <p class="text-muted mb-0">No destinations available for Canada visa</p>
                  </div>
                @endif
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- ============================ Best Locations Design End ================================== -->


    <!-- ============================ Flexible features End ================================== -->
    <section class="gray-simple">
    <div class="container">
        <div class="row align-items-center justify-content-between">
            
            <div class="col-xl-5 col-lg-5 col-md-12 position-relative pe-xl-5 pe-lg-4 pe-md-4 pb-xl-5 pb-lg-4 pb-md-4">
                <div class="position-relative mb-lg-0 mb-4">
                    <img src="{{ asset('frontend/assets/img/img-3.jpg') }}" class="img-fluid rounded-3 position-relative z-1" alt="Kinqins Flight Agency Benefits">
                </div>
                <figure class="position-absolute bottom-0 end-0 d-none d-md-block mb-n5 me-n4">
                    <svg height="400" class="fill-primary opacity-25" viewBox="0 0 340 340">
                        <!-- SVG paths remain the same -->
                        <circle cx="194.2" cy="2.2" r="2.2"></circle>
                        <!-- ... rest of SVG paths ... -->
                    </svg>
                </figure>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-12">
                <div class="mb-5">
                    <h2 class="fw-bold mb-3">Why Choose Kinqins For Your Journey</h2>
                    <p class="text-muted">Experience travel planning redefined with our customer-focused approach and exclusive benefits designed for modern travelers.</p>
                </div>
                
                <div class="row gy-xl-5 g-4">

                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                        <div class="fbxer-wraps">
                            <div class="fbxerWraps-icons mb-3">
                                <div class="square--70 circle bg-light-primary"><i class="fa-solid fa-percentage text-primary fs-3"></i></div>
                            </div>
                            <div class="fbxerWraps-caps">
                                <h5 class="fw-bold fs-6">Exclusive Flight Deals</h5>
                                <p class="fw-light fs-6 m-0">Access special rates and promotions unavailable elsewhere. Our direct airline partnerships ensure you get the best value on every booking.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                        <div class="fbxer-wraps">
                            <div class="fbxerWraps-icons mb-3">
                                <div class="square--70 circle bg-light-info"><i class="fa-solid fa-receipt text-info fs-3"></i></div>
                            </div>
                            <div class="fbxerWraps-caps">
                                <h5 class="fw-bold fs-6">No Hidden Charges</h5>
                                <p class="fw-light fs-6 m-0">Complete price transparency with all taxes and fees included upfront. What you see is exactly what you pay—no surprises at checkout.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                        <div class="fbxer-wraps">
                            <div class="fbxerWraps-icons mb-3">
                                <div class="square--70 circle bg-light-success"><i class="fa-solid fa-shield-alt text-success fs-3"></i></div>
                            </div>
                            <div class="fbxerWraps-caps">
                                <h5 class="fw-bold fs-6">Secure & Trusted Service</h5>
                                <p class="fw-light fs-6 m-0">Your security is our priority. Enjoy peace of mind with encrypted transactions, data protection, and verified airline partnerships.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                        <div class="fbxer-wraps">
                            <div class="fbxerWraps-icons mb-3">
                                <div class="square--70 circle bg-light-warning"><i class="fa-solid fa-headset text-warning fs-3"></i></div>
                            </div>
                            <div class="fbxerWraps-caps">
                                <h5 class="fw-bold fs-6">24/7 Travel Support</h5>
                                <p class="fw-light fs-6 m-0">Round-the-clock assistance for flight changes, cancellations, or emergencies. Travel confidently knowing help is always available.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Additional benefits (optional) -->
                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                        <div class="fbxer-wraps">
                            <div class="fbxerWraps-icons mb-3">
                                <div class="square--70 circle bg-light-danger"><i class="fa-solid fa-plane-departure text-danger fs-3"></i></div>
                            </div>
                            <div class="fbxerWraps-caps">
                                <h5 class="fw-bold fs-6">Flexible Booking Options</h5>
                                <p class="fw-light fs-6 m-0">Easy changes and cancellations with our flexible fare options. Modify your plans with minimal hassle and maximum convenience.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                        <div class="fbxer-wraps">
                            <div class="fbxerWraps-icons mb-3">
                                <div class="square--70 circle bg-light-purple"><i class="fa-solid fa-crown text-purple fs-3"></i></div>
                            </div>
                            <div class="fbxerWraps-caps">
                                <h5 class="fw-bold fs-6">VIP Travel Perks</h5>
                                <p class="fw-light fs-6 m-0">Enjoy exclusive airport lounge access, priority boarding, and bonus miles with our premium partnerships and loyalty programs.</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>
    <!-- ============================ Flexible features End ================================== -->

    <!-- ============================ Our Reviews Start ================================== -->
    <section class="gray">
      <div class="container">
        <div class="row align-items-center justify-content-center">
          <div class="col-xl-8 col-lg-9 col-md-11 col-sm-12">
            <div class="secHeading-wrap text-center mb-5">
                <h2>Hear From Our Happy Travelers</h2>
                <p>Discover why passengers consistently rate Kinqins for exceptional service, competitive prices, and stress-free travel experiences.</p>
            </div>
          </div>
        </div>
    
        <!-- Custom 3D Slider Container -->
        <div class="slider-3d-container">
          <!-- Slider Track -->
          <div class="slider-3d-track" id="slider3dTrack">
            <!-- Slide 1 (Front) - First 3 reviews -->
            <div class="slider-3d-slide active" data-slide-index="0">
              <div class="row g-4">
                 @if ($testimonies && count($testimonies) > 0)
                    @foreach ($testimonies as $testimony)
                <!-- Review 1 -->
                    <div class="col-md-4">
                      <div class="card border-0 rounded-3">
                        <div class="card-body">
                          <div class="position-absolute top-0 end-0 mt-3 me-3"><span
                              class="square--40 circle text-primary bg-light-primary"><i
                                class="fa-solid fa-quote-right"></i></span></div>
                          <div class="d-flex align-items-center flex-thumbes">
                            <div class="revws-pic"><img src="{{  asset('frontend/assets/img/avatar.png') }}" class="img-fluid rounded-2" width="80" alt="">
                            </div>
                            <div class="revws-caps ps-3">
                              <h6 class="fw-bold fs-6 m-0">{{ $testimony->name }}</h6>
                              <p class="text-muted-2 text-md m-0">{{ $testimony->country }}</p>
                              <div class="d-flex align-items-center justify-content-start">
                                <span class="me-1 text-xs text-warning"><i class="fa-solid fa-star"></i></span>
                                <span class="me-1 text-xs text-warning"><i class="fa-solid fa-star"></i></span>
                                <span class="me-1 text-xs text-warning"><i class="fa-solid fa-star"></i></span>
                                <span class="me-1 text-xs text-warning"><i class="fa-solid fa-star"></i></span>
                              </div>
                            </div>
                          </div>
                          <div class="revws-desc mt-3">
                            <p class="m-0 text-md"> {{ $testimony->review }} </p>
                          </div>
                        </div>
                      </div>
                    </div>
                  @endforeach
                @else   
                    <div class="col-lg-6">
                        <p class="text-center">No testimonies available</p>
                    </div>
                @endif
              </div>
            </div>
            
            <!-- Slide 2 (Front) - Next 2 reviews -->
            <div class="slider-3d-slide" data-slide-index="1">
              <div class="row g-4">
                <!-- Review 4 -->
                @if ($testimonies && count($testimonies) > 0)
                    @foreach ($testimonies as $testimony)
                  <div class="col-md-4">
                    <div class="card border-0 rounded-3">
                      <div class="card-body">
                        <div class="position-absolute top-0 end-0 mt-3 me-3"><span
                            class="square--40 circle text-primary bg-light-primary"><i
                              class="fa-solid fa-quote-right"></i></span></div>
                        <div class="d-flex align-items-center flex-thumbes">
                          <div class="revws-pic"><img src="{{  asset('frontend/assets/img/avatar.png') }}" class="img-fluid rounded-2" width="80" alt="">
                          </div>
                          <div class="revws-caps ps-3">
                            <h6 class="fw-bold fs-6 m-0">{{ $testimony->name }}</h6>
                            <p class="text-muted-2 text-md m-0">{{ $testimony->country }}</p>
                            <div class="d-flex align-items-center justify-content-start">
                              <span class="me-1 text-xs text-warning"><i class="fa-solid fa-star"></i></span>
                              <span class="me-1 text-xs text-warning"><i class="fa-solid fa-star"></i></span>
                              <span class="me-1 text-xs text-warning"><i class="fa-solid fa-star"></i></span>
                              <span class="me-1 text-xs text-warning"><i class="fa-solid fa-star"></i></span>
                            </div>
                          </div>
                        </div>
                        <div class="revws-desc mt-3">
                          <p class="m-0 text-md">{{ $testimony->review }}</p>
                        </div>
                      </div>
                    </div>
                  </div>
                 @endforeach
                @else   
                    <div class="col-lg-6">
                        <p class="text-center">No testimonies available</p>
                    </div>
                @endif
              </div>
            </div>
          </div>
          
          <!-- Navigation Controls -->
          <button class="slider-3d-prev">
            <i class="fa-solid fa-chevron-left"></i>
          </button>
          <button class="slider-3d-next">
            <i class="fa-solid fa-chevron-right"></i>
          </button>
        </div>
      </div>
    </section>
    <!-- ============================ Our Reviews End ================================== -->

    <!-- ============================ Call To Action Start ================================== -->
    <div class="py-5" style="background-color: rgba(59, 130, 246, 0.5) !important; height: 250px;">
      <div class="container">
        <div class="row align-items-center justify-content-between">

          <div class="col-xl-4 col-lg-4 col-md-6">
            <h4 class="text-dark fw-bold lh-base m-0">Join our Newsletter To Keep Up To Date With Us!</h4>
          </div>

          <div class="col-xl-5 col-lg-5 col-md-6 mt-5">
            <div class="newsletter-forms mt-md-0">
              <form>
                <div class="row align-items-center justify-content-between bg-white rounded-3 p-2 gx-0">

                  <div class="col-xl-9 col-lg-8 col-md-8">
                    <div class="form-group m-0">
                      <input type="text" class="form-control bold ps-1 border-0" placeholder="Enter Your Mail!">
                    </div>
                  </div>
                  <div class="col-xl-3 col-lg-4 col-md-4">
                    <div class="form-group m-0">
                      <button type="button" class="btn btn-primary fw-medium full-width">Submit<i
                          class="fa-solid fa-arrow-trend-up ms-2"></i></button>
                    </div>
                  </div>

                </div>
              </form>
            </div>
          </div>

        </div>
      </div>
    </div>
    <!-- ============================ Call To Action Start ================================== -->

@endsection

<style>
.airport-suggestions {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: white;
    border: 1px solid #ddd;
    border-top: none;
    max-height: 200px;
    overflow-y: auto;
    z-index: 1000;
    display: none;
}

.airport-suggestion {
    padding: 10px;
    cursor: pointer;
    border-bottom: 1px solid #eee;
}

.airport-suggestion:hover {
    background: #f8f9fa;
}

.airport-suggestion:last-child {
    border-bottom: none;
}

.airport-code {
    font-weight: bold;
    color: #007bff;
}

.flight-card {
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    margin-bottom: 15px;
    padding: 15px;
    transition: box-shadow 0.3s;
}

.flight-card:hover {
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.flight-price {
    font-size: 1.5rem;
    font-weight: bold;
    color: #28a745;
}

.flight-segment {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 10px;
}

.flight-airline {
    font-weight: bold;
    color: #666;
}

#return_date {
    background-color: #f8f9fa;
}

.badge {
    font-size: 0.75em;
}

.alert {
    margin-bottom: 1rem;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Trip type toggle
    const tripTypeRadios = document.querySelectorAll('input[name="trip_type"]');
    const returnDateInput = document.getElementById('return_date');
    
    tripTypeRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.value === 'one_way') {
                returnDateInput.disabled = true;
                returnDateInput.style.backgroundColor = '#f8f9fa';
            } else {
                returnDateInput.disabled = false;
                returnDateInput.style.backgroundColor = '';
            }
        });
    });

    // Initialize
    if (document.getElementById('one_way').checked) {
        returnDateInput.disabled = true;
        returnDateInput.style.backgroundColor = '#f8f9fa';
    }

    // Travelers counter
    let adults = 1;
    let children = 0;
    let infants = 0;

    function updateTravelers() {
        document.getElementById('guests-count-adults').textContent = adults;
        document.getElementById('guests-count-children').textContent = children;
        document.getElementById('guests-count-infants').textContent = infants;
        document.getElementById('total-travelers').textContent = adults + children + infants;
        
        document.getElementById('adults').value = adults;
        document.getElementById('children').value = children;
        document.getElementById('infants').value = infants;
    }

    document.getElementById('adults-add-btn').addEventListener('click', function() {
        if (adults < 9) adults++;
        updateTravelers();
    });

    document.getElementById('adults-subs-btn').addEventListener('click', function() {
        if (adults > 1) adults--;
        updateTravelers();
    });

    document.getElementById('children-add-btn').addEventListener('click', function() {
        if (children < 9) children++;
        updateTravelers();
    });

    document.getElementById('children-subs-btn').addEventListener('click', function() {
        if (children > 0) children--;
        updateTravelers();
    });

    document.getElementById('infants-add-btn').addEventListener('click', function() {
        if (infants < 9) infants++;
        updateTravelers();
    });

    document.getElementById('infants-subs-btn').addEventListener('click', function() {
        if (infants > 0) infants--;
        updateTravelers();
    });

    // Travel class dropdown
    const travelClassDropdown = document.querySelector('.dropdowns');
    const selectedClass = travelClassDropdown.querySelector('.selected');
    const menuItems = travelClassDropdown.querySelectorAll('.menu li');

    menuItems.forEach(item => {
        item.addEventListener('click', function() {
            const value = this.getAttribute('data-value');
            selectedClass.textContent = this.textContent;
            document.getElementById('travel_class').value = value;
            
            menuItems.forEach(i => i.classList.remove('active'));
            this.classList.add('active');
        });
    });

    // Airport search with debouncing
    let searchTimeout;
    
    function searchAirports(inputElement, suggestionsElement) {
        const query = inputElement.value.trim();
        
        if (query.length < 2) {
            suggestionsElement.style.display = 'none';
            return;
        }

        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            fetch(`/airports?keyword=${encodeURIComponent(query)}`)
                .then(response => response.json())
                .then(data => {
                    suggestionsElement.innerHTML = '';
                    
                    if (data.data && data.data.length > 0) {
                        data.data.forEach(airport => {
                            const div = document.createElement('div');
                            div.className = 'airport-suggestion';
                            div.innerHTML = `
                                <div class="airport-code">${airport.iataCode}</div>
                                <div class="airport-name">${airport.name}</div>
                                <small class="text-muted">${airport.address.cityName}, ${airport.address.countryName}</small>
                            `;
                            div.addEventListener('click', function() {
                                inputElement.value = airport.iataCode + ' - ' + airport.name;
                                suggestionsElement.style.display = 'none';
                            });
                            suggestionsElement.appendChild(div);
                        });
                        suggestionsElement.style.display = 'block';
                    } else {
                        suggestionsElement.style.display = 'none';
                    }
                })
                .catch(error => {
                    console.error('Error searching airports:', error);
                    suggestionsElement.style.display = 'none';
                });
        }, 300);
    }

    document.getElementById('origin').addEventListener('input', function() {
        searchAirports(this, document.getElementById('origin-suggestions'));
    });

    document.getElementById('destination').addEventListener('input', function() {
        searchAirports(this, document.getElementById('destination-suggestions'));
    });

    // Hide suggestions when clicking outside
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.airport-suggestions') && !e.target.closest('input[type="text"]')) {
            document.querySelectorAll('.airport-suggestions').forEach(s => s.style.display = 'none');
        }
    });

    // Swap locations
    document.getElementById('swap-locations').addEventListener('click', function() {
        const origin = document.getElementById('origin');
        const destination = document.getElementById('destination');
        const temp = origin.value;
        origin.value = destination.value;
        destination.value = temp;
    });

    // DUAL SEARCH FUNCTIONALITY - Updated form submission
    document.getElementById('flightSearchForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const origin = document.getElementById('origin').value.trim();
        const destination = document.getElementById('destination').value.trim();
        
        // Check if destination is empty - then use flight destinations API
        if (!destination || destination === '') {
            searchFlightDestinations();
        } else {
            searchSpecificFlights();
        }
    });

    function searchFlightDestinations() {
        const formData = new FormData(document.getElementById('flightSearchForm'));
        const searchBtn = document.getElementById('search-flights-btn');
        
        searchBtn.disabled = true;
        searchBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i>Finding Destinations...';

        const flightResults = document.getElementById('flight-results');
        flightResults.innerHTML = `
            <div class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-3">Finding the best flight destinations for you...</p>
            </div>
        `;

        const modal = new bootstrap.Modal(document.getElementById('flightResultsModal'));
        modal.show();

        fetch('/search-flight-destinations', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            searchBtn.disabled = false;
            searchBtn.innerHTML = '<i class="fa-solid fa-magnifying-glass me-2"></i>Search Flights';

            if (data.error) {
                flightResults.innerHTML = `
                    <div class="text-center py-5">
                        <i class="fa-solid fa-exclamation-triangle text-warning fa-3x mb-3"></i>
                        <h5>No flight destinations found</h5>
                        <p class="text-muted">${data.error}</p>
                    </div>
                `;
            } else {
                displayFlightDestinations(data.destinations);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            searchBtn.disabled = false;
            searchBtn.innerHTML = '<i class="fa-solid fa-magnifying-glass me-2"></i>Search Flights';
            
            flightResults.innerHTML = `
                <div class="text-center py-5">
                    <i class="fa-solid fa-exclamation-triangle text-danger fa-3x mb-3"></i>
                    <h5>Search failed</h5>
                    <p class="text-muted">Please try again later</p>
                </div>
            `;
        });
    }

    function searchSpecificFlights() {
        const formData = new FormData(document.getElementById('flightSearchForm'));
        const searchBtn = document.getElementById('search-flights-btn');
        
        searchBtn.disabled = true;
        searchBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i>Searching...';

        const flightResults = document.getElementById('flight-results');
        flightResults.innerHTML = `
            <div class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-3">Searching for flights...</p>
            </div>
        `;

        const modal = new bootstrap.Modal(document.getElementById('flightResultsModal'));
        modal.show();

        fetch('/search-flights', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            searchBtn.disabled = false;
            searchBtn.innerHTML = '<i class="fa-solid fa-magnifying-glass me-2"></i>Search Flights';

            if (data.error) {
                flightResults.innerHTML = `
                    <div class="text-center py-5">
                        <i class="fa-solid fa-exclamation-triangle text-warning fa-3x mb-3"></i>
                        <h5>No flights found</h5>
                        <p class="text-muted">${data.error}</p>
                    </div>
                `;
            } else {
                displayFlightResults(data);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            searchBtn.disabled = false;
            searchBtn.innerHTML = '<i class="fa-solid fa-magnifying-glass me-2"></i>Search Flights';
            
            flightResults.innerHTML = `
                <div class="text-center py-5">
                    <i class="fa-solid fa-exclamation-triangle text-danger fa-3x mb-3"></i>
                    <h5>Search failed</h5>
                    <p class="text-muted">Please try again later</p>
                </div>
            `;
        });
    }

    function displayFlightDestinations(destinations) {
        const flightResults = document.getElementById('flight-results');
        
        if (!destinations || destinations.length === 0) {
            flightResults.innerHTML = `
                <div class="text-center py-5">
                    <i class="fa-solid fa-plane-slash text-muted fa-3x mb-3"></i>
                    <h5>No flight destinations found</h5>
                    <p class="text-muted">Try adjusting your search criteria or dates</p>
                </div>
            `;
            return;
        }

        let html = `
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h6 class="mb-0">Found ${destinations.length} destination(s) from your origin</h6>
                <div class="text-muted small">Prices are per person</div>
            </div>
            <div class="alert alert-info">
                <i class="fa-solid fa-info-circle me-2"></i>
                These are the cheapest destinations we found. Select one to see detailed flights.
            </div>
            <div class="row">
        `;
        
        destinations.forEach((destination, index) => {
            const isOneWay = !destination.return_date;
            
            html += `
                <div class="col-lg-6 col-md-12 mb-4">
                    <div class="flight-card h-100">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h6 class="mb-1">${destination.origin} → ${destination.destination}</h6>
                                <div>
                                    <span class="badge bg-${destination.is_non_stop ? 'success' : 'info'} me-2">
                                        ${destination.is_non_stop ? 'Non-stop' : 'With stops'}
                                    </span>
                                    <small class="text-muted">${destination.airline}</small>
                                </div>
                            </div>
                            <div class="flight-price text-success">
                                ${destination.price.currency} ${destination.price.total}
                            </div>
                        </div>
                        
                        <div class="flight-details">
                            <div class="mb-2">
                                <strong>Departure:</strong> ${formatDisplayDate(destination.departure_date)}
                            </div>
                            ${!isOneWay ? `
                            <div class="mb-2">
                                <strong>Return:</strong> ${formatDisplayDate(destination.return_date)}
                            </div>
                            ` : ''}
                            <div class="mb-2">
                                <strong>Type:</strong> 
                                <span class="badge bg-${isOneWay ? 'warning' : 'primary'}">
                                    ${isOneWay ? 'One Way' : 'Round Trip'}
                                </span>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <small class="text-muted">#${index + 1} Cheapest</small>
                            <button class="btn btn-primary btn-sm" 
                                    onclick="selectDestination('${destination.origin}', '${destination.destination}', '${destination.departure_date}', '${destination.return_date || ''}')">
                                Select Destination
                            </button>
                        </div>
                    </div>
                </div>
            `;
        });
        
        html += '</div>';
        flightResults.innerHTML = html;
    }

    function displayFlightResults(flights) {
        const flightResults = document.getElementById('flight-results');
        
        if (!flights || flights.length === 0) {
            flightResults.innerHTML = `
                <div class="text-center py-5">
                    <i class="fa-solid fa-plane-slash text-muted fa-3x mb-3"></i>
                    <h5>No flights found</h5>
                    <p class="text-muted">Try adjusting your search criteria</p>
                </div>
            `;
            return;
        }

        let html = '<div class="row">';
        
        flights.forEach(flight => {
            const firstItinerary = flight.itineraries[0];
            const firstSegment = firstItinerary.segments[0];
            const lastSegment = firstItinerary.segments[firstItinerary.segments.length - 1];
            
            html += `
                <div class="col-12">
                    <div class="flight-card">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <div class="flight-segment">
                                    <div>
                                        <strong>${firstSegment.departure.airport}</strong> → 
                                        <strong>${lastSegment.arrival.airport}</strong>
                                    </div>
                                    <div class="flight-airline">
                                        ${firstSegment.airline} ${firstSegment.flight_number}
                                    </div>
                                </div>
                                <div class="text-muted">
                                    ${formatTime(firstSegment.departure.time)} - ${formatTime(lastSegment.arrival.time)}
                                    • ${formatDuration(firstItinerary.duration)}
                                    ${firstItinerary.segments.length > 1 ? `• ${firstItinerary.segments.length - 1} stop(s)` : '• Nonstop'}
                                </div>
                            </div>
                            <div class="col-md-4 text-end">
                                <div class="flight-price">${flight.price.currency} ${flight.price.total}</div>
                                <button class="btn btn-primary btn-sm mt-2">Select</button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        });
        
        html += '</div>';
        flightResults.innerHTML = html;
    }

    // Global function to select destination (called from HTML onclick)
    window.selectDestination = function(origin, destination, departureDate, returnDate) {
        // Fill the form with selected destination
        document.getElementById('origin').value = origin;
        document.getElementById('destination').value = destination;
        document.getElementById('departure_date').value = departureDate;
        
        if (returnDate) {
            document.getElementById('return_date').value = returnDate;
            document.querySelector('input[name="trip_type"][value="round_trip"]').checked = true;
            document.getElementById('return_date').disabled = false;
            document.getElementById('return_date').style.backgroundColor = '';
        } else {
            document.querySelector('input[name="trip_type"][value="one_way"]').checked = true;
            document.getElementById('return_date').disabled = true;
            document.getElementById('return_date').style.backgroundColor = '#f8f9fa';
        }
        
        // Close modal
        const modal = bootstrap.Modal.getInstance(document.getElementById('flightResultsModal'));
        modal.hide();
        
        // Show success message
        showAlert('Destination selected! Click "Search Flights" again to see detailed flights.', 'success');
    }

    // Helper functions
    function formatDisplayDate(dateString) {
        if (!dateString) return 'N/A';
        return new Date(dateString).toLocaleDateString('en-US', {
            weekday: 'short',
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        });
    }

    function formatTime(dateTimeString) {
        return new Date(dateTimeString).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    }

    function formatDuration(duration) {
        return duration.replace('PT', '').toLowerCase();
    }

    function showAlert(message, type) {
        // Remove any existing alerts first
        const existingAlerts = document.querySelectorAll('.alert');
        existingAlerts.forEach(alert => alert.remove());
        
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        // Insert alert at the top of the container
        const container = document.querySelector('.container');
        if (container) {
            container.insertBefore(alertDiv, container.firstChild);
        }
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            if (alertDiv.parentNode) {
                alertDiv.remove();
            }
        }, 5000);
    }
});
</script>