@extends('layout')
@section('content')


<!-- Breadcrumb Section Start -->
<section class="breadcrumb-section text-white d-flex align-items-center">
  <div class="container text-center">
    <h1 class="display-5 mb-3">Login</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb justify-content-center mb-0">
        <li class="breadcrumb-item"><a href="{{url('/')}}" class="text-white-50 text-decoration-none">Home</a></li>
        <li class="breadcrumb-item active text-white" aria-current="page">Login</li>
      </ol>
    </nav>
  </div>
</section>
<!-- Breadcrumb Section End -->

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4 p-lg-5">
                    <h2 class="text-center mb-4">Welcome Back</h2>
                    <p class="text-muted text-center mb-4">Sign in to access your account</p>

                    <form method="POST" id="loginForm">
                        @csrf

                        <!-- Email Input -->
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control py-2" id="email" name="email" required autocomplete="email" autofocus>
                        </div>

                        <!-- Password Input -->
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control py-2" id="password" name="password" required autocomplete="current-password">
                        </div>

                        <!-- Remember Me & Forgot Password -->
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label" for="remember">
                                    Remember me
                                </label>
                            </div>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-decoration-none">Forgot password?</a>
                            @endif
                        </div>
                        <div class="text-danger"></div>
                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-dark w-100 py-2 mb-3">Login</button>

                        <!-- Create Account Link -->
                        <div class="text-center pt-3">
                            <p class="text-muted">Don't have an account?
                                <a href="{{ route('register') }}" class="text-decoration-none fw-bold">Create one</a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
        $('#loginForm').submit(function(e){
            e.preventDefault();
            var email = $('#email').val();
            var password = $('#password').val();
            $('.text-danger').empty();
            $("#overlay").fadeIn(300);

            $.ajax({
                type: 'POST',
                url: "{{ route('login.request') }}",
                data: {
                    _token: "{{ csrf_token() }}",
                    email: email,
                    password: password
                },
                dataType: 'json',
                success: function(data) {
                    $("#overlay").fadeOut(300);
                    if (data.success) {
                        window.location.href = data.redirect_url;
                    } else {
                        $('.text-danger').html('Incorrect login credentials.');
                    }
                },
                error: function(xhr) {
                    $("#overlay").fadeOut(300);
                    let errors = xhr.responseJSON?.errors;

                    if (xhr.status === 422 && errors) {
                        // Validation errors
                        let msg = '';
                        $.each(errors, function(key, val){
                            msg += val[0] + '<br>';
                        });
                        $('.text-danger').html(msg);
                    } else if(xhr.status === 401) {
                        // Unauthorized
                        $('.text-danger').html('Invalid credentials.');
                    } else {
                        // Other errors
                        $('.text-danger').html('Something went wrong. Please try again.');
                        console.error('Login error:', xhr);
                    }
                }
            });
        });

    </script>

@endsection
