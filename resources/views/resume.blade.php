@extends('layouts.app')

@section('title', 'Resume Page')

@section('content')
     <!-- ====resume start====  -->
      <div id="resume" class="my-5">
        <div class="resume-header text-center pt-5">
          <h2 class="fw-bold fs-1">My Learning Journey</h2>
          <p class="text-muted fs-5">Tracking my progress and growth as I build my skills in web development</p>
        </div>
        <div class="row p-5">
          <div class="col-md-6">
            <div class="card p-3 shadow border-0">
              <div class="technical-header">
              <h3 class="fw-bold fs-4 common-title">Technical Skills</h3>
              <p class="fs-5 text-muted">My current skill levels and learning progress</p>
            </div>
            <div class="technical-skill mt-4">
              <div class="d-flex justify-content-between">
                <h6>HTML & CSS</h6>
                 <h6>75%</h6>
              </div>
            <div class="progress" role="progressbar" aria-label="Default striped example" aria-valuenow="10" aria-valuemin="0" aria-valuemax="100">
            <div class="progress-bar progress-bar-striped" style="width: 75%"></div>
            </div>
            <div class="d-flex justify-content-between mt-4">
                <h6>JavaScript</h6>
                 <h6>45%</h6>
              </div>
            <div class="progress" role="progressbar" aria-label="Success striped example" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">
              <div class="progress-bar progress-bar-striped bg-success" style="width: 45%"></div>
            </div>
            <div class="d-flex justify-content-between mt-4">
                <h6>Bootstrap</h6>
                 <h6>80%</h6>
              </div>
            <div class="progress" role="progressbar" aria-label="Info striped example" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">
              <div class="progress-bar progress-bar-striped bg-info" style="width: 80%"></div>
            </div>
            <div class="d-flex justify-content-between mt-4">
                <h6>Tailwind CSS</h6>
                 <h6>70%</h6>
              </div>
            <div class="progress" role="progressbar" aria-label="Warning striped example" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100">
              <div class="progress-bar progress-bar-striped bg-warning" style="width: 70%"></div>
            </div>
            <div class="d-flex justify-content-between mt-4">
                <h6>Php</h6>
                 <h6>50%</h6>
              </div>
            <div class="progress" role="progressbar" aria-label="Danger striped example" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100">
              <div class="progress-bar progress-bar-striped bg-danger" style="width: 50%"></div>
            </div>
            <div class="d-flex justify-content-between mt-4">
                <h6>Laravel (Learning)</h6>
                 <h6>20%</h6>
              </div>
            <div class="progress" role="progressbar" aria-label="Success striped example" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">
              <div class="progress-bar progress-bar-striped bg-success" style="width: 20%"></div>
            </div>
            </div>
            </div>
          </div>
          <div class="col-md-6">
             <div class="card p-3 pb-1 shadow border-0">
              <div class="technical">
              <h3 class="fw-bolder fs-4 common-title">Learning Timeline</h3>
              <p class="fs-5 text-muted">My development journey so far</p>
            </div>
            <div class="learning-main mt-4">
              <div class="mb-4">
                <h5 class="fw-bold mb-1">Started Web Development</h5>
                <p class="text-muted fw-medium mb-0">Began learning HTML & CSS basics</p>
                <p class="text-dark">6 months ago</p>
              </div>
              <div class="mb-4">
                <h5 class="fw-bold mb-1">JavaScript Fundamentals</h5>
                <p class="text-muted fw-medium mb-0">Learned DOM manipulation and basic programming</p>
                <p class="text-dark fw-normal">4 month ago</p> 
              </div>
              <div class="mb-4">
                <h5 class="fw-bold mb-1">CSS Frameworks</h5>
                <p class="text-muted fw-medium mb-0">Explored Bootstrap and Tailwind CSS</p>
                <p class="text-dark fw-normal learning-point fw-semibold">2 months ago</p> 
              </div>
              <div>
                <h5 class="fw-bold mb-1">Backend Development</h5>
                <p class="text-muted fw-medium mb-0">Started learning PHP and Laravel</p>
                <p class="text-dark fw-normal learning-point fw-semibold">Currently</p> 
              </div>
            </div>
            </div>
          </div>
        </div>
      </div>
     <!-- ====resume end====  -->
@endsection