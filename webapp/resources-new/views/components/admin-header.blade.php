<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="description" content="Responsive Admin &amp; Dashboard Template based on Bootstrap 5">
	<meta name="author" content="AdminKit">
	<meta name="keywords" content="adminkit, bootstrap, bootstrap 5, admin, dashboard, template, responsive, css, sass, html, theme, front-end, ui kit, web">

	<link rel="preconnect" href="https://fonts.gstatic.com">


	<title>Ecommerce - Dashboard</title>

	<link href="{{asset('assets/dashboard')}}/css/app.css" rel="stylesheet">
	<link href="{{asset('assets/dashboard')}}/css/select2.min.css" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	<script>
		if ( window.history.replaceState ) {
			window.history.replaceState( null, null, window.location.href );
		}
	</script>
</head>

<body>
	<div id="overlay">
        <div class="cv-spinner">
          <span class="spinner"></span>
        </div>
      </div>

	  <div id="color">
        @if(!empty(request()->cookie('sidebar')))
        	<link href="{{asset("assets/dashboard/css/themes/".request()->cookie("sidebar"))}}.css" rel="stylesheet">
    	@endif
    </div>
    @php
        $currentRoute = Route::currentRouteName();
    @endphp
	<div class="wrapper">
		<nav id="sidebar" class="sidebar js-sidebar">
			<div class="sidebar-content js-simplebar">
				<a class="sidebar-brand" href="#">
          <span class="align-middle">AdminKit</span>
        </a>

				<ul class="sidebar-nav">
					<li class="sidebar-header">
						Pages
					</li>
					<li class="sidebar-item {{ request()->is('dashboard') ? 'active' : ''}}">
						<a class="sidebar-link" href="{{url('dashboard')}}">
                            <i class="align-middle" data-feather="sliders"></i> <span class="align-middle">Dashboard</span>
                        </a>
					</li>

                    <li class="sidebar-item {{ $currentRoute == 'admin.orders.list' ? 'active' : '' }}">
						<a class="sidebar-link" href="{{route('admin.orders.list')}}">
							<i class="fa fa-shopping-cart" aria-hidden="true"></i> <span class="align-middle">Orders</span>
            			</a>
					</li>

                    <li class="sidebar-item {{ $currentRoute == 'user.list' ? 'active' : '' }}">
						<a class="sidebar-link" href="{{route('user.list')}}">
							<i class="fa fa-users" aria-hidden="true"></i> <span class="align-middle">Users</span>
            			</a>
					</li>

                    <li class="sidebar-item {{ $currentRoute == 'banners' ? 'active' : '' }}">
						<a class="sidebar-link" href="{{route('banners')}}">
							<i class="sidebar-item-icon fa fa-picture-o"></i> <span class="align-middle">Home Banners</span>
            			</a>
					</li>

                    <li class="sidebar-item {{ $currentRoute == 'boxes' ? 'active' : '' }}">
						<a class="sidebar-link" href="{{route('boxes')}}">
							<i class="fa fa-shopping-cart" aria-hidden="true"></i> <span class="align-middle">Home Boxes</span>
            			</a>
					</li>

                    @php
                        $productMenuActiveRoutes = ['product.add', 'product.list', 'users.product.list', 'product.edit'];
                    @endphp
                    <li class="sidebar-item {{ in_array($currentRoute, $productMenuActiveRoutes) ? 'active' : ''}}">
						<a data-bs-target="#product_nav" data-bs-toggle="collapse" class="sidebar-link {{ in_array($currentRoute, $productMenuActiveRoutes) ? '' : 'collapsed'}}">
							<i class="fa fa-product-hunt" aria-hidden="true"></i> <span class="align-middle">Products</span>
						</a>
						<ul id="product_nav" class="sidebar-dropdown list-unstyled collapse {{ in_array($currentRoute, $productMenuActiveRoutes) ? 'show' : ''}}" data-bs-parent="#sidebar">
							<li class="sidebar-item {{ $currentRoute == 'product.add' ? 'active' : '' }}"><a class="sidebar-link" href="{{ route('product.add') }}"> Add Product</a></li>
							<li class="sidebar-item {{ $currentRoute == 'product.list' ? 'active' : '' }}"><a class="sidebar-link" href="{{ route('product.list') }}"> Admin Products</a></li>
							<li class="sidebar-item {{ $currentRoute == 'users.product.list' ? 'active' : '' }}"><a class="sidebar-link" href="{{ route('users.product.list') }}"> User Products</a></li>
						</ul>
					</li>

					<li class="sidebar-item {{ request()->is('admin/add_category') || request()->is('admin/manage_category') || request()->is('admin/manage_subcategory') ? 'active' : ''}}">
						<a data-bs-target="#nav_category" data-bs-toggle="collapse" class="sidebar-link {{ request()->is('admin/add_category') || request()->is('admin/manage_category') || request()->is('admin/manage_subcategory') ? '' : 'collapsed'}}">
							<i class="fa fa-folder-open" aria-hidden="true"></i> <span class="align-middle">Categories</span>
						</a>
						<ul id="nav_category" class="sidebar-dropdown list-unstyled collapse {{ request()->is('admin/add_category') || request()->is('admin/manage_category') || request()->is('admin/manage_subcategory') ? 'show' : ''}}" data-bs-parent="#sidebar">
							<li class="sidebar-item {{ request()->is('admin/add_category') ? 'active' : ''}}"><a class="sidebar-link" href="{{url('admin/add_category')}}"> Add Category</a></li>
							<li class="sidebar-item {{ request()->is('admin/manage_category') ? 'active' : ''}}"><a class="sidebar-link" href="{{url('admin/manage_category')}}"> Manage Category</a></li>
							<li class="sidebar-item {{ request()->is('admin/manage_subcategory') ? 'active' : ''}}"><a class="sidebar-link" href="{{url('admin/manage_subcategory')}}"> Manage Sub Category</a></li>
						</ul>
					</li>

                    <li class="sidebar-header">
						Products
					</li>

                    @php
                        $subMenuActiveRoutes = ['brands', 'models', 'brand.models', 'styles', 'model.styles', 'sizes'];
                    @endphp
                    <li class="sidebar-item {{ in_array($currentRoute, $subMenuActiveRoutes) ? 'active' : ''}}">
						<a data-bs-target="#submenu_nav" data-bs-toggle="collapse" class="sidebar-link {{ in_array($currentRoute, $subMenuActiveRoutes) ? '' : 'collapsed'}}">
							<i class="fa fa-product-hunt" aria-hidden="true"></i> <span class="align-middle">Menus</span>
						</a>
						<ul id="submenu_nav" class="sidebar-dropdown list-unstyled collapse {{ in_array($currentRoute, $subMenuActiveRoutes) ? 'show' : ''}}" data-bs-parent="#sidebar">
							<li class="sidebar-item {{ $currentRoute == 'brands' ? 'active' : '' }}"><a class="sidebar-link" href="{{ route('brands') }}"> Brands</a></li>
							<li class="sidebar-item {{ $currentRoute == 'models' ? 'active' : '' }}"><a class="sidebar-link" href="{{ route('models') }}"> Models</a></li>
							<li class="sidebar-item {{ $currentRoute == 'styles' ? 'active' : '' }}"><a class="sidebar-link" href="{{ route('styles') }}"> Styles</a></li>
							<li class="sidebar-item {{ $currentRoute == 'sizes' ? 'active' : '' }}"><a class="sidebar-link" href="{{ route('sizes') }}"> Sizes</a></li>
						</ul>
					</li>


					<li class="sidebar-item {{ request()->is('admin/add_blog') || request()->is('admin/manage_blog') ? 'active' : ''}}">
						<a data-bs-target="#nav_blog" data-bs-toggle="collapse" class="sidebar-link {{ request()->is('admin/add_blog') || request()->is('admin/manage_blog') || request()->is('admin/manage_blog_category') ? '' : 'collapsed'}}">
							<i class="fa fa-paragraph" aria-hidden="true"></i> <span class="align-middle">Blogs</span>
						</a>
						<ul id="nav_blog" class="sidebar-dropdown list-unstyled collapse {{ request()->is('admin/add_blog') || request()->is('admin/manage_blog') || request()->is('admin/manage_blog_category') ? 'show' : ''}}" data-bs-parent="#sidebar">
							<li class="sidebar-item {{ request()->is('admin/add_blog') ? 'active' : ''}}"><a class="sidebar-link" href="{{url('admin/add_blog')}}"> Add Blog</a></li>
							<li class="sidebar-item {{ request()->is('admin/manage_blog') ? 'active' : ''}}"><a class="sidebar-link" href="{{url('admin/manage_blog')}}"> Manage Blog</a></li>
							<li class="sidebar-item {{ request()->is('admin/manage_blog_category') ? 'active' : ''}}"><a class="sidebar-link" href="{{url('admin/manage_blog_category')}}"> Manage Category</a></li>
						</ul>
					</li>

					<li class="sidebar-item {{ request()->is('admin/page_add') || request()->is('admin/page_manage') ? 'active' : ''}}">
						<a data-bs-target="#nav_page" data-bs-toggle="collapse" class="sidebar-link {{ request()->is('admin/page_add') || request()->is('admin/page_manage') ? '' : 'collapsed'}}">
							<i class="fa fa-file" aria-hidden="true"></i> <span class="align-middle">Pages</span>
						</a>
						<ul id="nav_page" class="sidebar-dropdown list-unstyled collapse {{ request()->is('admin/page_add') || request()->is('admin/page_manage') ? 'show' : ''}}" data-bs-parent="#sidebar">
							<li class="sidebar-item {{ request()->is('admin/page_add') ? 'active' : ''}}"><a class="sidebar-link" href="{{url('admin/page_add')}}"> Add Page</a></li>
							<li class="sidebar-item {{ request()->is('admin/page_manage') ? 'active' : ''}}"><a class="sidebar-link" href="{{url('admin/page_manage')}}"> Manage Page</a></li>
						</ul>
					</li>

					<li class="sidebar-item {{ request()->is('admin/add_meta') || request()->is('admin/manage_meta') ? 'active' : ''}}">
						<a data-bs-target="#nav_meta" data-bs-toggle="collapse" class="sidebar-link {{ request()->is('admin/add_meta') || request()->is('admin/manage_meta') ? '' : 'collapsed'}}">
							<i class="fa fa-globe" aria-hidden="true"></i> <span class="align-middle">Metas</span>
						</a>
						<ul id="nav_meta" class="sidebar-dropdown list-unstyled collapse {{ request()->is('admin/add_meta') || request()->is('admin/manage_meta') ? 'show' : ''}}" data-bs-parent="#sidebar">
							<li class="sidebar-item {{ request()->is('admin/add_meta') ? 'active' : ''}}"><a class="sidebar-link" href="{{url('admin/add_meta')}}"> Add Metas</a></li>
							<li class="sidebar-item {{ request()->is('admin/manage_meta') ? 'active' : ''}}"><a class="sidebar-link" href="{{url('admin/manage_meta')}}"> Manage Metas</a></li>
						</ul>
					</li>


					<!--<li class="sidebar-item {{ request()->is('admin/add_shipping') ? 'active' : ''}}">
						<a class="sidebar-link" href="{{url('admin/add_shipping')}}">
							<i class="sidebar-item-icon fa fa-truck" aria-hidden="true"></i> <span class="align-middle">Shipping Charges</span>
            			</a>
					</li>
					<li class="sidebar-item {{ request()->is('admin/coupons') ? 'active' : ''}}">
						<a class="sidebar-link" href="{{url('admin/coupons')}}">
							<i class="sidebar-item-icon fa fa-money" aria-hidden="true"></i> <span class="align-middle">Coupons</span>
            			</a>
					</li>
					<li class="sidebar-item {{ request()->is('admin/orders') ? 'active' : ''}}">
						<a class="sidebar-link" href="{{url('admin/orders')}}">
							<i class="sidebar-item-icon fa fa-shopping-cart"></i> <span class="align-middle">Orders</span>
            			</a>
					</li>-->
					<li class="sidebar-item {{ request()->is('admin/contact_detail') ? 'active' : ''}}">
						<a class="sidebar-link" href="{{url('admin/contact_detail')}}">
							<i class="sidebar-item-icon fa fa-building"></i> <span class="align-middle">Contact</span>
            			</a>
					</li>
					<li class="sidebar-item {{ request()->is('admin/logo_and_social') ? 'active' : ''}}">
						<a class="sidebar-link" href="{{url('admin/logo_and_social')}}">
							<i class="sidebar-item-icon fa fa-users"></i> <span class="align-middle">Logo & Social</span>
            			</a>
					</li>
				</ul>
			</div>
		</nav>

		<div class="main">
			<nav class="navbar navbar-expand navbar-light navbar-bg">
				<a class="sidebar-toggle js-sidebar-toggle">
          <i class="hamburger align-self-center"></i>
        </a>



				<div class="navbar-collapse collapse">
					<ul class="navbar-nav navbar-align">
						<li class="nav-item dropdown">
							<a class="nav-icon" href="#" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight">
								<i class="fa fa-cogs" aria-hidden="true"></i>
							</a>
						</li>

						<li class="nav-item dropdown">
							<a class="nav-icon dropdown-toggle d-inline-block d-sm-none" href="#" data-bs-toggle="dropdown">
                <i class="align-middle" data-feather="settings"></i>
              </a>

							<a class="nav-link dropdown-toggle d-none d-sm-inline-block" href="#" data-bs-toggle="dropdown">
                <img src="{{asset('assets/dashboard')}}/img/avatars/avatar.jpg" class="avatar img-fluid rounded me-1" alt="Charles Hall" /> <span class="text-dark">{{Auth::user()->first_name}}</span>
              </a>
							<div class="dropdown-menu dropdown-menu-end">
								<a class="dropdown-item" href="{{url('admin/profile')}}"><i class="align-middle me-1" data-feather="user"></i> Profile</a>
								<div class="dropdown-divider"></div>
								<a class="dropdown-item" href="{{url('/')}}">Log out</a>
							</div>
						</li>
					</ul>
				</div>
			</nav>

			<main class="content">
				<div class="container-fluid p-0">
