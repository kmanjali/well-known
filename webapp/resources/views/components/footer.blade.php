<div id="alert_messages"></div>
<div class="container">
<footer class="footer footer-2">
   
    <div class="footer-middle border-0">
        <div class="container">
            <div class="row">
                <div class="col-sm-12 col-lg-6">
                    <div class="widget widget-about">
                        <h4 class="widget-title">About Us</h4>
                        <p>We feel pleasure to introduce this 6ist catalogue to our worthy patrons. In fact, they are the source of inspiration behind this success for the last 61 years. We are grateful to our old patrons and welcome to the new ones.</p>
                        
                        <div class="widget-about-info">
                            <div class="row">
                                <div class="col-sm-6 col-md-4">
                                    <span class="widget-about-title">Got Question? Call us 24/7</span>
                                    
                                    @php
                                    $phone = explode(',', $siteinfo->phone)
                                @endphp
                                @if(!empty($siteinfo->phone))
                                    @for($i=0; $i<count($phone); $i++)
                                        <a href="tel:{{preg_replace('/[^A-Za-z0-9\-]/', '', str_replace('-', '', filter_var(trim($phone[$i]), FILTER_SANITIZE_NUMBER_INT)))}}">{{trim($phone[$i])}}</a>
                                    @endfor
                                @else
                                    <a href="tel:11111111">+0123 456 789</a>
                                @endif
                                
                                </div><!-- End .col-sm-6 -->
                                <div class="col-sm-6 col-md-8">
                                    
                                </div><!-- End .col-sm-6 -->
                            </div><!-- End .row -->
                        </div><!-- End .widget-about-info -->
                    </div><!-- End .widget about-widget -->
                </div><!-- End .col-sm-12 col-lg-3 -->
<div class="col-sm-4 col-lg-3"></div>
                <div class="col-sm-4 col-lg-3">
                    <div class="widget">
                        <h4 class="widget-title">Navigation</h4><!-- End .widget-title -->

                        <ul class="widget-list">
                            <li><a href="{{url('/')}}">Home</a></li>
                            <li><a href="{{url('about-us')}}">About Us</a></li>
                            <li><a href="{{url('products')}}">Products</a></li>
                            <li><a href="{{url('Blogs')}}">Blog</a></li>
                            <li><a href="{{url('contact')}}">Contact Us</a></li>
                        </ul><!-- End .widget-list -->
                    </div><!-- End .widget -->
                </div><!-- End .col-sm-4 col-lg-3 -->

               
            </div><!-- End .row -->
        </div><!-- End .container -->
    </div><!-- End .footer-middle -->

    <div class="footer-bottom">
        <div class="container">
            <p class="footer-copyright">Copyright © {{date('Y')}}. All Rights Reserved.</p><!-- End .footer-copyright -->
            

            <div class="social-icons social-icons-color">
                <span class="social-label">Social Media</span>
                @if(!empty($siteinfo->facebook))<a href="{{$siteinfo->facebook}}" class="social-icon social-facebook" title="Facebook" target="_blank"><i class="icon-facebook-f"></i></a>@endif
                @if(!empty($siteinfo->twitter))<a href="{{$siteinfo->twitter}}" class="social-icon social-twitter" title="Twitter" target="_blank"><i class="icon-twitter"></i></a>@endif
                @if(!empty($siteinfo->instagram))<a href="{{$siteinfo->instagram}}" class="social-icon social-instagram" title="Instagram" target="_blank"><i class="icon-instagram"></i></a>@endif
                @if(!empty($siteinfo->youtube))<a href="{{$siteinfo->youtube}}" class="social-icon social-youtube" title="Youtube" target="_blank"><i class="icon-youtube"></i></a>@endif
                @if(!empty($siteinfo->linkedin))<a href="{{$siteinfo->linkedin}}" class="social-icon social-pinterest" title="Pinterest" target="_blank"><i class="icon-pinterest"></i></a>@endif
            </div><!-- End .soial-icons -->
        </div><!-- End .container -->
    </div><!-- End .footer-bottom -->
</footer><!-- End .footer -->
</div><!-- End .page-wrapper -->
<button id="scroll-top" title="Back to Top"><i class="icon-arrow-up"></i></button>

