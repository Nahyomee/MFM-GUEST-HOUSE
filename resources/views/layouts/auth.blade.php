<!DOCTYPE html>
<html lang="en" dir="ltr" data-bs-theme="light" data-color-theme="Purple_Theme" data-layout="vertical">

<head>
  <!-- Required meta tags -->
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}"/>
  <!-- Favicon icon-->
  <link rel="shortcut icon" type="image/png" href="{{asset('storage/mfm logo.png')}}" />
  <link rel="stylesheet" href="{{asset('assets/css/styles.css')}}" />

  <title>{{config('app.name')}} - {{$title}}</title>
</head>
<body>
    <!-- Preloader -->
    <div class="preloader">
      <img src="{{asset('storage/mfm logo.png')}}" alt="loader" class="lds-ripple img-fluid" />
    </div>
    <div id="main-wrapper" class="auth-customizer-none">
      <div class="position-relative overflow-hidden radial-gradient min-vh-100 w-100 d-flex align-items-center justify-content-center">
        <div class="d-flex align-items-center justify-content-center w-100">
          <div class="row justify-content-center w-100">
            <div class="col-md-8 col-lg-6 col-xxl-3 auth-card">
              <div class="card mb-0">
                <div class="card-body">
                    <a href="{{route('index')}}" wire:navigate class="text-nowrap text-center logo-img d-block px-4 py-9 w-100">
                        <img src="{{asset('storage/mfm logo.png')}}" height="50px" class="dark-logo" alt="Logo-Dark" />
                      </a>
                      {{$slot}}
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <script>
    function handleColorTheme(e) {
      document.documentElement.setAttribute("data-color-theme", e);
    }
  </script>
    </div>
    <!-- Import Js Files -->
    <script src="{{asset('assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{asset('assets/libs/simplebar/dist/simplebar.min.js')}}"></script>
    <script src="{{asset('assets/js/theme/app.init.js')}}"></script>
    <script src="{{asset('assets/js/theme/theme.js')}}"></script>
    <script src="{{asset('assets/js/theme/app.min.js')}}"></script>
  
    <!-- solar icons -->
    <script src="https://cdn.jsdelivr.net/npm/iconify-icon@1.0.8/dist/iconify-icon.min.js"></script>
  </body>
  
  </html>