<x-admin-header />

<h1 class="h3 mb-3">Add Coupon</h1>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"></h5>
            </div>
            <div class="card-body">
                <form id="coupon_form" action="" method="POST">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Coupon Name</label>
                                <input type="text" id="name" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Coupon Amount Type</label>
                                <select id="type" class="form-control" required>
                                    <option value="">Select</option>
                                    @foreach($coupon_types as $coupon_type)
                                        <option value="{{$coupon_type->id}}">{{$coupon_type->type}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Coupon Amount</label>
                                <input type="number" id="amount" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <p><br></p>
                                <button type="submit" class="btn btn-primary">Add Coupon</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<h1 class="h3 mb-3">Manage Coupon</h1>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"></h5>
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Coupon</th>
                            <th>Price</th>
                            <th>Type</th>
                            <th>Last updated</th>
                            <th>Created on</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $count = 1;
                        @endphp
                        @foreach($coupons as $coupon)
                        <tr>
                            <td>{{$count}}</td>
                            <td>{{$coupon->name}}</td>
                            <td>@if($coupon->amount_type == 1)$@endif{{$coupon->amount}}@if($coupon->amount_type == 2)%@endif</td>
                            <td>{{$coupon->type}}</td>
                            <td>{{date('d M Y', strtotime($coupon->updated_at))}}</td>
                            <td>{{date('d M Y', strtotime($coupon->created_at))}}
                            <input type="hidden" id="coupon_{{$coupon->id}}" value="{{$coupon->name}}">
                            <input type="hidden" id="amount_{{$coupon->id}}" value="{{$coupon->amount}}">
                            <input type="hidden" id="type_{{$coupon->id}}" value="{{$coupon->amount_type}}">
                            </td>
                            <td><button type="button" class="btn btn-info btn-sm" onclick="return editcoupon({{$coupon->id}});" data-bs-toggle="modal" data-bs-target="#editshipping">
                                <i class="fa fa-pencil" aria-hidden="true"></i>
                            </button> &nbsp;
                            <button type="button" onclick="return deletecoupon({{$coupon->id}})" class="btn btn-danger btn-sm"><i class="fa fa-trash" aria-hidden="true"></i></button></td>
                        </tr>
                        @php
                            $count++;
                        @endphp
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editshipping" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Edit Shipping</h5>
          <button type="button" class="btn-close @if(!empty(request()->cookie('sidebar')) && request()->cookie('sidebar') == 'dark_mode') btn-close-white @endif" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <form id="update_coupon_form" action="" method="POST">
                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label class="form-label">Coupon Name</label>
                            <input type="text" id="update_name" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label class="form-label">Coupon Amount Type</label>
                            <select id="update_type" class="form-control" required>
                                <option value="">Select</option>
                                @foreach($coupon_types as $coupon_type)
                                    <option value="{{$coupon_type->id}}">{{$coupon_type->type}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label class="form-label">Coupon Amount</label>
                            <input type="number" id="update_amount" class="form-control" required>
                        </div>
                    </div>
                    <input type="hidden" id="update_id">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <p><br></p>
                            <button type="submit" class="btn btn-primary">Update Coupon</button>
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

@include('scripts.script_image_upload')
<script>
    function editcoupon(id){
        var name = $('#coupon_'+id).val();
        var amount = $('#amount_'+id).val();
        var type = $('#type_'+id).val();

        $('#update_type').val(type);
        $('#update_name').val(name);
        $('#update_amount').val(amount);
        $('#update_id').val(id);
    }
</script>
<script type="text/javascript">
    $('#coupon_form').submit(function(e){
        e.preventDefault();
        var type = $('#type').val();
        var name = $('#name').val();
        var amount = $('#amount').val();

            $("#overlay").fadeIn(300);
            $.ajax({
               type:'POST',
               url:"{{ route('addcoupon.post') }}",
               data:{_token: "{{ csrf_token() }}",type:type,name:name,amount:amount},
               dataType:'json',
               success:function(data){

                $("#overlay").fadeOut(300);
                if(data.success){
                    createAlert('','Success!','Coupon has been added','success',true,false,'alert_messages');
                    $('#coupon_form').trigger('reset');
                    $(".table").load(location.href + " .table");
                }

               }
            });

        })
      </script>
      <script type="text/javascript">
        $('#update_coupon_form').submit(function(e){
            e.preventDefault();
            var id = $('#update_id').val();
            var type = $('#update_type').val();
            var name = $('#update_name').val();
            var amount = $('#update_amount').val();

                $("#overlay").fadeIn(300);
                $.ajax({
                   type:'POST',
                   url:"{{ route('addcoupon.post') }}",
                   data:{_token: "{{ csrf_token() }}",id:id,type:type,name:name,amount:amount},
                   dataType:'json',
                   success:function(data){

                    $("#overlay").fadeOut(300);
                    if(data.success){
                        createAlert('','Success!','Coupon has been updated','success',true,false,'alert_messages');
                        $(".table").load(location.href + " .table");
                    }

                   }
                });

            })
          </script>
<script type="text/javascript">
function deletecoupon(id){

    if(confirm('Are you sure to delete this coupon?')){

    }else{
        return false;
    }

        $("#overlay").fadeIn(300);
        $.ajax({
           type:'POST',
           url:"{{ route('coupondelete.post') }}",
           data:{_token: "{{ csrf_token() }}",id:id},
           dataType:'json',
           success:function(data){

            $("#overlay").fadeOut(300);
            if(data.success){
                createAlert('','Success!','Coupon has been deleted','success',true,false,'alert_messages');
                $(".table").load(location.href + " .table");
            }

           }
        });

    }
  </script>
<x-admin-footer />
