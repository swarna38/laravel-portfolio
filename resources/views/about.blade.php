@extends('layouts.app')

@section('title', 'About Page')

@section('content')
  <!-- ===about section start====  -->
    <div class="container">
      <div class="about-section my-5">
        <div class="row">
        <div class="col-md-6 about-img">
          <img src="{{asset('./assets/img/about.jpg')}}" alt="" class="rounded">
        </div>
        <div class="col-md-6 d-flex align-items-center">
          <div class="about-explain">
              <h2 class="fw-bold fs-1">About Me</h2>
          <p class="text-muted fs-5">
            I'm a passionate fresh learner in web development, currently building my skills in HTML, CSS, JavaScript, Bootstrap, Tailwind CSS, and PHP. I'm also diving into Laravel framework to expand my backend knowledge.
          </p>
          <p class="text-muted fs-5">
            Every day is a new learning opportunity for me. I love experimenting with new technologies, building small projects, and gradually working towards becoming a full-stack developer.
          </p>
          </div>
        </div>
      </div>
      </div>
    </div>
    <!-- ===about section end====  -->
@endsection
