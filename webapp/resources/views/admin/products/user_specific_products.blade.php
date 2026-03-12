<x-admin-header />

<h1 class="h3 mb-3">All Product</h1>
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
                            <th>Image</th>
                            <th>Product</th>
                            <th>Model</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Sale</th>
                            <th>Tax</th>
                            <th>Approve</th>
                            <th>Added on</th>
                            <th>View</th>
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

@include('scripts.script_datatable')

<script type="text/javascript">
    $(document).ready(function() {
        var userId = "{{ $user_id }}";
        $('.dataTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ url('admin/user-product/list') }}/" + userId,
            columns: [
                {data: 'image', name: 'image', orderable: false, searchable: false},
                {data: 'name', name: 'name'},
                {data: 'model', name: 'model'},
                {data: 'category', name: 'category'},
                {data: 'price', name: 'price'},
                {data: 'sale_price', name: 'sale_price'},
                {data: 'tax', name: 'tax'},
                {data: 'approved', name: 'approved'},
                {data: 'date', name: 'date'},
                {data: 'action', name: 'action', orderable: false, searchable: false},
            ]
        });
    });

    function status_change(id, status){
        if(id == ''){
            return false;
        }
        $("#overlay").fadeIn(300);
        $.ajax({
           type:'POST',
           url:"{{ route('user.product.approve') }}",
           data:{_token: "{{ csrf_token() }}",id:id,status:status},
           dataType:'json',
           success:function(data){

            $("#overlay").fadeOut(300);
            if(data.success){
                createAlert('','Success!','Counselor status has been udpated.','success',true,true,'alert_messages');
                $('.dataTable').DataTable().ajax.reload();
            }else{
                createAlert('Opps!','Something went wrong','Failed to update counselor status.','danger',true,false,'alert_messages');
            }

          }
        });
      }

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
           url:"{{ route('product.delete') }}",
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
  </script>

<x-admin-footer />
