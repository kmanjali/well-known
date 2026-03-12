@extends('layout') @section('content')
<style>
    /* Banner text styling */
.banner-content {
    text-align: center;
}

.banner-content h2.display-1 {
    color: #ffffff;
    font-size: 45px;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
    margin-bottom: 20px;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
    line-height: 1.2;
    text-shadow: 1px 1px 1px #000;
}


.banner-content p {
    color: #D4AF37; /* Golden color */
    font-size: 40px;
    font-weight: 400;
    margin-bottom: 30px;
    letter-spacing: 1px;
    display: block!important;
    text-shadow: 2px 2px 1px #000;
}

.banner-content p.banner_description {
    color: #ffffff;
    font-size: 18px;
}

/* Button styling */
.button--bestia {
    background: #fde557 !important;
    position: relative;
    display: inline-block;
    padding: 20px 35px;
    font-size: 1rem;
    font-weight: 600;
    letter-spacing: 2px;
    text-transform: uppercase;
    text-decoration: none;
    color: #000000;
    z-index: 1;
    overflow: hidden;
    border: none;
    background: transparent;
    cursor: pointer;
    border-radius: 41px;
}
.button--bestia span{
    color: #000000!important;
}

.button--bestia .button__bg {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: #D4AF37; /* Golden color */
    z-index: -1;
    transition: transform 0.3s ease;
}

.button--bestia:hover .button__bg {
    transform: scale(1.05);
}

.button--bestia span {
    position: relative;
    z-index: 2;
}

/* Animation for text */
.txt-fx.slide-up {
    opacity: 0;
    transform: translateY(30px);
    animation: slideUp 1s forwards;
}

@keyframes slideUp {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Responsive adjustments */
@media (max-width: 992px) {
    .banner-content h2.display-1 {
        font-size: 3.5rem;
    }

    .banner-content p {
        font-size: 1.2rem;
    }
}

@media (max-width: 768px) {
    .banner-content h2.display-1 {
        font-size: 2.5rem;
    }

    .banner-content p {
        font-size: 1rem;
    }

    .button--bestia {
        padding: 12px 25px;
        font-size: 0.9rem;
    }
}










.feature-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: 1px solid #999;
}

.feature-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
}

.feature-card:hover .feature-hover-overlay {
    opacity: 1;
}

.feature-icon {
    transition: transform 0.3s ease;
}

.feature-card:hover .feature-icon {
    transform: scale(1.1);
}

