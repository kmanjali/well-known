@extends('layout')
@section('content')

<!-- Breadcrumb Section Start -->
<section class="breadcrumb-section text-white d-flex align-items-center">
  <div class="container text-center">
    <h1 class="display-5 mb-3">About Us</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb justify-content-center mb-0">
        <li class="breadcrumb-item"><a href="{{url('/')}}" class="text-white-50 text-decoration-none">Home</a></li>
        <li class="breadcrumb-item active text-white" aria-current="page">About Us</li>
      </ol>
    </nav>
  </div>
</section>
<!-- Breadcrumb Section End -->

<div class="container py-5">
<div class="container">
      <div class="row">
        <div class="col-md-3 text-center aos-init aos-animate" data-aos="fade-in" data-aos-delay="0">
          <div class="py-5">
            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="7" width="44" height="30" rx="4" ry="4"></rect>
                <circle cx="24" cy="22" r="6"></circle>
                <path d="M2 12h4m36 0h4M2 32h4m36 0h4"></path>
            </svg>

            <h4 class="element-title text-capitalize my-3">Instant Cash Offers</h4>
            <p>On-the-spot valuations with industry-leading payouts - faster, easier, and more rewarding than consignment.</p>
          </div>
        </div>
        <div class="col-md-3 text-center aos-init aos-animate" data-aos="fade-in" data-aos-delay="300">
          <div class="py-5">
            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M6 20h36l-3 18H9L6 20z"></path>
                <path d="M16 20v-3a8 8 0 0 1 16 0v3"></path>
                <path d="M24 26v4"></path>
            </svg>

            <h4 class="element-title text-capitalize my-3">Authenticated Luxury</h4>
            <p>Every handbag, watch, and piece of fine jewelry is verified by our experts so you can buy and sell wit total confidence.</p>
          </div>
        </div>
        <div class="col-md-3 text-center aos-init aos-animate" data-aos="fade-in" data-aos-delay="600">
          <div class="py-5">
            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <rect x="4" y="14" width="40" height="28" rx="2" ry="2"></rect>
                <path d="M4 22h40M24 14v28M16 10a4 4 0 1 1 8 0v4M24 10a4 4 0 1 1 8 0v4"></path>
            </svg>

            <h4 class="element-title text-capitalize my-3">Curated Experience</h4>
            <p>From Hermès and Chanel to Rolex and Van Cleef & Arpels, we showcase only the most iconic and tir pieces.</p>
          </div>
        </div>
        <div class="col-md-3 text-center aos-init aos-animate" data-aos="fade-in" data-aos-delay="900">
          <div class="py-5">
            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 30v-8a4 4 0 0 1 8 0v4"></path>
                <path d="M20 26v-6a4 4 0 0 1 8 0v6"></path>
                <path d="M28 28v-4a4 4 0 0 1 8 0v4"></path>
                <path d="M8 30c0 6 4 10 10 10h12c4 0 8-3 8-7v-3"></path>
            </svg>

            <h4 class="element-title text-capitalize my-3">White-Glove Service</h4>
            <p>Boutique-level care with secure shipping, premium packaging, and personalized consultations.</p>
          </div>
        </div>
      </div>
    </div>
</div>

