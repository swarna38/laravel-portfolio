@extends('layouts.app')

@section('title', 'Home Page')

@section('content')
      <!-- ====hero section start=====  -->
      <section id="hero">
        <div class="hero-content text-center d-flex justify-content-center align-items-center">
            <div class="hero-explain"  data-aos="zoom-in">
                <h1 class="fw-bold text-capitalize">
                      Swarna Sutradhar <br> <span class="text-primary">Laravel Developer</span> & Web <br>Application Builder
                </h1>
                <p class="mt-3 text-muted fs-4">Full-Stack Laravel Developer — PHP • Laravel •<br> JavaScript • Vue.js • MySQL</p>
                <button type="button" class="btn btn-primary px-4 me-md-2 py-2 fs-5 fw-medium shadow-sm"><a class="text-decoration-none text-white" href="{{route('portfolio')}}">View Projects</a></button>
                <button type="button" class="btn btn-outline-primary px-4 py-2 fs-5 fw-medium shadow-sm">Download CV</button>
            </div>
        </div>
    </section>
      <!-- ====hero section end=====  -->
@endsection







