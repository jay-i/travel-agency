<!doctype html>
<html lang="en">


<!-- Mirrored from shreethemes.net/geotrip-live/geotrip/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 02 Apr 2025 08:33:42 GMT -->
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title') | {{ config('app.name', 'Home') }}</title>
  <link rel="icon" type="image/x-icon" href="assets/img/favicon.png">

  <!-- All Plugins -->
  <link href="{{  asset('frontend/assets/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{  asset('frontend/assets/css/animation.css') }}" rel="stylesheet">
  <link href="{{  asset('frontend/assets/css/dropzone.min.css') }}" rel="stylesheet">
  <link href="{{  asset('frontend/assets/css/flatpickr.min.css') }}" rel="stylesheet">
  <link href="{{  asset('frontend/assets/css/flickity.min.css') }}" rel="stylesheet">
  <link href="{{  asset('frontend/assets/css/lightbox.min.css') }}" rel="stylesheet">
  <link href="{{  asset('frontend/assets/css/magnifypopup.css') }}" rel="stylesheet">
  <link href="{{  asset('frontend/assets/css/select2.min.css') }}" rel="stylesheet">
  <link href="{{  asset('frontend/assets/css/rangeSlider.min.css') }}" rel="stylesheet">
  <link href="{{  asset('frontend/assets/css/prism.css') }}" rel="stylesheet">

  <!-- Fontawesome & Bootstrap Icons CSS -->
  <link href="{{  asset('frontend/assets/css/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{  asset('frontend/assets/css/fontawesome.css') }}" rel="stylesheet">

  <!-- Custom CSS -->
  <link href="{{  asset('frontend/assets/css/style.css') }}" rel="stylesheet">
</head>

<body>

  <div id="preloader">
    <div class="preloader"><span></span><span></span></div>
  </div>

  <div id="main-wrapper">

    <!-- ============================================================== -->
    <!-- Top header  -->
    <!-- ============================================================== -->
    <!-- Start Navigation -->
    @include("frontendlayout.header")
    <!-- End Navigation -->
    <div class="clearfix"></div>
    <!-- ============================================================== -->
    <!-- Top header  -->
    <!-- ============================================================== -->

      @yield("content")
    

    <!-- ============================ Footer Start ================================== -->
    @include("frontendlayout.footer")
    <!-- ============================ Footer End ================================== -->

    <!-- Log In Modal -->
    <div class="modal fade" id="login" tabindex="-1" role="dialog" aria-labelledby="loginmodal" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered login-pop-form" role="document">
        <div class="modal-content" id="loginmodal">
          <div class="modal-header btn-warning">
            <h4 class="modal-title fs-6">Sign In / Register</h4>
            <a href="#" class="text-muted fs-4" data-bs-dismiss="modal" aria-label="Close"><i
                class="fa-solid fa-square-xmark"></i></a>
          </div>
          <div class="modal-body">
            <div class="modal-login-form py-4 px-md-3 px-0">
              <form>

                <div class="form-floating mb-4">
                  <input type="email" class="form-control" placeholder="name@example.com">
                  <label>User Name</label>
                </div>
                <div class="form-floating mb-4">
                  <input type="password" class="form-control" placeholder="Password">
                  <label>Password</label>
                </div>

                <div class="form-group">
                  <button type="submit" class="btn btn-primary full-width font--bold btn-lg">Log In</button>
                </div>

                <div class="modal-flex-item d-flex align-items-center justify-content-between mb-3">
                  <div class="modal-flex-first">
                    <div class="form-check form-check-inline">
                      <input class="form-check-input" type="checkbox" id="savepassword" value="option1">
                      <label class="form-check-label" for="savepassword">Save Password</label>
                    </div>
                  </div>
                  <div class="modal-flex-last">
                    <a href="JavaScript:Void(0);" class="text-primary fw-medium">Forget Password?</a>
                  </div>
                </div>
              </form>
            </div>

            {{-- <div class="prixer px-3">
              <div class="devider-wraps position-relative">
                <div class="devider-text text-muted-2 text-md">Sign In with More Methods</div>
              </div>
            </div> --}}

            {{-- <div class="social-login py-4 px-2">
              <ul class="row align-items-center justify-content-between g-3 p-0 m-0">
                <li class="col"><a href="#" class="square--60 border br-dashed rounded-2 full-width"><i
                      class="fa-brands fa-facebook color--facebook fs-2"></i></a></li>
                <li class="col"><a href="#" class="square--60 border br-dashed rounded-2"><i
                      class="fa-brands fa-whatsapp color--whatsapp fs-2"></i></a></li>
                <li class="col"><a href="#" class="square--60 border br-dashed rounded-2"><i
                      class="fa-brands fa-linkedin color--linkedin fs-2"></i></a></li>
                <li class="col"><a href="#" class="square--60 border br-dashed rounded-2"><i
                      class="fa-brands fa-dribbble color--dribbble fs-2"></i></a></li>
                <li class="col"><a href="#" class="square--60 border br-dashed rounded-2"><i
                      class="fa-brands fa-twitter color--twitter fs-2"></i></a></li>
              </ul>
            </div> --}}
          </div>
          <div class="modal-footer align-items-center justify-content-center">
            <p>Don't have an account yet?<a href="signup.html" class="text-primary fw-medium ms-1">Sign Up</a></p>
          </div>
        </div>
      </div>
    </div>
    <!-- End Modal -->

   




    <a id="back2Top" class="top-scroll" title="Back to top" href="#"><i class="fa-solid fa-sort-up"></i></a>


  </div>
  <!-- ============================================================== -->
  <!-- End Wrapper -->
  <!-- ============================================================== -->


  <!-- ============================================================== -->
  <!-- All Jquery -->
  <!-- ============================================================== -->
  <script src="{{  asset('frontend/assets/js/jquery.min.js') }}"></script>
  <script src="{{  asset('frontend/assets/js/popper.min.js') }}"></script>
  <script src="{{  asset('frontend/assets/js/bootstrap.min.js') }}"></script>
  <script src="{{  asset('frontend/assets/js/dropzone.min.js') }}"></script>
  <script src="{{  asset('frontend/assets/js/flatpickr.js') }}"></script>
  <script src="{{  asset('frontend/assets/js/flickity.pkgd.min.js') }}"></script>
  <script src="{{  asset('frontend/assets/js/lightbox.min.js') }}"></script>
  <script src="{{  asset('frontend/assets/js/rangeslider.js') }}"></script>
  <script src="{{  asset('frontend/assets/js/select2.min.js') }}"></script>
  <script src="{{  asset('frontend/assets/js/counterup.min.js') }}"></script>
  <script src="{{  asset('frontend/assets/js/prism.js') }}"></script>

  <script src="{{  asset('frontend/assets/js/addadult.js') }}"></script>
  <script src="{{  asset('frontend/assets/js/custom.js') }}"></script>

</body>


</html>