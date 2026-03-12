<!DOCTYPE html>
<html lang="en">


<!-- Shop/index-13.html  22 Nov 2019 09:59:06 GMT -->
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Laboratory Products</title>
    <meta name="keywords" content="HTML5 Template">
    <meta name="description" content="Laboratory Products">
    <meta name="author" content="p-themes">
    <!-- Favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{asset('assets')}}/images/icons/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="{{asset('assets')}}/images/icons/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="{{asset('assets')}}/images/icons/favicon-16x16.png">
    <link rel="manifest" href="{{asset('assets')}}/images/icons/site.html">
    <link rel="mask-icon" href="{{asset('assets')}}/images/icons/safari-pinned-tab.svg" color="#666666">
    <link rel="shortcut icon" href="{{asset('assets')}}/images/icons/favicon.ico">
    <meta name="apple-mobile-web-app-title" content="Shop">
    <meta name="application-name" content="Shop">
    <meta name="msapplication-TileColor" content="#cc9966">
    <meta name="msapplication-config" content="assets/images/icons/browserconfig.xml">
    <meta name="theme-color" content="#ffffff">
    <link rel="stylesheet" href="{{asset('assets')}}/vendor/line-awesome/line-awesome/line-awesome/css/line-awesome.min.css">
    <!-- Plugins CSS File -->
    <link rel="stylesheet" href="{{asset('assets')}}/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{asset('assets')}}/css/plugins/owl-carousel/owl.carousel.css">
    <link rel="stylesheet" href="{{asset('assets')}}/css/plugins/magnific-popup/magnific-popup.css">
    <link rel="stylesheet" href="{{asset('assets')}}/css/plugins/jquery.countdown.css">
    <!-- Main CSS File -->
    <link rel="stylesheet" href="{{asset('assets')}}/css/style.css">
    <link rel="stylesheet" href="{{asset('assets')}}/css/skins/skin-demo-13.css">
    <link rel="stylesheet" href="{{asset('assets')}}/css/demos/demo-13.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="{{asset('assets')}}/js/jquery.min.js"></script>
</head>