<!-- Mobile Menu -->
<div class="mobile-menu-overlay"></div><!-- End .mobil-menu-overlay -->

<div class="mobile-menu-container mobile-menu-light">
<div class="mobile-menu-wrapper">
    <span class="mobile-menu-close"><i class="icon-close"></i></span>
    
    
    <ul class="nav nav-pills-mobile nav-border-anim" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" id="mobile-menu-link" data-toggle="tab" href="#mobile-menu-tab" role="tab" aria-controls="mobile-menu-tab" aria-selected="true">Menu</a>
        </li>
    </ul>

    <div class="tab-content">
        <div class="tab-pane fade show active" id="mobile-menu-tab" role="tabpanel" aria-labelledby="mobile-menu-link">
            <nav class="mobile-nav">
                <ul class="mobile-menu">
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
                </ul>
            </nav><!-- End .mobile-nav -->
        </div><!-- .End .tab-pane -->

    </div><!-- End .tab-content -->

    
</div><!-- End .mobile-menu-wrapper -->
</div><!-- End .mobile-menu-container -->

<!-- Sign in / Register Modal -->
<div class="modal fade" id="signin-modal" tabindex="-1" role="dialog" aria-hidden="true">
<div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
        <div class="modal-body">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true"><i class="icon-close"></i></span>
            </button>

            <div class="form-box">
                <div class="form-tab">
                    <ul class="nav nav-pills nav-fill nav-border-anim" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="signin-tab" data-toggle="tab" href="#signin" role="tab" aria-controls="signin" aria-selected="true">Sign In</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="register-tab" data-toggle="tab" href="#register" role="tab" aria-controls="register" aria-selected="false">Register</a>
                        </li>
                    </ul>
                    <div class="tab-content" id="tab-content-5">
                        <div class="tab-pane fade show active" id="signin" role="tabpanel" aria-labelledby="signin-tab">
                            <form action="#">
                                <div class="form-group">
                                    <label for="singin-email">Username or email address *</label>
                                    <input type="text" class="form-control" id="singin-email" name="singin-email" required>
                                </div><!-- End .form-group -->

                                <div class="form-group">
                                    <label for="singin-password">Password *</label>
                                    <input type="password" class="form-control" id="singin-password" name="singin-password" required>
                                </div><!-- End .form-group -->

                                <div class="form-footer">
                                    <button type="submit" class="btn btn-outline-primary-2">
                                        <span>LOG IN</span>
                                        <i class="icon-long-arrow-right"></i>
                                    </button>

                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="signin-remember">
                                        <label class="custom-control-label" for="signin-remember">Remember Me</label>
                                    </div><!-- End .custom-checkbox -->

                                    <a href="#" class="forgot-link">Forgot Your Password?</a>
                                </div><!-- End .form-footer -->
                            </form>
                            <div class="form-choice">
                                <p class="text-center">or sign in with</p>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <a href="#" class="btn btn-login btn-g">
                                            <i class="icon-google"></i>
                                            Login With Google
                                        </a>
                                    </div><!-- End .col-6 -->
                                    <div class="col-sm-6">
                                        <a href="#" class="btn btn-login btn-f">
                                            <i class="icon-facebook-f"></i>
                                            Login With Facebook
                                        </a>
                                    </div><!-- End .col-6 -->
                                </div><!-- End .row -->
                            </div><!-- End .form-choice -->
                        </div><!-- .End .tab-pane -->
                        <div class="tab-pane fade" id="register" role="tabpanel" aria-labelledby="register-tab">
                            <form action="#">
                                <div class="form-group">
                                    <label for="register-email">Your email address *</label>
                                    <input type="email" class="form-control" id="register-email" name="register-email" required>
                                </div><!-- End .form-group -->

                                <div class="form-group">
                                    <label for="register-password">Password *</label>
                                    <input type="password" class="form-control" id="register-password" name="register-password" required>
                                </div><!-- End .form-group -->

                                <div class="form-footer">
                                    <button type="submit" class="btn btn-outline-primary-2">
                                        <span>SIGN UP</span>
                                        <i class="icon-long-arrow-right"></i>
                                    </button>

                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="register-policy" required>
                                        <label class="custom-control-label" for="register-policy">I agree to the <a href="#">privacy policy</a> *</label>
                                    </div><!-- End .custom-checkbox -->
                                </div><!-- End .form-footer -->
                            </form>
                            <div class="form-choice">
                                <p class="text-center">or sign in with</p>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <a href="#" class="btn btn-login btn-g">
                                            <i class="icon-google"></i>
                                            Login With Google
                                        </a>
                                    </div><!-- End .col-6 -->
                                    <div class="col-sm-6">
                                        <a href="#" class="btn btn-login  btn-f">
                                            <i class="icon-facebook-f"></i>
                                            Login With Facebook
                                        </a>
                                    </div><!-- End .col-6 -->
                                </div><!-- End .row -->
                            </div><!-- End .form-choice -->
                        </div><!-- .End .tab-pane -->
                    </div><!-- End .tab-content -->
                </div><!-- End .form-tab -->
            </div><!-- End .form-box -->
        </div><!-- End .modal-body -->
    </div><!-- End .modal-content -->
