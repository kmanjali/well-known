<x-admin-header />

<h1 class="h3 mb-3">Manage Product</h1>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"></h5>
            </div>
            <div class="card-body">
                @if(session()->has('success'))
                <div class="alert alert-success">{{session('success')}}</div>
              @endif
              @if(session()->has('failed'))
                <div class="alert alert-danger">{{session('failed')}}</div>
              @endif
              <table class="table table-striped" cellspacing="0" width="100%" style="width: 100%;">
                <thead>
                    <tr>
                        <th>Gateway</th>
                        <th>Private Key</th>
                        <th>Secret key</th>
                        <th>Status</th>
                        <th>Edit</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($gateways as $gateway)
                    <tr>
                        <td>{{$gateway->gateway}}</td>
                        <td><input type="text" id="private_key" value="{{$gateway->private_key}}" class="form-control"></td>
                        <td><input type="text" id="secret_key" value="{{$gateway->secret_key}}" class="form-control"></td>
                        <td>
                          <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="gateway-{{$gateway->id}}" onchange="return statusFn({{$gateway->id}})" @if($gateway->status == 1) checked @endif>
                            <label class="form-check-label" for="flexSwitchCheckDefault"></label>
                          </div>
                        </td>
                            <input type="hidden" id="private_key_{{$gateway->id}}" value="{{$gateway->private_key}}">
                            <input type="hidden" id="secret_key_{{$gateway->id}}" value="{{$gateway->secret_key}}">
                        <td><button type="button" class="btn btn-info btn-sm" onclick="return editgateway({{$gateway->id}});" data-bs-toggle="modal" data-bs-target="#editgateway"><i class="fa fa-pencil" aria-hidden="true"></i></button></td>
                    </tr>
                    @endforeach
                </tbody>
              </table>
            </div>
        </div>
    </div>
  </div>

  <div class="modal fade" id="editgateway" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Add Keys</h5>
          <button type="button" class="btn-close @if(!empty(request()->cookie('sidebar')) && request()->cookie('sidebar') == 'dark_mode') btn-close-white @endif" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <form id="update_keys_form" action="" method="POST">
                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label>Private Key</label>
                            <input type="text" id="update_private" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label>Secret Key</label>
                            <input type="text" id="update_secret" class="form-control">
                        </div>
                    </div>
                    <input type="hidden" id="update_id">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <p><br></p>
                            <button type="submit" class="btn btn-primary">Update Keys</button>
                        </div>
                     </div>
                </div>
            </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-danger btn-sm" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

<script>
    function statusFn(id){
      if($('#gateway-' + id).is(":checked")){
        status = 1;
      }else{
        status = 0;
      }
  
      $("#overlay").fadeIn(300);
          $.ajax({
             type:'POST',
             url:"{{ route('gateway_status.post') }}",
             data:{_token: "{{ csrf_token() }}",id:id,status:status},
             dataType:'json',
             success:function(data){
              
                $("#overlay").fadeOut(300);
              
                if(data.keys_missing){
                  $('#gateway-' + id).prop('checked', false);
                  createAlert('Opps!','Keys are not set','You need to enter keys first.','danger',true,true,'alert_messages');
                }
             }
          });
  }
  </script>
  <script>
    function editgateway(id){
        var private = $('#private_key_'+id).val();
        var secret = $('#secret_key_'+id).val();
        $('#update_private').val(private);
        $('#update_secret').val(secret);
        $('#update_id').val(id);
    }
</script>
<script type="text/javascript">
  $('#update_keys_form').submit(function(e){
      e.preventDefault();
      var id = $('#update_id').val();
      var private = $('#update_private').val();
      var secret = $('#update_secret').val();
    
          $("#overlay").fadeIn(300);
          $.ajax({
             type:'POST',
             url:"{{ route('updatekeys.post') }}",
             data:{_token: "{{ csrf_token() }}",id:id,private:private,secret:secret},
             dataType:'json',
             success:function(data){
              
              $("#overlay").fadeOut(300);
              if(data.success){
                  createAlert('','Success!','Keys has been updated','success',true,false,'alert_messages');
                  $(".table").load(location.href + " .table");
              }
  
             }
          });
    
      })
    </script>

<x-admin-footer />