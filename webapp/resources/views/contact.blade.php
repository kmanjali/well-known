@extends('layout')
@section('content')

<!-- Breadcrumb Section Start -->
<section class="breadcrumb-section text-white d-flex align-items-center">
  <div class="container text-center">
    <h1 class="display-5 mb-3">Contact Us</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb justify-content-center mb-0">
        <li class="breadcrumb-item"><a href="{{url('/')}}" class="text-white-50 text-decoration-none">Home</a></li>
        <li class="breadcrumb-item active text-white" aria-current="page">Contact Us</li>
      </ol>
    </nav>
  </div>
</section>
<!-- Breadcrumb Section End -->

<div class="container py-5">
    <div class="row">
        <div class="contact-info col-md-6">
          <h2 class="fs-3 text-uppercase">Contact information</h2>
          <div class="page-content">
            <div class="col-md-6">
              <div class="content-box">
                <h5 class="element-title text-uppercase">Head Office</h5>
                <div class="contact-address">
                  <p>
                    @if(!empty($site->state) || !empty($site->city))
                        {{$site->street_address}}, {{$site->city}}, {{$site->state}}
                    @else

                    @endif
                  </p>
                </div>
                <div class="contact-number">
                  <p>
                    @if(!empty($site->phone))
                        @php
                            $phones = explode(',', $site->phone);
                            $phone_count = 0;
                        @endphp
                        @foreach ($phones as $phone)
                            {{$phone_count > 0?', ':''}}<a href="tel:{{trim($phone)}}" class="item-anchor">{{trim($phone)}}</a>
                            @php
                                $phone_count++;
                            @endphp
                        @endforeach

                    @else

                    @endif
                  </p>
                </div>
                <div class="email-address">
                  <p>
                    @if(!empty($site->email))
                        @php
                            $emails = explode(',', $site->email);
                            $email_count = 0;
                        @endphp
                        @foreach ($emails as $email)
                            {{$email_count > 0?', ':''}}<a href="mailto:{{trim($email)}}" class="item-anchor">{{trim($email)}}</a>
                            @php
                                $email_count++;
                            @endphp
                        @endforeach

                    @else

                    @endif
                  </p>
                </div>
              </div>
            </div>
            <div class="col-md-6">

            </div>
            <div class="col-md-6">
              {{--<div class="content-box">
                <h5 class="element-title text-uppercase">Social info</h5>
                <div class="social-links">
                  <ul class="list-unstyled d-flex flex-wrap gap-3">
                    <li>
                      <a href="#" class="text-secondary">
                        <svg width="24" height="24" viewBox="0 0 24 24"><use xlink:href="#facebook"></use></svg>
                      </a>
                    </li>
                    <li>
                      <a href="#" class="text-secondary">
                        <svg width="24" height="24" viewBox="0 0 24 24"><use xlink:href="#twitter"></use></svg>
                      </a>
                    </li>
                    <li>
                      <a href="#" class="text-secondary">
                        <svg width="24" height="24" viewBox="0 0 24 24"><use xlink:href="#youtube"></use></svg>
                      </a>
                    </li>
                    <li>
                      <a href="#" class="text-secondary">
                        <svg width="24" height="24" viewBox="0 0 24 24"><use xlink:href="#pinterest"></use></svg>
                      </a>
                    </li>
                    <li>
                      <a href="#" class="text-secondary">
                        <svg width="24" height="24" viewBox="0 0 24 24"><use xlink:href="#instagram"></use></svg>
                      </a>
                    </li>
                  </ul>
                </div>
              </div>--}}
            </div>
          </div>
        </div>
        <div class="inquiry-item col-md-6">
          <h2 class="fs-3 text-uppercase">Got any questions?</h2>
          <p>Use the form below to get in touch with us.</p>
          <form id="form" class="form-group flex-wrap">
            <div class="form-input col-lg-12 d-flex mb-3">
              <input type="text" name="email" placeholder="Write Your Name Here" class="form-control ps-3 me-3">
              <input type="text" name="email" placeholder="Write Your Email Here" class="form-control ps-3">
            </div>
            <div class="col-lg-12 mb-3">
              <input type="text" name="email" placeholder="Phone Number" class="form-control ps-3">
            </div>
            <div class="col-lg-12 mb-3">
              <input type="text" name="email" placeholder="Write Your Subject Here" class="form-control ps-3">
            </div>
            <div class="col-lg-12 mb-3">
              <textarea placeholder="Write Your Message Here" class="form-control ps-3" rows="8"></textarea>
            </div>
            <div class="d-grid">
              <button class="btn btn-primary btn-lg text-uppercase btn-rounded-none">Submit</button>
            </div>
          </form>
        </div>
      </div>
</div>
@endsection