</div><!-- End .modal-dialog -->
</div><!-- End .modal -->
<!--
<div class="container newsletter-popup-container mfp-hide" id="newsletter-popup-form">
<div class="row justify-content-center">
    <div class="col-10">
        <div class="row no-gutters bg-white newsletter-popup-content">
            <div class="col-xl-3-5col col-lg-7 banner-content-wrap">
                <div class="banner-content text-center">
                    <img src="{{asset('assets')}}/images/popup/newsletter/logo.png" class="logo" alt="logo" width="60" height="15">
                    <h2 class="banner-title">get <span>25<light>%</light></span> off</h2>
                    <p>Subscribe to the Shop eCommerce newsletter to receive timely updates from your favorite products.</p>
                    <form action="#">
                        <div class="input-group input-group-round">
                            <input type="email" class="form-control form-control-white" placeholder="Your Email Address" aria-label="Email Adress" required>
                            <div class="input-group-append">
                                <button class="btn" type="submit"><span>go</span></button>
                            </div>
                        </div>
                    </form>
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" id="register-policy-2" required>
                        <label class="custom-control-label" for="register-policy-2">Do not show this popup again</label>
                    </div>
                </div>
            </div>
            <div class="col-xl-2-5col col-lg-5 ">
                <img src="{{asset('assets')}}/images/popup/newsletter/img-1.jpg" class="newsletter-img" alt="newsletter">
            </div>
        </div>
    </div>
</div>
</div>
 Plugins JS File -->
<script src="{{asset('assets')}}/js/bootstrap.bundle.min.js"></script>
<script src="{{asset('assets')}}/js/jquery.hoverIntent.min.js"></script>
{{--<script src="{{asset('assets')}}/js/jquery.waypoints.min.js"></script>--}}
<script src="{{asset('assets')}}/js/superfish.min.js"></script>
<script src="{{asset('assets')}}/js/owl.carousel.min.js"></script>
<script src="{{asset('assets')}}/js/bootstrap-input-spinner.js"></script>
<script src="{{asset('assets')}}/js/jquery.magnific-popup.min.js"></script>
<script src="{{asset('assets')}}/js/jquery.plugin.min.js"></script>
<script src="{{asset('assets')}}/js/jquery.countdown.min.js"></script>

<!-- Main JS File -->
<script src="{{asset('assets')}}/js/main.js"></script>
<script src="{{asset('assets')}}/js/demos/demo-13.js"></script>

