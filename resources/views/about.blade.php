@extends("frontendlayout.master")
@section("title", "About Us")

@section("content")


		<!-- ============================ About Title ================================== -->
		<section class="bg-cover position-relative" style="background:url(frontend/assets/img/bg.jpg)no-repeat;" data-overlay="5">
			<div class="container">
				<div class="row align-items-center justify-content-center">
					<div class="col-xl-7 col-lg-9 col-md-12">

						<div class="fpc-capstion text-center my-4">
							<div class="fpc-captions">
								<h1 class="xl-heading text-light">About Kinqins Flight Agency & Our Mission</h1>
								<p class="text-light">Cicero famously orated against his political opponent Lucius Sergius Catilina.
									Occasionally the first Oration against Catiline is taken for type specimens</p>
							</div>
						</div>

					</div>
				</div>
			</div>
			<div class="fpc-banner"></div>
		</section>
		<!-- ============================ About Title ================================== -->


		<!-- ============================ About Us Section ================================== -->
		<section>
			<div class="container">

				<div class="row align-items-center justify-content-between g-4">

					<div class="col-xl-6 col-lg-6 col-md-6">
						<div class="">
							<h2 class="lh-base fs-1 fw-bold">Who We're & Mission?</h2>
							<p>In a professional context it often happens that private or corporate clients corder a publication to be
								made and presented with the actual content still not being ready. Think of a news blog that's filled
								with content hourly on the day of going live. However, reviewers tend to be distracted by comprehensible
								content, say, a random text copied from a newspaper or the internet. The are likely to focus on the
								text, disregarding the layout and its elements.</p>
							<p>On the other hand, we denounce with righteous indignation and dislike men who are so beguiled and
								demoralized by the charms of pleasure of the moment, so blinded by desire, that they cannot foresee the
								pain and trouble that are bound to ensue; and equal blame belongs to those who fail in their duty
								through weakness of will, which is the same as saying through shrinking from toil and pain. These cases
								are perfectly simple and easy to distinguish. In a free hour, when our power of choice is untrammelled
								and when nothing prevents our being able to do what we like best, every pleasure is to be welcomed and
								every pain avoided. </p>
						</div>
					</div>

					<div class="col-xl-5 col-lg-6 col-md-6">
						<div class="position-relative">
							<img src="{{  asset('frontend/assets/img/side-3.png') }}" class="img-fluid" alt="">
						</div>
					</div>

				</div>

			</div>
		</section>
		<!-- ============================ About Us Section End ================================== -->

@endsection
