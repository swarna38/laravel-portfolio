<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
     <!-- ====fontawsome cdn link===== -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- bootstrap link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- custom css link  -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

  </head>
  <body>

     <!-- ====navbar start==== -->
      <nav class="navbar nav-background navbar-expand-lg bg-body-tertiary sticky-top">
        <div class="container-fluid mx-md-5 p-2">
            <a class="navbar-brand fw-bolder fs-4 text-primary" href="{{url('/')}}">SWARNA</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse d-flex justify-content-end" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item px-2 fw-bold">
                <a class="nav-link active" aria-current="page" href="{{route('home')}}">Home</a>
                </li>
                <li class="nav-item px-2 fw-bold">
                <a class="nav-link" href="{{route('about')}}">About</a>
                </li>
                <li class="nav-item px-2 fw-bold">
                <a class="nav-link" href="{{route('resume')}}">Resume</a>
                </li>
                <li class="nav-item px-2 fw-bold">
                <a class="nav-link" href="{{route('portfolio')}}">Portfolio</a>
                </li>
                <li class="nav-item fw-bold">
                <a class="nav-link" href="{{route('contact')}}">Contact</a>
                </li>
            </ul>
            </div>
        </div>
    </nav>
     <!-- ====navbar end==== -->

    @yield('content')



       <!-- ===footer start====  -->
      <footer class="text-center py-5 text-white">
        <div class="footer-icon mb-4">
          <a href=""><i class="far fa-envelope me-4 fs-5"></i></a>
          <a href=""><i class="fab fa-linkedin-in me-4 fs-5"></i></a>
          <a href=""><i class="fab fa-github fs-5"></i></a>
        </div>
        <p class="fs-5">© 2025 Fresh Developer Portfolio. Built with passion for learning!</p>
      </footer>
     <!-- ===footer end====  -->
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