<section id="about-us">
    <div class="vertical-element">
      <div class="container">
        <div class="row d-flex align-items-center">
          <div class="col-md-6">
            <div class="image-holder">
              <img src="{{asset('assets/images/about-1.jpeg')}}" alt="about-us" class="img-fluid">
            </div>
          </div>
          <div class="col-md-6">
            <div class="section-element p-5">
              <h2 class="element-title text-uppercase">The beginning of our journey</h2>
              <p>Saconde was founded with a clear vision: to bring trust, transparency, and speed to the luxury resale market. What started as a passion for rare designer handbags in New York has grown into a global platform serving sellers and collectors who demand both authenticity and discretion.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="vertical-element py-5">
      <div class="container">
        <div class="row d-flex align-items-center justify-content-between">
          <div class="col-md-6">
            <div class="section-element p-5">
              <h2 class="element-title text-uppercase">Who are we?</h2>
              <p>We are enthusiasts, curators, and advocates for craftsmanship. Our team combines expertise in luxury fashion, fine jewelry, and watches to deliver a marketplace that is as reliable as it is refined. Every item is inspected, every payout is clear, and every client receives the same boutique-level attention.</p>
            </div>
          </div>
          <div class="col-md-6">
            <div class="image-holder text-right">
              <img src="{{asset('assets/images/about-2.jpeg')}}" alt="about-us" class="img-fluid">
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="vertical-element">
      <div class="container">
        <div class="row d-flex align-items-center">
          <div class="col-md-6">
            <div class="image-holder">
              <img src="{{asset('assets/images/about-3.jpeg')}}" alt="about-us" class="img-fluid">
            </div>
          </div>
          <div class="col-md-6">
            <div class="section-element p-5">
              <h2 class="element-title text-uppercase">Our Promise</h2>
              <p>At Saconde, we don’t believe luxury should be complicated. Whether you’re selling a beloved Hermès Birkin or discovering your next statement piece, we make the process seamless, secure, and rewarding. We stand for authenticity, discretion, and service that goes beyond the transaction.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{--<section class="video py-5">
    <div class="video-content open-up aos-init aos-animate" data-aos="zoom-out">
      <div class="video-bg">
        <img src="{{asset('assets')}}/images/banner-large-image.jpg" alt="video" class="video-image img-fluid">
      </div>
      <div class="video-player">
            <a class="youtube cboxElement" href="https://www.youtube.com/embed/pjtsGzQjFM4">
              <svg width="24" height="24" viewBox="0 0 24 24"><use xlink:href="#play"></use></svg>
              <img src="{{asset('assets')}}/images/text-pattern.png" alt="pattern" class="text-rotate">
            </a>
          </div>
    </div>
  </section>--}}

  <section class="testimonials bg-black text-white py-5">
    <div class="section-header text-center">
      <h3 class="section-title">Reviews</h3>
    </div>
    <div class="swiper testimonial-swiper overflow-hidden">
      <div class="swiper-wrapper d-flex">
        <div class="swiper-slide">
          <div class="testimonial-item text-center">
            <blockquote>
              <p>“So easy—I sent photos, got an offer, and was paid the same day.”</p>
              <div class="review-title text-uppercase">Marisol – Scottsdale, AZ</div>
            </blockquote>
          </div>
        </div>
        <div class="swiper-slide">
          <div class="testimonial-item text-center">
            <blockquote>
              <p>“They gave me the best price for my Kelly, no hassle at all.</p>
              <div class="review-title text-uppercase">Terrence – Charlotte, NC</div>
            </blockquote>
          </div>
        </div>
        <div class="swiper-slide">
          <div class="testimonial-item text-center">
            <blockquote>
              <p>“Sold my Chanel Classic Flap in a day. Best price I’ve seen.”</p>
              <div class="review-title text-uppercase">Anika – Austin, TX</div>
            </blockquote>
          </div>
        </div>
        <div class="swiper-slide">
          <div class="testimonial-item text-center">
            <blockquote>
              <p>“So easy—I sent photos, got an offer, and was paid the same day.”</p>
              <div class="review-title text-uppercase">Marisol – Scottsdale, AZ</div>
            </blockquote>
          </div>
        </div>
      </div>
      <div class="swiper-pagination"></div>
    </div>
  </section>


  {{--<section class="logo-bar py-5">
    <div class="container">
      <div class="row">
        <div class="logo-content d-flex flex-wrap justify-content-between">
          <img src="{{asset('assets')}}/images/logo1.png" alt="logo" class="logo-image img-fluid">
          <img src="{{asset('assets')}}/images/logo2.png" alt="logo" class="logo-image img-fluid">
          <img src="{{asset('assets')}}/images/logo3.png" alt="logo" class="logo-image img-fluid">
          <img src="{{asset('assets')}}/images/logo4.png" alt="logo" class="logo-image img-fluid">
          <img src="{{asset('assets')}}/images/logo5.png" alt="logo" class="logo-image img-fluid">
        </div>
      </div>
    </div>
  </section>--}}

@endsection
