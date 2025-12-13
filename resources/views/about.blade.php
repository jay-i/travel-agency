@extends("frontendlayout.master")
@section("title", "About Us")

@section("content")

<!-- ============================ About Hero ================================== -->
<section class="bg-cover position-relative" style="background:url(frontend/assets/img/bg.jpg)no-repeat;" data-overlay="5">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-xl-8 col-lg-10 col-md-12">
                <div class="fpc-capstion text-center my-4">
                    <div class="fpc-captions">
                        <h1 class="xl-heading text-light mb-4">Your Journey Begins With Kinqins</h1>
                        <p class="lead text-light mb-0">For over 15 years, we've been connecting dreams to destinations, transforming travel aspirations into unforgettable experiences across the globe.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="fpc-banner"></div>
</section>
<!-- ============================ About Hero ================================== -->

<!-- ============================ About Content ================================== -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center justify-content-between g-5">
            <div class="col-xl-6 col-lg-6 col-md-6">
                <div class="pe-lg-4">
                    <span class="text-primary fw-semibold d-block mb-2">ABOUT KINQINS</span>
                    <h2 class="lh-base fs-1 fw-bold mb-4">We Make The World Feel Smaller & Your Dreams Bigger</h2>
                    <p class="lead mb-4">At Kinqins Flight Agency, we believe travel is more than just getting from point A to B—it's about creating connections, discovering new perspectives, and crafting stories that last a lifetime.</p>
                    
                    <div class="mb-4">
                        <h4 class="fw-bold mb-3">Our Mission</h4>
                        <p>To provide seamless, personalized travel experiences that exceed expectations, combining competitive pricing with exceptional service to make every journey memorable.</p>
                    </div>

                    <div class="mb-4">
                        <h4 class="fw-bold mb-3">Our Promise</h4>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i>Best price guarantee on all flights</li>
                            <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i>24/7 customer support</li>
                            <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i>Personalized travel planning</li>
                            <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i>Stress-free booking experience</li>
                            <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i>Expert travel advice & insights</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-xl-5 col-lg-6 col-md-6">
                <div class="position-relative">
                    <img src="{{ asset('frontend/assets/img/side-3.png') }}" class="img-fluid rounded-3 shadow-lg" alt="Kinqins Flight Agency Team">
                    <div class="position-absolute bottom-0 start-0 bg-primary text-white p-4 m-4 rounded-3 shadow">
                        <h4 class="mb-1">15+ Years</h4>
                        <p class="mb-0 text-white">Of Travel Excellence</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ============================ About Content End ================================== -->

<!-- ============================ Why Choose Us ================================== -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 class="fw-bold mb-3">Why Travelers Choose Kinqins</h2>
                <p class="text-muted">Experience the difference with our dedicated approach to travel</p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="text-center p-4 bg-white rounded-3 shadow-sm h-100">
                    <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                        <i class="fas fa-headset fa-2x text-primary"></i>
                    </div>
                    <h5 class="fw-bold mb-3">Dedicated Support</h5>
                    <p class="mb-0">Our travel experts are available round-the-clock to assist you with any queries or changes.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="text-center p-4 bg-white rounded-3 shadow-sm h-100">
                    <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                        <i class="fas fa-shield-alt fa-2x text-primary"></i>
                    </div>
                    <h5 class="fw-bold mb-3">Safe & Secure</h5>
                    <p class="mb-0">Your transactions and data are protected with industry-leading security measures.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="text-center p-4 bg-white rounded-3 shadow-sm h-100">
                    <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                        <i class="fas fa-tags fa-2x text-primary"></i>
                    </div>
                    <h5 class="fw-bold mb-3">Best Value</h5>
                    <p class="mb-0">We negotiate directly with airlines to bring you the most competitive rates available.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="text-center p-4 bg-white rounded-3 shadow-sm h-100">
                    <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                        <i class="fas fa-globe-americas fa-2x text-primary"></i>
                    </div>
                    <h5 class="fw-bold mb-3">Global Network</h5>
                    <p class="mb-0">Access to 500+ airlines and thousands of destinations worldwide.</p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ============================ Why Choose Us End ================================== -->

@endsection