<body>
    <div id="overlay">
        <div class="cv-spinner">
          <span class="spinner"></span>
        </div>
      </div>
    <div class="page-wrapper">
        <header class="header header-10 header-intro-clearance">
            <div class="header-top">
                <div class="container">
                    <div class="header-left">
                        @php
                            $phone = explode(',', $siteinfo->phone)
                        @endphp
                        <a href="tel:#"><i class="icon-phone"></i>Call: &nbsp;
                            @if(!empty($siteinfo->phone))
                                @for($i=0; $i<count($phone); $i++)
                                @if($i > 0),&nbsp; @endif<a href="tel:{{preg_replace('/[^A-Za-z0-9\-]/', '', str_replace('-', '', filter_var(trim($phone[$i]), FILTER_SANITIZE_NUMBER_INT)))}}">{{trim($phone[$i])}}</a>
                                @endfor
                            @else 222-333-4444 @endif</a>
                    </div><!-- End .header-left -->

                    <div class="header-right">

                        <ul class="top-menu">
                            <li>
                                
                                <!--<ul>
                                    <li class="login">
                                        @if(request()->session()->has('user_id'))
                                            <div class="dropdown">
                                                <button class="btn btn-default dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Hi, {{session('name')}}
                                                </button>
                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                  <a class="dropdown-item" href="{{url('order_history')}}">Order History</a>
                                                  <a class="dropdown-item" href="{{url('logout')}}">Logout</a>
                                                </div>
                                              </div>
                                        @else
                                            <a href="#"  data-toggle="modal" data-target="#registration">Sign in / Sign up</a>
                                        @endif
                                    </li>
                                </ul>-->
                            </li>
                        </ul><!-- End .top-menu -->
                    </div><!-- End .header-right -->
                </div><!-- End .container -->
            </div><!-- End .header-top -->

            <div class="header-middle">
                <div class="container">
                    <div class="header-left">
                        <button class="mobile-menu-toggler">
                            <span class="sr-only">Toggle mobile menu</span>
                            <i class="icon-bars"></i>
                        </button>
                        <a href="{{url('/')}}" class="logo">
                            <img src="{{asset('assets')}}/dashboard/images/banner/{{$siteinfo->logo}}" alt="Shop Logo" width="105" height="25">
                        </a>
                    </div><!-- End .header-left -->

                    <div class="header-center">
                        <div class="header-search header-search-extended header-search-visible header-search-no-radius d-none d-lg-block">
                            <a href="#" class="search-toggle" role="button"><i class="icon-search"></i></a>
                            <form action="{{url('search')}}" method="get">
                                <div class="header-search-wrapper search-wrapper-wide">
                                   <!-- <div class="select-custom">
                                        <select id="cat" name="cat">
                                            <option value="">All Departments</option>
                                            <option value="1">Fashion</option>
                                            <option value="2">- Women</option>
                                            <option value="3">- Men</option>
                                            <option value="4">- Jewellery</option>
                                            <option value="5">- Kids Fashion</option>
                                            <option value="6">Electronics</option>
                                            <option value="7">- Smart TVs</option>
                                            <option value="8">- Cameras</option>
                                            <option value="9">- Games</option>
                                            <option value="10">Home &amp; Garden</option>
                                            <option value="11">Motors</option>
                                            <option value="12">- Cars and Trucks</option>
                                            <option value="15">- Boats</option>
                                            <option value="16">- Auto Tools &amp; Supplies</option>
                                        </select>
                                    </div> End .select-custom -->
                                    <label for="q" class="sr-only">Search</label>
                                    <input type="search" class="form-control" name="keyword" id="search-box" placeholder="Search product ..." autocomplete="off" required>
                                    <button class="btn btn-primary" type="submit"><i class="icon-search"></i></button>
                                </div><!-- End .header-search-wrapper -->
                                <div class="search-result"></div>
                            </form>
                        </div><!-- End .header-search -->
                    </div>

                    <div class="header-right">
                        <div class="header-dropdown-link">
                            {{--<div class="dropdown compare-dropdown">
                                <a href="#" class="dropdown-toggle" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-display="static" title="Compare Products" aria-label="Compare Products">
                                    <i class="icon-random"></i>
                                    <span class="compare-txt">Compare</span>
                                </a>

                                <div class="dropdown-menu dropdown-menu-right">
                                    <ul class="compare-products">
                                        <li class="compare-product">
                                            <a href="#" class="btn-remove" title="Remove Product"><i class="icon-close"></i></a>
                                            <h4 class="compare-product-title"><a href="product.html">Blue Night Dress</a></h4>
                                        </li>
                                        <li class="compare-product">
                                            <a href="#" class="btn-remove" title="Remove Product"><i class="icon-close"></i></a>
                                            <h4 class="compare-product-title"><a href="product.html">White Long Skirt</a></h4>
                                        </li>
                                    </ul>

                                    <div class="compare-actions">
                                        <a href="#" class="action-link">Clear All</a>
                                        <a href="#" class="btn btn-outline-primary-2"><span>Compare</span><i class="icon-long-arrow-right"></i></a>
                                    </div>
                                </div><!-- End .dropdown-menu -->
                            </div><!-- End .compare-dropdown -->--}}
                        </div>
                    </div><!-- End .header-right -->
                </div><!-- End .container -->
            </div><!-- End .header-middle -->

            <div class="header-bottom sticky-header">
                <div class="container">
                    <div class="header-left">
                        <div class="dropdown category-dropdown show is-on" data-visible="true">
                            <a href="#" class="dropdown-toggle" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="@if(request()->is('/')) true @else false @endif" data-display="static" title="Browse Categories">
                                Browse Categories
                            </a>
                            @php
                                $categories = DB::table('categories')->get();
                            @endphp
                            <div class="dropdown-menu @if(request()->is('/')) show @endif">
                                <nav class="side-nav">
                                    <ul class="menu-vertical sf-arrows">
                                        @php
                                            $count = 0;
                                        @endphp
                                        @foreach($categories as $category)
                                           @if($count ==  11)
                                            @break;
                                           @endif
                                            @if(empty($category->parent_category))
                                                @php
                                                    $parent = false;
                                                    $count++;
                                                @endphp
                                                @foreach($categories as $check)
                                                    @if($category->id == $check->parent_category)

                                                        @php
                                                            $parent = true;
                                                            break;
                                                        @endphp
                                                    @endif
                                                @endforeach

                                            <li class="megamenu-container">
                                                <a class="@if($parent)sf-with-ul @endif" href="{{url('category/'.$category->category_slug)}}">{{$category->category}}</a>

                                                @if($parent)
                                                    <div class="megamenu">
                                                        <div class="row no-gutters">
                                                            <div class="col-md-12">
                                                                <div class="menu-col">
                                                                    <ul>
                                                                        @foreach($categories as $check)
                                                                            @if($category->id == $check->parent_category)
                                                                                <li><a href="{{url('sub-category/'.$check->category_slug)}}">{{$check->category}}</a></li>
                                                                            @endif
                                                                        @endforeach
                                                                    </ul>
                                                                </div><!-- End .menu-col -->
                                                            </div><!-- End .col-md-8 -->
                                                        </div><!-- End .row -->
                                                    </div><!-- End .megamenu -->
                                                @endif

                                            </li>
                                            @endif

                                        @endforeach
                                    </ul><!-- End .menu-vertical -->
                                </nav><!-- End .side-nav -->
                            </div><!-- End .dropdown-menu -->
                        </div><!-- End .category-dropdown -->
                    </div><!-- End .col-lg-3 -->
                    <div class="header-center">
                        <nav class="main-nav">
                            <ul class="menu sf-arrows">
                                <li class="{{request()->is('/')? 'active' : ''}}">
                                    <a href="{{url('/')}}" class="">Home</a>
                                </li>
                                <li class="{{request()->is('about-us')? 'active' : ''}}">
                                    <a href="{{url('about-us')}}">About Us</a>
                                </li>
                                <li class="{{request()->is('products')? 'active' : ''}}">
                                    <a href="{{url('products')}}">Products</a>
                                </li>
                                <li>
                                    <a href="{{url('blogs')}}">Blog</a>
                                </li>
                                <li>
                                    <a href="{{url('contact')}}">Contact Us</a>
                                </li>
                            </ul><!-- End .menu -->
                        </nav><!-- End .main-nav -->
                    </div><!-- End .col-lg-9 -->
                    <div class="header-right">
                        <i class="la la-lightbulb-o"></i><p>High build quality products</span></p>
                    </div>
                </div><!-- End .container -->
            </div><!-- End .header-bottom -->
        </header><!-- End .header -->