<div class="modal-box">
    <div class="modal fade" id="registration" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog" role="document">
            <div class="modal-content clearfix">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                <div class="modal-content clearfix">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                    <div class="modal-body">
                        <div class="modal-icon">
                            <img src="{{asset('assets/images/icon-login.png')}}">
                        </div>
                        <div class="login-popup">
                            <h3 class="title">Hello User! <span>Welcome back :)</span></h3>
                            <div id="login-error" class="text-danger"></div>
                            <form id="login-form" action="" method="POST">
                                <div class="form-group">
                                    <input type="text" id="login_email" class="form-control" placeholder="Email ID" required>
                                </div>
                                <div class="form-group">
                                    <input type="password" id="login_password" class="form-control" placeholder="Password" required>
                                </div>
                                <button type="submit" class="btn">Free Login</button>
                            </form>
                        </div>
                        <div class="signup-success">
                        </div>
                        <div class="signup-popup" style="display: none;">
                            <h3 class="title">Hello User! <span>Signup with us :)</span></h3>
                            <form id="signup-form" action="" method="POST">
                                <div class="form-group">
                                    <input type="text" id="signup_name" class="form-control" placeholder="Full name" required>
                                </div>
                                <div class="form-group">
                                    <input type="email" id="signup_email" class="form-control" placeholder="Email ID" required>
                                </div>
                                <div class="form-group">
                                    <input type="number" id="signup_phone" class="form-control" placeholder="Phone Number">
                                </div>
                                <div class="form-group">
                                    <input type="password" id="signup_password" class="form-control" placeholder="Password" required>
                                </div>
                                <div class="form-group">
                                    <input type="password" id="signup_conf_password" class="form-control" placeholder="Confirm Password" required>
                                </div>
                                <div class="form-group">
                                <div class="signup-error"></div>
                                </div>
                                <button type="submit" class="btn">Sign me up</button>
                            </form>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <div class="login-footer">
                            <ul>
                                <li><a href="">Forgot Password ?</a></li>
                                <li><a href="#" class="signup-btn">Sign Up</a></li>
                            </ul>
                        </div>
                        <div class="signup-footer" style="display: none;">
                            <ul>
                                <li><a href=""></a></li>
                                <li><a href="#" class="login-btn">Go back to Sign In</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    $('#signup_password').focusout(function(){
      var password = $('#signup_password').val();
              var confirm = $('#signup_conf_password').val();
              if(confirm == ''){
                  return false;
              }
              if(password != confirm){
                  $('#signup_password').css('border-color', 'red');
                  $('#signup_conf_password').css('border-color', 'red');
              }else{
                  $('#signup_password').css('border-color', 'green');
                  $('#signup_conf_password').css('border-color', 'green');
                  $('.spassword_error').empty();
              }
  });
  $('#signup_conf_password').keyup(function(){
      var password = $('#signup_password').val();
              var confirm = $('#signup_conf_password').val();
              if(password != confirm){
                  $('.spassword_error').html('<span class="text-danger">Password did not match</span>');
                  $('#signup_password').css('border-color', 'red');
                  $('#signup_conf_password').css('border-color', 'red');
              }else{
                  $('#signup_password').css('border-color', 'green');
                  $('#signup_conf_password').css('border-color', 'green');
                  $('.spassword_error').empty();
              }
  });
    $('#signup_conf_password').focusout(function(){
      var password = $('#signup_password').val();
              var confirm = $('#signup_conf_password').val();
              if(password != confirm){
                  $('.spassword_error').html('<span class="text-danger">Password did not match</span>');
                  $('#signup_password').css('border-color', 'red');
                  $('#signup_conf_password').css('border-color', 'red');
              }else{
                  $('#signup_password').css('border-color', 'green');
                  $('#signup_conf_password').css('border-color', 'green');
                  $('.spassword_error').empty();
              }
  });
  </script>
  <script>
    $('#login-form').submit(function(e){
        e.preventDefault();
        var email = $('#login_email').val();
        var password = $('#login_password').val();
        $("#overlay").fadeIn(300);
        $.ajax({
           type:'POST',
           url:"{{ route('login.post') }}",
           data:{_token: "{{ csrf_token() }}",email:email,password:password},
           dataType:'json',
           success:function(data){
            
            $("#overlay").fadeOut(300);
            if(data.success){
                $('#login-error').empty();
                location.reload();
            }else{
                $('#login-error').text('Incorrect login credentials.');
            }

           }
        });
    });

    $('#signup-form').submit(function(e){
        e.preventDefault();
        var name = $('#signup_name').val();
        var email = $('#signup_email').val();
        var phone = $('#signup_phone').val();
        var password = $('#signup_password').val();
        $("#overlay").fadeIn(300);
        $.ajax({
           type:'POST',
           url:"{{ route('signup.post') }}",
           data:{_token: "{{ csrf_token() }}",name:name,email:email,phone:phone,password:password},
           dataType:'json',
           success:function(data){
            
            $("#overlay").fadeOut(300);
            if(data.exist){
                $('.signup-error').html('<div class="alert alert-danger">This email already register with us.</div>');
            }else if(data.success){
                $('#signup-form').trigger('reset');
                $('#signup-error').empty();
                $('.signup-success').html(`<div class="alert alert-success mb-3">
                                <h4 class="text-center text-white">Signup success</h4>
                                <h5 class="text-center text-white">Thanks for registring wit us :)</h4>
                            </div>`);
            }

           }
        });
    });
