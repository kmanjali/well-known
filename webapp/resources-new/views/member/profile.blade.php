@extends('layout')
@section('content')

<!-- Breadcrumb Section Start -->
<section class="breadcrumb-section text-white d-flex align-items-center">
  <div class="container text-center">
    <h1 class="display-5 mb-3">{{$title}}</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb justify-content-center mb-0">
        <li class="breadcrumb-item"><a href="{{url('/')}}" class="text-white-50 text-decoration-none">Home</a></li>
        <li class="breadcrumb-item active text-white" aria-current="page">{{$title}}</li>
      </ol>
    </nav>
  </div>
</section>
<!-- Breadcrumb Section End -->

    <div class="container-fluid py-4">
        <div class="row">
            <!-- Sidebar Navigation -->
            <div class="col-lg-3 pe-lg-0">
                <x-member-sidebar />
            </div>

            <!-- Main Content Area -->
            <div class="col-lg-9 ps-lg-0">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white border-bottom-0 py-3">
                        <h4 class="mb-0" id="formTitle">Update Profile</h4>
                        <p class="text-muted mb-0"></p>
                    </div>

                    <div class="card-body">
                        <form id="profileForm" method="POST">
                            @csrf

                            <div class="row">

                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label">First Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="first_name" value="{{ isset($user) ? $user->first_name : '' }}" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label">Last Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="last_name" value="{{ isset($user) ? $user->last_name : '' }}" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" name="email" value="{{ isset($user) ? $user->email : '' }}" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label">Phone <span class="text-danger">*</span></label>
                                    <input type="tel" class="form-control" name="phone" value="{{ isset($user) ? $user->phone : '' }}" required>
                                </div>
                            </div>

                            <!-- Form Actions -->
                            <div class="d-flex justify-content-between">
                                <button type="submit" class="btn btn-primary" id="submitBtn">
                                    <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                                    Update Profile
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Image Preview Template (Hidden) -->
<div class="d-none" id="imagePreviewTemplate">
    <div class="position-relative d-inline-block me-2 mb-2">
        <img src="#" class="img-thumbnail" style="width: 120px; height: 120px; object-fit: cover;">
        <button type="button" class="btn-close position-absolute top-0 end-0 bg-white p-1" aria-label="Remove"></button>
    </div>
</div>

@include('scripts.script_text_editor')

<script>
$("#profileForm").submit(function(e){
        e.preventDefault();

        let FormRequest = new FormData(this);

        $("#overlay").fadeIn(300);
        $.ajax({
            type: 'POST',
            url: "{{ route('member.profile.save') }}",
            data: FormRequest,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function (data) {
                $("#overlay").fadeOut(300);
                if (data.success) {
                    createAlert('', 'Success!', 'Profile has been updated.', 'success', true, true, 'alert_messages');
                } else {
                    createAlert('Oops!', 'Something went wrong', 'Failed to update profile.', 'danger', true, false, 'alert_messages');
                }
            }
        });
    });
</script>

@endsection
