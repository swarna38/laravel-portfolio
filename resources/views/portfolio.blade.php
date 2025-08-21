@extends('layouts.app')

@section('title', 'portfolio Page')

@section('content')
  <!-- ====project section start====  -->
    <div id="project">
      <div class="project-header text-center pt-5">
        <h2 class="fw-bold fs-1">My Projects</h2>
        <p class="text-muted fs-5">Here are some of the projects I've built while learning web development</p>
      </div>
      <div class="project-main">
        <div class="row p-5">
          <div class="col-md-4">
            <div class="card border-0 shadow-lg p-4">
              <img src="{{asset('./assets/img/download (1).jfif')}}" class="card-img-top" alt="...">
              <div class="card-body">
                <h5 class="card-title fw-bold">Admin Dashboard</h5>
                <p class="card-text">Interactive dashboard interface using JavaScript and Tailwind CSS</p>
                <a href="#" class="btn btn-primary">View project</a>
              </div>
          </div>
          </div>
          <div class="col-md-4">
             <div class="card border-0 shadow-lg p-4">
              <img src="{{asset('./assets/img/images.png')}}" class="card-img-top" alt="...">
              <div class="card-body">
                <h5 class="card-title fw-bold">PHP Contact Form</h5>
                <p class="card-text pb-2">Dynamic contact form with PHP backend and email functionality.</p>
                <a href="#" class="btn btn-primary ">View project</a>
              </div>
          </div>
          </div>
          <div class="col-md-4">
             <div class="card border-0 shadow-lg p-4">
              <img src="{{asset('./assets/img/download (3).jfif')}}" class="card-img-top" alt="...">
              <div class="card-body">
                <h5 class="card-title fw-bold">Responsive Landing Page</h5>
                <p class="card-text pb-1">A clean, responsive landing page built with HTML, CSS, and Bootstrap.</p>
                <a href="#" class="btn btn-primary">View project</a>
              </div>
          </div>
          </div>
        </div>
      </div>
    </div>  
    <!-- =====project end ====   -->    
@endsection
