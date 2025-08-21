@extends('layouts.app')

@section('title', 'Contact Page')


@section('content')
    <!-- =====contact start ====   -->
     <div id="contact my-5">
      <div class="resume-header text-center pt-5">
          <h2 class="fw-bold fs-1">Get In Touch</h2>
          <p class="text-muted fs-5">Ready to start your next project? Let's discuss how we can work together!</p>
      </div>
      <div class="contact-main">
        <div class="row p-5">
          <div class="col-md-6">
            <div class="card border-0 shadow p-4">
              <h4>Contact Information</h4>
              <p class="text-muted mb-5">Ready to start your next project? Let's discuss how we can work together!</p>
              <div class="contact-link d-flex">
                <i class="far fa-envelope me-4 rounded-2 px-4 py-3 fs-3 bg-secondary-subtle"></i>
                <div>
                  <h5>Email</h5>
                  <p><a class="text-decoration-none" href="">swarnasd38@gmail.com</a></p>
                </div>
              </div>
              <div class="contact-link d-flex my-5">
                <i class="fas fa-phone me-4 rounded-2 px-4 py-3 fs-3 bg-secondary-subtle"></i>
                <div>
                  <h5>Phone</h5>
                  <p>01826754221</p>
                </div>
              </div>
              <div class="contact-link d-flex mb-2">
                <i class="far fa-map me-4 rounded-2 px-4 py-3 fs-3 bg-secondary-subtle"></i>
                <div>
                  <h5>Location</h5>
                  <p>Dhaka, Bangladesh</p>
                </div>
              </div>
            </div>
            
          </div>
          <div class="col-md-6">
            <div class="card border-0 shadow p-4">
              <div class="mb-3">
                <label for="exampleFormControlInput2" class="form-label">Name</label>
                <input type="text" class="form-control" id="exampleFormControlInput2" placeholder="Enter Your Name">
              </div>
              <div class="mb-3">
                <label for="exampleFormControlInput1" class="form-label">Email address</label>
                <input type="email" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com">
              </div>
              <div class="mb-3">
                <label for="exampleFormControlInput2" class="form-label">Subject</label>
                <input type="text" class="form-control" id="exampleFormControlInput2" placeholder="Enter Your Subject">
              </div>
              <div class="mb-3">
                <label for="exampleFormControlTextarea1" class="form-label">Example textarea</label>
                <textarea class="form-control" id="exampleFormControlTextarea1" rows="3"></textarea>
              </div>
              <button type="submit" class="btn btn-primary">Submit</button>
            </div>
          </div>
        </div>
      </div>
     </div>
    <!-- =====contact end ====   -->
@endsection