@extends('layout')
@section('content')

<!-- Breadcrumb Section Start -->


<section class="hero-section breadcrumb-section jarallax mt-5 pt-5 mb-4">

    <div class="py-5">
      <div class="container">
        <div class="row">
          <div class="d-flex flex-wrap my-5 text-white">
            <div class="post-meta text-uppercase mb-3">
              <span class="post-category">{{$blog->category}}</span> / <span class="meta-date">{{date('M d, Y', strtotime($blog->created_at))}}</span>
            </div>
            <h1 class="page-title text-uppercase m-0">{{$blog->title}}</h1>
          </div>
        </div>
      </div>
    </div>
  <div style="position: absolute; top: 0px; left: 0px; width: 100%; height: 100%; overflow: hidden; z-index: -100; clip-path: polygon(0px 0px, 100% 0px, 100% 100%, 0px 100%);" id="jarallax-container-0"><img src="images/banner-large-image1.jpg" class="jarallax-img" style="object-fit: cover; object-position: 50% 50%; max-width: none; position: fixed; top: 0px; left: 0px; width: 1920px; height: 533.283px; overflow: hidden; pointer-events: none; transform-style: preserve-3d; backface-visibility: hidden; will-change: transform, opacity; margin-top: 37.3583px; transform: translate3d(0px, -13.3583px, 0px);"></div>
</section>

<!-- Breadcrumb Section End -->

<div class="container">
        {{--<img src="{{ asset('assets/dashboard/images/blogs/' . $blog->featured_image) }}" alt="{{$blog->title}}" class="post-grid-image img-fluid">--}}
      <div class="row g-5">
        <main class="post-grid col-md-9">
          <div class="row">
            <article class="post-item">
              <div class="post-content py-5">
                <div class="post-description">
                  {!! $blog->description !!}
                </div>
              </div>
            </article>

          </div>
        </main>
        <aside class="col-md-3">
            <x-blog-sidebar />
        </aside>
      </div>
    </div>


@endsection