</script>
<script>
    function productlayout(layout){
        event.preventDefault();
        $("#overlay").fadeIn(300);
        $.ajax({
           type:'POST',
           url:"{{ route('changelayout.post') }}",
           data:{_token: "{{ csrf_token() }}",layout:layout},
           dataType:'json',
           success:function(data){
            
            $("#overlay").fadeOut(300);
            if(data.success){
                $(".products").load(location.href + " .products");
                $(".toolbox-layout").load(location.href + " .toolbox-layout");
            }

           }
        });
    }
</script>
<script>
    function addtocart(id){
        event.preventDefault();
        $("#overlay").fadeIn(300);
        $.ajax({
           type:'POST',
           url:"{{ route('addtocart.post') }}",
           data:{_token: "{{ csrf_token() }}",id:id},
           dataType:'json',
           success:function(data){
            
            $("#overlay").fadeOut(300);
            if(data.success){
                $(".cart-dropdown").load(location.href + " .cart-dropdown");
                $("html, body").animate({ scrollTop: 0 }, "slow");
                $(".cart_items").addClass('showcart');
                setTimeout(function() {
                    $(".cart_items").removeClass('showcart');
                    }, 5000);
            }

           }
        });
    }
</script>
<script>
    $('#addtocart').submit(function(e){
        e.preventDefault();
        var qty = $('#qty').val();
        var id = $('#p_id').val();
        var price_id = $("input[name='variation_pr']:checked").val();
        $("#overlay").fadeIn(300);
        $.ajax({
           type:'POST',
           url:"{{ route('addtocart.post') }}",
           data:{_token: "{{ csrf_token() }}",id:id,qty:qty,price_id:price_id},
           dataType:'json',
           success:function(data){
            
            $("#overlay").fadeOut(300);
            if(data.success){
                $(".cart-dropdown").load(location.href + " .cart-dropdown");
                $("html, body").animate({ scrollTop: 0 }, "slow");
                $(".cart_items").addClass('showcart');
                setTimeout(function() {
                    $(".cart_items").removeClass('showcart');
                    }, 3000);
            }

           }
        });
    })
</script>
<script>
    function removefromcart(id){
        event.preventDefault();
        $("#overlay").fadeIn(300);
        $.ajax({
           type:'POST',
           url:"{{ route('removefromcart.post') }}",
           data:{_token: "{{ csrf_token() }}",id:id},
           dataType:'json',
           success:function(data){
            
            $("#overlay").fadeOut(300);
            if(data.success){
                $(".cart-dropdown").load(location.href + " .cart-dropdown");
                $(".cart_page").load(location.href + " .cart_page");
            }

           }
        });
    }
</script>

<script>
    function addtowishlist(product){
        event.preventDefault();
        var id = '{{session("user_id")}}';
        if(id == ''){
            window.location.href = '{{url("login_required")}}';
        }
        $("#overlay").fadeIn(300);
        $.ajax({
           type:'POST',
           url:"{{ route('addtowishlist.post') }}",
           data:{_token: "{{ csrf_token() }}",product:product},
           dataType:'json',
           success:function(data){
            
            $("#overlay").fadeOut(300);
            if(data.success){
                createAlert('','Success!','Product has been added in wishlist','success',true,true,'alert_messages');
            }else if(data.exist){
                createAlert('Opps!','Product already in your wishlist','Please choose a different product.','danger',true,true,'alert_messages');
            }

           }
        });
    }
