@extends("frontendlayout.master")
@section("title", "Our Destinations")

@section("content")

    	<!-- ============================ Booking Title ================================== -->
		<section class="bg-cover position-relative" style="background:url(frontend/assets/img/bg-title.jpg)no-repeat;" data-overlay="5">
			<div class="container">
				<div class="row align-items-center justify-content-center">
					<div class="col-xl-7 col-lg-9 col-md-12">

						<div class="fpc-capstion text-center my-4">
							<div class="fpc-captions">
								<h1 class="xl-heading text-light">Our Destinations</h1>
								<p class="text-light">Cicero famously orated against his political opponent Lucius Sergius Catilina.
									Occasionally the first Oration against Catiline is taken for type specimens</p>
							</div>
						</div>

					</div>
				</div>
			</div>
		</section>
		<!-- ============================ Booking Title ================================== -->


		 <!-- ============================ Best Locations Design Start ================================== -->
		 <section>
			<div class="container">
			  <div class="row align-items-center justify-content-center">
				<div class="col-xl-8 col-lg-9 col-md-11 col-sm-12">
				  <div class="secHeading-wrap text-center mb-5">
					<h2>Explore Popular Destination</h2>
					<p>From vibrant cities to hidden gems, explore destinations that spark your wanderlust.</p>
				  </div>
				</div>
			  </div>
		  
			  <div class="row justify-content-center gy-4 gx-3">
				<div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
				  <div class="destination-blocks bg-white p-2 rounded border br-dashed">
					<div class="destination-blocks-pics p-1">
					  <a href="#"><img src="assets/img/city/china.jpg" class="img-fluid rounded w-100 h-50" alt=""></a>
					</div>
					<div class="destination-blocks-captions">
					  <div class="touritem-flexxer text-center p-3">
						<h4 class="city fs-5 m-0 fw-bold">
						  <span>China</span>
						</h4>
					  </div>
					</div>
				  </div>
				</div>
		  
				<div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
				  <div class="destination-blocks bg-white p-2 rounded border br-dashed">
					<div class="destination-blocks-pics p-1">
					  <a href="#"><img src="assets/img/city/south_korea.jpg" class="img-fluid rounded w-100 h-50" alt=""></a>
					</div>
					<div class="destination-blocks-captions">
					  <div class="touritem-flexxer text-center p-3">
						<h4 class="city fs-5 m-0 fw-bold">
						  <span>South Korea</span>
						</h4>
					  </div>
					</div>
				  </div>
				</div>
		  
				<div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
				  <div class="destination-blocks bg-white p-2 rounded border br-dashed">
					<div class="destination-blocks-pics p-1">
					  <a href="#"><img src="assets/img/city/canada.jpg" class="img-fluid rounded w-100 h-50" alt=""></a>
					</div>
					<div class="destination-blocks-captions">
					  <div class="touritem-flexxer text-center p-3">
						<h4 class="city fs-5 m-0 fw-bold">
						  <span>Canada</span>
						</h4>
					  </div>
					</div>
				  </div>
				</div>
			  </div>
			</div>
		  </section>
		  <!-- ============================ Best Locations Design Start ================================== -->


@endsection
