<x-admin-header />
<div class="row">
    <div class="col-md-4">
        <h1 class="h3 mb-3">Manage Sizes</h1>
    </div>
    <div class="col-md-4 text-center">
        <form id="imageForm">
            @csrf
            <div class="input-group mb-3">
                <input type="file" name="featured_image" class="form-control" required>
                <button class="btn btn-outline-primary" type="submit" id="button-addon2">Submit</button>
            </div>
        </form>
    </div>
    <div class="col-md-4 text-end">
        <button type="button" onClick="add_data()" class="btn btn-primary">Add New</button>
    </div>
</div>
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
                            <th>#</th>
                            <th>Name</th>
                            <th>Added on</th>
                            <th>Action</th>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Delete confirm modal -->
<div class="modal-box">
    <div class="modal fade" id="modal_delete" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <input type="hidden" id="modal_delete_id">
                    <div class="modal-icon"><i class="fa fa-ban" aria-hidden="true"></i></div>
                    <h3 class="title">Are you sure to delete?</h3>
                    <button class="btn" onclick="deleteFn()" data-bs-dismiss="modal">Yes, delete</button>
                    <button class="btn cancel" data-dismiss="modal" data-bs-dismiss="modal">No, go back</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="dataModal" tabindex="-1" aria-labelledby="dataModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="dataModalLabel">Brand</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="dataForm">
        <div class="modal-body">
                @csrf
                <div class="mb-3">
                    <label class="form-control-label">Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" required>
                </div>
        </div>
        <input type="hidden" name="id">
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary">Save changes</button>
        </div>
      </form>
    </div>
  </div>
</div>



@include('scripts.script_datatable')

<script type="text/javascript">
    $(document).ready(function() {
        $('.dataTable').DataTable( {
            processing: true,
            serverSide: true,
            ajax: "{{ route('sizes') }}",
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                {data: 'name', name: 'name'},
                {data: 'date', name: 'date'},
                {data: 'action', name: 'action', orderable: false, searchable: false},
            ]
        });
    });

    function add_data(){
        $('input[name=name]').val('');
        $('input[name=id]').val('');
        $('#dataModal').modal('show');
    }

    function update_fn(id){
        var name = $('.name_'+id).text();
        $('input[name=name]').val(name);
        $('input[name=id]').val(id);
        $('#dataModal').modal('show');
    }

    $('#dataForm').submit(function(e) {

        e.preventDefault();

        FormRequest = new FormData(this);

        $("#overlay").fadeIn(300);
        $.ajax({
        type:'POST',
        url:"{{ route('size.save') }}",
        data:FormRequest,
        processData: false,
        contentType: false,
        dataType:'json',
        success:function(data){
            $("#overlay").fadeOut(300);
            if(data.success){
            $('#dataModal').modal('hide');
            $('.dataTable').DataTable().ajax.reload();
                createAlert('','Success!','Data has been saved.','success',true,true,'alert_messages');
            }else{
                createAlert('Opps!','Something went wrong','Failed save data.','danger',true,false,'alert_messages');
            }

        }
        });

    });

    function deleteConfirm(id){
        $('#modal_delete_id').val(id);
        $('#modal_delete').modal('show');
      }

      function deleteFn(){
        var id = $('#modal_delete_id').val();
        if(id == ''){
            return false;
        }
        $("#overlay").fadeIn(300);
        $.ajax({
           type:'POST',
           url:"{{ route('size.delete') }}",
           data:{_token: "{{ csrf_token() }}",id:id},
           dataType:'json',
           success:function(data){

            $("#overlay").fadeOut(300);
            if(data.success){
                createAlert('','Success!','Data has been deleted.','success',true,true,'alert_messages');
                $('.dataTable').DataTable().ajax.reload();
            }else{
                createAlert('Opps!','Something went wrong','Failed to delete your selected data.','danger',true,false,'alert_messages');
            }

          }
        });
      }

      $('#imageForm').submit(function(e) {

        e.preventDefault();

        FormRequest = new FormData(this);

        $("#overlay").fadeIn(300);
        $.ajax({
        type:'POST',
        url:"{{ route('size.image.save') }}",
        data:FormRequest,
        processData: false,
        contentType: false,
        dataType:'json',
        success:function(data){
            $("#overlay").fadeOut(300);
            if(data.success){
            $('#imageForm').trigger('reset');
                createAlert('','Success!','Image has been saved.','success',true,true,'alert_messages');
            }else{
                createAlert('Opps!','Something went wrong','Failed save image.','danger',true,false,'alert_messages');
            }

        }
        });

    });

  </script>

<x-admin-footer />