.transition-all {
    transition: all 0.3s ease;
}
    </style>
  <section id="billboard" class="home-slider slide-clip slide-in" data-bs-theme="dark">
    <div class="swiper overflow-hidden" style="height: 100vh;">
      <div class="swiper-wrapper">
        @foreach ($banners as $item)
        <div class="swiper-slide jarallax py-5 d-flex align-items-center">
          <img src="{{ asset('webapp/storage/app/public/' . $item->banner) }}" class="jarallax-img" alt="banner">
          <div class="container">
            <div class="row justify-content-center banner-item text-center align-items-center">
              <div class="banner-content col-lg-7 py-md-5">
                <h2 class="display-1 txt-fx slide-up">{{$item->heading}}</h2>
                <p class="subheading txt-fx slide-up" style="animation-delay: 0.3s;">{{$item->sub_heading}}</p>
                <p class="banner_description txt-fx slide-up" style="animation-delay: 0.3s;">{{$item->description}}</p>
                <a href="{{route('products')}}" class="button button--bestia text-uppercase mt-3">
                    Shop Collection
                </a>
            </div>
            </div>
          </div>
        </div>
        @endforeach
      </div>
      <div class="swiper-pagination"></div>
    </div>
    <div class="icon-arrow icon-arrow-left"><svg width="50" height="50" viewBox="0 0 24 24"><use xlink:href="#angle-left"></use></svg></div>
    <div class="icon-arrow icon-arrow-right"><svg width="50" height="50" viewBox="0 0 24 24"><use xlink:href="#angle-right"></use></svg></div>
  </section>

  <section class="features py-5 bg-black">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="display-5 fw-bold text-dark mb-3 text-white">Our Features</h2>
            <p class="lead text-white">Discover what makes us different</p>
        </div>

        <div class="row g-4">
            @foreach ($boxes as $item)
            <div class="col-lg-3 col-md-6" data-aos="fade-in" data-aos-delay="{{ $loop->index * 100 }}">
                <div class="feature-card h-100 p-4 bg-black rounded-3 shadow-sm position-relative overflow-hidden">
                    <div class="feature-icon-wrapper mb-4">
                        <div class="feature-icon bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                            <img src="{{asset('webapp/storage/app/public/' . $item->image)}}" alt="{{$item->title}}" class="img-fluid" style="max-height: 40px;">
                        </div>
                    </div>
                    <h5 class="text-white text-capitalize mb-3 fw-bold">{{$item->title}}</h5>
                    <p class="text-white mb-0">{{$item->description}}</p>
                    <div class="feature-hover-overlay position-absolute top-0 start-0 w-100 h-100 bg-primary bg-opacity-5 opacity-0 transition-all"></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

  <section class="categories bg-black">
    <div class="container-fluid">
      <div class="row">

        @foreach($categories as $item)
        <div class="col-md-4 cat-item position-relative bg-black mb-3">
          <div class="image-holder">
            <a href="{{route('category.product', $item->category_slug)}}"><img src="{{asset('webapp/storage/app/public/' . $item->image)}}" alt="{{$item->category}}" class="product-image img-fluid"></a>
            <div class="category-content position-absolute bottom-0 p-5 text-uppercase">
              <h4 class="section-title text-white">{{$item->category}}</h4>
              <a href="{{route('category.product', $item->category_slug)}}" class="text-white btn-link">Shop it Now</a>
            </div>
          </div>
        </div>
        @endforeach

      </div>
    </div>
  </section>

  {{--<section class="product-grid py-5 bg-white">
    <div class="container">
      <div class="row justify-content-center text-center">
        <div class="col-lg-6 my-5">
          <h3 class="text-primary display-2">Latest Collection</h3>
          <span>Handmade leather bags for any occassion</span>
        </div>
      </div>
      <div class="row">

        <div class="grid p-0 clearfix">

          <!-- Bestsellers -->
          @foreach ($products as $item)
            <div class="col-md-3 py-3 product-item link-effect bestsellers">
                <div class="image-holder position-relative m-3">
                <a href="{{route('product.detail', $item->slug)}}">
                    @php
                        if(!empty($item->photo_path)){
                            $image_path = asset('webapp/storage/app/public/' . $item->photo_path);
                        }else{
                            $image_path = asset('webapp/storage/app/public/' . $item->featured_image);
                        }
                    @endphp
                    <img src="{{$image_path}}" alt="{{$item->name}}" class="product-image img-fluid">
                </a>
                <a href="javascript:void(0);" class="btn-icon btn-wishlist rounded-circle add-to-wishlist" data-id="{{ $item->id }}">
                    <svg width="24" height="24" viewBox="0 0 24 24"><use xlink:href="#heart"></use></svg>
                </a>
                <div class="product-content">
                    <h5 class="text-uppercase fs-5 mt-3">
                    <a href="{{route('product.detail', $item->slug)}}" class="text-dark">{{$item->name}}</a>
                    </h5>
                    <a href="javascript:void(0)" class="text-decoration-none text-dark {{$item->quantity > 0?'add-to-cart-btn':''}}" data-id="{{ $item->id }}" data-after="{{$item->quantity > 0?'Add to cart':'Out of stock'}}"><span>${{$item->price}}</span></a>
                </div>
                </div>
            </div>
          @endforeach

        </div>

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

  {{--
  <section class="blog bg-white text-dark py-5">
    <div class="container">
      <div class="d-flex flex-wrap justify-content-between align-items-center mt-5 mb-3">
        <h4 class="text-uppercase text-dark">Read Blog Posts</h4>
        <a href="blog-classic.html" class="btn-link text-dark">View All</a>
      </div>
      <div class="row">
        @foreach ($blogs as $item)
            <div class="col-md-4">
            <article class="post-item">
                <div class="post-image">
                <a href="{{route('blog.detail', $item->slug)}}">
                    <img src="{{ asset('assets/dashboard/images/blogs/' . $item->featured_image) }}" alt="{{$item->title}}" class="post-grid-image img-fluid">
                </a>
                </div>
                <div class="post-content d-flex flex-wrap gap-2 my-3">
                <div class="post-meta text-uppercase fs-6 text-muted">
                    <span class="post-category">{{$item->category}} /</span>
                    <span class="meta-day"> {{date('M d, Y', strtotime($item->created_at))}}</span>
                </div>
                <h5 class="post-title text-uppercase">
                    <a href="{{route('blog.detail', $item->slug)}}" class="text-dark">{{$item->title}}</a>
                </h5>
                <p>{{ \Illuminate\Support\Str::limit(strip_tags($item->description), 110, '...') }}</p>
                </div>
            </article>
            </div>
        @endforeach
      </div>
    </div>
  </section>

  <section class="newsletter jarallax">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-8 py-5 my-5">
          <div class="subscribe-header text-center pb-3">
            <h3 class="section-title text-uppercase text-white">Sign Up for Our Newsletter</h3>
          </div>
          <form id="form" class="d-flex flex-wrap gap-2">
            <input type="text" name="email" placeholder="Your Email Addresss" class="form-control form-control-lg bg-white rounded-0">
            <button class="btn btn-primary btn-lg text-uppercase w-100">Sign Up</button>
          </form>
        </div>
      </div>
    </div>
    <img src="{{asset('assets')}}/images/bg-newsletter.jpg" alt="newsletter" class="jarallax-img img-fluid" />
  </section>--}}

  {{--<section class="instagram bg-black py-5" data-bs-theme="dark">
    <div class="container-fluid">
      <div class="row g-3">
        <h6 class="element-title text-center">Follow us on Instagram</h6>
        <div class="col-4 col-sm-4 col-md-4">
          <div class="insta-item">
            <a href="https://www.instagram.com/templatesjungle/" target="_blank">
              <img src="{{asset('assets')}}/images/insta-item1.jpg" alt="instagram" class="insta-image img-fluid">
            </a>
          </div>
        </div>
        <div class="col-4 col-sm-4 col-md-4">
          <div class="insta-item">
            <a href="https://www.instagram.com/templatesjungle/" target="_blank">
              <img src="{{asset('assets')}}/images/insta-item2.jpg" alt="instagram" class="insta-image img-fluid">
            </a>
          </div>
        </div>
        <div class="col-4 col-sm-4 col-md-4">
          <div class="insta-item">
            <a href="https://www.instagram.com/templatesjungle/" target="_blank">
              <img src="{{asset('assets')}}/images/insta-item3.jpg" alt="instagram" class="insta-image img-fluid">
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>--}}


<div class="modal fade" id="sellModal" tabindex="-1" aria-labelledby="sellModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="w-100">
        <img src="{{asset('assets/images/modal.jpg')}}" alt="Sell your product" class="img-fluid w-100" style="object-fit: cover; height: 200px;">
      </div>
      <div class="modal-header border-0 position-absolute top-0 end-0">
        <button type="button" class="btn-close bg-white rounded-circle p-2 opacity-75" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body text-center p-4 pt-3">
        <h3 class="modal-title mb-3" id="sellModalLabel" style="color: #785c4a;">Ready to Sell Your Product?</h3>
        <p class="mb-4">Join thousands of sellers making money on our platform. It's quick and easy to get started!</p>
        <a href="{{route('products.create')}}" class="btn btn-lg text-white mb-3" style="background-color: #785c4a;">Start Selling Now</a>
        <p class="small text-muted">No listing fees - Keep more of your profits</p>
      </div>
      <div class="modal-footer justify-content-center border-0">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Maybe Later</button>
      </div>
    </div>
  </div>
</div>

<div id="saconde-popup-overlay" class="saconde-overlay" hidden>
  <div class="saconde-modal" role="dialog" aria-modal="true" aria-labelledby="saconde-modal-title" aria-describedby="saconde-modal-desc">
    <button class="saconde-close" aria-label="Close popup" data-saconde-close>&times;</button>

    <div class="saconde-kicker">
      <span class="saconde-icon crown" aria-hidden="true"></span>
      SACONDE PRIVATE EXCHANGE
    </div>

    <h2 id="saconde-modal-title" class="saconde-title text-white">Instant <span>Cash Offer</span></h2>

    <p id="saconde-modal-desc" class="saconde-subcopy">
      Sell handbags, fine jewelry, watches, and accessories through a private, concierge experience crafted for collectors.
    </p>

    <div class="saconde-grid">
      <div class="saconde-card">
        <span class="saconde-icon badge" aria-hidden="true"></span>
        <div class="saconde-card-title">Complimentary<br/>valuation</div>
        <div class="saconde-card-sub">No listing fees—<wbr>keep more</div>
      </div>

      <div class="saconde-card">
        <span class="saconde-icon clock" aria-hidden="true"></span>
        <div class="saconde-card-title">Same-day<br/>decision</div>
        <div class="saconde-card-sub">Swift, private review</div>
      </div>

      <div class="saconde-card">
        <span class="saconde-icon trophy" aria-hidden="true"></span>
        <div class="saconde-card-title">Industry-leading<br/>payouts</div>
        <div class="saconde-card-sub">Transparent, top-tier offers</div>
      </div>

      <div class="saconde-card">
        <span class="saconde-icon shield" aria-hidden="true"></span>
        <div class="saconde-card-title">White-glove<br/>handling</div>
        <div class="saconde-card-sub">Safe shipping & authentication</div>
      </div>
    </div>

    <div class="saconde-cta">
      <a href="{{route('login')}}" class="saconde-button" data-saconde-primary>Get My Instant Offer</a>
      <a href="{{route('login')}}" class="saconde-link">How it works</a>
    </div>
  </div>
</div>
<style>
  :root {
    --s-bg: radial-gradient(1200px 600px at 70% 0%, #243042 0%, #12161c 55%, #0b0e12 100%);
    --s-panel: rgba(15, 18, 24, 0.75);
    --s-stroke: rgba(255, 255, 255, 0.08);
    --s-text: #eaeef5;
    --s-text-dim: #9aa3b2;
    --s-gold: #f0c75e;  /* CTA */
    --s-gold-ink: #1b1406;
    --s-gold-glow: rgba(240,199,94,.25);
    --s-focus: #a8d1ff;
    --s-shadow: 0 12px 40px rgba(0,0,0,.45), inset 0 1px 0 rgba(255,255,255,.04);
    --radius-xl: 18px;
    --radius-md: 14px;
  }

  .saconde-overlay[hidden] { display: none; }
  .saconde-overlay {
    position: fixed; inset: 0; z-index: 9999;
    display: grid; place-items: center;
    background: rgba(2, 6, 12, .55);
    backdrop-filter: blur(6px);
    padding: 24px;
  }

  .saconde-modal {
    width: min(880px, 96vw);
    background: var(--s-panel);
    border: 1px solid var(--s-stroke);
    border-radius: var(--radius-xl);
    box-shadow: var(--s-shadow);
    color: var(--s-text);
    position: relative;
    overflow: hidden;
  }

  .saconde-modal::before{
    content:"";
    position:absolute; inset:0;
    background: var(--s-bg);
    opacity:.95;
    pointer-events:none;
  }

  .saconde-modal > * { position: relative; }

  .saconde-close{
    position:absolute; top:14px; right:14px;
    width:40px; height:40px; border-radius:10px;
    border:1px solid var(--s-stroke);
    background: rgba(255,255,255,.02);
    color: var(--s-text);
    font-size: 24px; line-height: 1;
    cursor:pointer;
  }
  .saconde-close:hover{ background: rgba(255,255,255,.06); }
  .saconde-close:focus{ outline: 2px solid var(--s-focus); outline-offset: 2px; }

  .saconde-kicker{
    display:inline-flex; align-items:center; gap:10px;
    margin: 28px 28px 2px;
    font-size: 12px; letter-spacing: .18em;
    color: var(--s-text-dim);
  }

  .saconde-title{
    margin: 4px 28px 10px;
    font-size: clamp(28px, 4.2vw, 44px);
    line-height: 1.04; font-weight: 700;
    letter-spacing: .01em;
  }
  .saconde-title span { color: var(--s-gold); }

  .saconde-subcopy{
    margin: 0 28px;
    color: var(--s-text-dim);
    font-size: clamp(14px, 1.6vw, 16px);
    max-width: 58ch;
  }

  .saconde-grid{
    display:grid;
    grid-template-columns: repeat(2, minmax(0,1fr));
    gap: 14px;
    padding: 22px 28px 8px;
  }
  @media (min-width: 860px){
    .saconde-grid{ grid-template-columns: repeat(4, minmax(0,1fr)); }
  }

  .saconde-card{
    border:1px solid var(--s-stroke);
    background: rgba(255,255,255,.02);
    border-radius: var(--radius-md);
    padding: 18px 16px 16px;
    min-height: 112px;
  }
  .saconde-card-title{
    font-weight: 700;
    margin-top: 10px;
    line-height: 1.25;
  }
  .saconde-card-sub{
    margin-top: 6px;
    font-size: 13px;
    color: var(--s-text-dim);
  }

  .saconde-cta{
    display:flex; align-items:center; gap: 18px;
    padding: 16px 28px 28px;
  }
  .saconde-button{
    display:inline-flex; align-items:center; justify-content:center;
    padding: 14px 22px;
    border-radius: 999px;
    background: var(--s-gold);
    color: var(--s-gold-ink);
    font-weight: 700; text-decoration: none;
    box-shadow: 0 0 0 6px var(--s-gold-glow);
  }
  .saconde-button:hover{ filter: brightness(1.02); transform: translateY(-.5px); }
  .saconde-button:focus{ outline: 2px solid var(--s-focus); outline-offset: 2px; }

  .saconde-link{
    color: var(--s-text);
    text-decoration: none;
    opacity: .9;
  }
  .saconde-link:hover{ text-decoration: underline; }

  /* Inline “icon” styles (SVG as background) */
  .saconde-icon{
    width: 22px; height: 22px; display:inline-block;
    filter: drop-shadow(0 1px 0 rgba(0,0,0,.35));
  }
  .saconde-card .saconde-icon{ width: 24px; height: 24px; }

  .saconde-icon.crown { background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" fill="%23f0c75e" viewBox="0 0 24 24"><path d="M3 7l4 4 5-7 5 7 4-4v11H3V7zm2 9h14v-6l-2 2-4-6-4 6-2-2v6z"/></svg>') center/contain no-repeat; }
  .saconde-icon.clock { background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" fill="%23f0c75e" viewBox="0 0 24 24"><path d="M12 1.75a10.25 10.25 0 1 0 0 20.5 10.25 10.25 0 0 0 0-20.5zm.75 5.5h-1.5v6l5 3 .75-1.23-4.25-2.52V7.25z"/></svg>') center/contain no-repeat; }
  .saconde-icon.shield { background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" fill="%23f0c75e" viewBox="0 0 24 24"><path d="M12 2l7 3v6c0 5-3.5 9.5-7 11-3.5-1.5-7-6-7-11V5l7-3z"/></svg>') center/contain no-repeat; }
  .saconde-icon.trophy { background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" fill="%23f0c75e" viewBox="0 0 24 24"><path d="M18 4h2a2 2 0 0 1 2 2v1a5 5 0 0 1-5 5h-.27A6 6 0 0 1 13 14.92V17h3v2H8v-2h3v-2.08A6 6 0 0 1 7.27 12H7a5 5 0 0 1-5-5V6a2 2 0 0 1 2-2h2V2h12v2zM4 7a3 3 0 0 0 3 3h.27A6.01 6.01 0 0 1 7 8V4H4v3zm16 0V4h-3v4a6 6 0 0 1-.27 2H17a3 3 0 0 0 3-3z"/></svg>') center/contain no-repeat; }
  .saconde-icon.badge { background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" fill="%23f0c75e" viewBox="0 0 24 24"><path d="M12 2l2.39 4.85L20 7.76l-3.5 3.6.83 5.12L12 14.89l-5.33 1.59.83-5.12L4 7.76l5.61-.91L12 2z"/></svg>') center/contain no-repeat; }
</style>

<script>
  (function(){
    const overlay = document.getElementById('saconde-popup-overlay');
    const closeBtns = overlay.querySelectorAll('[data-saconde-close]');
    const focusableSelectors = 'a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])';
    let lastFocused;

    setTimeout(function() {
        openSacondePopup()
    }, 5000);

    function openSacondePopup() {
      lastFocused = document.activeElement;
      overlay.hidden = false;
      document.body.style.overflow = 'hidden';
      const first = overlay.querySelector(focusableSelectors);
      if (first) first.focus();
      // optional: only show once per day
      try { localStorage.setItem('saconde_popup_last', Date.now().toString()); } catch(e){}
    }

    function closeSacondePopup() {
      overlay.hidden = true;
      document.body.style.overflow = '';
      if (lastFocused) lastFocused.focus();
    }

    // Close actions
    closeBtns.forEach(btn => btn.addEventListener('click', closeSacondePopup));
    overlay.addEventListener('click', (e) => { if (e.target === overlay) closeSacondePopup(); });
    window.addEventListener('keydown', (e) => {
      if (!overlay.hidden && e.key === 'Escape') closeSacondePopup();
      // basic focus trap
      if (!overlay.hidden && e.key === 'Tab') {
        const nodes = overlay.querySelectorAll(focusableSelectors);
        if (!nodes.length) return;
        const first = nodes[0], last = nodes[nodes.length - 1];
        if (e.shiftKey && document.activeElement === first) { last.focus(); e.preventDefault(); }
        if (!e.shiftKey && document.activeElement === last) { first.focus(); e.preventDefault(); }
      }
    });

    // Auto-open logic: open if not shown in the last 24h
    function shouldOpen() {
      try{
        const last = parseInt(localStorage.getItem('saconde_popup_last') || '0', 10);
        return (Date.now() - last) > 24*60*60*1000;
      }catch(e){ return true; }
    }
    // Trigger on load (customize as needed)
    window.addEventListener('load', () => {
      if (shouldOpen()) setTimeout(openSacondePopup, 800); // slight delay for polish
    });

    // Expose manual open in case you want to trigger from a button
    window.openSacondePopup = openSacondePopup;
    window.closeSacondePopup = closeSacondePopup;
  })();
</script>
<script>
/*$(document).ready(function() {
  // Show modal after 5 seconds
  var sellModal = new bootstrap.Modal(document.getElementById('sellModal'));

  setTimeout(function() {
    sellModal.show();
  }, 5000);

  // Optional: Store in localStorage if user doesn't want to see again
  $('#sellModal .btn-outline-secondary').click(function() {
    localStorage.setItem('dontShowSellModal', 'true');
  });

  // Check if user previously dismissed
  if(localStorage.getItem('dontShowSellModal') === 'true') {
    // Don't show the modal
  } else {
    setTimeout(function() {
      sellModal.show();
    }, 5000);
  }
});*/
</script>

@endsection
