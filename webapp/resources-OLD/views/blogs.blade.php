@extends('layout')
@section('content')

<!-- Breadcrumb Section Start -->
<section class="breadcrumb-section text-white d-flex align-items-center">
  <div class="container text-center">
    <h1 class="display-5 mb-3">Blogs</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb justify-content-center mb-0">
        <li class="breadcrumb-item"><a href="{{url('/')}}" class="text-white-50 text-decoration-none">Home</a></li>
        <li class="breadcrumb-item active text-white" aria-current="page">Blogs</li>
      </ol>
    </nav>
  </div>
</section>
<!-- Breadcrumb Section End -->

<div class="container mt-5">
        {{--<img src="{{ asset('assets/dashboard/images/blogs/' . $blog->featured_image) }}" alt="{{$blog->title}}" class="post-grid-image img-fluid">--}}
      <div class="row g-5">
        <main class="post-grid col-md-9">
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
        </main>
        <aside class="col-md-3">
            <x-blog-sidebar />
        </aside>
      </div>
    </div>


@endsection
