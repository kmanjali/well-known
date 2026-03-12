@extends('layout')
@section('content')
<style>
    h2{
        font-size: 30px;
    }
    h3{
        font-size: 22px;
    }
</style>
<!-- Breadcrumb Section Start -->
<section class="breadcrumb-section text-white d-flex align-items-center">
  <div class="container text-center">
    <h1 class="display-5 mb-3">{{$page->title}}</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb justify-content-center mb-0">
        <li class="breadcrumb-item"><a href="{{url('/')}}" class="text-white-50 text-decoration-none">Home</a></li>
        <li class="breadcrumb-item active text-white" aria-current="page">{{$page->title}}</li>
      </ol>
    </nav>
  </div>
</section>
<!-- Breadcrumb Section End -->

<div class="container py-5">
    {!! $page->description !!}
</div>

@endsection
