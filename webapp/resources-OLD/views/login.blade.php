<!DOCTYPE html>
<html lang="en">
<head>
  <title>Admin Login</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
<style>
.form-horizontal{
    background-color: #fff;
    font-family: 'Rubik', sans-serif;
    padding: 20px;
    box-shadow:0 0 10px #505050;
    border-radius: 5px;
    position: relative;
}
.form-horizontal .form-icon{
    color: #0098be;
    font-size: 80px;
    text-align: center;
    line-height: 100px;
    text-shadow: 5px 5px 3px #0E7886;
}
.form-horizontal .heading{
    color: #0E7886;
    margin: 0 0 5px 0;
    font-size: 30px;
    font-weight: 600;
    text-align: center;
}
.form-horizontal .sub-heading{
    color: #0E7886;
    font-size: 18px;
    text-align: center;
    margin: 0 0 30px 0;
    display: block;
}
.form-horizontal .form-group{
    border-radius: 0;
    margin: 0 auto 20px;
    position: relative;
}
.form-horizontal .form-group>i{
    color: #0E7886;
    font-size: 23px;
    position: absolute;
    left: 8px;
    top: 7px;
}
.form-horizontal .form-control{
    color: #0E7886;
    background-color: transparent;
    font-size: 16px;
    letter-spacing: 1px;
    height: 40px;
    padding: 0 15px 0 35px;
    box-shadow: none;
    border: none;
    border-bottom: 1px solid #0E7886;
    border-radius: 0;
    display: inline-block;
    transition:all 0.3s;
}
.form-control::placeholder{
    color: #0E7886;
    font-size: 14px;
}
.form-horizontal .form-control:focus{ box-shadow: none; }
.form-horizontal .btn{
    color: #fff;
    background-color: #0098be;
    font-size: 18px;
    text-transform: uppercase;
    width: 100%;
    padding: 10px 15px;
    margin: 0 0 10px 0;
    border-radius: 2px;
    border: none;
    transition:all 0.3s;
}
.form-horizontal .btn:focus,
.form-horizontal .btn:hover{
    letter-spacing: 3px;
    text-shadow: 0 0 5px #0E7886;
    box-shadow: 0 0 0 5px #fff inset,0 0 5px #555;
}
.form-horizontal .forgot-pass{
    color: #0E7886;
    font-size: 13px;
    margin: 0 0 10px;
    display: block;
}
.form-horizontal .forgot-pass:hover{ color: #222; }
.form-horizontal .form-footer{ text-align: center; }
.form-horizontal .form-footer span{
    color: #0E7886;
    font-size: 13px;
    display: inline-block;
}
.form-horizontal .register{
    color: #0E7886;
    font-size: 13px;
    font-weight: 600;
    display: inline-block;
}
.form-horizontal .register:hover{ color: #0098be; }
body{
    background: #0098be;
}
#overlay{
  position: fixed;
  top: 0;
  z-index: 9999;
  width: 100%;
  height:100%;
  display: none;
  background: rgba(0,0,0,0.6);
}
.cv-spinner {
  height: 100%;
  display: flex;
  justify-content: center;
  align-items: center;
}
.spinner {
  width: 40px;
  height: 40px;
  border: 4px #ddd solid;
  border-top: 4px #2e93e6 solid;
  border-radius: 50%;
  animation: sp-anime 0.8s infinite linear;
}
@keyframes sp-anime {
  100% {
    transform: rotate(360deg);
  }
}
.is-hide{
  display:none;
}
</style>
<div class="form-bg">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
            </div>
            <div class="col-md-4">
                <div class="form-container">
                    <h3 class="title"></h3>


                    <form id="login-form" class="form-horizontal mt-5">
                        <div class="form-icon"><i class="fa fa-key"></i></div>
                        <div class="heading">Welcome</div>
                        <span class="sub-heading">To Administration Panel.</span>
                        <div class="text-danger"></div>
                        <div class="form-group">
                            <i class="fa fa-user"></i><input class="form-control" type="email" id="email" placeholder="Username">
                        </div>
                        <div class="form-group">
                            <i class="fa fa-lock"></i><input class="form-control" type="password" id="password" placeholder="Password">
                        </div>
                        <button type="submit" class="btn btn-default">Sign Up</button>

                    </form>
                </div>
            </div>
            <div class="col-md-4">
            </div>
        </div>
    </div>
    <script>
        $('#login-form').submit(function(e){
    e.preventDefault();
    var email = $('#email').val();
    var password = $('#password').val();
    $('.text-danger').empty();
    $("#overlay").fadeIn(300);

    $.ajax({
        type: 'POST',
        url: "{{ route('adminlogin.post') }}",
        data: {
            _token: "{{ csrf_token() }}",
            email: email,
            password: password
        },
        dataType: 'json',
        success: function(data) {
            $("#overlay").fadeOut(300);
            if (data.success) {
                window.location.href = '{{ url("dashboard") }}';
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
</div>
</body>
</html>
