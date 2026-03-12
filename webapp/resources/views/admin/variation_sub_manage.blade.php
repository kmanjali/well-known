<x-admin-header />
@include('scripts.script_datatable')

<h1 class="h3 mb-3">Manage Sub Variation(s)</h1>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"></h5>
            </div>
            <div class="card-body">
                <table class="table table-striped table-bordered table-hover dataTable" cellspacing="0" width="100%" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Parent Variation</th>
                            <th>Last Updated</th>
                            <th>Created at</th>
                            <th>Action</th>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editvariation" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Edit Category</h5>
          <button type="button" class="btn-close @if(!empty(request()->cookie('sidebar')) && request()->cookie('sidebar') == 'dark_mode') btn-close-white @endif" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <form id="update_variation_form" action="" method="POST">
                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label class="form-label">Variation Name <span class="text-danger">*</span></label>
                            <input type="text" id="update_variation" class="form-control" autocomplete="off" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Parent Variation</label>
                            <select id="parent_variation" class="form-control">
                                <option value="">Select</option>
                                @foreach($variations as $variation)
                                    <option value="{{$variation->id}}">{{$variation->name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <input type="hidden" id="update_id">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <button type="submit" class="btn btn-primary">Update Category</button>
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

<script type="text/javascript">
    $(document).ready(function() {
    $('.dataTable').DataTable( {
          processing: true,
          serverSide: true,
          ajax: "{{ route('variationsub.index') }}",
          columns: [
{data: 'name', name: 'name'},
{data: 'parent_name', name: 'parent_name'},
{data: 'last_update', name: 'last_update'},
{data: 'date', name: 'date'},
{data: 'action', name: 'action', orderable: false, searchable: false},
          ]
      });
    });
  </script>

<script>
    function editvariation(id, name, parent_id){
        $('#update_id').val(id);
        $('#update_variation').val(name);
        $('#parent_variation').val(parent_id);
    }
</script>

<script>
    $('#update_variation_form').submit(function(e) {
        e.preventDefault();
      var id = $('#update_id').val();
      var variation = $('#update_variation').val();
      var parent_id = $('#parent_variation').val();
  
      $("#overlay").fadeIn(300);
          $.ajax({
             type:'POST',
             url:"{{ route('variation.post') }}",
             data:{_token: "{{ csrf_token() }}",id:id,variation:variation,parent_id:parent_id},
             dataType:'json',
             success:function(data){
              
              $("#overlay").fadeOut(300);
              
              if(data.success){
                createAlert('','Success!','Variation has been updated.','success',true,true,'alert_messages');
                $('.dataTable').DataTable().ajax.reload();
              }else{
                createAlert('Opps!','Something went wrong','Failed to update variation.','danger',true,false,'alert_messages');
              }
             }
          });
        })
  </script>

  <script>
    function deletevariation(variation_delete){
      
          if(confirm('Are you sure you want to DELETE this variation')){
            
          }else{
              return false;
          }
  
      $("#overlay").fadeIn(300);
          $.ajax({
             type:'POST',
             url:"{{ route('variation.post') }}",
             data:{_token: "{{ csrf_token() }}",variation_delete:variation_delete},
             dataType:'json',
             success:function(data){
              
              $("#overlay").fadeOut(300);
              
              if(data.success){
                createAlert('','Success!','Variation has been deleted.','success',true,true,'alert_messages');
                $('.dataTable').DataTable().ajax.reload();
              }else if(data.exist){
                createAlert('Opps!','This variation contains product(s)','Please remove or transfer product(s) from this variation to delete this one.','warning',true,false,'alert_messages');
              }else{
                createAlert('Opps!','Something went wrong','Failed to delete variation','danger',true,false,'alert_messages');
              }
             }
          });
  }
  </script>
<x-admin-footer />