@extends('layout')
@section('content')


<!-- Breadcrumb Section Start -->
<section class="breadcrumb-section text-white d-flex align-items-center">
  <div class="container text-center">
    <h1 class="display-5 mb-3">Register</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb justify-content-center mb-0">
        <li class="breadcrumb-item"><a href="{{url('/')}}" class="text-white-50 text-decoration-none">Home</a></li>
        <li class="breadcrumb-item active text-white" aria-current="page">Register</li>
      </ol>
    </nav>
  </div>
</section>
<!-- Breadcrumb Section End -->

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4 p-lg-5">
                    <h2 class="text-center mb-4">Create Account</h2>
                    <p class="text-muted text-center mb-4">Join us to access exclusive features</p>

                    <form method="POST"  id="registrationForm">
                        @csrf
                        <!-- Name Row -->
                        <div class="row">
                            <!-- First Name -->
                            <div class="col-md-6 mb-3">
                                <label for="first_name" class="form-label">First Name</label>
                                <input type="text" class="form-control py-2"
                                       id="first_name" name="first_name" value="{{ old('first_name') }}" required autocomplete="given-name">
                            </div>

                            <!-- Last Name -->
                            <div class="col-md-6 mb-3">
                                <label for="last_name" class="form-label">Last Name</label>
                                <input type="text" class="form-control py-2"
                                       id="last_name" name="last_name" value="{{ old('last_name') }}" required autocomplete="family-name">
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control py-2"
                                   id="email" name="email" value="{{ old('email') }}" required autocomplete="email">
                        </div>

                        <!-- Phone -->
                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control py-2"
                                   id="phone" name="phone" value="{{ old('phone') }}" required autocomplete="tel">
                        </div>

                        <!-- Password -->
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control py-2"
                                   id="password" name="password" required autocomplete="new-password">
                        </div>

                        <!-- Password Confirmation -->
                        <div class="mb-4">
                            <label for="password-confirm" class="form-label">Confirm Password</label>
                            <input type="password" class="form-control py-2"
                                   id="password-confirm" name="password_confirmation" required autocomplete="new-password">
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-dark w-100 py-2 mb-3">Create Account</button>

                        <!-- Login Link -->
                        <div class="text-center pt-3">
                            <p class="text-muted">Already have an account?
                                <a href="{{ route('login') }}" class="text-decoration-none fw-bold">Sign in</a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

    <script>
        $('#registrationForm').submit(function(e){
                e.preventDefault();
                let password = $('#password').val();
                let confirmPassword = $('#password-confirm').val();

                if (password !== confirmPassword) {
                    alert('Passwords do not match!');
                    return;
                }

                $.ajax({
                    url: "{{ route('registeration.request') }}",
                    type: 'POST',
                    data: $(this).serialize(),
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function (response) {
                        alert('Registration successful!');
                        window.location.href = "{{ route('login') }}"; // redirect to login
                    },
                    error: function (xhr) {
                        let errors = xhr.responseJSON.errors;
                        let errorMessages = Object.values(errors).map(err => err[0]).join("\n");
                        alert(errorMessages);
                    }
                });
            });

        </script>

@endsection