</script>
<script>
    function removefromwishlist(product){
        event.preventDefault();
        $("#overlay").fadeIn(300);
        $.ajax({
           type:'POST',
           url:"{{ route('removefromwishlist.post') }}",
           data:{_token: "{{ csrf_token() }}",product:product},
           dataType:'json',
           success:function(data){
            
            $("#overlay").fadeOut(300);
            if(data.success){
                $(".table-wishlist").load(location.href + " .table-wishlist");
                //createAlert('','Success!','Product has been removed from wishlist','success',true,true,'alert_messages');
            }

           }
        });
    }
</script>

<script>
    $('.signup-btn').click(function(){
        $('.signup-popup').show();
        $('.login-popup').hide();
        $('.login-footer').hide();
        $('.signup-footer').show();
    });
    $('.login-btn').click(function(){
        $('.signup-popup').hide();
        $('.login-popup').show();
        $('.login-footer').show();
        $('.signup-footer').hide();
    });
 
</script>
<script>
    if ( window.history.replaceState ) {
        window.history.replaceState( null, null, window.location.href );
    }
</script>

<script>
    $('#search-box').keyup(function(){
        var keyword = $('#search-box').val();
        if(keyword == ''){
            $(".search-result").empty();
            return false;
        }
        $.ajax({
           type:'POST',
           url:"{{ route('search.post') }}",
           data:{_token: "{{ csrf_token() }}",keyword:keyword},
           dataType:'json',
           success:function(data){
            
            $("#overlay").fadeOut(300);
            if(data.result != ''){
                $(".search-result").html(data.result);
            }

           }
        });
    });
    $('#mobile-search').keyup(function(){
        var keyword = $('#mobile-search').val();
        if(keyword == ''){
            $(".search-result").empty();
            return false;
        }
        $.ajax({
           type:'POST',
           url:"{{ route('search.post') }}",
           data:{_token: "{{ csrf_token() }}",keyword:keyword},
           dataType:'json',
           success:function(data){
            
            $("#overlay").fadeOut(300);
            if(data.result != ''){
                $(".search-result").html(data.result);
            }

           }
        });
    });
    $('#search-box').focusout(function(){
        setTimeout(function() {
            $(".search-result").empty();
  }, 500);
        
    });
</script>
<script>
    function createAlert(title, summary, details, severity, dismissible, autoDismiss, appendToId) {
  var iconMap = {
    info: "fa fa-info-circle",
    success: "fa fa-thumbs-up",
    warning: "fa fa-exclamation-triangle",
    danger: "fa ffa fa-exclamation-circle"
  };

  var iconAdded = false;

  var alertClasses = ["alert", "animated", "flipInX"];
  alertClasses.push("alert-" + severity.toLowerCase());

  if (dismissible) {
    alertClasses.push("alert-dismissible");
  }

  var msgIcon = $("<i />", {
    "class": iconMap[severity] // you need to quote "class" since it's a reserved keyword
  });

  var msg = $("<div />", {
    "class": alertClasses.join(" ") // you need to quote "class" since it's a reserved keyword
  });

  if (title) {
    var msgTitle = $("<h4 />", {
      html: title
    }).appendTo(msg);
    
    if(!iconAdded){
      msgTitle.prepend(msgIcon);
      iconAdded = true;
    }
  }

  if (summary) {
    var msgSummary = $("<strong />", {
      html: summary
    }).appendTo(msg);
    
    if(!iconAdded){
      msgSummary.prepend(msgIcon);
      iconAdded = true;
    }
  }

  if (details) {
    var msgDetails = $("<p />", {
      html: details
    }).appendTo(msg);
    
    if(!iconAdded){
      msgDetails.prepend(msgIcon);
      iconAdded = true;
    }
  }
  

  if (dismissible) {
    var msgClose = $("<span />", {
      "class": "close", // you need to quote "class" since it's a reserved keyword
      "data-dismiss": "alert",
      html: "<i class='fa fa-times-circle'></i>"
    }).appendTo(msg);
  }
  
  $('#' + appendToId).prepend(msg);
  
  if(autoDismiss){
    setTimeout(function(){
      msg.addClass("flipOutX");
      setTimeout(function(){
        msg.remove();
      },1000);
    }, 5000);
  }
}

</script>

</body>
</html>