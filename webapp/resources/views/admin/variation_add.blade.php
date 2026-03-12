<x-admin-header />


<div class="row">
    <div class="col-md-12">
        <h1 class="h3 mb-3">Add Variation</h1>
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"></h5>
            </div>
            <div class="card-body"> 
              <form id="variation_form" action="" method="POST" class="form-horizontal">
                <div class="mb-3 row">
                    <label class="col-sm-2 col-form-label">Variation Name</label>
                    <div class="col-sm-10">
                        <input class="form-control" id="variation_name" type="text" placeholder="Enter Variation Name" autocomplete="off" required>
                    </div>
                </div>
                <div id="variation-rf" class="mb-3 row">
                    <label class="col-sm-2 col-form-label">Parent Variation</label>
                    <div class="col-sm-10">
                        <select id="parent_variation" class="form-control">
                            <option value="">Select</option>
                            @foreach($variations as $variation)
                                <option value="{{$variation->id}}">{{$variation->name}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label class="col-sm-2 col-form-label"></label>
                    <div class="col-sm-10">
                        <button type="submit" class="btn btn-primary">Add Variation</button>
                    </div>
                </div>
             </form>
            </div>
        </div>
    </div>
  </div>

<script>
  $("#variation_form").submit(function(e){
    e.preventDefault();
    var variation = $("#variation_name").val();
    var parent_id = $('#parent_variation').val();
    if(variation == ''){
      return false;
    }

    $("#overlay").fadeIn(300);
        $.ajax({
           type:'POST',
           url:"{{ route('variation.post') }}",
           data:{_token: "{{ csrf_token() }}",variation:variation,parent_id:parent_id},
           dataType:'json',
           success:function(data){
            
            $("#overlay").fadeOut(300);
            
            if(data.exist){
                createAlert('Opps!','Variation already exists','Please choose different name','warning',true,true,'alert_messages');
            }else if(data.success){
                $("#variation-rf").load(location.href + " #variation-rf");
                $("#variation_form").trigger('reset');
                createAlert('','Success!','Variation has been added.','success',true,true,'alert_messages');
            }
           }
        });
});
</script>
<x-admin-footer />