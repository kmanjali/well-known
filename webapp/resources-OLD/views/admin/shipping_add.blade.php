<x-admin-header />

<h1 class="h3 mb-3">Add Shipping</h1>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"></h5>
            </div>
            <div class="card-body">

                @if(session()->has('success'))
                    <div class="alert alert-success"><a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>{{session('success')}}</div>
                @elseif(session()->has('failed'))
                    <div class="alert alert-danger"><a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>{{session('failed')}}</div>
                @endif

                <form id="shipping_form" action="" method="POST">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label>Shipping Type</label>
                                <select id="type" class="form-control" required>
                                    <option value="">Select</option>
                                    @foreach($types as $type)
                                        <option value="{{$type->id}}">{{$type->shipping_type}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label>Min Price</label>
                                <input type="number" id="min_price" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label>Max Price</label>
                                <input type="number" id="max_price" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label>Shipping Charges</label>
                                <input type="number" id="charges" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <p><br></p>
                                <button type="submit" class="btn btn-primary">Add Shipping</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<h1 class="h3 mb-3">Manage Shipping</h1>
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
                            <th>Shipping Type</th>
                            <th>Min Price</th>
                            <th>max Price</th>
                            <th>Shipping Charges</th>
                            <th>Last Updated</th>
                            <th>Added on</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $count = 1;
                        @endphp
                        @foreach($charges as $charge)
                        <tr>
                            <td>{{$count}}</td>
                            <td>{{$charge->shipping}}</td>
                            <td>${{$charge->min_price}}</td>
                            <td>${{$charge->max_price}}</td>
                            <td>${{$charge->charges}}</td>
                            <td>{{date('d M Y', strtotime($charge->updated_at))}}</td>
                            <td>{{date('d M Y', strtotime($charge->created_at))}}
                            <input type="hidden" id="shipping_{{$charge->id}}" value="{{$charge->shipping_type}}">
                            <input type="hidden" id="min_{{$charge->id}}" value="{{$charge->min_price}}">
                            <input type="hidden" id="max_{{$charge->id}}" value="{{$charge->max_price}}">
                            <input type="hidden" id="charge_{{$charge->id}}" value="{{$charge->charges}}">
                            </td>
                            <td><button type="button" class="btn btn-info btn-sm" onclick="return editshpping({{$charge->id}});" data-bs-toggle="modal" data-bs-target="#editshipping"><i class="fa fa-pencil" aria-hidden="true"></i></button> &nbsp; <button type="button" onclick="return deleteshipping({{$charge->id}})" class="btn btn-danger btn-sm"><i class="fa fa-trash" aria-hidden="true"></i></button></td>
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
            <form id="update_shipping_form" action="" method="POST">
                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label>Shipping Type</label>
                            <select id="update_type" class="form-control" required>
                                <option value="">Select</option>
                                @foreach($types as $type)
                                    <option value="{{$type->id}}">{{$type->shipping_type}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label>Min Price</label>
                            <input type="number" id="update_min_price" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label>Max Price</label>
                            <input type="number" id="update_max_price" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label>Shipping Charges</label>
                            <input type="number" id="update_charges" class="form-control" required>
                        </div>
                        <input type="hidden" id="update_id" value="">
                    </div>
                    <div class="col-md-12">
                        <div class="mb-3">
                            <button type="submit" class="btn btn-primary">Update Shipping</button>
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
    function editshpping(id){
        var shipping = $('#shipping_'+id).val();
        var min_price = $('#min_'+id).val();
        var max_price = $('#max_'+id).val();
        var charges = $('#charge_'+id).val();
        $('#update_type').val(shipping);
        $('#update_min_price').val(min_price);
        $('#update_max_price').val(max_price);
        $('#update_charges').val(charges);
        $('#update_id').val(id);
    }
</script>
<script type="text/javascript">
    $('#shipping_form').submit(function(e){
        e.preventDefault();
        var type = $('#type').val();
        var min_price = $('#min_price').val();
        var max_price = $('#max_price').val();
        var charges = $('#charges').val();
      
            $("#overlay").fadeIn(300);
            $.ajax({
               type:'POST',
               url:"{{ route('addshipping.post') }}",
               data:{_token: "{{ csrf_token() }}",type:type,min_price:min_price,max_price:max_price,charges:charges},
               dataType:'json',
               success:function(data){
                
                $("#overlay").fadeOut(300);
                if(data.success){
                    createAlert('','Success!','Shipping has been added.','success',true,false,'alert_messages');
                    $('#shipping_form').trigger('reset');
                    $(".table").load(location.href + " .table");
                }
    
               }
            });
      
        })
      </script>
      <script type="text/javascript">
        $('#update_shipping_form').submit(function(e){
            e.preventDefault();
            var id = $('#update_id').val();
            var type = $('#update_type').val();
            var min_price = $('#update_min_price').val();
            var max_price = $('#update_max_price').val();
            var charges = $('#update_charges').val();
          
                $("#overlay").fadeIn(300);
                $.ajax({
                   type:'POST',
                   url:"{{ route('addshipping.post') }}",
                   data:{_token: "{{ csrf_token() }}",id:id,type:type,min_price:min_price,max_price:max_price,charges:charges},
                   dataType:'json',
                   success:function(data){
                    
                    $("#overlay").fadeOut(300);
                    if(data.success){
                        createAlert('','Success!','Shipping has been updated.','success',true,false,'alert_messages');
                        $('#shipping_form').trigger('reset');
                        $(".table").load(location.href + " .table");
                    }
        
                   }
                });
          
            })
          </script>
<script type="text/javascript">
function deleteshipping(id){

    if(confirm('Are you sure to delete this shipping?')){
        
    }else{
        return false;
    }
  
        $("#overlay").fadeIn(300);
        $.ajax({
           type:'POST',
           url:"{{ route('shippingdelete.post') }}",
           data:{_token: "{{ csrf_token() }}",id:id},
           dataType:'json',
           success:function(data){
            
            $("#overlay").fadeOut(300);
            if(data.success){
                createAlert('','Success!','Shipping has been deleted.','success',true,false,'alert_messages');
                $(".table").load(location.href + " .table");
            }

           }
        });
  
    }
  </script>
<x-admin-footer />