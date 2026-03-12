@php
			$order_notification = DB::table('orders')->select('id', 'payment', 'status','updated_at')->whereNull('viewed')->orWhere('viewed', '<', 1)->orderBy('id', 'desc')->get();
		@endphp
		
				<div class="navbar-collapse collapse">
					<ul class="navbar-nav navbar-align">
						<li class="nav-item dropdown">
							<a class="nav-icon" href="#" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight">
								<i class="fa fa-cogs" aria-hidden="true"></i>
							</a>
						</li>
						<li class="nav-item dropdown">
							<a class="nav-icon dropdown-toggle" href="#" id="alertsDropdown" data-bs-toggle="dropdown">
								<div class="position-relative">
									<i class="align-middle" data-feather="bell"></i>
									<span id="notification-rf1">
									@if(!empty($order_notification) && count($order_notification) > 0)
										<span class="indicator">
												{{count($order_notification)}}
										</span>
										@endif
									</span>
								</div>
							</a>
							<div class="dropdown-menu dropdown-menu-lg dropdown-menu-end py-0" aria-labelledby="alertsDropdown">
								<div class="dropdown-menu-header">
									<span id="notification-rf2">
										@if(!empty($order_notification) && count($order_notification) > 0)
											{{count($order_notification)}}
										@else
											No
										@endif
										@if(!empty($order_notification) && count($order_notification) > 1)New Orders @else New Order @endif
									</span>
								</div>
								<div id="notification-rf3" class="list-group">
									@foreach($order_notification as $notification)
									@php
										$dtNow = new DateTime($notification->updated_at);
										$dtToCompare = new DateTime(date("Y-m-d h:i:s"));
										$diff = $dtNow->diff($dtToCompare);
										$days = $diff->days;
										$hours = $diff->h + ($diff->days * 24);
										$mins = (($diff->days * 24 * 60) + ($diff->h * 60) + $diff->i);
										$secs = ((($diff->y * 365.25 + $diff->m * 30 + $diff->d) * 24 + $diff->h) * 60 + $diff->i)*60 + $diff->s; // 63136800
										
										if($notification->status == 1 && $mins > 30){
											//changing status processing to failed after waiting for 30 mins
											DB::table('orders')->where('id', $notification->id)->update(['status', 2]);
										}
									@endphp	
									@if($notification->status > 1)
										<a href="{{url('admin/order/'.base64_encode($notification->id))}}" class="list-group-item">
											<div class="row g-0 align-items-center">
												<div class="col-2">
													<i class="fa fa-bell-o text-danger" aria-hidden="true"></i>
												</div>
												<div class="col-10">
													<div class="text-dark">New order of ${{$notification->payment}}</div>
													<div class="text-muted small mt-1">
														@if($days >= 1)
															{{$days}} day{{$days > 1?'s':''}} ago
														@else
															@if($hours >= 1)
																{{$hours}} hour{{$hours > 1?'s':''}} ago
															@else
																@if($mins >= 1)
																	{{$mins}} minute{{$mins > 1?'s':''}} ago
																@else
																{{$secs}} second{{$secs > 1?'s':''}}ago
																@endif
															@endif
														@endif
													</div>
												</div>
											</div>
										</a>
									@endif
									@endforeach
								</div>
								<div class="dropdown-menu-footer">
									<a href="{{url('admin/orders')}}" class="text-muted">Show all orders</a>
								</div>
							</div>
						</li>
						<li class="nav-item dropdown">
							<a class="nav-icon dropdown-toggle" href="#" id="messagesDropdown" data-bs-toggle="dropdown">
								<div class="position-relative">
									<i class="align-middle" data-feather="message-square"></i>
								</div>
							</a>
							<div class="dropdown-menu dropdown-menu-lg dropdown-menu-end py-0" aria-labelledby="messagesDropdown">
								<div class="dropdown-menu-header">
									<div class="position-relative">
										4 New Messages
									</div>
								</div>
								<div class="list-group">
									<a href="#" class="list-group-item">
										<div class="row g-0 align-items-center">
											<div class="col-2">
												<img src="{{asset('assets/dashboard')}}/img/avatars/avatar-5.jpg" class="avatar img-fluid rounded-circle" alt="Vanessa Tucker">
											</div>
											<div class="col-10 ps-2">
												<div class="text-dark">Vanessa Tucker</div>
												<div class="text-muted small mt-1">Nam pretium turpis et arcu. Duis arcu tortor.</div>
												<div class="text-muted small mt-1">15m ago</div>
											</div>
										</div>
									</a>
									<a href="#" class="list-group-item">
										<div class="row g-0 align-items-center">
											<div class="col-2">
												<img src="{{asset('assets/dashboard')}}/img/avatars/avatar-2.jpg" class="avatar img-fluid rounded-circle" alt="William Harris">
											</div>
											<div class="col-10 ps-2">
												<div class="text-dark">William Harris</div>
												<div class="text-muted small mt-1">Curabitur ligula sapien euismod vitae.</div>
												<div class="text-muted small mt-1">2h ago</div>
											</div>
										</div>
									</a>
									<a href="#" class="list-group-item">
										<div class="row g-0 align-items-center">
											<div class="col-2">
												<img src="{{asset('assets/dashboard')}}/img/avatars/avatar-4.jpg" class="avatar img-fluid rounded-circle" alt="Christina Mason">
											</div>
											<div class="col-10 ps-2">
												<div class="text-dark">Christina Mason</div>
												<div class="text-muted small mt-1">Pellentesque auctor neque nec urna.</div>
												<div class="text-muted small mt-1">4h ago</div>
											</div>
										</div>
									</a>
									<a href="#" class="list-group-item">
										<div class="row g-0 align-items-center">
											<div class="col-2">
												<img src="{{asset('assets/dashboard')}}/img/avatars/avatar-3.jpg" class="avatar img-fluid rounded-circle" alt="Sharon Lessman">
											</div>
											<div class="col-10 ps-2">
												<div class="text-dark">Sharon Lessman</div>
												<div class="text-muted small mt-1">Aenean tellus metus, bibendum sed, posuere ac, mattis non.</div>
												<div class="text-muted small mt-1">5h ago</div>
											</div>
										</div>
									</a>
								</div>
								<div class="dropdown-menu-footer">
									<a href="#" class="text-muted">Show all messages</a>
								</div>
							</div>
						</li>
						<li class="nav-item dropdown">
							<a class="nav-icon dropdown-toggle d-inline-block d-sm-none" href="#" data-bs-toggle="dropdown">
                <i class="align-middle" data-feather="settings"></i>
              </a>

							<a class="nav-link dropdown-toggle d-none d-sm-inline-block" href="#" data-bs-toggle="dropdown">
                <img src="{{asset('assets/dashboard')}}/img/avatars/avatar.jpg" class="avatar img-fluid rounded me-1" alt="Charles Hall" /> <span class="text-dark">{{session('name')}}</span>
              </a>
							<div class="dropdown-menu dropdown-menu-end">
								<a class="dropdown-item" href="{{url('admin/profile')}}"><i class="align-middle me-1" data-feather="user"></i> Profile</a>
								<div class="dropdown-divider"></div>
								<a class="dropdown-item" href="{{url('/')}}">Log out</a>
							</div>
						</li>
					</ul>
				</div>
<script>
    setInterval(function(){ 
      $("#notification-rf1").load(location.href + " #notification-rf1");
      $("#notification-rf2").load(location.href + " #notification-rf2");
      $("#notification-rf3").load(location.href + " #notification-rf3");
  }, 3000);
  </script>