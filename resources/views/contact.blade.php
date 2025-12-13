@extends("frontendlayout.master")
@section("title", "Contact Us")

@section("content")

    	<!-- ============================ Booking Title ================================== -->
		<section class="bg-cover position-relative" style="background:url(frontend/assets/img/bg-title.jpg)no-repeat;" data-overlay="5">
			<div class="container">
				<div class="row align-items-center justify-content-center">
					<div class="col-xl-7 col-lg-9 col-md-12">

						<div class="fpc-capstion text-center my-4">
							<div class="fpc-captions">
								<h1 class="xl-heading text-light">Get-in Touch</h1>
								<p class="text-light">Your travel journey deserves personalized attention. Our dedicated team is ready to assist with flight bookings, itinerary changes, and travel consultations to ensure your experience is seamless.</p>
							</div>
						</div>

					</div>
				</div>
			</div>
		</section>
		<!-- ============================ Booking Title ================================== -->


		<!-- ============================ Form Section ================================== -->
		<section class="gray-simple">
			<div class="container">

				<div class="row align-items-center justify-content-between g-4">

					<div class="col-xl-7 col-lg-7 col-md-12">
						<div class="contactForm">
							<form>
								<div class="row align-items-center">

									<div class="col-xl-12 col-lg-12 col-md-12">
										<div class="touch-block d-flex flex-column mb-4">
											<h2>Drop Us a Line</h2>
											<p>Get in touch via form below and we will reply as soos as we can. </p>
										</div>
									</div>

									<div class="col-xl-6 col-lg-6 col-md-6">
										<div class="form-group">
											<label class="form-label">Your Name</label>
											<input type="text" class="form-control">
										</div>
									</div>

									<div class="col-xl-6 col-lg-6 col-md-6">
										<div class="form-group">
											<label class="form-label">eMail Address</label>
											<input type="email" class="form-control">
										</div>
									</div>

									<div class="col-xl-6 col-lg-6 col-md-6">
										<div class="form-group">
											<label class="form-label">Phone No.</label>
											<input type="text" class="form-control">
										</div>
									</div>

									<div class="col-xl-6 col-lg-6 col-md-6">
										<div class="form-group">
											<label class="form-label">Subject</label>
											<input type="text" class="form-control">
										</div>
									</div>

									<div class="col-xl-12 col-lg-12 col-md-12">
										<div class="form-group">
											<label class="form-label">Your Message</label>
											<textarea class="form-control ht-120"></textarea>
										</div>
									</div>

									<div class="col-xl-12 col-lg-12 col-md-12">
										<div class="form-group mb-0">
											<button type="button" class="btn fw-medium btn-primary">Send Message<i
													class="fa-solid fa-paper-plane ms-2"></i></button>
										</div>
									</div>

								</div>
							</form>
						</div>
					</div>

					<div class="col-xl-4 col-lg-4 col-md-12">
						<div class="card p-4 rounded-4 border br-dashed text-center mb-4">
							<div class="crds-icons d-inline-flex mx-auto mb-3 text-primary fs-2"><i class="fa-solid fa-briefcase"></i>
							</div>
							<div class="crds-desc">
								<h5>Drop a Mail</h5>
								<p class="text-md lh-2 mb-0">info@kinqins.com<br></p>
							</div>
						</div>

						<div class="card p-4 rounded-4 border br-dashed text-center">
							<div class="crds-icons d-inline-flex mx-auto mb-3 text-primary fs-2"><i class="fa-solid fa-headset"></i>
							</div>
							<div class="crds-desc">
								<h5>Call Us</h5>
								<p class="text-md lh-2 mb-0">+234 915 5556 401</p>
							</div>
						</div>
					</div>

				</div>

				<div class="row mt-5">
					<div class="col-12">
						<iframe class="full-width ht-400 grayscale rounded"
							src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3940.005328160256!2d7.45196407753004!3d9.063277367792056!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x104e0b23cd6a6b01%3A0x731ea5126ea4f7f4!2sCopper%20House%2C%20Algiers%20St%2C%20Wuse%2C%20Abuja%20904101%2C%20Federal%20Capital%20Territory!5e0!3m2!1sen!2sng!4v1723049968717!5m2!1sen!2sng"
							height="500" style="border:0;" aria-hidden="false" tabindex="0"></iframe>
					</div>
				</div>

			</div>
		</section>
		<!-- ============================ Form Section End ================================== -->


@endsection
