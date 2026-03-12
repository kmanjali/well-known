<div class="account-sidebar">
    <div class="p-4 text-center">
        <div class="mb-3">
            <img src="https://via.placeholder.com/100" class="rounded-circle" alt="Profile">
        </div>
        <h5 class="mb-1">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</h5>
        <p class="text-muted small">{{ Auth::user()->email }}</p>
    </div>

    @php
        $currentRoute = Route::currentRouteName();
    @endphp

    <ul class="sidebar-menu">
        <li><a href="{{route('my-account')}}" class="{{ $currentRoute == 'my-account' ? 'active' : '' }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
        <li><a href="{{route('member.profile')}}" class="{{ $currentRoute == 'member.profile' ? 'active' : '' }}"><i class="fas fa-user-edit"></i> Profile Information</a></li>
        <li><a href="{{route('member.password')}}" class="{{ $currentRoute == 'member.password' ? 'active' : '' }}"><i class="fas fa-lock"></i> Change Password</a></li>
        <li><a href="{{route('user.orders')}}" class="{{ $currentRoute == 'user.orders' ? 'active' : '' }}"><i class="fas fa-box-open"></i> My Orders</a></li>
        <li><a href="{{route('purchased.history')}}" class="{{ $currentRoute == 'purchased.history' ? 'active' : '' }}"><i class="fas fa-shopping-basket"></i> Purchased History</a></li>
        <li><a href="{{route('member.product.list')}}" class="{{ $currentRoute == 'member.product.list' ? 'active' : '' }}"><i class="fas fa-store"></i> My Products</a></li>
        {{--<li><a href="{{route('member.product.add')}}" class="{{ $currentRoute == 'member.product.add' ? 'active' : '' }}"><i class="fas fa-plus-circle"></i> Add New Product</a></li>--}}
        <li><a href="{{route('member.wishlist')}}" class="{{ $currentRoute == 'member.wishlist' ? 'active' : '' }}"><i class="fas fa-heart"></i> Wishlist</a></li>
        <!--<li><a href="#"><i class="fas fa-map-marker-alt"></i> Address Book</a></li>-->
        <li><a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a></li>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </ul>
</div>
