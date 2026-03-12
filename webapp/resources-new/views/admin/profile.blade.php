<x-admin-header />

<h1 class="h3 mb-3">Profile</h1>
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"></h5>
            </div>
            <div class="card-body">
                    <div id="success"></div>
                    <form id="update_form" class="form-horizontal">
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Name <span class="text-danger">*</span></label>
                            <div class="col-sm-10">
                                <div class="input-group mb-3">
                                    <div class="input-group-text"><i class="fa fa-user"></i></div>
                                    <input class="form-control" type="text" id="name" value="{{$user->name}}" placeholder="Enter your name" required>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Email <span class="text-danger">*</span></label>
                            <div class="col-sm-10">
                                <div class="input-group mb-3">
                                    <div class="input-group-text"><i class="fa fa-envelope"></i></div>
                                    <input class="form-control" type="text" id="email" value="{{$user->email}}" placeholder="Enter your email" required>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label"></label>
                            <div class="col-sm-10 ml-sm-auto">
                                <button class="btn btn-primary" type="submit">Update</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0"></h5>
                </div>
                <div class="card-body">
                    <form id="password_form" class="form-horizontal">
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Current Password <span class="text-danger">*</span></label>
                            <div class="col-sm-9">
                                <div class="input-group mb-3">
                                    <div class="input-group-text"><i class="fa fa-lock"></i></div>
                                    <input class="form-control" type="password" id="old_password" placeholder="Enter your current password" required>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">New Password <span class="text-danger">*</span></label>
                            <div class="col-sm-9">
                                <div class="input-group mb-3">
                                    <div class="input-group-text"><i class="fa fa-lock"></i></div>
                                    <input class="form-control" type="password" id="new_password" placeholder="Enter new password" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <label class="col-sm-3 col-form-label">confirm Password <span class="text-danger">*</span></label>
                            <div class="col-sm-9">
                                <div class="input-group mb-3">
                                    <div class="input-group-text"><i class="fa fa-lock"></i></div>
                                    <input class="form-control" type="password" id="conf_password" placeholder="Confirm your new password" required>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label"></label>
                            <div class="col-sm-9 ml-sm-auto mb-2">
                                <label class="ui-checkbox ui-checkbox-gray">
                                    <input type="checkbox" onclick="toggle()">
                                    <span class="input-span"></span>Show password</label>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label"></label>
                            <div class="col-sm-9 ml-sm-auto">
                                <button class="btn btn-primary" type="submit">Change Password</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
      </div>
  <!-- END PAGE CONTENT-->

  <script>
    $("#update_form").submit(function(e){

        e.preventDefault();

        var name = $("#name").val();
        var email = $("#email").val();
        if(name == '' || email == ''){
            $("#success").html('<p class="text-danger">Fill all fields.</p>');
            return false;
        }else{
            $("#success").empty();
        }
        $("#overlay").fadeIn(300);　
        $.ajax({
           type:'POST',
           url:"{{ route('profile_update.post') }}",
           data:{_token: "{{ csrf_token() }}",name:name,email:email},
           success:function(data){
            $("#overlay").fadeOut(300);
            if(data.success){
                createAlert('','Success!','Profile has been updated.','success',true,true,'alert_messages');
            }else{
                $("#success").html('<p class="alert alert-danger alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button>Something went wrong, profile could not be updated.</p>');
                createAlert('Opps!','Something went wrong','Failed to update your profile.','danger',true,false,'alert_messages');
            }

           }
        });
    });
    </script>
    <script>
        $("#password_form").submit(function(e){

            e.preventDefault();

            var old_password = $("#old_password").val();
            var new_password = $("#new_password").val();
            var conf_password = $("#conf_password").val();
            if(old_password == '' || new_password == '' || conf_password == ''){
                createAlert('','Note!','Fill all fields.','warning',true,false,'alert_messages');
                return false;
            }else if(new_password != conf_password){
                createAlert('','Note!','Passwords did not match.','warning',true,false,'alert_messages');
                return false;
            }

            $("#overlay").fadeIn(300);
            $.ajax({
               type:'POST',
               url:"{{ route('change_password.post') }}",
               data:{_token: "{{ csrf_token() }}",old_password:old_password,new_password:new_password},
               success:function(data){
                $("#overlay").fadeOut(300);
                if(data.password_check){
                    createAlert('Opps!','Incorrect current password','Please enter correct current password.','danger',true,false,'alert_messages');
                }else if(data.success){
                    $("#password_form").trigger('reset');
                    createAlert('','Success!','Password has been updated.','success',true,true,'alert_messages');
                }else{
                    createAlert('Opps!','Something went wrong','Failed to change your password.','danger',true,false,'alert_messages');
                }

               }
            });
        });
        </script>
    <script>
        function toggle() {
    const fields = [old_password, new_password, conf_password]

    fields.forEach( x => {
        if (x.type === "password") {
            x.type = "text";
        } else {
            x.type = "password";
        }
    });
}
        </script>
<x-admin-footer />
